<?php /* * AI Automation page — "What we build" (24 Dec, the ai.html design): a
   list beside a picture; one service is open at a time, with its text, an
   orange bar at its left and its picture. Hover (mouse), click/tap or the
   up/down arrow keys open one. Phones: one column, and ai.js puts the
   picture inside the open service, so tapping a row shows its picture there.
   $ai_build: id, eyebrow, title, accent, intro, items (title, text, image,
   alt; a name-800.webp copy is used on phones), theme (default light).
   Styles: assets/css/ai.css (.ai-build). Script: assets/js/ai.js. */
$aiS = $ai_build + ['id' => 'what-we-build', 'theme' => 'light'];
?>
<section class="hn-section <?= $aiS['theme'] === 'dark' ? 'hn-dark' : 'hn-light' ?> ai-build" id="<?= $e($aiS['id']) ?>" aria-labelledby="ai-build-title">
    <div class="hn-shell">
        <div class="hn-section-head">
            <div>
                <span class="hn-eyebrow"><?= $e($aiS['eyebrow']) ?></span>
                <h2 class="hn-reveal" id="ai-build-title"><?= $e($aiS['title']) ?> <span class="hn-accent"><?= $e($aiS['accent']) ?></span></h2>
            </div>
            <p class="hn-reveal"><?= $e($aiS['intro']) ?></p>
        </div>
        <div class="ai-build-body hn-reveal" data-ai-rows="picture">
            <ol class="ai-build-list">
                <?php foreach ($aiS['items'] as $aiI => $aiItem): ?>
                <li class="ai-build-item<?= $aiI === 0 ? ' is-active' : '' ?>" data-ai-row>
                    <h3><button type="button" class="ai-row-btn" aria-expanded="<?= $aiI === 0 ? 'true' : 'false' ?>" aria-controls="ai-build-<?= $aiI ?>"><span class="ai-build-no" aria-hidden="true"><?= str_pad((string) ($aiI + 1), 2, '0', STR_PAD_LEFT) ?></span><span><?= $e($aiItem['title']) ?></span><span class="ai-build-plus" aria-hidden="true"></span></button></h3>
                    <div class="ai-build-more" id="ai-build-<?= $aiI ?>"><div class="ai-build-in"><p><?= $e($aiItem['text']) ?></p></div></div>
                </li>
                <?php endforeach; ?>
            </ol>
            <div class="ai-build-visual" data-ai-visual>
                <?php foreach ($aiS['items'] as $aiI => $aiItem):
                    $aiSize = getimagesize(dirname(__DIR__, 3) . '/assets/images/' . $aiItem['image']); ?>
                <img class="ai-build-pic<?= $aiI === 0 ? ' is-active' : '' ?>" data-ai-pic src="<?= $e(img_src($aiItem['image'])) ?>" srcset="<?= $e(img_src(preg_replace('/\.webp$/', '-800.webp', $aiItem['image']))) ?> 800w, <?= $e(img_src($aiItem['image'])) ?> <?= (int) $aiSize[0] ?>w" sizes="(max-width: 767.98px) 90vw, (max-width: 1240px) 50vw, 580px"
                    width="<?= (int) $aiSize[0] ?>" height="<?= (int) $aiSize[1] ?>" alt="<?= $e($aiItem['alt']) ?>" loading="lazy" decoding="async" />
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
<?php unset($aiS, $aiSize, $aiI, $aiItem); ?>
