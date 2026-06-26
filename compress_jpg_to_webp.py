from pathlib import Path
from PIL import Image

# === CONFIG ===
SRC_DIR = Path(r"public/assets/client/img")  # your image root folder
QUALITY = 75                                 # adjust 60–80 for balance between size & clarity
DELETE_JPG = False                           # True to delete JPG/JPEG after conversion

def convert_jpg_to_webp(img_path: Path):
    out_path = img_path.with_suffix(".webp")
    try:
        with Image.open(img_path) as img:
            img.load()

            # Ensure correct color mode
            if img.mode not in ("RGB", "RGBA"):
                img = img.convert("RGB")

            # Save as compressed WebP
            img.save(out_path, "WEBP", quality=QUALITY, optimize=True, method=6)

        # Optionally delete original if smaller
        if DELETE_JPG and out_path.exists():
            old_size = img_path.stat().st_size
            new_size = out_path.stat().st_size
            if new_size < old_size:
                img_path.unlink()

        old = img_path.stat().st_size // 1024
        new = out_path.stat().st_size // 1024
        print(f"✅ {img_path.name}: {old} KB → {new} KB")

    except Exception as e:
        print(f"⚠️ Error converting {img_path}: {e}")

def main():
    count = 0
    for ext in ("*.jpg", "*.jpeg"):
        for file in SRC_DIR.rglob(ext):
            convert_jpg_to_webp(file)
            count += 1

    if count == 0:
        print("No JPG or JPEG files found.")
    else:
        print(f"\n🎉 Done! Converted {count} JPG/JPEG images to WebP.")

if __name__ == "__main__":
    main()
