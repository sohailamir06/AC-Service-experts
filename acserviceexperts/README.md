# AC Service Experts — WordPress theme

The acserviceexperts.com website as an installable WordPress theme: same design, layouts, content, images and logo as the static site, fully responsive.

It includes a one-click importer that adds all the content: 10 pages, 72 blog posts with their dates and tags, 76 images and the menus.

## Install

1. In WordPress, go to **Appearance → Themes → Add New → Upload Theme**, choose `acserviceexperts.zip`, click **Install Now**, then **Activate**.
2. Click **Go to AC Service Experts Setup** in the notice (or open **Appearance → AC Service Experts Setup**), keep the boxes ticked and click **Import content**. It takes under a minute; keep the page open until it says **Done**.
3. Optional: install an SMTP plugin (e.g. *WP Mail SMTP*) so quote requests don't land in spam.

That's it. The importer sets everything up:

| What | Result |
| --- | --- |
| Pages | Home (front page), About Us, the 6 service pages, Contact (with the quote form), Blog (posts page) |
| Blog posts | All 72, with original publish dates, tags, featured images and SEO descriptions |
| Images | Copied into the Media Library at the original `/wp-content/uploads/YYYY/MM/` paths, with thumbnails |
| Menus | "AC Service Experts Main Menu" (Home, About Us, Services ▸ 6 services, Blog, Contact) and "AC Service Experts Footer Services" |
| Settings | Site title, 10 posts per page, permalinks set to **Post name** (`/sample-post/`), the URL format the live site uses |

### Installing on the existing live site

- **Back up the site first** (files and database).
- The importer **never overwrites**: pages, posts and images that already exist (same slug or same file) are kept as they are. Tick **Update existing pages and posts** only if you want this theme's text to replace the current text.
- If the live site already has a theme folder called `acserviceexperts`, WordPress asks whether to **replace** it when you upload. Replacing it removes the old theme's files, so make sure you have the backup.
- After switching, run **Regenerate Thumbnails** (free plugin) once so older images get the theme's image sizes.

### If the upload is refused

The zip is about 18 MB because it carries the site's images. If WordPress says the file is too large ("exceeds the maximum upload size"), either raise the upload limit with your host, or unzip it and upload the `acserviceexperts` folder to `wp-content/themes/` with FTP or your host's File Manager. Then activate it in **Appearance → Themes**.

## Editing

| To change | Where |
| --- | --- |
| Page and post text | **Pages** / **Posts** in WordPress, as usual |
| The home page "About Us" intro | **Pages → Home** |
| Menus | **Appearance → Menus** |
| Logo | **Appearance → Customize → Site Identity** (otherwise the theme's `assets/images/logo.png` is used) |
| SEO title and meta description of a page or post | The **SEO** box in the editor's sidebar (hidden when Yoast, Rank Math, AIOSEO or SEOPress is active) |
| Phone, email, address, social links, map, service list, brands, offers | `inc/business.php` |
| Colours, fonts, spacing | `assets/css/src/tokens.css`, then run `php build.php` to rebuild `assets/css/main.min.css` |

Quote requests from the contact form go to the email in `inc/business.php` (change it there, or with the `acse_quote_recipient` filter).

## What's inside

```
acserviceexperts/
├── style.css, functions.php, screenshot.png
├── header.php, footer.php        Top bar, sticky header + menu, footer, mobile call bar
├── front-page.php                Home page
├── page.php                      About, service pages and any other page (content + sidebar)
├── page-contact.php              Contact page with the quote form
├── home.php, archive.php         Blog (paginated) and tag archives
├── single.php                    Blog post: date, tags, previous/next, related posts
├── 404.php, search.php, index.php, searchform.php, comments.php
├── template-parts/               Reusable blocks: hero, cards, sidebar, quote form, brands, contact, icons
├── inc/
│   ├── business.php              Business details (one place for phone, address, services…)
│   ├── setup.php, enqueue.php    Theme features, menus, image sizes, CSS/JS, fonts
│   ├── template-tags.php         Helpers used by the templates
│   ├── seo.php, schema.php       Titles, meta descriptions, Open Graph, canonical, robots, JSON-LD
│   ├── meta-box.php              SEO box in the editor
│   ├── quote-form.php            Quote form handler (emails with wp_mail)
│   └── importer.php              Appearance → AC Service Experts Setup
├── assets/                       CSS (src + built), JS, theme images, brand logos
└── demo-content/                 content.json + images used by the importer
```

`demo-content/` is only used by the importer. After importing you can leave it; it doesn't affect the site.

## Requirements

WordPress 6.3 or newer, PHP 7.4 or newer, and the GD or Imagick PHP extension for thumbnails (standard on hosting; in XAMPP enable `extension=gd` in `php.ini`).
