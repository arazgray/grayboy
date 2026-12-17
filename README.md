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

Tested on WordPress 7.2 and PHP 8.5. Choose **English (United States)** or **فارسی** under **Settings → General → Site Language**. For another language, start with [`languages/grayboy.pot`](languages/grayboy.pot).

## Demo

On a test site, import one file under **Tools → Import → WordPress**: [English](demo/content.xml) or [فارسی](demo/content-fa.xml). Both include sample posts, pages, categories, tags, a comment, and a menu. Set the matching **Site Language**, choose **Your latest posts** under **Settings → Reading**, and assign the imported menu to **Navigation Menu**.

## WordPress 7.2 changes

- Restored the uppercase masthead, red navigation rail, and original fonts.
- Kept the `top` and `bottom` menu locations, the `sidebar` widget area, and the `[lastupdate]` shortcode.
- Updated gallery thumbnails to use WordPress attachment functions while keeping the original gallery markup.
- Added WordPress document titles, asset and footer hooks, and threaded comments.

[Restoration PR #2](https://github.com/arazgray/grayboy/pull/2)

## Notes

The `top` and `bottom` menu location IDs, `sidebar` widget area, and `[lastupdate]` shortcode remain registered. The stylesheet keeps its original GPL notice.

[Araz Gray](https://arazgray.com/) · [contact@arazgray.com](mailto:contact@arazgray.com) · [License](LICENSE)

## More themes by Araz Gray

[Rebellion](https://github.com/arazgray/rebellion) · [Nihil](https://github.com/arazgray/nihil) · [Tips](https://github.com/arazgray/tips) · [Lightboard](https://github.com/arazgray/lightboard) · [DoNext](https://github.com/arazgray/donext) · [Notepad](https://github.com/arazgray/notepad) · [ClassicWeb](https://github.com/arazgray/classicweb)
