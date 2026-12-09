<?php
/* * CRM — "Everything you need": eight deliverables in a ruled grid, then
   the tools it connects with (no other page has this section). Heading
   uses home-new's .hn-section-head. The ticks draw in once each is seen. */
$crmD = $crm['included'];
?>
<section class="crm-included hn-section hn-light" id="included" aria-labelledby="crm-included-title">
    <div class="hn-shell">
        <div class="hn-section-head">
            <div>
                <span class="hn-eyebrow"><?= $e($crmD['eyebrow']) ?></span>
                <h2 class="hn-reveal" id="crm-included-title"><?= $e($crmD['title']) ?> <span class="hn-accent"><?= $e($crmD['accent']) ?></span></h2>
            </div>
        </div>
        <ul class="crm-deliver">
            <?php foreach ($crmD['items'] as $crmI => $crmItem): ?>
            <li class="crm-deliver-item hn-reveal" style="--crm-i:<?= $crmI ?>">
                <span class="crm-tick" aria-hidden="true"><svg viewBox="0 0 18 18"><path d="M4 9.5 7.3 13 14 5.5" /></svg></span>
                <h3><?= $e($crmItem) ?></h3>
            </li>
            <?php endforeach; ?>
        </ul>
        <div class="crm-tools hn-reveal">
            <p class="crm-tools-label"><?= $e($crmD['tools_label']) ?></p>
            <?php /* <ul class="crm-tools-list">
                <?php foreach ($crmD['tools'] as $crmTool): ?>
                <li><?= $e($crmTool) ?></li>
                <?php endforeach; ?>
            </ul> */ ?>
            <!-- the names slide past, using home-new's client-logo slider
                 (.hn-clients-view / .hn-clients-track in home-new.css): the
                 list is printed twice so the loop is seamless, the copy is
                 hidden from screen readers; it holds still under the mouse
                 and, with reduced motion, simply wraps onto rows -->
            <div class="hn-clients-view crm-tools-view">
                <div class="hn-clients-track">
                    <?php foreach ([false, true] as $crmCopy): ?>
                    <ul class="crm-tools-list"<?= $crmCopy ? ' aria-hidden="true"' : '' ?>>
                        <?php foreach ($crmD['tools'] as $crmTool): ?>
                        <li><?= $e($crmTool) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>
<?php unset($crmD, $crmI, $crmItem, $crmTool, $crmCopy); ?>
