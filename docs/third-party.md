# Third-party components and licences

| Component | Version | Licence | Source | Use |
|---|---|---|---|---|
| Onest (variable, latin/cyrillic/cyrillic-ext) | @fontsource-variable/onest 5.3.1 | SIL OFL 1.1 | https://fontsource.org/fonts/onest | Headings |
| Inter (variable) | @fontsource-variable/inter 5.3.0 | SIL OFL 1.1 | https://fontsource.org/fonts/inter | Body |
| IBM Plex Mono 400 | @fontsource/ibm-plex-mono 5.3.0 | SIL OFL 1.1 | https://fontsource.org/fonts/ibm-plex-mono | Labels, numbers |
| d3-array | 3.2.5 | ISC | npm `d3-array` (dist/d3-array.min.js) | Needed by d3-geo; `assets/vendor/`, licence in `assets/vendor/licenses/` |
| d3-geo | 3.1.2 | ISC (+ MIT for the bundled GeographicLib part, Charles Karney) | npm `d3-geo` (dist/d3-geo.min.js) | Orthographic projection, great-circle interpolation, graticule — Travel globe |
| topojson-client | 3.1.0 | ISC | npm `topojson-client` (dist/topojson-client.min.js) | Converts the land TopoJSON to GeoJSON in the browser |
| world-atlas (land-110m.json) | 2.0.2 | ISC (data: Natural Earth, public domain) | npm `world-atlas` | Land outlines, 1:110m |
| Pillow (dev tool only, not deployed) | latest | HPND | https://python-pillow.org | `tools/make_images.py` |

Rejected: Montserrat-style/Manrope and JetBrains Mono (lack Kazakh letters ә ғ қ ң ұ һ in the Fontsource subsets —
verified with fontTools), Tailwind CDN (browser compiler, hurts performance), Chart.js (200 KB for 3 simple charts).
No CSS libraries are bundled. The only JavaScript libraries are the four globe files above: downloaded once with `npm pack` (2026-12-06), copied unchanged to `htdocs/assets/vendor/` with their LICENSE files, and loaded by `assets/js/travel.js` only when the Travel globe scrolls into view (no CDN; CSP stays `'self'`). Total JS for the Travel section ≈ 26 KB gzip (d3-array 6.0 + d3-geo 13.1 + topojson-client 2.6 + travel.js 4.4) + land data 20.7 KB gzip. Fonts were downloaded from jsDelivr/Fontsource once and are self-hosted. The plane icon and all other icons are original SVG paths.
