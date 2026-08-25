# Academy Edu

A WordPress theme for K-12 academies covering grades 5–12. Built with an object-oriented PHP architecture and full adherence to WordPress coding standards — no page builders, no bundled premium upsells, no third-party tracking.

![Academy Edu screenshot](screenshot.png)

## Features

- Custom front page with grade-band program cards (5–6, 7–8, 9–10, 11–12)
- Customizer panel: hero text, admissions CTA link, contact info, accent color
- Two widget areas (primary sidebar, footer)
- Custom `Walker_Nav_Menu` with ARIA attributes
- Custom logo / custom header image support
- Translation-ready (`mmg-academy-edu` text domain)
- Zero external dependencies — no build step required to run it

## Architecture

The theme avoids a flat `functions.php` full of loose functions. Instead, each concern is its own class under `inc/`, coordinated by one singleton bootstrap:

```
inc/
├── class-theme.php             # singleton controller, wires everything up
├── class-setup.php             # theme supports, menus, image sizes
├── class-assets.php            # enqueue CSS/JS
├── class-widgets.php           # sidebars
├── class-customizer.php        # Customizer settings
└── class-walker-nav-menu.php   # accessible nav menu markup
```

`functions.php` only registers an autoloader and boots `Academy_Edu_Theme::instance()` — no business logic lives there.

## Requirements

- WordPress 6.0+
- PHP 7.4+

## Installation

### From this repo

1. Download the repo as a ZIP (Code → Download ZIP), or clone it.
2. If you cloned it, zip the `mmg-academy-edu` folder itself before uploading (WordPress expects a single zipped theme folder).
3. In wp-admin: **Appearance → Themes → Add New → Upload Theme**, choose the zip, install, activate.
4. Configure branding and content under **Appearance → Customize → Academy Edu Settings**.
5. Assign menus under **Appearance → Menus** (Primary + Footer locations).
6. Add widgets under **Appearance → Widgets**.

### For local development

```bash
git clone https://github.com/mmgujjar13/mmg-academy-edu.git
```

Symlink or copy the `mmg-academy-edu` folder into `wp-content/themes/` of a local WordPress install.

## Customizing grade bands

The homepage grade cards are generated from a filterable array, so you don't need to edit `front-page.php` to change them:

```php
add_filter( 'academy_edu_grade_bands', function( $bands ) {
    // Return your own array of [ 'grades' => ..., 'label' => ..., 'text' => ... ].
    return $bands;
} );
```

## Contributing

Issues and pull requests are welcome. Please keep new code consistent with [WordPress PHP Coding Standards](https://developer.wordpress.org/coding-standards/wordpress-coding-standards/) — running [PHPCS with WPCS](https://github.com/WordPress/WordPress-Coding-Standards) before opening a PR is appreciated.

## License

GPLv2 or later — see [LICENSE](LICENSE). Free to use, modify, and redistribute under those terms.
