from pathlib import Path
from PIL import Image

SRC_DIR = Path(r"public/assets/client/img")
QUALITY = 80
DELETE_PNG = False  # True if you want to remove old PNGs

def convert_png_keep_transparency(png_path):
    out_path = png_path.with_suffix(".webp")
    try:
        with Image.open(png_path) as img:
            img.load()
            if img.mode != "RGBA":
                img = img.convert("RGBA")  # keep transparency
            img.save(out_path, "WEBP", quality=QUALITY, lossless=False, method=6)
        if DELETE_PNG and out_path.exists():
            png_path.unlink()
        print(f"✅ {png_path.name} → {out_path.name}")
    except Exception as e:
        print(f"⚠️ Error: {e}")

if __name__ == "__main__":
    for file in SRC_DIR.rglob("*.webp"):
        convert_png_keep_transparency(file)
    print("🎉 Done (with transparency preserved)!")
