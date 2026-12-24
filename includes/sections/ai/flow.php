<?php /* NO LONGER USED: the page now shows home-new/process.php here.
   * AI Automation page — "How an AI workflow works" (24 Dec, the ai.html
   design): four steps on a line that fills in orange, once, when the band is
   seen, lighting each number as it passes. Phones: the line runs down.
   $ai_flow: id, eyebrow, title, accent, intro, steps ([title, text]), theme
   (default light). Styles: assets/css/ai.css (.ai-flow). Script: assets/js/ai.js. */
$aiS = $ai_flow + ['id' => 'how-ai-works', 'theme' => 'light'];
?>
<section class="hn-section <?= $aiS['theme'] === 'dark' ? 'hn-dark' : 'hn-light' ?> ai-flow" id="<?= $e($aiS['id']) ?>" aria-labelledby="ai-flow-title">
    <div class="hn-shell">
        <div class="hn-section-head">
            <div>
                <span class="hn-eyebrow"><?= $e($aiS['eyebrow']) ?></span>
                <h2 class="hn-reveal" id="ai-flow-title"><?= $e($aiS['title']) ?> <span class="hn-accent"><?= $e($aiS['accent']) ?></span></h2>
            </div>
            <p class="hn-reveal"><?= $e($aiS['intro']) ?></p>
        </div>
        <ol class="ai-flow-track" data-ai-flow>
            <?php foreach ($aiS['steps'] as $aiI => [$aiTitle, $aiText]): ?>
            <li class="ai-flow-step" style="--ai-i:<?= $aiI ?>">
                <span class="ai-flow-no" aria-hidden="true"><?= str_pad((string) ($aiI + 1), 2, '0', STR_PAD_LEFT) ?></span>
                <h3><?= $e($aiTitle) ?></h3>
                <p><?= $e($aiText) ?></p>
            </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>
<?php unset($aiS, $aiI, $aiTitle, $aiText); ?>
