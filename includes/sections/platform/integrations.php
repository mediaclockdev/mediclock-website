<?php
/* ============================================================
   * Platform pages — integration cards ("Data sources & integrations")
   The heading and intro on the left (they stay in view on desktop), the
   tools as cards two across on the right, each with its icon and number; a
   card lifts on hover. Tablets and phones: the heading first, then the cards.
   First used on the AppSheet page. Styles: assets/css/platform.css (.pf-integrations).

   Set before including:
     $pf_integrations = [
         'id'      => 'integrations',        // optional, default 'integrations'
         'eyebrow' => 'Data sources & integrations',
         'title'   => 'Work with the Tools', // plain part of the heading
         'accent'  => 'You Already Use.',    // orange part
         'intro'   => '…',
         'items'   => [ ['sheets', 'Google Sheets', 'Text'], … ],  // first: an icon below
         'theme'   => 'dark',                // optional, 'dark' (default) or 'light'
     ];
   ============================================================ */
$pfN = ($pf_integrations ?? []) + [
    'id'      => 'integrations',
    'eyebrow' => '',
    'title'   => '',
    'accent'  => '',
    'intro'   => '',
    'items'   => [],
    'theme'   => 'dark',
];
// the design's icons (40 × 40)
$pfIcons = [
    'sheets' => '<path d="M9 3h17l7 7v27H9z" fill="#0f9d58"></path><path d="M26 3v8h7" fill="#9be1b6"></path><rect fill="white" height="14" rx="1" width="14" x="14" y="17"></rect><path d="M14 22h14M14 26h14M19 17v14M24 17v14" stroke="#0f9d58" stroke-width="1.2"></path>',
    'excel' => '<rect fill="#21a366" height="28" rx="2" width="23" x="12" y="4"></rect><path d="M12 13h23M12 22h23M22 4v28" opacity=".5" stroke="#b8f0d1" stroke-width="1"></path><path d="M4 11l17-3v23L4 28z" fill="#107c41"></path><text fill="white" font-family="Arial,sans-serif" font-size="13" font-weight="bold" x="8" y="24">X</text><path d="M24 31c0-4 6-6 8-2 4-1 7 6 1 7H23c-4 0-4-5 1-5" fill="#39a8ef"></path>',
    'bigquery' => '<path d="M12 3h16l11 17-11 17H12L1 20z" fill="#4285f4"></path><circle cx="19" cy="19" fill="none" r="8" stroke="white" stroke-width="2"></circle><path d="M19 15v8m-4-4h8m1 5 5 5" stroke="white" stroke-linecap="round" stroke-width="2"></path>',
    'sql' => '<ellipse cx="20" cy="9" fill="none" rx="13" ry="5" stroke="#b1c8d3" stroke-width="2.5"></ellipse><path d="M7 9v21c0 7 26 7 26 0V9M7 19c0 7 26 7 26 0" fill="none" stroke="#b1c8d3" stroke-width="2.5"></path>',
    'salesforce' => '<path d="M11 29C3 29 3 18 10 17c0-9 14-12 18-4 9-1 13 12 4 16z" fill="#1ca1dc"></path><text fill="white" font-family="Arial,sans-serif" font-size="6.5" font-weight="bold" text-anchor="middle" x="20" y="23">salesforce</text>',
    'workspace' => '<path d="M4 31V9l16 12L36 9v22" fill="none" stroke="#ea4335" stroke-linejoin="round" stroke-width="7"></path><path d="M4 14v17" stroke="#4285f4" stroke-width="7"></path><path d="M36 14v17" stroke="#34a853" stroke-width="7"></path><path d="M25 17l11-8" stroke="#fbbc04" stroke-width="6"></path>',
];
?>
<section class="hn-section <?= $pfN['theme'] === 'light' ? 'hn-light' : 'hn-dark' ?> pf-integrations" id="<?= $e($pfN['id']) ?>" aria-labelledby="pf-<?= $e($pfN['id']) ?>-title">
    <div class="hn-shell pf-int-layout">
        <div class="pf-int-copy hn-reveal">
            <span class="hn-eyebrow"><?= $e($pfN['eyebrow']) ?></span>
            <h2 id="pf-<?= $e($pfN['id']) ?>-title"><?= $e($pfN['title']) ?> <span class="hn-accent"><?= $e($pfN['accent']) ?></span></h2>
            <p><?= $e($pfN['intro']) ?></p>
        </div>
        <ul class="pf-int-grid">
            <?php foreach ($pfN['items'] as $pfI => [$pfIcon, $pfName, $pfText]): ?>
            <li class="pf-int-card hn-reveal<?= $pfI % 2 ? ' hn-delay-1' : '' ?>">
                <span class="pf-int-icon" aria-hidden="true"><svg viewBox="0 0 40 40" focusable="false"><?= $pfIcons[$pfIcon] ?? '' ?></svg></span>
                <span class="pf-int-num" aria-hidden="true"><?= str_pad((string) ($pfI + 1), 2, '0', STR_PAD_LEFT) ?></span>
                <h3><?= $e($pfName) ?></h3>
                <p><?= $e($pfText) ?></p>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>
<?php unset($pfN, $pfIcons, $pfI, $pfIcon, $pfName, $pfText); ?>
