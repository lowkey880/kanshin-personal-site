# Third-party components and licences

| Component | Version | Licence | Source | Use |
|---|---|---|---|---|
| Onest (variable, latin/cyrillic/cyrillic-ext) | @fontsource-variable/onest 5.3.1 | SIL OFL 1.1 | https://fontsource.org/fonts/onest | Headings |
| Inter (variable) | @fontsource-variable/inter 5.3.0 | SIL OFL 1.1 | https://fontsource.org/fonts/inter | Body |
| IBM Plex Mono 400 | @fontsource/ibm-plex-mono 5.3.0 | SIL OFL 1.1 | https://fontsource.org/fonts/ibm-plex-mono | Labels, numbers |
| Codeforces public API (`user.rating`) | – | Public API, no key | https://codeforces.com/apiHelp | Rating chart (runtime fetch) |
| Pillow (dev tool only, not deployed) | latest | HPND | https://python-pillow.org | `tools/make_images.py` |

Rejected: Montserrat-style/Manrope and JetBrains Mono (lack Kazakh letters ә ғ қ ң ұ һ in the Fontsource subsets —
verified with fontTools), Tailwind CDN (browser compiler, hurts performance), Chart.js (200 KB for 3 simple charts).
No JavaScript or CSS libraries are bundled. Fonts were downloaded from jsDelivr/Fontsource once and are self-hosted.
