# AC Service Experts — static HTML site

The redesigned website as plain HTML, CSS and JavaScript. No WordPress or database is needed. Upload the folder to any web host.

It uses the same design, templates and SEO set-up as the WordPress theme (`acse-modern`), and includes a **Get a Free Quote** form.

## WordPress theme

The same site is also available as an installable WordPress theme in [`acserviceexperts/`](acserviceexperts/), with a one-click importer for all pages, posts, images and menus. Upload `acserviceexperts.zip` in **Appearance → Themes → Add New → Upload Theme**; see [acserviceexperts/README.md](acserviceexperts/README.md).

After changing the static pages or images, rebuild the theme's content and zip:

```
python tools/export_wp_content.py   # pages, posts, tags, images -> acserviceexperts/demo-content/
python tools/package_theme.py       # -> acserviceexperts.zip
```

## Pages (190)

| URL | File |
| --- | --- |
| `/` | `index.html` |
| `/about/` | `about/index.html` |
| `/hvac-repair/`, `/ac-installation/`, `/air-duct-cleaning/`, `/ac-coil-cleaning/`, `/ac-leaking-water/`, `/ac-blowing-hard-air/` | `<slug>/index.html` |
| `/contact/` (with the quote form) | `contact/index.html` |
| `/blog/`, `/blog/page/2/` … `/blog/page/8/` (10 posts per page) | `blog/…/index.html` |
| All 72 blog posts from the live site, same URLs as today (e.g. `/ac-warning-signs-before-breakdown/`) | `<post-slug>/index.html` |
| 100 tag pages `/tag/<tag>/`, one per tag used on the live posts (kept out of Google with `noindex`) | `tag/<tag>/index.html` |
| Not-found page | `404.html` |

The URLs match the current site exactly, so existing Google rankings and links keep working.

## Folder structure

```
acserviceexperts-static/
├── index.html, 404.html, <page>/index.html …
├── sitemap.xml, robots.txt
├── .htaccess                     Apache: HTTPS, trailing slashes, 404 page, gzip, caching, security headers
├── assets/
│   ├── css/main.min.css          The stylesheet the pages load (built from css/src/)
│   ├── css/src/                  Readable source: tokens, base, layout, components, pages, content
│   ├── js/main.js                Menu, dropdowns, sticky header, scroll reveal, form validation and sending
│   └── images/brands/            Manufacturer logos (filled in by tools/copy-images.sh)
├── form-handler/send-quote.php   Emails quote requests (PHP)
└── tools/
    ├── copy-images.sh            Puts the existing images in place
    └── image-list.txt            Every image the pages use
```

## Deploy

1. **Images:** the pages use the site's existing images at their current paths (`/wp-content/uploads/…`), so image URLs don't change. From this folder, run one of:
   - `./tools/copy-images.sh /path/to/current/wordpress`, to copy them from the current server, or
   - `./tools/copy-images.sh --download`, to download them from the live site (do this **before** switching the old site off).

   This also copies the 17 brand logos into `assets/images/brands/`.
2. **Form:** open `form-handler/send-quote.php` and check `to` (who receives requests) and `from` (must be an address on your domain).
3. Upload everything (including `.htaccess`) to the web root.
4. In Google Search Console, submit `https://acserviceexperts.com/sitemap.xml`.

On **Nginx** instead of Apache, add the equivalent of `.htaccess`: `try_files $uri $uri/ =404; error_page 404 /404.html;`, plus HTTPS and caching rules.

## Quote form

- **Fields:** name*, phone*, email, ZIP, service* (the 6 services + Other), property type, message, and a consent checkbox* that includes the referral disclosure.
- **Browser checks:** the browser checks the fields inline, with error messages screen readers announce. The form then sends without reloading and shows a success or error message.
- **Without JavaScript:** it still works as a normal form post, and the page shows the result after redirecting back.
- **Spam protection:** a hidden honeypot field and a minimum fill time, with no CAPTCHA to annoy customers.
- **Server checks:** `send-quote.php` checks everything again on the server, blocks email-header injection, and sends a plain-text email with Reply-To set to the customer.
- **Mail delivery:** many hosts' `mail()` lands in spam. If so, send through SMTP (e.g. PHPMailer with your mailbox) or a transactional service.
- **No PHP on the host** (Netlify, GitHub Pages): change the form's `action` in `contact/index.html` to a form service endpoint (e.g. Formspree). The JavaScript works with any endpoint that returns `{"ok": true}`; otherwise remove `data-ajax` to post normally.

## Content check before go-live ⚠️

The text and images now come from the live site:

- **Images:** all 45 images and the logo are in `wp-content/uploads/` and `assets/images/brands/`.
- **Full text:** all 72 blog posts, 6 service pages and About page carry the complete live article text. The homepage About intro, service card excerpts, "What we do" intro and the referral disclaimer use the live wording.
- **Cleaned up:** WordPress inline styles and empty paragraphs were removed. Links to pages that don't exist here (older posts not on the /blog/ page) became plain text. Links to other sites open in a new tab.
- **Fixed heading levels:** sibling sections share one level and each page has one H1. This changes the tag only, never the wording. Where the old site used numbered list items or bold text as section titles, they're real headings here.
- **External images:** 6 older posts show 10 pictures that the live site loads from other websites (e.g. gallup.com, hindustantimes.com). They are kept as on the live site; replace them with your own images if those sites remove them.
- **Privacy policy:** the live cookie notice links to one. Add that page as `privacy-policy/index.html` if needed.

## Editing

- **Text:** edit the page's `index.html` directly. Each page's own content sits inside `<main id="main">`. The header and footer are the same on every page, so use find-and-replace across all files to change them.
- **Colours, fonts, spacing:** edit `assets/css/src/tokens.css`. The site loads `main.min.css`, so either rebuild it (`php build.php` in the WordPress theme), or point the `<link>` at the `src` files.
- **Phone number:** search and replace `(786) 284-5955` and `+17862845955`.

## SEO included

- **Titles and descriptions:** unique `<title>` (≤ 60 characters) and meta description (140–160 characters) on every page.
- **Headings and markup:** one H1 per page, no skipped heading levels, and semantic HTML5 landmarks.
- **Canonical and sharing tags:** canonical URLs, plus Open Graph and Twitter cards.
- **Structured data:** HVACBusiness, WebSite, BreadcrumbList, BlogPosting and Service.
- **Crawling:** `sitemap.xml` with 89 indexable URLs, `robots.txt`, and noindex on tag pages and the 404 page.
- **Images:** width/height set on images, lazy-loading below the fold, and a preloaded hero.
- **Speed:** one 32 KB CSS file and one small deferred script.

All 23 sample URLs passed an automated SEO check, and all 85 internal links resolve.
