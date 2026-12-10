<?php
/**
 * Media Clock - Form guard (invisible anti-spam)
 *
 * Shared by every website form and send-contact.php. Nothing here changes
 * what a real visitor sees or types.
 *
 * In the form:   <?= mc_form_guard_fields() ?>          (honeypot + signed time token)
 *                <?= mc_form_guard_fields(false) ?>     (token only, for forms that
 *                                                        already have their own honeypot)
 *
 * In send-contact.php, in this order:
 *   1. honeypot   - a hidden field only bots fill in                      -> quiet drop
 *   2. origin     - the post must come from this site, not another one   -> quiet drop
 *   3. token      - signed when the page was built; missing or forged
 *                   means a bot posted straight to the handler            -> quiet drop
 *                   sent within a few seconds of the page loading         -> "wait and resend"
 *                   page open for over a week                             -> "refresh the page"
 *   4. content    - links in the name / phone / company, lots of links in
 *                   the message, Cyrillic text, obvious spam words         -> quiet drop
 *   5. rate limit - a few sends per visitor IP per 10 minutes and per day -> "call us / try later"
 *
 * A "quiet drop" answers bots with the normal thank-you, so they don't learn
 * to get round it, and sends no email. Every blocked attempt, with what was
 * typed, is written to data/private/form-guard/blocked.log, so a real lead
 * caught by mistake can still be found and followed up.
 */

const MC_GUARD_FIELD       = 'mc_ft';          // hidden time-token field
const MC_GUARD_HONEYPOT    = 'website_check';  // hidden trap field (name already used by older forms)
const MC_GUARD_MIN_SECONDS = 3;                // nobody fills a form in faster than this
const MC_GUARD_MAX_AGE     = 7 * 86400;        // a page left open longer must be refreshed
// [window in seconds, most sends allowed in it] per visitor IP
const MC_GUARD_RATE        = [[600, 3], [86400, 8]];

/** Folder for the log and rate-limit files: data/private (blocked from the web by .htaccess). */
function mc_guard_dir(): string
{
    static $dir = null;
    if ($dir !== null) {
        return $dir;
    }
    $want = dirname(__DIR__) . '/data/private/form-guard';
    if ((is_dir($want) || @mkdir($want, 0750, true)) && is_writable($want)) {
        return $dir = $want;
    }
    // data/private not writable on this server: fall back to the system temp folder
    $tmp = rtrim(sys_get_temp_dir(), '/\\') . '/mediaclock-form-guard';
    if (!is_dir($tmp)) {
        @mkdir($tmp, 0700, true);
    }
    return $dir = $tmp;
}

/**
 * Secret for signing the time tokens. Made once, automatically, in
 * data/private/form-guard-secret.php (kept out of git). If that folder
 * can't be written, it is derived from the private SMTP settings instead.
 */
function mc_guard_secret(): string
{
    static $secret = null;
    if ($secret !== null) {
        return $secret;
    }
    $file = dirname(__DIR__) . '/data/private/form-guard-secret.php';
    if (is_file($file)) {
        $value = require $file;
        if (is_string($value) && strlen($value) >= 32) {
            return $secret = $value;
        }
    }
    $value = bin2hex(random_bytes(32));
    $fh = @fopen($file, 'x'); // 'x': only if nobody made it in the meantime
    if ($fh) {
        fwrite($fh, "<?php\n// Signs the form time tokens (includes/form-guard.php). Made automatically; keep private.\nreturn '{$value}';\n");
        fclose($fh);
        return $secret = $value;
    }
    if (is_file($file)) { // another request just made it
        $made = require $file;
        if (is_string($made) && strlen($made) >= 32) {
            return $secret = $made;
        }
    }
    $smtp = dirname(__DIR__) . '/data/private/smtp.php';
    return $secret = hash('sha256', 'mc-form-guard|' . (is_file($smtp) ? (string) file_get_contents($smtp) : __DIR__));
}

function mc_guard_sign(int $time): string
{
    return $time . '.' . substr(hash_hmac('sha256', 'mc-form|' . $time, mc_guard_secret()), 0, 32);
}

/** Hidden fields for a form: the honeypot (unless the form has its own) and the time token. */
function mc_form_guard_fields(bool $withHoneypot = true): string
{
    $html = '';
    if ($withHoneypot) {
        // kept off-screen with inline styles so it works on every page's CSS
        $html .= '<div aria-hidden="true" style="position:absolute;left:-9999px;top:0;width:1px;height:1px;overflow:hidden">'
            . '<label>Leave this empty <input type="text" name="' . MC_GUARD_HONEYPOT . '" tabindex="-1" autocomplete="off" value="" /></label>'
            . '</div>';
    }
    $html .= '<input type="hidden" name="' . MC_GUARD_FIELD . '" value="' . htmlspecialchars(mc_guard_sign(time()), ENT_QUOTES, 'UTF-8') . '" />';
    return $html;
}

function mc_guard_host(string $host): string
{
    $host = strtolower(trim($host));
    return strpos($host, 'www.') === 0 ? substr($host, 4) : $host;
}

/** The post must come from a page on this site. Returns a reason when it doesn't. */
function mc_guard_check_origin(): ?string
{
    $ours = mc_guard_host($_SERVER['HTTP_HOST'] ?? '');
    if ($ours === '') {
        return null;
    }
    // Browsers send Origin with a POST; Referer is the fallback. Either may be
    // missing (privacy settings), which is allowed: the token still has to match.
    foreach (['HTTP_ORIGIN' => 'foreign_origin', 'HTTP_REFERER' => 'foreign_referer'] as $header => $reason) {
        $value = trim((string) ($_SERVER[$header] ?? ''));
        if ($value === '' || $value === 'null') {
            continue;
        }
        $parts = parse_url($value);
        $theirs = mc_guard_host(($parts['host'] ?? '') . (isset($parts['port']) ? ':' . $parts['port'] : ''));
        return $theirs === $ours ? null : $reason;
    }
    return null;
}

/** Checks the time token. Returns null when fine, else token_missing / token_forged / too_fast / expired. */
function mc_guard_check_token($token): ?string
{
    $token = is_string($token) ? trim($token) : '';
    if ($token === '') {
        return 'token_missing';
    }
    if (!preg_match('/^(\d{9,11})\.[a-f0-9]{32}$/', $token, $m) || !hash_equals(mc_guard_sign((int) $m[1]), $token)) {
        return 'token_forged';
    }
    $age = time() - (int) $m[1];
    if ($age < MC_GUARD_MIN_SECONDS) {
        return 'too_fast';
    }
    if ($age > MC_GUARD_MAX_AGE) {
        return 'expired';
    }
    return null;
}

/** Typical spam content. Kept narrow on purpose so real enquiries never trip it. */
function mc_guard_check_content(array $lead): ?string
{
    $link = '~(https?://|www\.|\[url)~i';
    foreach (['name', 'phone', 'company'] as $key) {
        if (($lead[$key] ?? '') !== '' && preg_match($link, (string) $lead[$key])) {
            return 'link_in_' . $key;
        }
    }
    $message = (string) ($lead['message'] ?? '');
    $all = ($lead['name'] ?? '') . ' ' . ($lead['company'] ?? '') . ' ' . $message;
    if (preg_match('/\p{Cyrillic}/u', $all)) {
        return 'cyrillic';
    }
    if (preg_match_all('~(https?://|www\.)~i', $message) >= 3) {
        return 'many_links';
    }
    if (preg_match('~\[url|\[link~i', $message)) {
        return 'bbcode_link';
    }
    if (preg_match('/\b(viagra|cialis|casino|porn|escorts?|backlinks?|guest\s+posts?|link\s+building)\b/i', $all)) {
        return 'spam_words';
    }
    return null;
}

/** Counts this send against the visitor's IP; true when they're over a limit (that send isn't counted). */
function mc_guard_rate_limited(string $ip): bool
{
    if ($ip === '') {
        return false;
    }
    $dir = mc_guard_dir() . '/rate';
    if (!is_dir($dir)) {
        @mkdir($dir, 0750, true);
    }
    $fh = @fopen($dir . '/' . hash('sha256', 'mc-ip|' . $ip) . '.json', 'c+');
    if (!$fh) {
        return false; // can't keep count here: let it through rather than block real people
    }
    flock($fh, LOCK_EX);
    $now  = time();
    $hits = json_decode((string) stream_get_contents($fh), true);
    $hits = array_values(array_filter(is_array($hits) ? $hits : [], fn($t) => is_int($t) && $t > $now - 86400));
    $limited = false;
    foreach (MC_GUARD_RATE as [$window, $max]) {
        if (count(array_filter($hits, fn($t) => $t > $now - $window)) >= $max) {
            $limited = true;
            break;
        }
    }
    if (!$limited) {
        $hits[] = $now;
    }
    ftruncate($fh, 0);
    rewind($fh);
    fwrite($fh, json_encode($hits));
    fflush($fh);
    flock($fh, LOCK_UN);
    fclose($fh);
    // now and then, clear out visitors not seen for a day
    if (mt_rand(1, 50) === 1) {
        foreach (glob($dir . '/*.json') ?: [] as $old) {
            if (@filemtime($old) < $now - 86400) {
                @unlink($old);
            }
        }
    }
    return $limited;
}

/** One JSON line per blocked attempt, with what was typed, in data/private/form-guard/blocked.log. */
function mc_guard_log(string $reason, array $lead): void
{
    $file = mc_guard_dir() . '/blocked.log';
    if (is_file($file) && filesize($file) > 2 * 1024 * 1024) {
        @rename($file, $file . '.1'); // keep it small: one older file, then start again
    }
    $cut = function ($v, int $len): string {
        $v = is_scalar($v) ? (string) $v : '';
        return function_exists('mb_substr') ? mb_substr($v, 0, $len) : substr($v, 0, $len);
    };
    $entry = [
        'time'   => date('c'),
        'reason' => $reason,
        'ip'     => $_SERVER['REMOTE_ADDR'] ?? '',
        'origin' => $cut($_SERVER['HTTP_ORIGIN'] ?? '', 200),
        'agent'  => $cut($_SERVER['HTTP_USER_AGENT'] ?? '', 200),
    ];
    foreach ($lead as $key => $value) {
        $entry[$key] = $cut($value, $key === 'message' ? 1000 : 200);
    }
    @file_put_contents($file, json_encode($entry, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "\n", FILE_APPEND | LOCK_EX);
}
