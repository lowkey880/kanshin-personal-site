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
        'p-mountain'   => '<path d="M2.5 20 9 8l4 6.5 2.5-3.5L21.5 20z"/><path d="m7.3 11 1.7 1.5 1.6-1.4"/>',
        'p-run'        => '<circle cx="14" cy="4.5" r="2"/><path d="M13 8 9.5 13l4 2.5-1.5 6M9.5 13l-3 1M13 8l4 3.5 3-1M11.5 15.5 7 19"/>',
        'telegram'     => '<path d="M21 4 3 11.2l6 2.1L18 7l-6.8 7.6.3 5.4 3-3.7 4 3z"/>',
        'film'         => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M7 5v14M17 5v14M3 9.5h4M3 14.5h4M17 9.5h4M17 14.5h4"/>',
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

/** Peaks with a real numeric height (TODO_VERIFY heights are never drawn). */
function peaks_with_height(array $peaks): array
{
    return array_values(array_filter($peaks, fn($p) => is_int($p['height'] ?? null)));
}

/** "3680 m" / "≈ 3200 m" in the current language. */
function peak_height(array $p): string
{
    return (!empty($p['approx']) ? '≈ ' : '') . $p['height'] . ' ' . t('ui.unit_m');
}

/** Visually hidden data table shared by the mountain charts (accessible alternative). */
function peaks_table(array $peaks, string $caption): string
{
    $out = '<table class="sr-only"><caption>' . e($caption) . '</caption><thead><tr><th scope="col">' . e(t('interests.col_peak'))
        . '</th><th scope="col">' . e(t('interests.col_height')) . '</th><th scope="col">' . e(t('interests.col_status')) . '</th></tr></thead><tbody>';
    foreach (peaks_with_height($peaks) as $p) {
        $out .= '<tr><th scope="row">' . e(L($p['name'])) . '</th><td>' . e(peak_height($p)) . '</td><td>'
            . e(t('interests.status_' . $p['status'])) . '</td></tr>';
    }
    return $out . '</tbody></table>';
}

/**
 * Skyline: one silhouette per summit, height proportional to altitude (0–5000 m → 0–220 px),
 * snow cap on top, sorted low → high, the goal drawn as a dashed outline.
 */
function skyline_chart(array $peaks): string
{
    $list = peaks_with_height($peaks);
    usort($list, fn($a, $b) => $a['height'] <=> $b['height']);
    $n = count($list);
    if ($n === 0) {
        return '';
    }
    $W = 900; $base = 262; $scale = 220 / 5000; $axis = 64;
    $slot = ($W - $axis - 16) / $n;
    $svg = '<svg viewBox="0 0 ' . $W . ' 290" role="img" aria-labelledby="sky-t sky-d"><title id="sky-t">' . e(t('interests.skyline_title'))
        . '</title><desc id="sky-d">' . e(t('interests.skyline_desc')) . '</desc>'
        . '<defs><linearGradient id="sky-g" x1="0" y1="0" x2="0" y2="1"><stop offset="0" class="sky-g1"/><stop offset="1" class="sky-g2"/></linearGradient>'
        . '<clipPath id="sky-clip"><rect x="' . $axis . '" y="0" width="' . ($W - $axis) . '" height="' . $base . '"/></clipPath></defs>';
    foreach ([1000, 2000, 3000, 4000, 5000] as $h) {
        $y = round($base - $h * $scale, 1);
        $svg .= '<path class="grid-line" d="M' . $axis . ' ' . $y . ' H' . $W . '"/><text x="' . ($axis - 8) . '" y="' . ($y + 4) . '" text-anchor="end">' . $h . '</text>';
    }
    $svg .= '<g clip-path="url(#sky-clip)">';
    foreach ($list as $i => $p) {
        $cx = round($axis + $slot * ($i + 0.5), 1);
        $top = round($base - $p['height'] * $scale, 1);
        $w = $slot * (0.5 + 0.12 * $p['height'] / 5000);   // neighbours may overlap a little, like a real ridge
        $l = round($cx - $w, 1); $r = round($cx + $w, 1);
        // gentle asymmetric silhouette with a shoulder on each side
        $sh = round($base - $p['height'] * $scale * 0.55, 1);
        $d = "M$l $base L" . round($cx - $w * 0.45, 1) . " $sh L$cx $top L" . round($cx + $w * 0.38, 1) . ' ' . round($sh + 10, 1) . " L$r $base Z";
        // Snow cap: points 35 % down each upper slope, zig-zag lower edge
        $lx1 = $cx - $w * 0.45; $ly1 = $sh; $rx1 = $cx + $w * 0.38; $ry1 = $sh + 10; $f = 0.35;
        $pl = [$cx + ($lx1 - $cx) * $f, $top + ($ly1 - $top) * $f];
        $pr = [$cx + ($rx1 - $cx) * $f, $top + ($ry1 - $top) * $f];
        $mid = $top + ($ly1 - $top) * $f * 0.7;
        $cap = 'M' . $cx . ' ' . $top . ' L' . round($pl[0], 1) . ' ' . round($pl[1], 1)
            . ' L' . round(($pl[0] + $cx) / 2, 1) . ' ' . round($mid, 1) . ' L' . round($cx + 3, 1) . ' ' . round($pl[1] - 2, 1)
            . ' L' . round(($pr[0] + $cx) / 2 + 4, 1) . ' ' . round($mid + 2, 1) . ' L' . round($pr[0], 1) . ' ' . round($pr[1], 1) . ' Z';
        $goal = $p['status'] === 'goal';
        $label = L($p['name']) . ' — ' . peak_height($p) . ($goal ? ' (' . t('interests.goal_label') . ')' : '');
        $svg .= '<g class="peak' . ($goal ? ' goal' : '') . '" tabindex="0" style="--i:' . $i . '" aria-label="' . e($label) . '">'
            . '<title>' . e($label) . '</title>'
            . '<path class="peak-shape" fill="url(#sky-g)" d="' . $d . '"/>'
            . ($goal ? '' : '<path class="peak-cap" d="' . $cap . '"/>')
            . '<g class="peak-tip"><text class="peak-name" x="' . $cx . '" y="' . round($top - 26, 1) . '" text-anchor="middle">' . e(L($p['name'])) . '</text>'
            . '<text class="peak-h" x="' . $cx . '" y="' . round($top - 10, 1) . '" text-anchor="middle">' . e(peak_height($p)) . ($goal ? ' · ' . e(t('interests.goal_label')) : '') . '</text></g>'
            . '</g>';
    }
    return $svg . '</g><path class="baseline" d="M' . $axis . ' ' . $base . ' H' . $W . '"/></svg>' . peaks_table($peaks, t('interests.skyline_title'));
}

/** Vertical 0–5000 m scale with a marker per summit; a dot climbs to the highest climbed point. */
function altitude_ladder(array $peaks): string
{
    $list = peaks_with_height($peaks);
    if (!$list) {
        return '';
    }
    $top = 20; $bot = 330; $x = 70;
    $y = fn(int $h) => round($bot - ($bot - $top) * $h / 5000, 1);
    $best = max(array_map(fn($p) => $p['status'] === 'climbed' ? $p['height'] : 0, $list));
    $svg = '<svg viewBox="0 0 340 350" role="img" aria-labelledby="lad-t lad-d"><title id="lad-t">' . e(t('interests.ladder_title'))
        . '</title><desc id="lad-d">' . e(t('interests.ladder_desc')) . ' ' . e($best . ' ' . t('ui.unit_m')) . '</desc>';
    for ($h = 0; $h <= 5000; $h += 1000) {
        $svg .= '<path class="grid-line" d="M' . ($x - 8) . ' ' . $y($h) . ' H' . ($x + 8) . '"/><text x="' . ($x - 14) . '" y="' . ($y($h) + 4) . '" text-anchor="end">' . $h . '</text>';
    }
    $svg .= '<path class="ladder-rail" d="M' . $x . ' ' . $y(0) . ' V' . $y(5000) . '"/>'
        . '<path class="line ladder-done" pathLength="1" d="M' . $x . ' ' . $y(0) . ' V' . $y($best) . '"/>';
    usort($list, fn($a, $b) => $a['height'] <=> $b['height']);
    $prevY = 9999;
    foreach ($list as $i => $p) {
        $py = $y($p['height']);
        $ty = min($py + 4, $prevY - 16);   // keep labels apart when heights are close
        $prevY = $ty;
        $goal = $p['status'] === 'goal';
        $isBest = !$goal && $p['height'] === $best;
        $svg .= '<g class="rung' . ($goal ? ' goal' : '') . '"><path d="M' . ($x + 12) . ' ' . $py . ' H' . ($x + 34) . '"/>'
            . '<text x="' . ($x + 42) . '" y="' . $ty . '"><tspan class="lbl">' . e(L($p['name'])) . '</tspan> ' . e(peak_height($p)) . '</text>'
            . ($isBest ? '<text class="climber-note" x="' . ($x + 42) . '" y="' . ($ty - 16) . '">↑ ' . e(t('interests.my_highest')) . '</text>' : '')
            . '</g>';
    }
    $svg .= '<g class="climber" style="--rise:' . round($y($best) - $y(0), 1) . 'px"><circle cx="' . $x . '" cy="' . $y(0) . '" r="7"/></g>';
    return $svg . '</svg>';
}

/** Ring: best climbed height / goal height, animated fill. */
function goal_progress(array $peaks): string
{
    $list = peaks_with_height($peaks);
    $goal = array_values(array_filter($list, fn($p) => $p['status'] === 'goal'))[0] ?? null;
    $climbed = array_filter($list, fn($p) => $p['status'] === 'climbed');
    if (!$goal || !$climbed) {
        return '';
    }
    $best = max(array_map(fn($p) => $p['height'], $climbed));
    $pct = (int) round(100 * $best / $goal['height']);
    $m = t('ui.unit_m');
    return '<div class="progress-ring" style="--pct:' . $pct . '">'
        . '<svg viewBox="0 0 120 120" role="img" aria-labelledby="pg-t"><title id="pg-t">' . e(t('interests.progress_title') . ': ' . $best . ' / ' . $goal['height'] . ' ' . $m . ' = ' . $pct . '%') . '</title>'
        . '<circle class="ring-bg" cx="60" cy="60" r="50"/><circle class="ring-fill" cx="60" cy="60" r="50" pathLength="100" transform="rotate(-90 60 60)"/></svg>'
        . '<div class="ring-text" aria-hidden="true"><strong>' . $pct . '%</strong><span>' . $best . ' / ' . $goal['height'] . ' ' . e($m) . '</span></div></div>';
}

/** Obfuscated email: the address never appears in the HTML source (reversed, built by JS). */
function email_markup(): string
{
    $rev = strrev('arseniykanshin@gmail.com');
    return '<span class="addr" data-email-rev="' . e($rev) . '"><noscript>' . e(t('ui.email_noscript')) . '</noscript></span>';
}

/** Localised date: short "2 Nov" or full "13 May 2025" (kk: "2025 ж. 13 мамыр"). */
function fmt_date(string $ymd, bool $full = false): string
{
    [$y, $m, $d] = array_map('intval', explode('-', $ymd));
    $names = explode('|', t($full ? 'ui.months_full' : 'ui.months'));
    $mon = $names[$m - 1] ?? (string) $m;
    if ($full) {
        return LANG === 'kk' ? "$y ж. $d $mon" : "$d $mon $y";
    }
    return "$d $mon";
}

/** "34.91 km" for exact weeks, "≈ 10 km" otherwise (decimal comma in kk/ru). */
function km_label(float $km, bool $exact): string
{
    $num = $exact ? number_format($km, 2, LANG === 'en' ? '.' : ',', '') : rtrim(rtrim(number_format($km, 1, LANG === 'en' ? '.' : ',', ''), '0'), '.,');
    return ($exact || $km == 0 ? '' : '≈ ') . $num . ' ' . t('ui.unit_km');
}

/** Weekly running distance: area + line that draws itself, points pop in, peak labelled. */
function running_chart(array $points): string
{
    $n = count($points);
    if ($n < 2) {
        return '';
    }
    $W = 720; $H = 280; $l = 44; $r = 16; $top = 30; $bot = 240; $max = 40;
    $x = fn(int $i) => round($l + ($W - $l - $r) * $i / ($n - 1), 1);
    $y = fn(float $v) => round($bot - ($bot - $top) * $v / $max, 1);
    $peak = 0;
    foreach ($points as $i => $p) { if ($p['km'] > $points[$peak]['km']) { $peak = $i; } }
    $svg = '<svg viewBox="0 0 ' . $W . ' ' . $H . '" role="img" aria-labelledby="run-t run-d"><title id="run-t">' . e(t('interests.run_weeks_title'))
        . '</title><desc id="run-d">' . e(t('interests.run_weeks_desc') . ' ' . t('interests.run_caption')) . '</desc>'
        . '<defs><linearGradient id="run-g" x1="0" y1="0" x2="0" y2="1"><stop offset="0" class="run-g1"/><stop offset="1" class="run-g2"/></linearGradient></defs>';
    foreach ([0, 10, 20, 30, 40] as $v) {
        $svg .= '<path class="grid-line" d="M' . $l . ' ' . $y($v) . ' H' . ($W - $r) . '"/><text x="' . ($l - 8) . '" y="' . ($y($v) + 4) . '" text-anchor="end">' . $v . '</text>';
    }
    $line = '';
    foreach ($points as $i => $p) { $line .= ($i ? ' L' : 'M') . $x($i) . ' ' . $y((float) $p['km']); }
    $svg .= '<path class="run-area" fill="url(#run-g)" d="' . $line . ' L' . $x($n - 1) . ' ' . $bot . ' L' . $x(0) . ' ' . $bot . ' Z"/>'
        . '<path class="line" pathLength="1" d="' . $line . '"/>';
    foreach ($points as $i => $p) {
        if ($i % 2 === 0 || $i === $n - 1) {
            $svg .= '<text class="x-lbl" x="' . $x($i) . '" y="' . ($bot + 20) . '" text-anchor="' . ($i === $n - 1 ? 'end' : ($i === 0 ? 'start' : 'middle')) . '">' . e(fmt_date($p['week'])) . '</text>';
        }
    }
    foreach ($points as $i => $p) {
        $tip = t('interests.run_week', ['date' => fmt_date($p['week']), 'km' => km_label((float) $p['km'], !empty($p['exact']))]);
        $px = $x($i); $py = $y((float) $p['km']);
        $tw = 12 + mb_strlen($tip) * 6.6; $tx = max($l, min($W - $r - $tw, $px - $tw / 2)); $ty = $py - 44;
        $isPeak = $i === $peak;
        $svg .= '<g class="pt' . ($isPeak ? ' peak' : '') . '" tabindex="0" style="--i:' . $i . '" aria-label="' . e($tip) . '">'
            . '<circle class="hit" cx="' . $px . '" cy="' . $py . '" r="14"/>'
            . '<circle class="dot" cx="' . $px . '" cy="' . $py . '" r="' . ($isPeak ? 6 : 4.5) . '"/>'
            . ($isPeak ? '<text class="peak-lbl" x="' . $px . '" y="' . ($py - 14) . '" text-anchor="middle">' . e(km_label((float) $p['km'], true)) . ' · ' . e(t('interests.run_peak')) . '</text>' : '')
            . '<g class="tip"><rect x="' . round($tx, 1) . '" y="' . $ty . '" width="' . round($tw, 1) . '" height="26" rx="8"/>'
            . '<text x="' . round($tx + $tw / 2, 1) . '" y="' . ($ty + 17) . '" text-anchor="middle">' . e($tip) . '</text></g></g>';
    }
    $svg .= '</svg>';
    $tbl = '<table class="sr-only"><caption>' . e(t('interests.run_weeks_title')) . '</caption><thead><tr><th scope="col">' . e(t('interests.col_week'))
        . '</th><th scope="col">' . e(t('ui.unit_km')) . '</th></tr></thead><tbody>';
    foreach ($points as $p) {
        $tbl .= '<tr><th scope="row">' . e(fmt_date($p['week'], true)) . '</th><td>' . e(km_label((float) $p['km'], !empty($p['exact']))) . '</td></tr>';
    }
    return $svg . $tbl . '</tbody></table>';
}

/** Original stick runner (head, torso, two arms, two legs as rotatable groups). */
function runner_svg(string $class = 'runner'): string
{
    return '<svg class="' . e($class) . '" viewBox="0 0 40 56" aria-hidden="true" focusable="false">'
        . '<circle class="r-head" cx="22" cy="8" r="5"/>'
        . '<path class="r-body" d="M21 14 L18 32"/>'
        . '<g class="r-arm r-arm-b"><path d="M20.5 17 L18.5 25 L19 31"/></g>'
        . '<g class="r-leg r-leg-b"><path d="M18 32 L17 42 L16.5 51"/></g>'
        . '<g class="r-leg r-leg-f"><path d="M18 32 L19.5 42 L20 51"/></g>'
        . '<g class="r-arm r-arm-f"><path d="M20.5 17 L22.5 25 L23 31"/></g>'
        . '</svg>';
}

/** Half-marathon track 0 → 21.1 km with km ticks and a finish flag; runner travels along it. */
function race_track(bool $goal = false): string
{
    $ticks = '';
    foreach ([5, 10, 15, 20] as $k) {
        $ticks .= '<span class="tick" style="--at:' . round($k / 21.1 * 100, 2) . '%"><i></i><span>' . $k . '</span></span>';
    }
    return '<div class="track' . ($goal ? ' goal' : '') . '" role="img" aria-label="' . e(t($goal ? 'interests.goal_half_track' : 'interests.half_track')) . '">'
        . '<div class="lane"></div>' . $ticks
        . '<span class="flag" aria-hidden="true"><svg viewBox="0 0 20 28"><path d="M3 27V2"/><path class="cloth" d="M3 3h14l-3 5 3 5H3z"/></svg></span>'
        . '<span class="end-lbl start">' . e(t('interests.start')) . '</span><span class="end-lbl finish">' . e(t('interests.finish')) . ' · ' . number_format(21.1, 1, LANG === 'en' ? '.' : ',', '') . '</span>'
        . '<div class="mover">' . runner_svg() . '</div></div>';
}


/* ---------- Projects & Activities: diagrams (labels from i18n/content, shapes drawn here) ---------- */

/** Small line icons for the architecture boxes and ML steps (24×24, stroke = currentColor). */
function diag_icon(string $name): string
{
    $p = [
        'browser'  => '<rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18M6.5 6.5h.01M9 6.5h.01"/>',
        'frontend' => '<path d="M8 8l-4 4 4 4M16 8l4 4-4 4M13.5 6l-3 12"/>',
        'api'      => '<rect x="4" y="4" width="16" height="6" rx="1.5"/><rect x="4" y="14" width="16" height="6" rx="1.5"/><path d="M8 7h.01M8 17h.01"/>',
        'db'       => '<ellipse cx="12" cy="6" rx="7" ry="2.6"/><path d="M5 6v12c0 1.4 3.1 2.6 7 2.6s7-1.2 7-2.6V6M5 12c0 1.4 3.1 2.6 7 2.6s7-1.2 7-2.6"/>',
        'data'     => '<rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18M3 14.5h18M9 4v16"/>',
        'features' => '<rect x="3" y="4" width="18" height="16" rx="2"/><path d="M9 4v16M15 4v16"/><rect x="9" y="4" width="6" height="16" class="fill"/>',
        'split'    => '<rect x="3" y="9" width="12" height="6" rx="1.5" class="fill"/><rect x="17" y="9" width="4" height="6" rx="1.5"/>',
        'eval'     => '<circle cx="12" cy="12" r="8"/><circle cx="12" cy="12" r="4"/><circle cx="12" cy="12" r=".8" class="fill"/>',
        'predict'  => '<path d="M3 12h11M10 8l4 4-4 4"/><rect x="16" y="8" width="5" height="8" rx="1.5" class="fill"/>',
        'clock'    => '<circle cx="12" cy="12" r="8"/><path d="M12 7v5l3 2"/>',
    ][$name] ?? '';
    return '<svg class="d-ico" viewBox="0 0 24 24" aria-hidden="true">' . $p . '</svg>';
}

/** PremiumDrive: Browser → Frontend → Backend API → Database (labels from projects.json). */
function arch_diagram(array $steps): string
{
    $ico = ['browser', 'frontend', 'api', 'db'];
    $h = '<figure class="diagram arch-fig"><ol class="arch">';
    foreach ($steps as $i => $s) {
        $h .= '<li style="--i:' . $i . '">' . diag_icon($ico[$i] ?? 'api') . '<span>' . e(L($s)) . '</span></li>';
    }
    return $h . '</ol><figcaption><strong>' . e(t('projects.arch_title')) . '.</strong> '
        . e(t('projects.arch_desc')) . '</figcaption></figure>';
}

/** One tree glyph for the Random Forest block. */
function tree_glyph(float $x, float $y, int $i): string
{
    return sprintf('<g class="tree" style="--i:%d" transform="translate(%s %s) scale(1.6)"><path d="M0 22V10M0 14l-6-6M0 12l6-6M-6 8l-3-4M-6 8l2-5M6 6l-2-4M6 6l3-3"/><circle cx="0" cy="22" r="1.6"/></g>', $i, $x, $y);
}

/** ML batch pipeline: table rows → clock (every 5 min) → Random Forest → labels fill the empty column. */
function pipeline_diagram(): string
{
    $labels = ['setosa', 'setosa', 'versicolor', 'versicolor', 'virginica'];
    $s = '<svg class="pipe" viewBox="0 0 720 230" role="img" aria-labelledby="pipe-t pipe-d">'
        . '<title id="pipe-t">' . e(t('projects.pipe_title')) . '</title><desc id="pipe-d">' . e(t('projects.pipe_desc')) . '</desc>';
    // table
    $s .= '<g class="tbl"><text class="cap" x="16" y="22">' . e(t('projects.pipe_table')) . '</text>'
        . '<rect class="frame" x="16" y="32" width="300" height="180" rx="10"/>'
        . '<text class="cap" x="214" y="56">' . e(t('projects.pipe_pred')) . '</text><path class="sep" d="M206 32v180M16 66h300"/>';
    foreach ($labels as $i => $lab) {
        $y = 78 + $i * 26;
        $s .= sprintf('<g class="row" style="--i:%d"><rect class="cell" x="28" y="%d" width="36" height="14" rx="3"/><rect class="cell" x="72" y="%d" width="36" height="14" rx="3"/><rect class="cell" x="116" y="%d" width="36" height="14" rx="3"/><rect class="cell" x="160" y="%d" width="36" height="14" rx="3"/></g>', $i, $y, $y, $y, $y);
        $s .= sprintf('<text class="pred" style="--i:%d" x="216" y="%d">%s</text>', $i, $y + 11, e($lab));
    }
    $s .= '</g>';
    // clock
    $s .= '<g class="clock" transform="translate(372 70)"><circle r="24"/><path class="tick-marks" d="M0-24v5M24 0h-5M0 24v-5M-24 0h5"/>'
        . '<path class="hand" d="M0 0V-16"/><circle r="2.4" class="pin"/></g>'
        . '<text class="cap mid" x="372" y="118">' . e(t('projects.pipe_every')) . '</text>';
    // flow arrows + packets
    $s .= '<path class="flow" d="M322 150 H 520"/><path class="flow back" d="M520 196 H 322"/>';
    for ($i = 0; $i < 3; $i++) {
        $s .= '<circle class="packet" style="--i:' . $i . '" cx="322" cy="150" r="5"/>';
    }
    // random forest
    $s .= '<g class="rf"><rect class="frame" x="528" y="104" width="176" height="108" rx="12"/>'
        . '<text class="cap mid" x="616" y="96">Random Forest</text>';
    foreach ([572, 616, 660] as $i => $x) {
        $s .= tree_glyph($x, 122, $i);
    }
    return $s . '</g></svg>';
}

/** Student project: three model icons (no metrics until the owner confirms them). */
function models_diagram(): string
{
    $m = [
        ['Linear Regression', '<path class="ax" d="M6 40h40M6 40V6"/><circle cx="12" cy="32" r="2"/><circle cx="18" cy="30" r="2"/><circle cx="24" cy="24" r="2"/><circle cx="31" cy="20" r="2"/><circle cx="38" cy="13" r="2"/><path class="draw" pathLength="1" d="M8 36L44 9"/>'],
        ['Decision Tree', '<path class="draw" pathLength="1" d="M26 8v9M26 17H13v9M26 17h13v9M13 26H7v9M13 26h6v9"/><rect x="21" y="4" width="10" height="6" rx="2"/><circle cx="7" cy="38" r="2.4"/><circle cx="19" cy="38" r="2.4"/><circle cx="39" cy="29" r="2.4"/>'],
        ['KNN', '<circle class="draw" pathLength="1" cx="26" cy="24" r="13"/><circle class="q" cx="26" cy="24" r="2.6"/><circle cx="18" cy="18" r="2"/><circle cx="32" cy="16" r="2"/><circle cx="31" cy="31" r="2"/><circle cx="8" cy="38" r="2"/><circle cx="44" cy="8" r="2"/><circle cx="44" cy="40" r="2"/>'],
    ];
    $h = '<figure class="diagram models-fig"><ul class="models">';
    foreach ($m as $i => [$name, $svg]) {
        $h .= '<li style="--i:' . $i . '"><svg viewBox="0 0 52 46" aria-hidden="true">' . $svg . '</svg><span>' . e($name) . '</span></li>';
    }
    return $h . '</ul><figcaption><strong>' . e(t('projects.models_title')) . '.</strong> ' . e(t('projects.models_desc')) . '</figcaption></figure>';
}

/** "How a model learns": six steps; the training step carries a small loss curve (shape only). */
function ml_steps(): string
{
    $ico = [1 => 'data', 2 => 'features', 3 => 'split', 5 => 'eval', 6 => 'predict'];
    $h = '<ol class="ml-steps" data-steps>';
    for ($i = 1; $i <= 6; $i++) {
        $vis = $i === 4
            ? '<svg class="loss" viewBox="0 0 120 60" role="img" aria-label="' . e(t('learn.loss_desc')) . '"><path class="ax" d="M8 4v48h108"/>'
              . '<path class="curve" pathLength="1" d="M10 8C22 30 30 38 44 42S80 48 114 49"/><text x="12" y="10">' . e(t('learn.loss')) . '</text>'
              . '<text x="114" y="59" text-anchor="end">' . e(t('learn.epochs')) . '</text></svg>'
            : diag_icon($ico[$i]);
        $h .= '<li style="--i:' . ($i - 1) . '"><span class="step-n">0' . $i . '</span>' . $vis
            . '<h3>' . e(t('learn.s' . $i)) . '</h3><p>' . e(t('learn.s' . $i . '_text')) . '</p></li>';
    }
    return $h . '</ol>';
}

/**
 * Toy 2-D scatter for the nearest-centroid demo: 36 generated points (12 per class), deterministic
 * (fixed-seed LCG), data units 0–10. Rendered server-side so it is visible without JS.
 */
function ml_scatter(): string
{
    $seed = 7;
    $rnd = function () use (&$seed): float { $seed = ($seed * 1103515245 + 12345) % 2147483648; return $seed / 2147483648; };
    $centres = [[2.6, 7.0], [7.2, 7.4], [5.0, 2.6]];
    $W = 400; $H = 300; $P = 34;                       // plot box: x 34..390, y 10..266
    $sx = fn($x) => round($P + $x / 10 * ($W - $P - 10), 1);
    $sy = fn($y) => round(10 + (10 - $y) / 10 * ($H - $P - 10), 1);
    $classes = explode('|', t('learn.classes'));
    $s = '<svg class="scatter" viewBox="0 0 ' . $W . ' ' . $H . '" role="img" aria-labelledby="sc-t sc-d" data-box="' . $P . ',10,' . ($W - 10) . ',' . ($H - $P) . '">'
        . '<title id="sc-t">' . e(t('learn.try_title')) . '</title><desc id="sc-d">' . e(t('learn.scatter_desc')) . '</desc>'
        . '<rect class="plot" x="' . $P . '" y="10" width="' . ($W - $P - 10) . '" height="' . ($H - $P - 10) . '"/>'
        . '<g class="regions"></g><g class="bounds"></g>'
        . '<text class="lbl" x="' . (($W + $P) / 2) . '" y="' . ($H - 10) . '" text-anchor="middle">' . e(t('learn.x')) . '</text>'
        . '<text class="lbl" transform="translate(14 ' . (($H - $P) / 2) . ') rotate(-90)" text-anchor="middle">' . e(t('learn.y')) . '</text><g class="pts">';
    $n = 0;
    foreach ($centres as $c => [$cx, $cy]) {
        for ($k = 0; $k < 12; $k++) {
            $a = $rnd() * 6.2832; $r = 0.4 + $rnd() * 1.5;
            $x = max(0.3, min(9.7, $cx + cos($a) * $r)); $y = max(0.3, min(9.7, $cy + sin($a) * $r));
            $s .= sprintf('<use href="#mk%d" class="pt c%d" x="%s" y="%s" data-x="%s" data-y="%s" data-c="%d" style="--i:%d"/>',
                $c, $c, $sx($x), $sy($y), round($x, 2), round($y, 2), $c, $n++);
        }
    }
    $s .= '</g><g class="added"></g><g class="cents"></g><defs>'
        . '<circle id="mk0" r="5"/><rect id="mk1" x="-4.5" y="-4.5" width="9" height="9" rx="1.5"/><path id="mk2" d="M0-6L5.5 4H-5.5Z"/></defs></svg>';
    $legend = '<ul class="legend">';
    foreach ($classes as $c => $name) {
        $legend .= '<li><svg viewBox="-7 -7 14 14" aria-hidden="true"><use href="#mk' . $c . '" class="pt c' . $c . '"/></svg>' . e($name) . '</li>';
    }
    return $s . $legend . '</ul>';
}

/* ---------- Subjects: small looping illustrations (decorative, aria-hidden; own designs) ---------- */
function subject_anim(string $id): string
{
    $open = '<svg class="subj subj-' . e($id) . '" viewBox="0 0 320 200" aria-hidden="true" focusable="false">';
    switch ($id) {
        case 'ml':
            $a = [[34, 44], [60, 36], [42, 78], [76, 62], [30, 112], [96, 40]];
            $b = [[120, 160], [150, 130], [170, 96], [140, 172], [176, 150], [110, 140]];
            $s = '<rect class="frame" x="8" y="12" width="190" height="176" rx="12"/>';
            foreach ($a as $i => [$x, $y]) { $s .= "<circle class=\"pt ca\" style=\"--i:$i\" cx=\"$x\" cy=\"$y\" r=\"6\"/>"; }
            foreach ($b as $i => [$x, $y]) { $s .= '<rect class="pt cb" style="--i:' . ($i + 6) . '" x="' . ($x - 5.5) . '" y="' . ($y - 5.5) . '" width="11" height="11" rx="2"/>'; }
            $s .= '<line class="ml-line" x1="29" y1="161" x2="177" y2="38"/>'
                . '<rect class="frame" x="208" y="12" width="104" height="176" rx="12"/>'
                . '<path class="axis" d="M222 32V158H302"/><path class="loss-c" pathLength="1" d="M226 40C238 100 252 128 298 142"/>'
                . '<text class="lbl" x="226" y="176">' . e(t('learn.loss')) . '</text>';
            break;
        case 'oop':
            $box = fn($x, $y, $w, $name, $m1, $m2, $i) => "<g class=\"cls\" style=\"--i:$i\"><rect class=\"box\" x=\"$x\" y=\"$y\" width=\"$w\" height=\"66\" rx=\"8\"/>"
                . '<text class="nm" x="' . ($x + $w / 2) . '" y="' . ($y + 19) . '">' . $name . '</text><path class="sep" d="M' . $x . ' ' . ($y + 27) . 'h' . $w . '"/>'
                . '<text class="mb" x="' . ($x + 10) . '" y="' . ($y + 43) . '">' . $m1 . '</text><text class="mb" x="' . ($x + 10) . '" y="' . ($y + 58) . '">' . $m2 . '</text></g>';
            $s = '<defs><marker id="subj-tri" viewBox="0 0 10 10" refX="9" refY="5" markerWidth="10" markerHeight="10" orient="auto"><path class="tri" d="M1 1L9 5L1 9z"/></marker></defs>'
                . $box(110, 8, 100, 'Vehicle', '+ speed', '+ move()', 0)
                . $box(14, 124, 122, 'Car', '+ doors', '+ park()', 1)
                . $box(184, 124, 122, 'Bike', '+ gears', '+ ring()', 2)
                . '<g class="inh"><line pathLength="1" x1="75" y1="124" x2="138" y2="76" marker-end="url(#subj-tri)"/><line pathLength="1" x1="245" y1="124" x2="182" y2="76" marker-end="url(#subj-tri)"/></g>';
            break;
        case 'ads':
            $vals = [5, 2, 7, 1, 8, 3, 6, 4];
            $s = '<g class="bars">';
            foreach ($vals as $k => $v) {
                $h = $v * 15;
                $s .= '<g class="bar" data-v="' . $v . '" style="transform:translateX(' . (22 + $k * 36) . 'px)"><rect x="0" y="' . (150 - $h) . '" width="26" height="' . $h . '" rx="4"/><text x="13" y="168">' . $v . '</text></g>';
            }
            $s .= '</g><g class="tree">';
            $n = [4 => [160, 26], 2 => [90, 76], 6 => [230, 76], 1 => [55, 126], 3 => [125, 126], 5 => [195, 126], 7 => [265, 126], 8 => [292, 174]];
            foreach ([[4, 2], [4, 6], [2, 1], [2, 3], [6, 5], [6, 7], [7, 8]] as $i => [$p, $c]) {
                $s .= '<line class="edge" style="--i:' . ($i + 1) . '" x1="' . $n[$p][0] . '" y1="' . $n[$p][1] . '" x2="' . $n[$c][0] . '" y2="' . $n[$c][1] . '"/>';
            }
            $i = 0;
            foreach ($n as $v => [$x, $y]) {
                $s .= '<g class="node" style="--i:' . $i++ . '"><circle cx="' . $x . '" cy="' . $y . '" r="13"/><text x="' . $x . '" y="' . ($y + 4) . '">' . $v . '</text></g>';
            }
            $s .= '</g>';
            break;
        case 'la':
            $g = '';
            for ($k = -3; $k <= 3; $k++) {
                $c = $k === 0 ? 'ax' : 'gl';
                $g .= '<line class="' . $c . '" x1="' . ($k * 40) . '" y1="-130" x2="' . ($k * 40) . '" y2="130"/><line class="' . $c . '" x1="-130" y1="' . ($k * 40) . '" x2="130" y2="' . ($k * 40) . '"/>';
            }
            $s = '<defs><clipPath id="subj-la-clip"><rect x="8" y="10" width="196" height="180" rx="12"/></clipPath></defs>'
                . '<rect class="frame" x="8" y="10" width="196" height="180" rx="12"/>'
                . '<g clip-path="url(#subj-la-clip)"><g transform="translate(96 120) scale(1 -1)"><g class="la-t">' . $g
                . '<path class="vi" d="M0 0H33"/><path class="vi head" d="M40 0l-9 -5v10z"/>'
                . '<path class="vj" d="M0 0V33"/><path class="vj head" d="M0 40l-5 -9h10z"/></g></g></g>'
                . '<text class="m-a" x="212" y="104">A =</text>'
                . '<path class="br" d="M248 76h-5v40h5M314 76h5v40h-5"/>'
                . '<g class="m-id"><text x="272" y="93">1</text><text x="308" y="93">0</text><text x="272" y="111">0</text><text x="308" y="111">1</text></g>'
                . '<g class="m-x"><text x="272" y="93">.94</text><text x="308" y="93">.04</text><text x="272" y="111">.34</text><text x="308" y="111">1.08</text></g>'
                . '<text class="leg vi-t" x="214" y="150">i</text><text class="leg vj-t" x="226" y="150">j</text><text class="lbl" x="240" y="150">rot+shear</text>';
            break;
        case 'web':
            $s = '<rect class="win" x="8" y="8" width="304" height="136" rx="10"/><path class="sep" d="M8 30h304"/>'
                . '<circle class="d" cx="22" cy="19" r="3.5"/><circle class="d" cx="34" cy="19" r="3.5"/><circle class="d" cx="46" cy="19" r="3.5"/>'
                . '<rect class="url" x="64" y="13" width="236" height="12" rx="6"/>'
                . '<rect class="code" x="16" y="38" width="140" height="98" rx="6"/>'
                . '<text class="src" x="24" y="62">&lt;h1&gt;Hello&lt;/h1&gt;</text><rect class="cover" x="22" y="50" width="130" height="18"/>'
                . '<g class="page"><text class="h1" x="174" y="70">Hello</text><rect x="174" y="84" width="110" height="6" rx="3"/><rect x="174" y="98" width="84" height="6" rx="3"/></g>'
                . '<text class="lbl" x="40" y="182" text-anchor="middle">' . e(t('subjects.anim_browser')) . '</text><text class="lbl" x="280" y="182" text-anchor="middle">' . e(t('subjects.anim_server')) . '</text>'
                . '<path class="wire" d="M76 178H244"/><circle class="req" cx="76" cy="172" r="4.5"/><circle class="res" cx="244" cy="184" r="4.5"/>';
            break;
        case 'icpc':
        default:
            $s = '<rect class="term" x="8" y="10" width="304" height="180" rx="10"/><path class="sep" d="M8 30h304"/>'
                . '<circle class="d" cx="22" cy="20" r="3.5"/><circle class="d" cx="34" cy="20" r="3.5"/><circle class="d" cx="46" cy="20" r="3.5"/>'
                . '<text class="cmd" x="22" y="50">$ ./solve &lt; tests</text>';
            for ($k = 1; $k <= 5; $k++) {
                $y = 50 + $k * 20;
                $s .= '<g class="tl" style="--i:' . $k . '"><text x="22" y="' . $y . '">' . e(t('subjects.anim_test')) . ' ' . $k . '</text><path class="ok" pathLength="1" d="M96 ' . ($y - 5) . 'l4 4 8-9"/></g>';
            }
            $s .= '<text class="acc" x="22" y="178">' . e(t('subjects.anim_accepted')) . ' · 0.12 s</text>';
    }
    return $open . $s . '</svg>';
}
