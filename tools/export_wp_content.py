"""
Exports the static site's pages, posts, tags and images into the WordPress theme's
demo-content folder, so the theme's importer (Appearance -> AC Service Experts Setup) can create them.

Run from the repository root:
    python tools/export_wp_content.py

Writes:
    acserviceexperts/demo-content/content.json
    acserviceexperts/demo-content/uploads/<year>/<month>/<file>   (every image the content uses)
"""

import json
import re
import shutil
import sys
from pathlib import Path

from bs4 import BeautifulSoup

ROOT = Path(__file__).resolve().parent.parent
THEME = ROOT / "acserviceexperts"
OUT = THEME / "demo-content"
BRAND = "AC Service Experts"

SERVICES = [
    "ac-blowing-hard-air",
    "ac-leaking-water",
    "ac-coil-cleaning",
    "air-duct-cleaning",
    "ac-installation",
    "hvac-repair",
]
SKIP_DIRS = {"assets", "blog", "tag", "tools", "wp-content", "form-handler", "acserviceexperts", ".git"}

used_uploads = set()


def read(path):
    return BeautifulSoup(path.read_text(encoding="utf-8"), "html.parser")


def meta(soup, name=None, prop=None):
    tag = soup.find("meta", attrs={"name": name} if name else {"property": prop})
    return tag["content"].strip() if tag and tag.get("content") else ""


def upload_path(src):
    """'/wp-content/uploads/2020/01/a.jpg' -> '2020/01/a.jpg' (None for other URLs)."""
    m = re.match(r"^(?:https?://acserviceexperts\.com)?/wp-content/uploads/(.+)$", src or "")
    return m.group(1) if m else None


def portable(html):
    """Makes URLs independent of the domain: the importer swaps the placeholders for the real site URLs."""

    def uploads(m):
        used_uploads.add(m.group(2))
        return m.group(1) + "{{uploads}}/" + m.group(2)

    html = re.sub(r'((?:src|href|srcset)=["\'])(?:https?://acserviceexperts\.com)?/wp-content/uploads/([^"\'\s]+)', uploads, html)
    # Internal links: href="/slug/" or the absolute live URL -> {{home}}/slug/
    html = re.sub(r'href=(["\'])(?:https?://(?:www\.)?acserviceexperts\.com)?/(?!/)', r"href=\1{{home}}/", html)
    return html.strip()


def seo_title(soup, title):
    """Only kept when the page's <title> differs from what the theme prints by default
    ("Title | AC Service Experts", or just "Title" when that would exceed 60 characters)."""
    doc_title = soup.title.get_text(strip=True) if soup.title else ""
    default = f"{title} | {BRAND}"
    if len(default) > 60:
        default = title
    return "" if doc_title == default else doc_title


def featured(soup):
    img = soup.select_one(".article__media img")
    if not img:
        return "", ""
    path = upload_path(img.get("src"))
    if path:
        used_uploads.add(path)
    return path or "", img.get("alt", "")


def prose(soup):
    node = soup.select_one("main .prose")
    return portable(node.decode_contents()) if node else ""


def page_entry(slug, soup, title=None, content=None):
    h1 = soup.select_one("main h1")
    title = title or h1.get_text(strip=True)
    image, alt = featured(soup)
    return {
        "slug": slug,
        "title": title,
        "content": prose(soup) if content is None else content,
        "featured": image,
        "featured_alt": alt,
        "meta_description": meta(soup, name="description"),
        "seo_title": seo_title(soup, title),
    }


def main():
    if not (ROOT / "index.html").exists():
        sys.exit("Run from the static site repository.")

    pages = []

    # Home: its editor content is the "About" intro on the front page.
    home = read(ROOT / "index.html")
    about_intro = home.select_one(".about__text .prose")
    home_entry = page_entry("home", home, title="Home", content=portable(about_intro.decode_contents()))
    home_entry["seo_title"] = ""  # The theme builds the home title itself.
    home_entry["role"] = "front"
    pages.append(home_entry)

    for slug in ["about"] + SERVICES:
        entry = page_entry(slug, read(ROOT / slug / "index.html"))
        entry["role"] = "service" if slug in SERVICES else "page"
        pages.append(entry)

    contact = page_entry("contact", read(ROOT / "contact" / "index.html"))
    contact["role"] = "contact"
    pages.append(contact)

    blog = read(ROOT / "blog" / "index.html")
    pages.append(
        {
            "slug": "blog",
            "title": "Blog",
            "content": "",
            "featured": "",
            "featured_alt": "",
            "meta_description": meta(blog, name="description"),
            "seo_title": "",
            "role": "posts",
        }
    )

    # Images used by the home page sections (about photo) and sidebar promos are theme assets, not content.

    posts = []
    page_slugs = {p["slug"] for p in pages}
    for d in sorted(ROOT.iterdir()):
        if not d.is_dir() or d.name in SKIP_DIRS or d.name in page_slugs or not (d / "index.html").exists():
            continue
        soup = read(d / "index.html")
        if meta(soup, prop="og:type") != "article":
            continue
        entry = page_entry(d.name, soup)
        time = soup.select_one(".page-hero__meta time")
        entry["date"] = time["datetime"] if time else meta(soup, prop="article:published_time")
        entry["tags"] = [
            {"name": a.get_text(strip=True), "slug": a["href"].strip("/").split("/")[-1]}
            for a in soup.select(".tag-list a")
        ]
        posts.append(entry)

    posts.sort(key=lambda p: p["date"])

    OUT.mkdir(parents=True, exist_ok=True)
    data = {"version": 1, "pages": pages, "posts": posts, "images": sorted(used_uploads)}
    (OUT / "content.json").write_text(json.dumps(data, ensure_ascii=False, indent=1), encoding="utf-8")

    # Copy the images the content uses.
    dest_root = OUT / "uploads"
    if dest_root.exists():
        shutil.rmtree(dest_root)
    missing = []
    for rel in sorted(used_uploads):
        src = ROOT / "wp-content" / "uploads" / rel
        if not src.exists():
            missing.append(rel)
            continue
        dest = dest_root / rel
        dest.parent.mkdir(parents=True, exist_ok=True)
        shutil.copy2(src, dest)

    tags = {t["slug"] for p in posts for t in p["tags"]}
    print(f"pages: {len(pages)}  posts: {len(posts)}  tags: {len(tags)}  images: {len(used_uploads) - len(missing)}")
    if missing:
        print("missing images:", *missing, sep="\n  ")


if __name__ == "__main__":
    main()
