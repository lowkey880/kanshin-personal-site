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
    return '<div class="section-head"><span class="num">' . e($num) . '</span><span class="kicker">' . e($kicker) . '</span></div>';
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
    $colors = ['var(--accent)', 'var(--ink)', 'var(--deco)', 'var(--line-strong)'];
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
