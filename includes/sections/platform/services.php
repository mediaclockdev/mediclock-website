<?php /* * Service pages (Zoho, Salesforce, upcoming ones) — "What we do", the
   roadmap design (17 Dec, from the zoho.html design): a numbered list on a
   vertical line, the open service in bold with an orange bar and its
   description, and its picture beside the list in a panel with a large
   curved bottom-left corner. Hover (mouse), click/tap or keyboard opens one.
   Tablets and phones: one column, the picture under the list.

   Takes the same data as home-new/services.php (the homepage keeps that one):

     $pf_services = [
         'eyebrow' => 'What we do',
         'title'   => 'Practical Zoho Services,',   // plain part of the heading
         'accent'  => 'Delivered End to End.',      // orange part
         'intro'   => '…',
         'items'   => [ ['title' => '…', 'text' => '…', 'image' => 'pages/…/x.webp',
                         'alt' => '…'], … ],
         'theme'   => 'dark',   // optional (default light)
         'ratio'   => '4 / 3',  // optional: the picture frame's shape (default 1 / 1,
                                // square, as in the zoho.html design)
     ];
   Pictures: square, 1200 × 1200 (pages/…/services/square/); a name-800.webp
   copy next to one is used for tablets and phones.
   Interaction: assets/js/platform.js ([data-pf-services]). Styles: platform.css. */
$pfS = ($pf_services ?? []) + [
    'eyebrow' => 'What we do',
    'title'   => '',
    'accent'  => '',
    'intro'   => '',
    'items'   => [],
    'theme'   => 'light',
    'ratio'   => '',
];
$pfSmall = function (string $img): string {
    $small = preg_replace('/\.webp$/', '-800.webp', $img);
    return is_file(dirname(__DIR__, 3) . '/assets/images/' . $small) ? $small : '';
};
?>
<section class="hn-section <?= $pfS['theme'] === 'dark' ? 'hn-dark' : 'hn-light' ?> pf-svc" id="services" aria-labelledby="pf-svc-title">
    <div class="hn-shell">
        <div class="hn-section-head">
            <div>
                <span class="hn-eyebrow"><?= $e($pfS['eyebrow']) ?></span>
                <h2 class="hn-reveal" id="pf-svc-title"><?= $e($pfS['title']) ?> <span class="hn-accent"><?= $e($pfS['accent']) ?></span></h2>
            </div>
            <?php if ($pfS['intro'] !== ''): ?>
            <p class="hn-reveal"><?= $e($pfS['intro']) ?></p>
            <?php endif; ?>
        </div>

        <div class="pf-svc-grid hn-reveal" data-pf-services<?= $pfS['ratio'] !== '' ? ' style="--pf-svc-ratio:' . $e($pfS['ratio']) . '"' : '' ?>>
            <ol class="pf-svc-list">
                <?php foreach ($pfS['items'] as $pfI => $pfItem):
                    $pfOn  = $pfI === 0;
                    $pfNo  = str_pad((string) ($pfI + 1), 2, '0', STR_PAD_LEFT);
                    $pfSm  = $pfSmall($pfItem['image']);
                ?>
                <li class="pf-svc-item<?= $pfOn ? ' is-active' : '' ?>" data-pf-service="<?= $pfI ?>">
                    <h3 class="pf-svc-h">
                        <button type="button" class="pf-svc-btn" id="pfSvcBtn<?= $pfI ?>" aria-expanded="<?= $pfOn ? 'true' : 'false' ?>" aria-controls="pfSvcCopy<?= $pfI ?>">
                            <span class="pf-svc-no" aria-hidden="true"><?= $pfNo ?></span>
                            <span class="pf-svc-name"><?= $e($pfItem['title']) ?></span>
                        </button>
                    </h3>
                    <div class="pf-svc-copy" id="pfSvcCopy<?= $pfI ?>" role="region" aria-labelledby="pfSvcBtn<?= $pfI ?>">
                        <div class="pf-svc-copy-in">
                            <p><?= $e($pfItem['text']) ?></p>
                            <?php /* was (17 Dec): tablets and phones showed the picture inside the
                               open service, so the list's line ran down beside it; the picture
                               is now one panel under the list there, as in the zoho.html design
                            <figure class="pf-svc-pic">
                                <img src="<?= $e(img_src($pfSm !== '' ? $pfSm : $pfItem['image'])) ?>" alt="<?= $e($pfItem['alt']) ?>"
                                    width="1672" height="941" loading="lazy" decoding="async" />
                            </figure>
                            */ ?>
                        </div>
                    </div>
                </li>
                <?php endforeach; ?>
            </ol>

            <!-- the open service's picture: beside the list on desktop, under it on
                 tablets and phones (square frame, curved bottom-left corner) -->
            <?php /* <div class="pf-svc-visual" aria-hidden="true"> — now the only copy of the
               pictures, so it keeps their alt text (closed panels are hidden from screen readers) */ ?>
            <div class="pf-svc-visual-wrap">
            <div class="pf-svc-visual">
                <?php foreach ($pfS['items'] as $pfI => $pfItem):
                    $pfSm   = $pfSmall($pfItem['image']);
                    $pfSize = @getimagesize(dirname(__DIR__, 3) . '/assets/images/' . $pfItem['image']) ?: [1672, 941];
                ?>
                <div class="pf-svc-panel<?= $pfI === 0 ? ' is-active' : '' ?>" data-pf-service-panel="<?= $pfI ?>">
                    <img src="<?= $e(img_src($pfItem['image'])) ?>" alt="<?= $e($pfItem['alt']) ?>"
                        <?php if ($pfSm !== ''): ?>
                        srcset="<?= $e(img_src($pfSm)) ?> 800w, <?= $e(img_src($pfItem['image'])) ?> <?= (int) $pfSize[0] ?>w"
                        sizes="(max-width: 991.98px) min(680px, 92vw), (max-width: 1199.98px) 50vw, 640px"
                        <?php endif; ?>
                        width="<?= (int) $pfSize[0] ?>" height="<?= (int) $pfSize[1] ?>" loading="lazy" decoding="async" />
                </div>
                <?php endforeach; ?>
            </div>
            </div>
        </div>
    </div>
</section>
<?php unset($pfS, $pfSmall, $pfI, $pfItem, $pfOn, $pfNo, $pfSm, $pfSize); ?>
