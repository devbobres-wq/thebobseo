from pathlib import Path
from PIL import Image

img_dir = Path(r"C:\Users\recod\OneDrive\Desktop\Cloaking-project\cloaking-client\cloaking-client\public\assets\client\img")

for img_path in img_dir.rglob("*.avif"):
    try:
        avif_path = img_path.with_suffix(".avif")
        with Image.open(img_path) as im:
            im.save(avif_path, format="AVIF", quality=80)
        print(f"✅ Converted: {img_path.name} → {avif_path.name}")
    except Exception as e:
        print(f"❌ Error converting {img_path.name}: {e}")
