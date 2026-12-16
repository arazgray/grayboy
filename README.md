# Grayboy

A gray canvas, a big uppercase site name, and a thin column of red links. Grayboy works as either a small personal site or a journal.

![Grayboy with an uppercase black wordmark, left navigation rail, and gray reading column](docs/home.png)

[Mobile home page](docs/mobile.png) · [Mobile article and comments](docs/post-mobile.png)

## Setup

Download the repository ZIP. In WordPress, go to **Appearance → Themes → Add New → Upload Theme**, then activate **Grayboy**. The theme was tested with WordPress 7.2 and PHP 8.5 and requires PHP 8.2 or later.

If you are replacing an older installation, back up the site and keep the existing theme folder name. WordPress uses it to associate saved theme settings and menu assignments with the theme.

Set the site name, tagline, logo, and site icon in WordPress. Assign your main menu under **Appearance → Menus**. For a personal homepage, publish a page and select it under **Settings → Reading**. The existing `top` location still works as a fallback.

Posts support categories, tags, featured images, and threaded comments. Use the block editor or the classic editor. If another plugin handles descriptions, you can disable the theme’s meta description with the `grayboy_meta_description` filter.

## Demo

Import [`demo/content.xml`](demo/content.xml) on a test site with **Tools → Import → WordPress**. Set the home page to **Your latest posts** and assign the sample pages to your primary menu.

## Languages

Choose **English (United States)** or **فارسی** under **Settings → General → Site Language**. The theme follows the site’s reading direction and translates interface labels. To add a language, start with [`languages/grayboy.pot`](languages/grayboy.pot). Translate your menu labels and content in WordPress.

## About this theme

The old `[lastupdate]` shortcode still works. Galleries now use WordPress’s native rendering instead of changing site-wide thumbnail settings.

[Araz Gray](https://arazgray.com/) · [contact@arazgray.com](mailto:contact@arazgray.com) · [MIT](LICENSE)

## More themes by Araz Gray

[Rebellion](https://github.com/arazgray/rebellion) · [Nihil](https://github.com/arazgray/nihil) · [Tips](https://github.com/arazgray/tips) · [Lightboard](https://github.com/arazgray/lightboard) · [DoNext](https://github.com/arazgray/donext) · [Notepad](https://github.com/arazgray/notepad) · [ClassicWeb](https://github.com/arazgray/classicweb)
