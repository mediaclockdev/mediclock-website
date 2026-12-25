<?php /* * AI Automation page — "Responsible AI" (24 Dec, the ai.html design):
   large ruled rows: number, photo, title and text, all always shown. Phones:
   the photo sits under the title and text.
   (24 Dec, tester point 29: only one row was open at a time, on hover/click,
   so the closed rows looked empty; the old markup is commented out below.)
   $ai_responsible: id, eyebrow, title, accent, intro, items (title, text,
   image, alt; a name-800.webp copy is used on small screens), theme
   (default light). Styles: assets/css/ai.css (.ai-resp). */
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
        <?php /* <ol class="ai-resp-list hn-reveal" data-ai-rows> */ ?>
        <ol class="ai-resp-list hn-reveal">
            <?php foreach ($aiS['items'] as $aiI => $aiItem):
                $aiSize = getimagesize(dirname(__DIR__, 3) . '/assets/images/' . $aiItem['image']); ?>
            <?php // <li class="ai-resp-item (is-active on the first)" data-ai-row> ?>
            <li class="ai-resp-item">
                <span class="ai-resp-no" aria-hidden="true"><?= str_pad((string) ($aiI + 1), 2, '0', STR_PAD_LEFT) ?>.</span>
                <div class="ai-resp-copy">
                    <?php /* the title was a button (.ai-row-btn, aria-controls) that opened
                       the text, which sat in <div class="ai-resp-more"><div>…</div></div> */ ?>
                    <h3><?= $e($aiItem['title']) ?></h3>
                    <p><?= $e($aiItem['text']) ?></p>
                </div>
                <div class="ai-resp-photo">
                    <img src="<?= $e(img_src($aiItem['image'])) ?>" srcset="<?= $e(img_src(preg_replace('/\.webp$/', '-800.webp', $aiItem['image']))) ?> 800w, <?= $e(img_src($aiItem['image'])) ?> <?= (int) $aiSize[0] ?>w" sizes="(max-width: 767.98px) 92vw, 560px"
                        width="<?= (int) $aiSize[0] ?>" height="<?= (int) $aiSize[1] ?>" alt="<?= $e($aiItem['alt']) ?>" loading="lazy" decoding="async" />
                </div>
            </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>
<?php unset($aiS, $aiSize, $aiI, $aiItem); ?>
