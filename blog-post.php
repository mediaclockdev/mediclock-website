<?php
/* ============================================================
   * Blog post — one article
   Reached as /blog/<slug>/ (.htaccess on Apache, router.php locally),
   which lands here with ?slug=<slug>. An unknown slug returns 404 and
   shows the "article not found" panel below.
   ============================================================ */
$posts   = require __DIR__ . '/data/blog/posts.php';
$reqSlug = (string) ($_GET['slug'] ?? '');
$post    = null;
$postIx  = null;
foreach ($posts as $i => $p) {
    if ($p['slug'] === $reqSlug) {
        $post   = $p;
        $postIx = $i;
        break;
    }
}
$bodyFile = $post ? __DIR__ . '/data/blog/body/' . $post['slug'] . '.php' : '';
$body     = ($bodyFile && is_file($bodyFile)) ? require $bodyFile : [];
require_once __DIR__ . '/includes/img.php';

if (!$post) {
    http_response_code(404);
    $page_title       = 'Article not found – Media Clock';
    $page_description = '';
} else {
    $page_title       = !empty($post['meta_title']) ? $post['meta_title'] : ($post['title'] . ' – Media Clock');
    $page_description = !empty($post['meta_desc']) ? $post['meta_desc'] : $post['excerpt'];
    $page_keywords    = !empty($post['keywords']) ? $post['keywords'] : '';
    $siteOrigin       = 'https://mediaclock.com.au';
    $page_canonical   = $siteOrigin . (function_exists('page_url') ? page_url('blog/' . $post['slug']) : ('/blog/' . $post['slug'] . '/'));
    $page_og_type     = 'article';
    $page_og_title    = $page_title;
    $page_og_desc     = $page_description;
    $page_og_image    = !empty($post['img']) ? ($siteOrigin . (function_exists('img_src') ? img_src($post['img']) : ('/assets/images/' . $post['img']))) : '';
}
$page_css = ['service', 'blog'];
$page_js  = 'blog';
include 'includes/layout/header.php';

if ($post): ?>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BlogPosting",
  "headline": <?= json_encode(!empty($post['meta_title']) ? $post['meta_title'] : $post['title']) ?>,
  "description": <?= json_encode(!empty($post['meta_desc']) ? $post['meta_desc'] : $post['excerpt']) ?>,
  "keywords": <?= json_encode(!empty($post['keywords']) ? $post['keywords'] : '') ?>,
  "datePublished": <?= json_encode($post['date']) ?>,
  "image": <?= json_encode(!empty($page_og_image) ? $page_og_image : '') ?>,
  "author": {
    "@type": "Organization",
    "name": "Media Clock",
    "url": "https://mediaclock.com.au"
  },
  "publisher": {
    "@type": "Organization",
    "name": "Media Clock",
    "url": "https://mediaclock.com.au"
  },
  "mainEntityOfPage": {
    "@type": "WebPage",
    "@id": <?= json_encode($page_canonical) ?>
  }
}
</script>
<?php endif;

$blogDate = fn(string $d): string => date('j M Y', strtotime($d));

// * On this page — the article's h2s, listed when there are enough to be useful
$toc = [];
foreach ($body as $bIx => $blk) {
    if ($blk[0] === 'h2') {
        $toc[] = ['id' => 'section-' . (count($toc) + 1), 'text' => $blk[1], 'at' => $bIx];
    }
}
$tocIds = [];
foreach ($toc as $t) {
    $tocIds[$t['at']] = $t['id'];
}
$showToc = count($toc) >= 3;

// * Related — same category first, newest first, up to three
$related = [];
if ($post) {
    foreach ($posts as $i => $p) {
        if ($i !== $postIx && $p['cat'] === $post['cat']) {
            $related[] = $p;
        }
    }
    foreach ($posts as $i => $p) {
        if ($i !== $postIx && $p['cat'] !== $post['cat'] && count($related) < 3) {
            $related[] = $p;
        }
    }
    $related = array_slice($related, 0, 3);
}
?>
<?php if (!$post): ?>
<!-- * Article not found -->
<section class="section blog-missing band-dark" aria-labelledby="missing-title">
    <div class="container">
        <h1 id="missing-title">We can’t find that article</h1>
        <p>The link may be out of date, or the article may have been renamed.</p>
        <a class="projects-cta-btn" href="<?= $e(page_url('blog')) ?>">Back to all articles <span aria-hidden="true">&rarr;</span></a>
    </div>
</section>
<?php else: ?>
<!-- * Article header — breadcrumb, category, title, meta -->
<section class="post-header band-dark" aria-labelledby="post-title">
    <div class="container">
        <nav class="post-crumbs" aria-label="Breadcrumb">
            <ol class="list-unstyled">
                <li><a href="<?= $e(page_url('')) ?>">Home</a></li>
                <li><a href="<?= $e(page_url('blog')) ?>">Blogs</a></li>
                <li aria-current="page"><?= $e($post['title']) ?></li>
            </ol>
        </nav>
        <span class="blog-chip"><?= $e($post['cat']) ?></span>
        <h1 id="post-title"><?= $e($post['title']) ?></h1>
        <p class="blog-meta">
            <time datetime="<?= $e($post['date']) ?>"><?= $e($blogDate($post['date'])) ?></time>
            <span aria-hidden="true">•</span>
            <span><?= (int) $post['minutes'] ?> min read</span>
        </p>
    </div>
</section>

<!-- * Article body — optional contents rail beside the copy -->
<section class="post-body band-light">
    <div class="container">
        <?php if ($post['img']):
            /* the file's real size, so the browser reserves the right shape
               before it loads (the cover is no longer forced to 16:9 / 3:2) */
            $coverSize = @getimagesize(__DIR__ . '/assets/images/' . $post['img']);
            $coverW    = $coverSize ? $coverSize[0] : 1200;
            $coverH    = $coverSize ? $coverSize[1] : 800; ?>
        <!-- <img class="post-cover" src="<?= $e(img_src($post['img'])) ?>" alt="" width="1200" height="800" decoding="async" /> -->
        <img class="post-cover" src="<?= $e(img_src($post['img'])) ?>" alt="" width="<?= (int) $coverW ?>" height="<?= (int) $coverH ?>" decoding="async" />
        <?php unset($coverSize, $coverW, $coverH); endif; ?>

        <div class="post-layout<?= $showToc ? '' : ' post-layout--wide' ?>">
            <?php if ($showToc): ?>
            <!-- * Article : on this page (blog.js folds it shut on phones) -->
            <details class="post-toc" open>
                <summary>On this page</summary>
                <ol class="list-unstyled">
                    <?php foreach ($toc as $t): ?>
                    <li><a href="#<?= $e($t['id']) ?>"><?= $e($t['text']) ?></a></li>
                    <?php endforeach; ?>
                </ol>
            </details>
            <?php endif; ?>

            <article class="post-article">
                <?php
                $openList = false;
                $renderInline = function(string $s) use ($e): string {
                    return preg_replace_callback('/\[([^\]]+)\]\(([^)]+)\)/', function ($m) {
                        $isExt = preg_match('~^https?://(?!mediaclock\.com\.au)~i', $m[2]);
                        $attrs = $isExt ? ' target="_blank" rel="noopener noreferrer"' : '';
                        return '<a href="' . $m[2] . '"' . $attrs . '>' . $m[1] . '</a>';
                    }, $e($s));
                };
                foreach ($body as $bIx => $blk):
                    [$tag, $text] = [$blk[0], $blk[1]];
                    $lead = $blk[2] ?? '';
                    // lists are stored as single items; group the runs back together
                    if ($tag === 'li' && !$openList) {
                        echo "<ul class=\"post-list\">\n";
                        $openList = true;
                    } elseif ($tag !== 'li' && $openList) {
                        echo "</ul>\n";
                        $openList = false;
                    }
                    if ($tag === 'li') {
                        if ($lead && str_starts_with($text, $lead)) {
                            $restText = ltrim(substr($text, strlen($lead)), " –—-:");
                            $separator = ($restText && preg_match('/^[.,;!?]/', $restText)) ? '' : ' — ';
                            echo '<li><strong>' . $e($lead) . '</strong>' . ($restText ? $separator . $renderInline($restText) : '') . "</li>\n";
                        } else {
                            echo '<li>' . $renderInline($text) . "</li>\n";
                        }
                        continue;
                    }
                    /* * ['figure', src, alt, caption?]
                       An in-article image. The src is relative to
                       assets/images/, the same as a post's cover. The caption
                       is optional; alt is always written out, because these
                       are explanatory graphics rather than decoration, and a
                       reader who cannot see the diagram still needs what it
                       says. */
                    if ($tag === 'figure') {
                        $figAlt = $blk[2] ?? '';
                        $figCap = $blk[3] ?? '';
                        echo '<figure class="post-figure">'
                            . '<img src="' . $e(img_src($text)) . '" alt="' . $e($figAlt) . '"'
                            . ' width="1200" height="629" loading="lazy" decoding="async" />'
                            . ($figCap ? '<figcaption>' . $e($figCap) . '</figcaption>' : '')
                            . "</figure>\n";
                        continue;
                    }
                    if ($tag === 'table') {
                        $headers = $blk[1] ?? [];
                        $rows    = $blk[2] ?? [];
                        echo '<div class="post-table-wrap table-responsive my-4">' . "\n";
                        echo '<table class="table post-table">' . "\n";
                        if (!empty($headers)) {
                            echo "<thead>\n<tr>\n";
                            foreach ($headers as $th) {
                                echo '<th scope="col">' . $renderInline($th) . "</th>\n";
                            }
                            echo "</tr>\n</thead>\n";
                        }
                        if (!empty($rows)) {
                            echo "<tbody>\n";
                            foreach ($rows as $row) {
                                echo "<tr>\n";
                                foreach ($row as $rIx => $cell) {
                                    if ($rIx === 0) {
                                        echo '<th scope="row" class="fw-semibold">' . $renderInline($cell) . "</th>\n";
                                    } else {
                                        echo '<td>' . $renderInline($cell) . "</td>\n";
                                    }
                                }
                                echo "</tr>\n";
                            }
                            echo "</tbody>\n";
                        }
                        echo "</table>\n";
                        echo "</div>\n";
                        continue;
                    }
                    if ($tag === 'h2' || $tag === 'h3') {
                        $id = $tocIds[$bIx] ?? '';
                        echo '<' . $tag . ($id ? ' id="' . $e($id) . '"' : '') . '>' . $e($text) . '</' . $tag . ">\n";
                        continue;
                    }
                    echo '<p>' . $renderInline($text) . "</p>\n";
                endforeach;
                if ($openList) {
                    echo "</ul>\n";
                }
                ?>

                <!-- * Article : in-line call to action -->
                <div class="post-inline-cta">
                    <p>Planning something like this? We scope, design and build it with you.</p>
                    <a class="projects-cta-btn" href="<?= $e(page_url('contact-us')) ?>">Talk to us <span aria-hidden="true">&rarr;</span></a>
                </div>
            </article>
        </div>
    </div>
</section>

<?php if ($related): ?>
<!-- * Keep reading -->
<section class="section post-related band-dark" aria-labelledby="related-title">
    <div class="container">
        <div class="head">
            <h2 id="related-title">Keep reading</h2>
        </div>
        <ul class="blog-grid list-unstyled">
            <?php foreach ($related as $rp): ?>
            <li class="blog-grid-item">
                <article class="blog-card h-100">
                    <a class="blog-card-media" href="<?= $e(page_url('blog/' . $rp['slug'])) ?>" tabindex="-1" aria-hidden="true"<?php if ($rp['img']): /* blurred copy behind the whole picture (blog.css) */ ?> style="--media-bg:url('<?= $e(img_src($rp['img'])) ?>')"<?php endif; ?>>
                        <?php if ($rp['img']): ?>
                        <img src="<?= $e(img_src($rp['img'])) ?>" alt="" width="1200" height="800" loading="lazy" decoding="async" />
                        <?php else: ?>
                        <span class="post-media-fallback"><?= $e($rp['cat']) ?></span>
                        <?php endif; ?>
                    </a>
                    <div class="blog-card-body">
                        <span class="blog-chip"><?= $e($rp['cat']) ?></span>
                        <h3 class="blog-card-title"><a href="<?= $e(page_url('blog/' . $rp['slug'])) ?>"><?= $e($rp['title']) ?></a></h3>
                        <div class="blog-card-foot">
                            <p class="blog-meta">
                                <time datetime="<?= $e($rp['date']) ?>"><?= $e($blogDate($rp['date'])) ?></time>
                                <span aria-hidden="true">•</span>
                                <span><?= (int) $rp['minutes'] ?> min read</span>
                            </p>
                            <a class="blog-read-more" href="<?= $e(page_url('blog/' . $rp['slug'])) ?>">Read more<span class="visually-hidden">: <?= $e($rp['title']) ?></span> <span aria-hidden="true">&rarr;</span></a>
                        </div>
                    </div>
                </article>
            </li>
            <?php endforeach; ?>
        </ul>
        <a class="post-back" href="<?= $e(page_url('blog')) ?>">All articles <span aria-hidden="true">&rarr;</span></a>
    </div>
</section>
<?php endif; ?>
<?php endif; ?>
<?php
unset($posts, $post, $postIx, $body, $bodyFile, $reqSlug, $toc, $tocIds, $showToc, $related, $rp, $t, $blk, $bIx, $blogDate, $openList);

// * Contact panel (hidden until a .contactBtn opens it; the header buttons need it)
include 'includes/components/contact.php';

include 'includes/layout/footer.php';
