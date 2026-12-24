<?php /* * AI Automation page — "AI automation overview" (24 Dec, the ai.html
   design): heading left and intro right, then three numbered rows between
   thin lines beside a photo. Tablets and phones: one column.
   $ai_overview: id, eyebrow, title, accent, intro, items (names), image
   (a name-800.webp copy is used on phones), alt, theme (default light).
   Styles: assets/css/ai.css (.ai-ov). */
$aiS = $ai_overview + ['id' => 'ai-overview', 'theme' => 'light'];
$aiSmall = preg_replace('/\.webp$/', '-800.webp', $aiS['image']);
$aiSize  = getimagesize(dirname(__DIR__, 3) . '/assets/images/' . $aiS['image']);
?>
<section class="hn-section <?= $aiS['theme'] === 'dark' ? 'hn-dark' : 'hn-light' ?> ai-ov" id="<?= $e($aiS['id']) ?>" aria-labelledby="ai-ov-title">
    <div class="hn-shell">
        <div class="ai-ov-head">
            <div>
                <span class="hn-eyebrow"><?= $e($aiS['eyebrow']) ?></span>
                <h2 class="hn-reveal" id="ai-ov-title"><?= $e($aiS['title']) ?> <span class="hn-accent"><?= $e($aiS['accent']) ?></span></h2>
            </div>
            <p class="hn-reveal"><?= $e($aiS['intro']) ?></p>
        </div>
        <div class="ai-ov-body hn-reveal">
            <ol class="ai-ov-list">
                <?php foreach ($aiS['items'] as $aiI => $aiItem): ?>
                <li><span class="ai-ov-no" aria-hidden="true"><?= str_pad((string) ($aiI + 1), 2, '0', STR_PAD_LEFT) ?></span><h3><?= $e($aiItem) ?></h3></li>
                <?php endforeach; ?>
            </ol>
            <figure class="ai-ov-photo">
                <img src="<?= $e(img_src($aiS['image'])) ?>" srcset="<?= $e(img_src($aiSmall)) ?> 800w, <?= $e(img_src($aiS['image'])) ?> <?= (int) $aiSize[0] ?>w" sizes="(max-width: 767.98px) 92vw, (max-width: 1240px) 48vw, 572px"
                    width="<?= (int) $aiSize[0] ?>" height="<?= (int) $aiSize[1] ?>" alt="<?= $e($aiS['alt']) ?>" loading="lazy" decoding="async" />
            </figure>
        </div>
    </div>
</section>
<?php unset($aiS, $aiSmall, $aiSize, $aiI, $aiItem); ?>
