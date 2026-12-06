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

