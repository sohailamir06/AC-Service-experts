"""
Builds acserviceexperts.zip (the file to upload in WordPress: Appearance > Themes > Add New > Upload Theme).

Run from the repository root:
    python tools/export_wp_content.py   # only when the static pages/images changed
    python tools/package_theme.py

The zip contains one top-level folder, "acserviceexperts/", with forward-slash paths,
so it installs correctly on Linux and Windows hosts.
"""

import zipfile
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
THEME = ROOT / "acserviceexperts"
OUT = ROOT / "acserviceexperts.zip"
SKIP = {".DS_Store", "Thumbs.db", "desktop.ini"}


def main():
    files = sorted(p for p in THEME.rglob("*") if p.is_file() and p.name not in SKIP)
    with zipfile.ZipFile(OUT, "w", zipfile.ZIP_DEFLATED, compresslevel=9) as z:
        for path in files:
            z.write(path, "acserviceexperts/" + path.relative_to(THEME).as_posix())
    print(f"{OUT.name}: {len(files)} files, {OUT.stat().st_size / 1024 / 1024:.1f} MB")


if __name__ == "__main__":
    main()
