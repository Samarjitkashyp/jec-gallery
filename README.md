<div align="center">

# JEC Gallery

**A fast, lightweight, enterprise-ready WordPress photo & image gallery plugin with Custom Post Type support, responsive 2-column mobile grid, and per-post scoped lightbox.**

[![Version](https://img.shields.io/badge/version-1.0.1-1d4ed8.svg?style=flat-square)](https://github.com/Samarjitkashyp/jec-gallery)
[![WordPress](https://img.shields.io/badge/WordPress-5.8%2B-0073aa.svg?style=flat-square)](https://wordpress.org/)
[![PHP](https://img.shields.io/badge/PHP-7.4%2B-777bb4.svg?style=flat-square)](https://www.php.net/)
[![License](https://img.shields.io/badge/license-GPLv2%20or%20later-16a34a.svg?style=flat-square)](https://www.gnu.org/licenses/gpl-2.0.html)

[Features](#key-features) • [Installation](#installation) • [Usage & Shortcodes](#usage--shortcodes) • [Security](#security--standards) • [Author](#author)

</div>

---

## Overview

**JEC Gallery** enables WordPress teams and site administrators to attach multi-image galleries directly to any **Post**, **Page**, or **Custom Post Type (CPT)** from a clean meta box below the editor—without heavy page-builder dependencies or third-party jQuery lightbox bloat.

Designed for performance, clean UX, and full compliance with **WordPress.org Plugin Directory** standards.

---

## Key Features

| Feature | Description |
| :--- | :--- |
| **CPT Integration** | Toggle gallery support on or off for any public Post Type or Custom Post Type from the admin dashboard. |
| **Flexible Placement** | Render galleries automatically **Below Content**, **Above Content**, or manually via **Shortcode**. |
| **Responsive Grid** | Choose **2, 3, or 4 columns** on desktop; automatically adapts to a clean **2-column grid** on mobile devices. |
| **Scoped Lightbox** | Built-in, zero-dependency lightbox with Prev/Next controls, keyboard navigation (`←`, `→`, `Esc`), captions, and slide counter strictly scoped to each post's gallery. |
| **Native Media Library** | Multi-select, reorder (left/right), and remove images directly below the post editor using `wp.media`. |
| **Modern Admin UI** | Clean SaaS-inspired settings dashboard with toggle switches, visual layout selectors, and one-click shortcode copy. |
| **Clean Uninstall** | Removes plugin options cleanly on uninstall via `uninstall.php`. |

---

## Installation

### Option 1: WordPress Admin (Recommended)
1. Download the repository as a `.zip` file (or clone into `wp-content/plugins/jec-gallery`).
2. In WordPress Admin, navigate to **Plugins → Add New → Upload Plugin**.
3. Upload the `.zip` archive and click **Activate**.

### Option 2: Git Clone
```bash
cd wp-content/plugins
git clone https://github.com/Samarjitkashyp/jec-gallery.git
```
Then activate **JEC Gallery** from **Plugins** in your WordPress dashboard.

---

## Usage & Shortcodes

### 1. Configure Settings
Open **JEC Gallery** from the WordPress admin left sidebar:
- **Post Types & Editor Integration:** Toggle the post types where the gallery uploader should appear.
- **Frontend Placement:** Choose **Below Content**, **Above Content**, or **Shortcode Only**.
- **Grid & Lightbox Layout:** Select **2**, **3**, or **4** desktop columns.

### 2. Add Images to a Post / CPT
Open any enabled post or CPT in the editor, scroll to the **JEC Gallery** meta box below the editor, and click **Add / Select Images**. Reorder or remove images anytime and save/update the post.

### 3. Shortcode Reference
Use the shortcode anywhere in **Gutenberg**, **Classic Editor**, or **Elementor**:

```text
[jec_gallery]
```

Target a specific post ID or override the column count:

```text
[jec_gallery id="123" columns="4"]
```

| Attribute | Default | Description |
| :--- | :--- | :--- |
| `id` | Current post ID | Post or CPT ID whose gallery should be rendered. |
| `columns` | Plugin setting | Number of desktop columns (`2`, `3`, or `4`). |

---

## Project Structure

```text
jec-gallery/
├── assets/
│   ├── admin.css        # Settings dashboard & meta box styles
│   ├── admin.js         # Shortcode copy & wp.media gallery manager
│   ├── frontend.css     # Responsive grid & lightbox styles
│   └── frontend.js      # Per-post scoped lightbox & keyboard navigation
├── jec-gallery.php      # Core plugin bootstrap, settings API, meta box & rendering
├── readme.txt           # WordPress.org Plugin Directory readme
├── README.md            # GitHub documentation
└── uninstall.php        # Cleanup on plugin uninstall
```

---

## Security & Standards

JEC Gallery follows WordPress VIP / WordPress.org security and coding best practices:
- **Direct Access Guards:** `ABSPATH` and `WP_UNINSTALL_PLUGIN` checks in all PHP entry points.
- **Authorization & Nonces:** `manage_options` and `edit_post` capability checks with `wp_verify_nonce()` on meta saves.
- **Sanitization & Escaping:** Input sanitization via `sanitize_key()`, `absint()`, `wp_unslash()`, and output escaping via `esc_html()`, `esc_attr()`, and `esc_url()`.
- **XSS-Safe DOM Updates:** Safe jQuery node construction in admin and `textContent` / `setAttribute` in frontend lightbox.
- **Full i18n Support:** All user-facing strings are localized under the `jec-gallery` text domain.

---

## Changelog

### 1.0.1
- Added per-post scoped lightbox with Prev/Next controls, captions, slide counter, and keyboard support.
- Enforced 2-column responsive gallery layout on mobile devices.
- Upgraded admin settings page to a modern 2-column UI and moved menu to top-level sidebar.
- Added `readme.txt` and `uninstall.php` for WordPress.org repository compliance.

### 1.0.0
- Initial release.

---

## Author

**Samarjit Kashyp**  
[![LinkedIn](https://img.shields.io/badge/LinkedIn-Connect-0a66c2?style=flat-square&logo=linkedin)](https://www.linkedin.com/in/samarjit-das-542489284/)

---

## License

This project is licensed under the **GPLv2 or later** — see the [GNU General Public License v2.0](https://www.gnu.org/licenses/gpl-2.0.html) for details.
