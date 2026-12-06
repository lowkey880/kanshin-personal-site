<?php
declare(strict_types=1);

/** Reusable render helpers (pure functions, all output escaped). */

const PUBLIC_IMG_URL = 'assets/img/public/';

/** Kazakh-ornament divider (koshkar-muyiz inspired, original path). Draws itself on scroll. */
function ornament(): string
{
    $d = '';
    for ($i = 0; $i < 10; $i++) {
        $o = $i * 120;
        $d .= sprintf(
            'M%d,18 C%d,18 %d,4 %d,4 C%d,4 %d,20 %d,20 C%d,20 %d,11 %d,11 ',
            $o + 4, $o + 14, $o + 22, $o + 38, $o + 52, $o + 54, $o + 43, $o + 35, $o + 35, $o + 41
        );
        $d .= sprintf(
            'M%d,18 C%d,18 %d,4 %d,4 C%d,4 %d,20 %d,20 C%d,20 %d,11 %d,11 ',
            $o + 116, $o + 106, $o + 98, $o + 82, $o + 68, $o + 66, $o + 77, $o + 85, $o + 85, $o + 79
        );
        $d .= sprintf('M%d,18 L%d,13 L%d,18 L%d,23 Z ', $o + 54, $o + 60, $o + 66, $o + 60);
        if ($i < 9) {
            $d .= sprintf('M%d,18 L%d,18 ', $o + 116, $o + 124);
        }
    }
    return '<svg class="ornament" data-reveal-draw viewBox="0 0 1200 36" preserveAspectRatio="xMidYMid meet" aria-hidden="true" focusable="false"><path pathLength="1" d="' . e(trim($d)) . '"/></svg>';
}

function section_head(string $num, string $kicker): string
{
    return '<p class="label section-head" data-reveal><span class="num">' . e($num) . '</span> — <span class="kicker">' . e($kicker) . '</span></p>';
}

/** Small line icons (original, drawn for this site). */
function icon(string $name): string
{
    $paths = [
        'ml'   => '<circle cx="6" cy="6" r="2.2"/><circle cx="6" cy="18" r="2.2"/><circle cx="18" cy="12" r="2.2"/><path d="M8.2 6.6 15.8 11.4M8.2 17.4l7.6-4.8M6 8.2v7.6"/>',
        'oop'  => '<rect x="3" y="3" width="8" height="8" rx="2"/><rect x="13" y="13" width="8" height="8" rx="2"/><path d="M11 7h4a2 2 0 0 1 2 2v4M13 17H9a2 2 0 0 1-2-2v-4"/>',
        'ads'  => '<circle cx="12" cy="5" r="2.2"/><circle cx="6" cy="18" r="2.2"/><circle cx="18" cy="18" r="2.2"/><path d="M11 7 7 16M13 7l4 9"/>',
        'la'   => '<path d="M7 4H5v16h2M17 4h2v16h-2"/><path d="M9.5 9h1.5M13 9h1.5M9.5 15h1.5M13 15h1.5"/>',
        'web'  => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.8 3 2.8 15 0 18M12 3c-2.8 3-2.8 15 0 18"/>',
        'icpc' => '<path d="M8 4h8v4a4 4 0 0 1-8 0V4z"/><path d="M8 6H5a3 3 0 0 0 3 4M16 6h3a3 3 0 0 1-3 4M12 12v4M8.5 20h7M10 16h4v4h-4z"/>',
        'p-about'      => '<circle cx="12" cy="8" r="3.6"/><path d="M4.5 20.5c1.3-3.8 4.2-5.6 7.5-5.6s6.2 1.8 7.5 5.6"/>',
        'p-journey'    => '<circle cx="5.5" cy="18.5" r="2"/><circle cx="18.5" cy="5.5" r="2"/><path d="M7.5 18.5h7a3.5 3.5 0 0 0 0-7h-5a3.5 3.5 0 0 1 0-7h7"/>',
        'p-subjects'   => '<path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v15H6.5A2.5 2.5 0 0 0 4 20.5z"/><path d="M4 20.5A2.5 2.5 0 0 0 6.5 23H20v-5M8 7.5h8"/>',
        'p-interests'  => '<path d="M12 20s-7.5-4.4-7.5-10A4.3 4.3 0 0 1 12 7.4 4.3 4.3 0 0 1 19.5 10c0 5.6-7.5 10-7.5 10z"/>',
        'p-projects'   => '<path d="M8.5 7 3.5 12l5 5M15.5 7l5 5-5 5M13.5 4.5l-3 15"/>',
        'p-activities' => '<path d="M8 4h8v4a4 4 0 0 1-8 0V4z"/><path d="M8 6H5a3 3 0 0 0 3 4M16 6h3a3 3 0 0 1-3 4M12 12v4M8.5 20h7M10 16h4v4h-4z"/>',
        'p-plans'      => '<circle cx="12" cy="12" r="9"/><path d="m15.5 8.5-2 5-5 2 2-5z"/>',
        'p-contact'    => '<rect x="3" y="5" width="18" height="14" rx="2.5"/><path d="m4 7 8 6 8-6"/>',
        'telegram'     => '<path d="M21 4 3 11.2l6 2.1L18 7l-6.8 7.6.3 5.4 3-3.7 4 3z"/>',
        'pin'  => '<path d="M12 21s-6.5-5.6-6.5-11a6.5 6.5 0 0 1 13 0c0 5.4-6.5 11-6.5 11z"/><circle cx="12" cy="10" r="2.3"/>',
    ];
    return '<svg viewBox="0 0 24 24" aria-hidden="true">' . ($paths[$name] ?? $paths['web']) . '</svg>';
}

/** Lock icon; the shackle is a separate path so CSS can animate it open. */
function lock_icon(): string
{
    return '<svg viewBox="0 0 32 32" aria-hidden="true"><rect x="7" y="14" width="18" height="14" rx="3.5"/><path class="shackle" d="M11 14V10a5 5 0 0 1 10 0v4"/><path d="M16 20v3"/></svg>';
}

/** GitHub mark (simplified, filled). */
function github_icon(): string
{
    return '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a10 10 0 0 0-3.2 19.5c.5.1.7-.2.7-.5v-1.8c-2.8.6-3.4-1.2-3.4-1.2-.5-1.2-1.1-1.5-1.1-1.5-.9-.6.1-.6.1-.6 1 .1 1.5 1 1.5 1 .9 1.5 2.4 1.1 2.9.8.1-.7.4-1.1.6-1.3-2.2-.3-4.6-1.1-4.6-5 0-1.1.4-2 1-2.7-.1-.3-.4-1.3.1-2.7 0 0 .8-.3 2.8 1a9.6 9.6 0 0 1 5 0c1.9-1.3 2.8-1 2.8-1 .5 1.4.2 2.4.1 2.7.6.7 1 1.6 1 2.7 0 3.9-2.3 4.7-4.6 5 .4.3.7.9.7 1.9V21c0 .3.2.6.7.5A10 10 0 0 0 12 2z"/></svg>';
}

/** Neutral grey placeholder with the right aspect ratio (no layout shift). */
function photo_placeholder(int $w, int $h, string $label = ''): string
{
    $label = $label !== '' ? $label : t('ui.photo_soon');
    return '<div class="photo-placeholder" style="aspect-ratio:' . $w . ' / ' . $h . '" role="img" aria-label="' . e($label) . '">' . e($label) . '</div>';
}

/**
 * <picture> for a PUBLIC photo from the manifest (WebP + JPG, srcset). Falls back to a
 * placeholder if the photo or its files are missing. $eager = hero image only.
 */
function picture(string $id, string $sizes, bool $eager = false): string
{
    $p = photo($id);
    if (!$p || ($p['visibility'] ?? '') !== 'public' || empty($p['widths'])) {
        return photo_placeholder((int) ($p['width'] ?? 3), (int) ($p['height'] ?? 4));
    }
    $file = $p['file'];
    $ws = $p['widths'];
    $webp = $jpg = [];
    foreach ($ws as $w) {
        $webp[] = PUBLIC_IMG_URL . "{$file}-{$w}.webp {$w}w";
        $jpg[]  = PUBLIC_IMG_URL . "{$file}-{$w}.jpg {$w}w";
    }
    $maxW = max($ws);
    $ratio = $p['height'] / $p['width'];
    $h = (int) round($maxW * $ratio);
    $attrs = $eager ? 'fetchpriority="high"' : 'loading="lazy" decoding="async"';
    return '<picture><source type="image/webp" srcset="' . e(implode(', ', $webp)) . '" sizes="' . e($sizes) . '">'
        . '<img src="' . e(PUBLIC_IMG_URL . "{$file}-{$maxW}.jpg") . '" srcset="' . e(implode(', ', $jpg)) . '" sizes="' . e($sizes)
        . '" width="' . $maxW . '" height="' . $h . '" alt="' . e(L($p['alt'])) . '" ' . $attrs . '></picture>';
}

/** Skills radar as inline SVG. Items with TODO values are skipped. */
function radar_chart(array $items): string
{
    $items = array_values(array_filter($items, fn($i) => is_int($i['value'] ?? null)));
    $n = count($items);
    if ($n < 3) {
        return '';
    }
    $cx = 190; $cy = 170; $R = 120;
    $pt = function (int $i, float $r) use ($n, $cx, $cy): array {
        $a = -M_PI / 2 + 2 * M_PI * $i / $n;
        return [$cx + $r * cos($a), $cy + $r * sin($a)];
    };
    $svg = '<svg viewBox="0 0 380 350" role="img" aria-labelledby="radar-t radar-d"><title id="radar-t">' . e(t('interests.skills_title')) . '</title>'
        . '<desc id="radar-d">' . e(t('ui.self_assessment')) . '</desc>';
    for ($lvl = 1; $lvl <= 5; $lvl++) {
        $pts = [];
        for ($i = 0; $i < $n; $i++) {
            [$x, $y] = $pt($i, $R * $lvl / 5);
            $pts[] = round($x, 1) . ',' . round($y, 1);
        }
        $svg .= '<polygon class="grid-line" points="' . implode(' ', $pts) . '"/>';
    }
    $poly = [];
    for ($i = 0; $i < $n; $i++) {
        [$x, $y] = $pt($i, $R);
        $svg .= '<line class="grid-line" x1="' . $cx . '" y1="' . $cy . '" x2="' . round($x, 1) . '" y2="' . round($y, 1) . '"/>';
        [$vx, $vy] = $pt($i, $R * $items[$i]['value'] / 5);
        $poly[] = round($vx, 1) . ',' . round($vy, 1);
        [$lx, $ly] = $pt($i, $R + 22);
        $anchor = $lx < $cx - 8 ? 'end' : ($lx > $cx + 8 ? 'start' : 'middle');
        $svg .= '<text class="lbl" x="' . round($lx, 1) . '" y="' . round($ly + 4, 1) . '" text-anchor="' . $anchor . '">' . e(L($items[$i]['label'])) . '</text>';
    }
    $svg .= '<polygon class="area radar-poly" points="' . implode(' ', $poly) . '"/>';
    foreach ($poly as $p) {
        [$x, $y] = explode(',', $p);
        $svg .= '<circle class="dot" cx="' . $x . '" cy="' . $y . '" r="3.5"/>';
    }
    return $svg . '</svg>';
}

/** Donut chart (SVG circles with dasharray) + legend. */
function donut_chart(array $items): string
{
    $sum = array_sum(array_map(fn($i) => (float) $i['value'], $items));
    if ($sum <= 0) {
        return '';
    }
    $colors = ['var(--c1)', 'var(--c2)', 'var(--c3)', 'var(--c4)'];
    $r = 70; $c = 2 * M_PI * $r; $off = 0.0;
    $svg = '<svg viewBox="0 0 200 200" role="img" aria-labelledby="donut-t"><title id="donut-t">' . e(t('interests.week_title')) . '</title><g transform="rotate(-90 100 100)">';
    $legend = '<ul class="legend">';
    foreach ($items as $k => $it) {
        $len = $c * $it['value'] / $sum;
        $col = $colors[$k % count($colors)];
        $svg .= '<circle class="donut-seg" cx="100" cy="100" r="' . $r . '" stroke="' . $col . '" stroke-dasharray="' . round($len, 2) . ' ' . round($c - $len, 2) . '" stroke-dashoffset="' . round(-$off, 2) . '"/>';
        $off += $len;
        $legend .= '<li><i style="background:' . $col . '"></i>' . e(L($it['label'])) . ' — ' . (int) $it['value'] . '%</li>';
    }
    return $svg . '</g></svg>' . $legend . '</ul>';
}

/** Horizontal bars for 1–5 self-assessed values (accessible alternative to the radar). */
function skill_bars(array $items): string
{
    $out = '<div class="bars">';
    foreach (array_values($items) as $i => $it) {
        if (!is_int($it['value'] ?? null)) {
            continue;
        }
        $out .= '<div class="bar" style="--i:' . $i . '"><span>' . e(L($it['label'])) . '</span><span class="track"><span class="fill" style="--v:' . $it['value'] . '"></span></span></div>';
    }
    return $out . '</div>';
}

/** Data table fallback for charts (screen readers, no-JS). */
function data_table(array $items, string $valueSuffix = ''): string
{
    $rows = '';
    foreach ($items as $it) {
        if (!isset($it['value']) || !is_numeric($it['value'])) {
            continue;
        }
        $rows .= '<tr><td>' . e(L($it['label'])) . '</td><td>' . e((string) $it['value'] . $valueSuffix) . '</td></tr>';
    }
    return '<details class="chart-data"><summary>' . e(t('ui.chart_table')) . '</summary><table class="data-table"><thead><tr><th>' . e(t('ui.value')) . '</th><th>#</th></tr></thead><tbody>' . $rows . '</tbody></table></details>';
}

/** Mountain silhouette illustration (decorative; labelled schematic). */
function peak_illustration(): string
{
    return '<svg viewBox="0 0 480 220" role="img" aria-labelledby="peak-t peak-d"><title id="peak-t">' . e(t('interests.peak_title')) . ' — 3680 m</title><desc id="peak-d">' . e(t('interests.peak_desc')) . '</desc>'
        . '<path class="grid-line" d="M0 200 H480"/>'
        . '<path class="area" d="M0 200 L60 150 L110 165 L190 80 L240 40 L290 85 L340 70 L400 130 L440 120 L480 160 L480 200 Z"/>'
        . '<path class="line area-line" pathLength="1" d="M0 200 L60 150 L110 165 L190 80 L240 40 L290 85 L340 70 L400 130 L440 120 L480 160"/>'
        . '<circle class="dot" cx="240" cy="40" r="5"/>'
        . '<text x="252" y="34">3680 m</text></svg>';
}

/** Obfuscated email: the address never appears in the HTML source (reversed, built by JS). */
function email_markup(): string
{
    $rev = strrev('arseniykanshin@gmail.com');
    return '<span class="addr" data-email-rev="' . e($rev) . '"><noscript>' . e(t('ui.email_noscript')) . '</noscript></span>';
}
