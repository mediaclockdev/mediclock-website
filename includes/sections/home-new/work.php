<?php
/* * Homepage (new) — "Explore our recent projects": 2 x 2 grid + "See More Projects"
   Case-study links share their base with the portfolio (data/portfolio/work.php),
   so they move with it when the new portfolio goes live. */
$hnCaseBase = (require dirname(__DIR__, 3) . '/data/portfolio/work.php')['case_study_base'];
/* Shared (16 Dec 2026): another page can set $hn_work before including, to
   change the heading and button; the projects stay the homepage's unless
   'items' is given. Unset: the homepage's, exactly as before.
     $hn_work = ['eyebrow' => '…', 'title' => '…', 'accent' => '…' (orange),
                 'title_end' => '…' (after the orange part), 'more' => '…',
                 'items' => [ …as $hn['work'] ] (optional),
                 'mist' => true (optional: the design's soft grey band, for a
                 page where it would otherwise sit between two white bands)]; */
$hnW = ($hn_work ?? []) + [
    'eyebrow'   => 'Our portfolio',
    'title'     => 'Explore Our',
    'accent'    => 'Recent',
    'title_end' => 'Projects',
    'more'      => 'See More Projects',
    'items'     => $hn['work'] ?? [],
];
?>
<?php /* <section class="hn-work" id="work" aria-labelledby="hn-work-title"> */ ?>
<section class="hn-work<?= !empty($hnW['mist']) ? ' hn-work--mist' : '' ?>" id="work" aria-labelledby="hn-work-title">
    <!-- wider than .hn-shell on purpose: the design gives the projects up to 1280px -->
    <div class="hn-work-wrap">
        <div class="hn-work-head">
            <?php /* <span class="hn-work-eyebrow">Our portfolio</span> */ ?>
            <span class="hn-work-eyebrow"><?= $e($hnW['eyebrow']) ?></span>
            <!-- <h2 id="hn-work-title">Explore our <span>recent</span> projects</h2> -->
            <?php /* <h2 id="hn-work-title">Explore Our <span>Recent</span> Projects</h2> */ ?>
            <h2 id="hn-work-title"><?= $e($hnW['title']) ?> <span><?= $e($hnW['accent']) ?></span><?= $hnW['title_end'] !== '' ? ' ' . $e($hnW['title_end']) : '' ?></h2>
        </div>
        <div class="hn-work-grid" aria-label="Selected projects">
            <?php /* foreach ($hn['work'] as $hnProject): */ ?>
            <?php foreach ($hnW['items'] as $hnProject):
                /* $hnHref = !empty($hnProject['case_study'])
                    ? page_url($hnCaseBase . '/' . $hnProject['case_study'])
                    : page_url('portfolio'); */
                /* for now every card opens the current portfolio, like the
                   header and footer: the case studies only exist under the
                   new portfolio (/portfolio-new/<slug>/). Restore the lines
                   above when the new portfolio goes live. */
                $hnHref = page_url('portfolio'); ?>
            <article class="hn-work-item">
                <div class="hn-work-visual">
                    <?php /* <img src="<?= $e(img_src($hnProject['image'])) ?>" alt="<?= $e($hnProject['alt']) ?>"
                        width="1774" height="887" loading="lazy" decoding="async" /> */ ?>
                    <?php
                    // Speed: phones get a 900px copy (name-900.webp, ~30 KB instead of ~90 KB)
                    // when one exists; bigger screens keep the full picture
                    $hnWorkSmall = preg_replace('/\.webp$/', '-900.webp', $hnProject['image']);
                    $hnWorkHasSmall = is_file(dirname(__DIR__, 3) . '/assets/images/' . $hnWorkSmall);
                    ?>
                    <img src="<?= $e(img_src($hnProject['image'])) ?>" alt="<?= $e($hnProject['alt']) ?>"
                        <?php if ($hnWorkHasSmall): ?>
                        srcset="<?= $e(img_src($hnWorkSmall)) ?> 900w, <?= $e(img_src($hnProject['image'])) ?> 1774w"
                        sizes="(max-width: 767.98px) 100vw, 50vw"
                        <?php endif; ?>
                        width="1774" height="887" loading="lazy" decoding="async" />
                </div>
                <div class="hn-work-caption">
                    <div>
                        <h3><?= $e($hnProject['title']) ?></h3>
                        <p><?= $e($hnProject['meta']) ?></p>
                        <?php if (!empty($hnProject['location'])): ?>
                        <!-- where the client is: its own line, so it doesn't read as another tag -->
                        <p class="hn-work-location">
                            <span class="visually-hidden">Location: </span><?= $e($hnProject['location']) ?>
                        </p>
                        <?php endif; ?>
                    </div>
                    <a href="<?= $e($hnHref) ?>" aria-label="View <?= $e($hnProject['title']) ?> project"><span aria-hidden="true">↗</span></a>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
        <div class="hn-work-cta">
            <!-- <a class="hn-btn hn-work-more" href="<?= $e(page_url('portfolio-new')) ?>">See More Projects</a> -->
            <!-- the current portfolio, the same page the header and footer link to;
                 switch back to 'portfolio-new' when the new portfolio goes live -->
            <?php /* <a class="hn-btn hn-work-more" href="<?= $e(page_url('portfolio')) ?>">See More Projects</a> */ ?>
            <a class="hn-btn hn-work-more" href="<?= $e(page_url('portfolio')) ?>"><?= $e($hnW['more']) ?></a>
        </div>
    </div>
</section>
<?php unset($hnCaseBase, $hnProject, $hnHref, $hnW); ?>
