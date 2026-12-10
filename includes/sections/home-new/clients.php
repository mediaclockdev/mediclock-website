<?php
/* * Homepage (new) — client logos: a dark band at the foot of the hero with
   the logos sliding past, as on the US ad page (/mobile-app-development-usa/).
   The list is printed twice so the loop is seamless; the copy is hidden from
   screen readers. It holds still under the mouse, and with reduced motion
   the logos simply wrap onto rows instead. Logos: $hn['clients']. */
?>
<section class="hn-clients" aria-label="Our clients">
    <div class="hn-shell">
        <div class="hn-clients-view">
            <div class="hn-clients-track">
                <?php foreach ([false, true] as $hnCopy): ?>
                <ul<?= $hnCopy ? ' aria-hidden="true"' : '' ?>>
                    <?php foreach ($hn['clients'] as [$hnFile, $hnW, $hnH, $hnName]): ?>
                    <li><img src="<?= $e(img_src('landing-us/clients/' . $hnFile)) ?>" alt="<?= $hnCopy ? '' : $e($hnName) ?>"
                            width="<?= (int) $hnW ?>" height="<?= (int) $hnH ?>" loading="lazy" decoding="async"></li>
                    <?php /* speed: loading="lazy" added, so the 24 logos no longer
                             compete with the hero picture for the first connections */ ?>
                    <?php endforeach; ?>
                </ul>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
<?php unset($hnCopy, $hnFile, $hnW, $hnH, $hnName); ?>
