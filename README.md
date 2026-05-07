# Inkraft — WordPress Block Theme

* [Introduction](#introduction)
* [Requirements](#requirements)
* [Installation](#installation)
* [Features](#features)
* [Templates](#templates)
* [Template Parts](#template-parts)
* [Patterns](#patterns)
* [Style Options](#style-options)
* [Colour Roles](#colour-roles)
* [Fonts](#fonts)
* [License](#license)

---

## Introduction

Inkraft is a refined, typographically-focused, translation-ready WordPress block theme built for blogs, essays, newsletters, and editorial publishing. It features full-site editing, style variations, typography, block patterns, wide alignment support, RTL-ready styling, and flexible sidebar/no-sidebar templates.

## Requirements

| Requirement    | Version  |
|----------------|----------|
| WordPress      | ≥ 6.1    |
| PHP            | ≥ 7.2    |
| Tested up to   | 6.9      |

## Installation

1. In WordPress admin panel, go to **Appearance → Themes** and click the Add New button. Copy the `inkraft` folder into `wp-content/themes/`.
2. Click Upload Theme and Choose File, then select the theme's .zip file. Click Install Now.
3. Activate **Inkraft** from **Appearance → Themes**.
4. Customize templates and styles from **Appearance → Editor**.

## Features

- **Full Site Editing** — Fully block-based with template parts, custom templates, and a rich `theme.json` configuration.
- **Style Variations** — 5 style options: default, Blue Grey, Calm Sage, Ink Brown, and Soft Minimal.
- **Typography Variations** — 4 typography options: default, Editorial, Modern Clean, and Warm Humanist.
- **Translation Ready** — Translation-ready strings and `languages/inkraft.pot` scaffold. Compatible with `load_theme_textdomain()` and Loco Translate / WP-CLI.
- **RTL Support** — RTL support via `style-rtl.css`, and RTL-aware CSS
- **Customization Options** — Custom colors, typography scale, spacing scale, shadows, gradients, and layout widths in `theme.json`
- **Logo** — Custom logo support
- **Navigation** — Navigation/menu support via Navigation block and registered primary/footer menu locations
- **Sticky Post** — Featured images and sticky post styling
- **Threaded comments** — Threaded comments support through core Comments blocks
- **Alignments** — Wide and full alignment support
- **Custom Templates** — One-column and two-column/sidebar templates
- **Block Patterns** — Block patterns for header, footer, sidebar, author meta, comments, featured post, and two-column content
- **Block Styles** — Custom block styles for buttons, quotes, images, groups, and lists

## Templates

- `templates/index.html` — Default post loop (fallback) — inherits query from context.
- `templates/home.html` — Dedicated home page with featured + latest posts.
- `templates/front-page.html` — Static homepage.
- `templates/archive.html` — All archive types: category, tag, date, author.  
- `templates/search.html` — Search results with refinement form.
- `templates/404.html` — Friendly 404 with search.
- `templates/page.html` — Standard static page.
- `templates/page-sidebar-left.html` — Single page with sidebar on left
- `templates/page-sidebar-right.html` — Single page with sidebar on right
- `templates/single.html` — Full single post with meta, bio, nav, and comments.
- `templates/single-sidebar-left.html` — Single post page with sidebar on left
- `templates/single-sidebar-right.html` — Single post page with sidebar on right
- `templates/blank.html` — Content only — no header or footer.

## Template Parts

- `parts/header.html`
- `parts/footer.html`
- `parts/sidebar.html`
- `parts/comments.html`

## Patterns

- Header
- Footer
- Centered Footer
- Sidebar
- Blog
- Post Meta
- Comments
- Featured Post Hero
- Two Column Content

## Style Options

- 5 style variations with palettes, gradients, duotones and fonts.
- 4 typography style variations.

## Colour roles

- `base` — main site background
- `base-2` — cards, panels, surfaces
- `contrast` — headings and primary text
- `contrast-2` — body text and secondary readable text
- `contrast-3` — captions, borders, subtle UI text
- `primary` — buttons, links, main action colour
- `primary-hover` — hover state for primary actions
- `secondary` — meta, tags, secondary UI
- `accent` — badges, highlights, decorative emphasis

## Fonts

### Manrope Font
- **Copyright:** 2018 The Manrope Project Authors
- **License:** [SIL Open Font License, 1.1](https://opensource.org/licenses/OFL-1.1)
- **Reference:** https://github.com/sharanda/manrope
- **Source:** https://fonts.google.com/specimen/Manrope

### Source Sans 3 Font
- **Copyright:** 2010-2020 Adobe
- **License:** [SIL Open Font License, 1.1](https://opensource.org/licenses/OFL-1.1)
- **Reference:** https://github.com/adobe-fonts/source-sans
- **Source:** https://fonts.google.com/specimen/Source+Sans+3

### JetBrains Mono Font
- **Copyright:** 2020 The JetBrains Mono Project Authors
- **License:** [SIL Open Font License, 1.1](https://opensource.org/licenses/OFL-1.1)
- **Reference:** https://github.com/JetBrains/JetBrainsMono
- **Source:** https://fonts.google.com/specimen/JetBrains+Mono

### Inter Font
- **Copyright:** 2020 The Inter Project Authors
- **License:** [SIL Open Font License, 1.1](https://opensource.org/licenses/OFL-1.1)
- **Reference:** https://github.com/rsms/inter
- **Source:** https://fonts.google.com/specimen/Inter

### Playfair Display Font
- **Copyright:** 2017 The Playfair Display Project Authors
- **License:** [SIL Open Font License, 1.1](https://opensource.org/licenses/OFL-1.1)
- **Reference:** https://github.com/clauseggers/Playfair-Display
- **Source:** https://fonts.google.com/specimen/Playfair+Display

### Lora Font
- **Copyright:** 2011 The Lora Project Authors
- **License:** [SIL Open Font License, 1.1](https://opensource.org/licenses/OFL-1.1)
- **Reference:** https://github.com/cyrealtype/Lora-Cyrillic
- **Source:** https://fonts.google.com/specimen/Lora

### Fraunces Font
- **Copyright:** 2018 The Fraunces Project Authors
- **License:** [SIL Open Font License, 1.1](https://opensource.org/licenses/OFL-1.1)
- **Reference:** https://github.com/undercasetype/Fraunces
- **Source:** https://fonts.google.com/specimen/Fraunces

---

## License

Inkraft is released under the [GNU General Public License v2 or later](https://www.gnu.org/licenses/gpl-2.0.html).
