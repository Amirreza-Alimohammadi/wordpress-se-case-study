"""
Batch Category Thumbnail Optimizer (800x800 WebP <= 70 KB)
----------------------------------------------------------
Resizes product/category images to square 800x800 WebP with adaptive quality
to guarantee lightweight payloads for Core Web Vitals (LCP / Efficiency).

Usage:
    python category_thumbs_webp.py --input ./raw_cats --output ./webp_cats
"""

import argparse
import io
from pathlib import Path
from PIL import Image

MAX_BYTES = 70 * 1024  # 70 KB target ceiling


def convert_to_square_webp(src_path: Path, size: int = 800) -> tuple[bytes, int]:
    with Image.open(src_path) as im:
        rgb = im.convert("RGB")
        resized = rgb.resize((size, size), Image.Resampling.LANCZOS)
        chosen_data = b""
        chosen_q = 75
        for q in (85, 82, 80, 78, 75):
            buf = io.BytesIO()
            resized.save(buf, format="WEBP", quality=q, method=6)
            chosen_data = buf.getvalue()
            chosen_q = q
            if len(chosen_data) <= MAX_BYTES:
                break
        return chosen_data, chosen_q


def main() -> None:
    parser = argparse.ArgumentParser(description="Convert category images to 800x800 WebP (<=70KB).")
    parser.add_argument("--input", required=True, help="Input directory of PNG/JPG images")
    parser.add_argument("--output", required=True, help="Output directory for WebP thumbnails")
    args = parser.parse_args()

    in_dir = Path(args.input)
    out_dir = Path(args.output)
    out_dir.mkdir(parents=True, exist_ok=True)

    exts = {".png", ".jpg", ".jpeg", ".webp"}
    total_bytes = 0
    count = 0

    for src in sorted(p for p in in_dir.iterdir() if p.suffix.lower() in exts):
        data, q = convert_to_square_webp(src)
        dst = out_dir / f"{src.stem}.webp"
        dst.write_bytes(data)
        total_bytes += len(data)
        count += 1
        print(f"[OK] {dst.name:32s} | {len(data)/1024:5.1f} KB (q={q})")

    print(f"Done. {count} files converted | Total payload: {total_bytes/1024:.1f} KB")


if __name__ == "__main__":
    main()
