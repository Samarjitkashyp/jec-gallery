=== JEC Gallery ===
Contributors: samarjitkashyp
Tags: gallery, photo gallery, image gallery, lightbox, responsive gallery
Requires at least: 5.8
Tested up to: 6.7
Requires PHP: 7.4
Stable tag: 1.0.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Fast, lightweight WordPress photo gallery and image gallery plugin with a responsive grid, per-post lightbox, shortcode, and custom post type support.

== Description ==

**JEC Gallery** is a fast, lightweight **WordPress photo gallery and image gallery plugin** built for speed, clean design, and effortless management. Add a multi-image photo gallery directly below the editor on posts, pages, or any Custom Post Type (CPT) without bloated scripts or page-builder lock-in.

Whether you need a simple **image gallery** for blog posts, an **event photo gallery**, or a **responsive lightbox gallery** for custom post types, JEC Gallery keeps your site fast and mobile-friendly.

= Why Choose JEC Gallery? =
* **Photo Gallery & Image Gallery Metabox:** Upload, select, reorder, and remove multiple images directly from the native WordPress Media Library below any post editor.
* **Custom Post Type (CPT) Support:** Enable or disable the photo gallery on Posts, Pages, or any public Custom Post Type from the JEC Gallery admin dashboard.
* **Built-In Scoped Lightbox Gallery:** Clicking any image opens a smooth, modern lightbox popup with Previous/Next arrows, keyboard navigation, captions, and an image counter scoped strictly to that post's gallery.
* **Mobile-First 2-Column Responsive Grid:** Choose 2, 3, or 4 columns on desktop while automatically displaying a clean 2-column photo gallery grid on mobile devices.
* **Flexible Display & Shortcode:** Automatically show your image gallery above content, below content, or place it anywhere with `[jec_gallery]` or `[jec_gallery id="123" columns="3"]` (compatible with Gutenberg, Classic Editor, and Elementor).
* **Lightweight & Performance-Focused:** Zero external jQuery lightbox dependencies, clean CSS Grid, lazy-loaded images, and minimal footprint.

== Installation ==

1. Upload the `jec-gallery` folder to `/wp-content/plugins/` or install it directly from the WordPress **Plugins > Add New** screen.
2. Activate **JEC Gallery** from the **Plugins** menu.
3. Open **JEC Gallery** in the WordPress admin sidebar to choose which post types display the gallery uploader, select the frontend placement, and set your default column count.

== Frequently Asked Questions ==

= How do I create a photo gallery on a post or custom post type? =
Go to **JEC Gallery** in the WordPress admin sidebar and toggle on the post types you want. Then open any post or page editor, scroll to the **JEC Gallery** box below the editor, and click **Add / Select Images**.

= Does this image gallery plugin include a lightbox? =
Yes. Every JEC Gallery includes a built-in responsive lightbox with Prev/Next navigation, keyboard controls (`ArrowLeft`, `ArrowRight`, `Escape`), captions, and a slide counter scoped only to that post's gallery images.

= Can I display the photo gallery using a shortcode? =
Yes. Use `[jec_gallery]` inside any post or page, or `[jec_gallery id="123" columns="4"]` to embed a specific post's gallery inside Gutenberg, Classic Editor, or Elementor.

= How does the photo gallery look on mobile devices? =
JEC Gallery automatically renders a clean, responsive **2-column grid** on mobile screens so visitors can browse multiple photos without excessive scrolling.

== Screenshots ==

1. Modern JEC Gallery admin settings page with post type toggles, placement options, and column selector.
2. Drag-and-drop photo gallery metabox below the WordPress post editor.
3. Responsive image gallery grid on the frontend with per-post lightbox preview.

== Changelog ==

= 1.0.1 =
* Added per-post scoped lightbox with Prev/Next navigation, captions, and keyboard support.
* Enforced 2-column responsive photo gallery layout on mobile devices.
* Upgraded admin settings page UI and moved JEC Gallery to a top-level admin sidebar menu.

= 1.0.0 =
* Initial release.
