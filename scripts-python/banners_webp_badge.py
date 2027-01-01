"""
Blog Banner WebP Converter + Frosted Glass Brand Badge (BigMax)
---------------------------------------------------------------
Resizes featured banners to 1200x675 (16:9), applies a 4x supersampled
anti-aliased frosted glass pill with GaussianBlur + drop shadow, composites
the brand logo cleanly, and exports an optimized WebP.

Usage:
    python banners_webp_badge.py --bg raw_banner.jpg --logo logo.png --out featured.webp
"""

import argparse
from pathlib import Path
from PIL import Image, ImageDraw, ImageFilter


def build_branded_banner(bg_path: Path, logo_path: Path, out_path: Path, quality: int = 85) -> None:
    logo_raw = Image.open(logo_path).convert("RGBA")
    bbox = logo_raw.getbbox()
    logo_crop = logo_raw.crop(bbox) if bbox else logo_raw

    bg = Image.open(bg_path).convert("RGBA").resize((1200, 675), Image.Resampling.LANCZOS)

    logo_w = 256
    logo_h = int(round(logo_crop.height * (logo_w / logo_crop.width)))
    logo_resized = logo_crop.resize((logo_w, logo_h), Image.Resampling.LANCZOS)

    pad_x, pad_y = 18, 12
    badge_w = logo_w + 2 * pad_x
    badge_h = logo_h + 2 * pad_y
    margin_x, margin_y = 24, 24
    radius = 14

    # Frosted glass background patch
    box = (margin_x, margin_y, margin_x + badge_w, margin_y + badge_h)
    patch = bg.crop(box).filter(ImageFilter.GaussianBlur(radius=10))
    white_overlay = Image.new("RGBA", (badge_w, badge_h), (255, 255, 255, 222))
    frosted = Image.alpha_composite(patch, white_overlay)

    # 4x supersampled rounded mask for smooth corners
    scale = 4
    mask_hi = Image.new("L", (badge_w * scale, badge_h * scale), 0)
    ImageDraw.Draw(mask_hi).rounded_rectangle(
        [0, 0, badge_w * scale - 1, badge_h * scale - 1],
        radius=radius * scale,
        fill=255,
    )
    mask = mask_hi.resize((badge_w, badge_h), Image.Resampling.LANCZOS)

    # Soft drop shadow
    shadow_pad = 16
    shadow_canvas = Image.new("RGBA", (badge_w + 2 * shadow_pad, badge_h + 2 * shadow_pad), (0, 0, 0, 0))
    shadow_mask = Image.new("L", shadow_canvas.size, 0)
    shadow_mask.paste(mask, (shadow_pad, shadow_pad + 3))
    shadow_mask = shadow_mask.filter(ImageFilter.GaussianBlur(radius=6))
    shadow_canvas.paste(Image.new("RGBA", shadow_canvas.size, (15, 15, 20, 42)), (0, 0), shadow_mask)

    out = bg.copy()
    out.alpha_composite(shadow_canvas, (margin_x - shadow_pad, margin_y - shadow_pad))

    badge_layer = Image.new("RGBA", (badge_w, badge_h), (0, 0, 0, 0))
    badge_layer.paste(frosted, (0, 0), mask)

    border_hi = Image.new("RGBA", (badge_w * scale, badge_h * scale), (0, 0, 0, 0))
    ImageDraw.Draw(border_hi).rounded_rectangle(
        [1, 1, badge_w * scale - 2, badge_h * scale - 2],
        radius=radius * scale,
        outline=(255, 255, 255, 180),
        width=scale,
    )
    border = border_hi.resize((badge_w, badge_h), Image.Resampling.LANCZOS)
    badge_layer = Image.alpha_composite(badge_layer, border)

    out.alpha_composite(badge_layer, (margin_x, margin_y))
    out.alpha_composite(logo_resized, (margin_x + pad_x, margin_y + pad_y))

    out.convert("RGB").save(out_path, format="WEBP", quality=quality, method=6)
    print(f"[OK] Saved {out_path} ({out_path.stat().st_size / 1024:.1f} KB, 1200x675 WebP)")


def main() -> None:
    parser = argparse.ArgumentParser(description="Create a 1200x675 WebP banner with frosted glass logo badge.")
    parser.add_argument("--bg", required=True, help="Source banner image")
    parser.add_argument("--logo", required=True, help="Transparent PNG brand logo")
    parser.add_argument("--out", required=True, help="Output .webp file path")
    parser.add_argument("--quality", type=int, default=85, help="WebP quality (default: 85)")
    args = parser.parse_args()
    build_branded_banner(Path(args.bg), Path(args.logo), Path(args.out), args.quality)


if __name__ == "__main__":
    main()
