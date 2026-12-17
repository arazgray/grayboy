# Grayboy

The original gray background, large uppercase masthead, and red navigation rail.

## Screenshots

### English (LTR)

![Grayboy in English on WordPress 7.2](docs/restored.png)

### فارسی (RTL)

![Grayboy in Persian on WordPress 7.2](docs/restored-fa.png)

[Original screenshot](docs/original-screenshot.png)

## Install

Upload the theme ZIP under **Appearance → Themes → Add New → Upload Theme**. When upgrading, keep the `grayboy` directory name so WordPress retains the theme’s saved settings.

Assign a menu to **Navigation Menu**. If you want the layout from the original personal site, select a static home page under **Settings → Reading** and enter your introduction there.

Tested on WordPress 7.2 and PHP 8.5.

**Appearance → Theme Settings → Theme Language** offers English, فارسی, Türkçe, Azerbaijani, and <bdi lang="azb" dir="rtl">آذربایجان تۆرکجه‌سی</bdi>. The setting controls public-facing labels and layout direction, not the dashboard, posts, or custom menu labels. Choose **Use WordPress Site Language** to follow WordPress instead.

## Demo

On a test site, import one file under **Tools → Import → WordPress**: [English](demo/content.xml) or [فارسی](demo/content-fa.xml). Both include sample posts, pages, categories, tags, a comment, and a menu. Set the matching **Theme Language**, choose **Your latest posts** under **Settings → Reading**, and assign the imported menu to **Navigation Menu**.

## WordPress 7.2 changes

### Compatibility and original design

- Restored the uppercase masthead, red navigation rail, and original fonts.
- Kept the `top` and `bottom` menu locations, the `sidebar` widget area, and the `[lastupdate]` shortcode.
- Updated gallery thumbnails to use WordPress attachment functions while keeping the original gallery markup.
- Added WordPress document titles, versioned assets, feed and site icon support, and native threaded comments. Descriptions use the site tagline or current content when another SEO plugin is not handling them.

### English and Persian

- The navigation rail now sits at the beginning of the layout in each language: left in English and right in Persian, using the same column widths and offsets.
- Persian headings retain their natural letter spacing. Post titles handle mixed scripts, and the empty-state message uses the theme language.

### Screenshots and packaging

- Verified WordPress 7.2 and PHP 8.5 with both demos. The current captures are shown above, with the original screenshot preserved separately.
- Added the author details, version, and requirements to `style.css`. The ZIP keeps the `grayboy/` directory so upgrades retain the saved settings.

[Restoration #2](https://github.com/arazgray/grayboy/pull/2) · [Bilingual demos #3](https://github.com/arazgray/grayboy/pull/3)

## Notes

The `top` and `bottom` menu location IDs, `sidebar` widget area, and `[lastupdate]` shortcode remain registered. The stylesheet keeps its original GPL notice.

[Araz Gray](https://arazgray.com/) · [contact@arazgray.com](mailto:contact@arazgray.com) · [License](LICENSE)

## More themes by Araz Gray

[Rebellion](https://github.com/arazgray/rebellion) · [Nihil](https://github.com/arazgray/nihil) · [Tips](https://github.com/arazgray/tips) · [Lightboard](https://github.com/arazgray/lightboard) · [DoNext](https://github.com/arazgray/donext) · [Notepad](https://github.com/arazgray/notepad) · [ClassicWeb](https://github.com/arazgray/classicweb)
