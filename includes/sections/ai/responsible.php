<?php /* * AI Automation page — "Responsible AI" (24 Dec, the ai.html design):
   large ruled rows, number, photo and title; one is open at a time and shows
   its photo and text. Hover (mouse), click/tap or the up/down arrow keys
   open one. Tablets and phones: the photo sits under the title and text.
   $ai_responsible: id, eyebrow, title, accent, intro, items (title, text,
   image, alt; a name-800.webp copy is used on small screens), theme
   (default light). Styles: assets/css/ai.css (.ai-resp). Script: assets/js/ai.js. */
$aiS = $ai_responsible + ['id' => 'responsible-ai', 'theme' => 'light'];
?>
<section class="hn-section <?= $aiS['theme'] === 'dark' ? 'hn-dark' : 'hn-light' ?> ai-resp" id="<?= $e($aiS['id']) ?>" aria-labelledby="ai-resp-title">
    <div class="hn-shell">
        <div class="hn-section-head">
            <div>
                <span class="hn-eyebrow"><?= $e($aiS['eyebrow']) ?></span>
                <h2 class="hn-reveal" id="ai-resp-title"><?= $e($aiS['title']) ?> <span class="hn-accent"><?= $e($aiS['accent']) ?></span></h2>
            </div>
            <p class="hn-reveal"><?= $e($aiS['intro']) ?></p>
        </div>
        <ol class="ai-resp-list hn-reveal" data-ai-rows>
            <?php foreach ($aiS['items'] as $aiI => $aiItem):
                $aiSize = getimagesize(dirname(__DIR__, 3) . '/assets/images/' . $aiItem['image']); ?>
            <li class="ai-resp-item<?= $aiI === 0 ? ' is-active' : '' ?>" data-ai-row>
                <span class="ai-resp-no" aria-hidden="true"><?= str_pad((string) ($aiI + 1), 2, '0', STR_PAD_LEFT) ?>.</span>
                <div class="ai-resp-copy">
                    <h3><button type="button" class="ai-row-btn" aria-expanded="<?= $aiI === 0 ? 'true' : 'false' ?>" aria-controls="ai-resp-<?= $aiI ?>"><?= $e($aiItem['title']) ?></button></h3>
                    <div class="ai-resp-more" id="ai-resp-<?= $aiI ?>"><div><p><?= $e($aiItem['text']) ?></p></div></div>
                </div>
                <div class="ai-resp-photo">
                    <img src="<?= $e(img_src($aiItem['image'])) ?>" srcset="<?= $e(img_src(preg_replace('/\.webp$/', '-800.webp', $aiItem['image']))) ?> 800w, <?= $e(img_src($aiItem['image'])) ?> <?= (int) $aiSize[0] ?>w" sizes="(max-width: 767.98px) 80vw, 460px"
                        width="<?= (int) $aiSize[0] ?>" height="<?= (int) $aiSize[1] ?>" alt="<?= $e($aiItem['alt']) ?>" loading="lazy" decoding="async" />
                </div>
            </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>
<?php unset($aiS, $aiSize, $aiI, $aiItem); ?>
