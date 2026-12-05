#!/usr/bin/env python3
"""Turn a source photo into responsive, metadata-free WebP + JPG files.

Usage:
    python3 tools/make_images.py photos-incoming/portrait-main.jpg portrait-main public
    python3 tools/make_images.py photos-incoming/summit.jpg big-almaty-peak-3680 private

Output (480 / 960 / 1600 px wide, never upscaled):
    public  → htdocs/assets/img/public/<id>-<w>.webp|jpg
    private → htdocs/private_store/<id>-<w>.webp|jpg   (git-ignored, served by gallery.php)

Re-encoding drops EXIF/GPS (Pillow does not copy metadata unless asked). If the id is
not yet in the manifest (public: htdocs/content/photos.json,
private: htdocs/private_store/photos.private.json, git-ignored so private captions never reach the repo) a manifest entry with TODO_FILL captions is added.
Requires Pillow:  pip install pillow
"""
import json
import sys
from pathlib import Path

from PIL import Image, ImageOps

ROOT = Path(__file__).resolve().parent.parent
WIDTHS = (480, 960, 1600)
PUBLIC_MANIFEST = ROOT / "htdocs" / "content" / "photos.json"
PRIVATE_MANIFEST = ROOT / "htdocs" / "private_store" / "photos.private.json"  # git-ignored, denied by .htaccess


def main() -> int:
    if len(sys.argv) != 4 or sys.argv[3] not in ("public", "private"):
        print(__doc__)
        return 2
    src, pid, vis = Path(sys.argv[1]), sys.argv[2], sys.argv[3]
    out_dir = ROOT / "htdocs" / ("assets/img/public" if vis == "public" else "private_store")
    out_dir.mkdir(parents=True, exist_ok=True)

    img = ImageOps.exif_transpose(Image.open(src)).convert("RGB")  # apply rotation, then drop EXIF
    w0, h0 = img.size
    made = []
    for w in WIDTHS:
        if w > w0 and w != WIDTHS[0]:
            continue
        tw = min(w, w0)
        th = round(h0 * tw / w0)
        resized = img.resize((tw, th), Image.LANCZOS)
        resized.save(out_dir / f"{pid}-{w}.webp", "WEBP", quality=82, method=6)
        resized.save(out_dir / f"{pid}-{w}.jpg", "JPEG", quality=84, optimize=True, progressive=True)
        made.append(w)
    print(f"{pid}: {w0}x{h0} → widths {made} in {out_dir.relative_to(ROOT)}")

    MANIFEST = PUBLIC_MANIFEST if vis == "public" else PRIVATE_MANIFEST
    data = json.loads(MANIFEST.read_text("utf-8")) if MANIFEST.exists() else {"photos": []}
    entry = next((p for p in data["photos"] if p["id"] == pid), None)
    todo = {"en": "TODO_FILL", "ru": "TODO_FILL", "kk": "TODO_FILL"}
    if entry is None:
        data["photos"].append({
            "id": pid, "visibility": vis, "file": pid, "width": w0, "height": h0,
            "caption": dict(todo), "alt": dict(todo),
            "author": "TODO_FILL", "permission_note": "TODO_FILL",
        })
        print("  manifest entry added — fill caption/alt/author in " + str(MANIFEST.relative_to(ROOT)) + "")
    else:
        entry.update({"visibility": vis, "width": w0, "height": h0, "widths": made})
    for p in data["photos"]:
        if p["id"] == pid:
            p["widths"] = made
    MANIFEST.write_text(json.dumps(data, ensure_ascii=False, indent=2) + "\n", "utf-8")
    return 0


if __name__ == "__main__":
    sys.exit(main())
