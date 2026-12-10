<?php
/* * CRM — the tools it connects with: a slim dark band at the foot of the
   hero with the names sliding past. Same band and slider as home-new's
   client logos (includes/sections/home-new/clients.php, .hn-clients in
   home-new.css), with names instead of logos. The list is printed twice so
   the loop is seamless; the copy is hidden from screen readers. It holds
   still under the mouse and, with reduced motion, wraps onto rows. */
$crmT = $crm['tools'];
?>
<section class="hn-clients crm-tools" aria-labelledby="crm-tools-title">
    <div class="hn-shell">
        <h2 class="crm-tools-label" id="crm-tools-title"><?= $e($crmT['label']) ?></h2>
        <div class="hn-clients-view crm-tools-view">
            <div class="hn-clients-track">
                <?php foreach ([false, true] as $crmCopy): ?>
                <ul class="crm-tools-list"<?= $crmCopy ? ' aria-hidden="true"' : '' ?>>
                    <?php foreach ($crmT['items'] as $crmTool): ?>
                    <li><?= $e($crmTool) ?></li>
                    <?php endforeach; ?>
                </ul>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
<?php unset($crmT, $crmCopy, $crmTool); ?>
