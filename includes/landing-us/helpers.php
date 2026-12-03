<?php
/* ============================================================
   * US ad page — small markup helpers
   Pieces that repeat across the sections (icons, the section intro, the
   arrow buttons, the accordions), so each section file stays short.
   Every helper escapes the text it is given; pass plain text, not HTML,
   except where a parameter says "html".
   ============================================================ */
if (!function_exists('us_e')) {
    function us_e($s): string
    {
        return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
    }
}

/* * line icons: arrow, left, check, plus */
if (!function_exists('us_icon')) {
    function us_icon(string $name): string
    {
        $paths = [
            'arrow' => 'M5 12h14M13 6l6 6-6 6',
            'left'  => 'M19 12H5M11 6l-6 6 6 6',
            'check' => 'M20 6 9 17l-5-5',
            'plus'  => 'M12 5v14M5 12h14',
            /* problem cards */
            'leave' => 'M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9',
            'list'  => 'M9 6h12M9 12h12M9 18h12M4 6h.01M4 12h.01M4 18h.01',
            'clock' => 'M12 7v5l3 2M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z',
            /* problem fixes (with target, from the stages) */
            'route' => 'M9 19a3 3 0 1 1-6 0 3 3 0 0 1 6 0zM9 19h8.5a3.5 3.5 0 0 0 0-7h-11a3.5 3.5 0 0 1 0-7H15M21 5a3 3 0 1 1-6 0 3 3 0 0 1 6 0z',
            'scan'  => 'M3 7V5a2 2 0 0 1 2-2h2M17 3h2a2 2 0 0 1 2 2v2M21 17v2a2 2 0 0 1-2 2h-2M7 21H5a2 2 0 0 1-2-2v-2M7 12h10',
            /* process */
            'file'  => 'M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7zM14 2v4a2 2 0 0 0 2 2h4M16 13H8M16 17H8M10 9H8',
            'chat'  => 'M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2zM8 9h8M8 13h5',
            /* stages */
            'target' => 'M12 22a10 10 0 1 0 0-20 10 10 0 0 0 0 20zM12 18a6 6 0 1 0 0-12 6 6 0 0 0 0 12zM12 14a2 2 0 1 0 0-4 2 2 0 0 0 0 4z',
            'layout' => 'M5 3h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2zM3 9h18M9 21V9',
            'code'   => 'M16 18l6-6-6-6M8 6l-6 6 6 6',
            'rocket' => 'M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09zM12 15l-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-6 11a22.35 22.35 0 0 1-4 2zM9 12H4s.55-3.03 2-4c1.62-1.08 5 0 5 0M12 15v5s3.03-.55 4-2c1.08-1.62 0-5 0-5',
            /* services */
            'brush'    => 'M12 19l7-7 3 3-7 7-3-3zM18 13l-1.5-7.5L2 2l3.5 14.5L13 18l5-5zM2 2l7.6 7.6M13 11a2 2 0 1 1-4 0 2 2 0 0 1 4 0z',
            'wrench'   => 'M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.8-3.8a6 6 0 0 1-7.9 7.9l-6.9 6.9a2.1 2.1 0 0 1-3-3l6.9-6.9a6 6 0 0 1 7.9-7.9z',
            'database' => 'M21 5c0 1.66-4.03 3-9 3S3 6.66 3 5s4.03-3 9-3 9 1.34 9 3zM3 5v14c0 1.7 4 3 9 3s9-1.3 9-3V5M3 12c0 1.7 4 3 9 3s9-1.3 9-3',
            'zap'      => 'M13 2 3 14h9l-1 8 10-12h-9z',
            'store'    => 'M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4zM3 6h18M16 10a4 4 0 0 1-8 0',
            /* what happens if */
            'edit'   => 'M12 20h9M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4z',
            'refresh' => 'M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8M21 3v5h-5M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16M8 16H3v5',
            'call' => 'M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z',
            'eye'    => 'M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12zM12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6z',
            'key'    => 'M15.5 7.5l3 3L22 7l-3-3M21 2l-9.6 9.6M7.5 21a5.5 5.5 0 1 0 0-11 5.5 5.5 0 0 0 0 11z',
        ];
        return '<svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="' . $paths[$name] . '"/></svg>';
    }
}

/* * the Google "G", beside the reviews */
if (!function_exists('us_google')) {
    function us_google(): string
    {
        return '<svg class="google" viewBox="0 0 24 24" aria-hidden="true">'
            . '<path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>'
            . '<path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>'
            . '<path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l3.66-2.84z"/>'
            . '<path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>'
            . '</svg>';
    }
}

/* * small US flag (was in the hero eyebrow, which is now removed; kept for reuse) */
if (!function_exists('us_flag')) {
    function us_flag(): string
    {
        return '<svg viewBox="0 0 26 18" aria-hidden="true"><path fill="#fff" d="M0 0h26v18H0z"/>'
            . '<path stroke="#b22234" stroke-width="2" d="M0 1h26M0 5h26M0 9h26M0 13h26M0 17h26"/>'
            . '<path fill="#3c3b6e" d="M0 0h12v10H0z"/>'
            . '<path stroke="#fff" stroke-width="1.5" stroke-linecap="round" stroke-dasharray="0 3.5" d="M2.5 2.5h8M2.5 5h8M2.5 7.5h8"/></svg>';
    }
}

/* * a list with orange ticks */
if (!function_exists('us_checks')) {
    function us_checks(array $items): string
    {
        $out = '<ul class="checks">';
        foreach ($items as $item) {
            $out .= '<li>' . us_icon('check') . '<span>' . us_e($item) . '</span></li>';
        }
        return $out . '</ul>';
    }
}

/* * each section's centred heading, with an optional line of text under it.
   (Was a small grey label on the left plus a rule above the heading.) */
if (!function_exists('us_intro')) {
    function us_intro(string $id, string $title, string $lead = ''): string
    {
        return '<div class="intro">'
            . '<h2 id="' . us_e($id) . '">' . us_e($title) . '</h2>'
            . ($lead !== '' ? '<p class="lead">' . us_e($lead) . '</p>' : '')
            . '</div>';
    }
}

/* * previous / next buttons for a sliding row ($what: "project", "review").
   $class adds a modifier, e.g. 'rail-nav--over' to sit them on the slider. */
if (!function_exists('us_rail_nav')) {
    function us_rail_nav(string $what, string $controls, string $class = ''): string
    {
        $c = us_e($controls);
        return '<div class="rail-nav' . ($class !== '' ? ' ' . us_e($class) : '') . '">'
            . '<button class="round" type="button" data-prev aria-label="Previous ' . us_e($what) . '" aria-controls="' . $c . '">' . us_icon('left') . '</button>'
            . '<button class="round" type="button" data-next aria-label="Next ' . us_e($what) . '" aria-controls="' . $c . '">' . us_icon('arrow') . '</button>'
            . '</div>';
    }
}

/* * an accordion item. $bodyHtml is already-escaped HTML.
   $name groups items so only one opens at a time; '' lets several open. */
if (!function_exists('us_fold')) {
    function us_fold(string $summary, string $bodyHtml, bool $open = false, string $name = ''): string
    {
        return '<details class="fold"' . ($name !== '' ? ' name="' . us_e($name) . '"' : '') . ($open ? ' open' : '') . '>'
            . '<summary>' . us_e($summary) . us_icon('plus') . '</summary>'
            . '<div class="fold-body">' . $bodyHtml . '</div>'
            . '</details>';
    }
}
