<?php /* * AI Automation page — "AI technologies & integrations" (24 Dec, the
   ai.html design): ruled rows, a numbered group name on the left and its
   tools as small boxes on the right, with a note below.
   $ai_tech: id, eyebrow, title, accent, intro, rows ([group, [[icon, name,
   logo file (optional)], …]]), note, theme (default dark).
   Styles: assets/css/ai.css (.ai-tech). */
$aiS = $ai_tech + ['id' => 'ai-technologies', 'theme' => 'dark', 'note' => ''];
// plain line icons, 24 × 24 (not the brands' logos)
$aiIcons = [
    'spark'  => '<path d="M12 3l1.9 5.6L19.5 10.5l-5.6 1.9L12 18l-1.9-5.6L4.5 10.5l5.6-1.9zM19 16v4M17 18h4"/>',
    'cloud'  => '<path d="M7 18a4 4 0 0 1-.5-8A5.5 5.5 0 0 1 17 9a4.5 4.5 0 0 1 .5 9z"/>',
    'chip'   => '<rect x="7" y="7" width="10" height="10" rx="2"/><path d="M10 3v4M14 3v4M10 17v4M14 17v4M3 10h4M3 14h4M17 10h4M17 14h4"/>',
    'grid'   => '<path d="M4 4h7v7H4zM13 4h7v7h-7zM4 13h7v7H4zM13 13h7v7h-7z"/>',
    'files'  => '<path d="M8 3h7l4 4v10H8zM15 3v4h4M5 7v14h10"/>',
    'layers' => '<path d="M12 4l9 4.5-9 4.5-9-4.5zM3 12.5l9 4.5 9-4.5M3 16.5l9 4.5 9-4.5"/>',
    'people' => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0M16 5a3.5 3.5 0 0 1 0 6.5M18 14.5a6.5 6.5 0 0 1 3.5 5.5"/>',
    'bolt'   => '<path d="M13 3L5 14h6l-1 7 8-11h-6z"/>',
    'code'   => '<path d="M8 7l-5 5 5 5M16 7l5 5-5 5M14 4l-4 16"/>',
    'nodes'  => '<circle cx="5" cy="12" r="2.5"/><circle cx="19" cy="5" r="2.5"/><circle cx="19" cy="19" r="2.5"/><path d="M7.3 10.9l9.4-4.7M7.3 13.1l9.4 4.7"/>',
];
?>
<section class="hn-section <?= $aiS['theme'] === 'light' ? 'hn-light' : 'hn-dark' ?> ai-tech" id="<?= $e($aiS['id']) ?>" aria-labelledby="ai-tech-title">
    <div class="hn-shell">
        <div class="hn-section-head">
            <div>
                <span class="hn-eyebrow"><?= $e($aiS['eyebrow']) ?></span>
                <h2 class="hn-reveal" id="ai-tech-title"><?= $e($aiS['title']) ?> <span class="hn-accent"><?= $e($aiS['accent']) ?></span></h2>
            </div>
            <p class="hn-reveal"><?= $e($aiS['intro']) ?></p>
        </div>
        <div class="ai-tech-rows hn-reveal">
            <?php foreach ($aiS['rows'] as $aiI => [$aiGroup, $aiTools]): ?>
            <div class="ai-tech-row">
                <h3><span class="ai-tech-no" aria-hidden="true"><?= str_pad((string) ($aiI + 1), 2, '0', STR_PAD_LEFT) ?></span> <?= $e($aiGroup) ?></h3>
                <ul>
                    <?php foreach ($aiTools as $aiTool): ?>
                    <li><?php if (!empty($aiTool[2])): ?><img src="<?= $e(img_src($aiTool[2])) ?>" width="26" height="26" alt="" loading="lazy" decoding="async" /><?php else: ?><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><?= $aiIcons[$aiTool[0]] ?? '' ?></svg><?php endif; ?><?= $e($aiTool[1]) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endforeach; ?>
        </div>
        <?php if ($aiS['note'] !== ''): ?>
        <p class="ai-tech-note"><?= $e($aiS['note']) ?></p>
        <?php endif; ?>
    </div>
</section>
<?php unset($aiS, $aiIcons, $aiI, $aiGroup, $aiTools, $aiTool); ?>
