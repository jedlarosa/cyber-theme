# Cyber Theme

**Cyber Theme** is a fast, lightweight WordPress Full Site Editing (FSE) Block Theme purpose-built as the official companion theme for the **[Cyber Builder](https://github.com/jedlarosa/cyber-builder)** visual website builder plugin.

## Key Features

- **Theme Options & Native WordPress Customizer (`inc/options.php`, `inc/customizer.php`, `inc/theme-options.php`)**
  - Restores **Appearance → Customize** on WordPress FSE Block Themes with instant `postMessage` live preview.
  - Tabbed **Appearance → Cyber Theme Options** dashboard synced 1:1 with the Customizer via `cyber_theme_options`:
    - Brand Colors (Primary, Secondary, Accent, Surface, Text) & Cyber Builder Global Styles sync
    - Container / Wide Widths, Sticky Header, Frosted Glass Header, Optional Header CTA Button
    - Curated Google Fonts & System Font selector with automatic Google Fonts loading + Base Font Size
    - Blog Archive Grid Columns (1–3), Excerpt Length, Reading Time Badge, Post Meta toggle
    - Dynamic Footer Copyright (`{year}`, `{site}`), Floating Back-to-Top button, Export JSON & Reset to Defaults
- **Required Plugins & ACF Integration (`inc/required-plugins.php`, `inc/acf-compat.php`)**
  - Declares **Cyber Builder** and **Advanced Custom Fields (ACF / ACF Pro)** as required companion plugins with a dismissible admin notice and 1-click Install / Activate buttons.
  - Built-in **ACF Local JSON** (`acf-json/`) and programmatic **Cyber Theme: Page Display Options** field group (Hero Eyebrow, Page Subtitle, Hide Site Header, Hide Site Footer — bindable in Cyber Builder via `ACF Field` Dynamic Tags).
- **Native Cyber Builder Integration (`inc/cyber-builder-compat.php`)**
  - Declares `cyber-builder` theme support (`theme-builder`, `global-tokens`, `full-width-canvas`).
  - Uses standard FSE `header` and `footer` template parts so Cyber Builder's `BlockThemeBridge` seamlessly replaces site headers, footers, Single, Archive, Search, and 404 templates whenever published.
  - Synchronizes Cyber Builder Global Design System variables (`--cb-color-*`, `--cb-font-*`) with WordPress `theme.json` design tokens.
  - Zero-conflict base CSS ensures true 1:1 WYSIWYG parity inside the Cyber Builder canvas iframe.
  - Cleanly handles Cyber Builder's **Default Theme**, **Full Width**, **Blank Canvas**, and **Hide Theme Page Title** layouts.
- **WordPress Full Site Editing (`theme.json` v3)**
  - Fluid typography scale, 1200px content / 1440px wide container widths (matching Cyber Builder defaults), custom shadows, and spacing tokens.
  - **3 Built-in Style Variations**: Cyber Light (default), **Cyber Midnight** (dark mode), and **Emerald Editorial**.
  - **3 Custom Page Templates**: `Page (No Title)`, `Full Width (Cyber Builder Ready)`, and `Blank Canvas`.
  - **5 Block Patterns**: Cyber Hero Banner, 3-Column Feature Cards, Call to Action Banner, plus translatable 404 and No Results patterns.
- **Lightweight & Accessible**
  - Zero JavaScript bloat on the frontend.
  - Keyboard `:focus-visible` rings, skip-link styling, semantic HTML5 landmarks, and full i18n (`cyber-theme` text domain).

## Directory Structure

```text
cyber-theme/
├── style.css                    # Theme header & lightweight base styles
├── theme.json                   # WordPress FSE v3 global design tokens & templates metadata
├── functions.php                # Theme bootstrap
├── screenshot.png               # 1200x900 Appearance → Themes preview
├── inc/
│   ├── setup.php                # Theme supports & pattern categories
│   ├── assets.php               # Enqueues theme CSS & conditional Cyber Builder CSS
│   └── cyber-builder-compat.php # Token sync, body classes & Appearance → Cyber Theme page
├── assets/css/
│   └── cyber-builder.css        # Loaded only when Cyber Builder plugin is active
├── parts/
│   ├── header.html              # Sticky glass header (overridable via CB Theme Builder)
│   └── footer.html              # 3-column responsive footer (overridable via CB Theme Builder)
├── templates/                   # Complete FSE template hierarchy + 3 custom page templates
├── styles/                      # Style variations (midnight.json, emerald-editorial.json)
├── patterns/                    # Translatable block patterns
└── tests/
    └── VerifyTheme.php          # WordPress integration verification script
```

## Installation

1. Place the `cyber-theme` folder in `wp-content/themes/cyber-theme`.
2. In WordPress Admin, go to **Appearance → Themes** and activate **Cyber Theme**.
3. (Recommended) Activate the **Cyber Builder** plugin to unlock the visual drag-and-drop editor, starter sections, and Theme Builder.
4. Visit **Appearance → Cyber Theme** for quick links to Cyber Builder, Theme Builder, and the WordPress Site Editor.

## Verification

Run the automated WordPress integration test from the theme directory:

```bash
php tests/VerifyTheme.php
```

## License

GNU General Public License v2.0 or later — see [LICENSE](LICENSE).
