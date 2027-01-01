"""
Batch Brand Logo Standardizer (Dariush Remote)
----------------------------------------------
Converts transparent PNG logos into uniform 150x150 monochrome (#2D318A) PNGs
under 10 KB for fast WooCommerce taxonomy archive rendering.

Usage:
    python brand_logos_pillow.py --input ./raw_logos --output ./processed_logos
"""

import argparse
import io
from pathlib import Path
import numpy as np
from PIL import Image

TARGET_RGB = (45, 49, 138)  # Brand Navy #2D318A
MAX_BYTES = 10 * 1024       # 10 KB budget per logo


def process_logo(src_path: Path) -> bytes:
    with Image.open(src_path) as im:
        im = im.convert("RGBA")
        arr = np.array(im, dtype=np.uint8)
        alpha = arr[:, :, 3].copy()
        alpha[alpha <= 8] = 0

        # Apply exact brand monochrome color while preserving smooth anti-aliased alpha
        clean = np.zeros_like(arr)
        clean[:, :, 0] = TARGET_RGB[0]
        clean[:, :, 1] = TARGET_RGB[1]
        clean[:, :, 2] = TARGET_RGB[2]
        clean[:, :, 3] = alpha
        clean_im = Image.fromarray(clean, "RGBA")

        ys, xs = np.where(alpha > 16)
        if len(xs) > 0:
            cropped = clean_im.crop((int(xs.min()), int(ys.min()), int(xs.max()) + 1, int(ys.max()) + 1))
            scale = min(146 / cropped.width, 146 / cropped.height)
            nw = max(1, int(round(cropped.width * scale)))
            nh = max(1, int(round(cropped.height * scale)))

            alpha_ch = cropped.getchannel("A").resize((nw, nh), Image.Resampling.LANCZOS)
            fg = Image.new("RGBA", (nw, nh), (*TARGET_RGB, 255))
            fg.putalpha(alpha_ch)

            canvas = Image.new("RGBA", (150, 150), (0, 0, 0, 0))
            canvas.paste(fg, ((150 - nw) // 2, (150 - nh) // 2), fg)
        else:
            canvas = clean_im.resize((150, 150), Image.Resampling.LANCZOS)

        buf = io.BytesIO()
        canvas.save(buf, format="PNG", optimize=True, compress_level=9)
        data = buf.getvalue()

        # Fallback quantization to 32-level monochrome palette if >= 10 KB
        if len(data) >= MAX_BYTES:
            arr_c = np.array(canvas, dtype=np.uint8)
            alpha_q = (arr_c[:, :, 3] // 8) * 8
            alpha_q[arr_c[:, :, 3] >= 248] = 255
            arr_c[:, :, 3] = alpha_q
            arr_c[alpha_q == 0, :3] = 0
            arr_c[alpha_q > 0, :3] = TARGET_RGB
            c2 = Image.fromarray(arr_c, "RGBA")
            buf2 = io.BytesIO()
            c2.quantize(colors=32, method=Image.Quantize.FASTOCTREE, dither=Image.Dither.NONE).save(
                buf2, format="PNG", optimize=True, compress_level=9
            )
            data = buf2.getvalue()

        return data


def main() -> None:
    parser = argparse.ArgumentParser(description="Standardize brand logos to 150x150 #2D318A PNG (<10KB).")
    parser.add_argument("--input", required=True, help="Directory with raw transparent PNG logos")
    parser.add_argument("--output", required=True, help="Directory for standardized PNG outputs")
    args = parser.parse_args()

    in_dir = Path(args.input)
    out_dir = Path(args.output)
    out_dir.mkdir(parents=True, exist_ok=True)

    count = 0
    for src in sorted(in_dir.glob("*.png")):
        out_bytes = process_logo(src)
        dst = out_dir / src.name
        dst.write_bytes(out_bytes)
        print(f"[OK] {dst.name:28s} -> {len(out_bytes)/1024:5.2f} KB")
        count += 1

    print(f"Done. Processed {count} logos into {out_dir}")


if __name__ == "__main__":
    main()
