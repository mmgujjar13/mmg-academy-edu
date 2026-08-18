=== MMG Academy Edu ===
Contributors: mmgujjar13
Requires at least: 6.0
Tested up to: 7.0
Requires PHP: 7.4
Version: 1.0.7
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Tags: education, blog, one-column, two-columns, right-sidebar, custom-logo, custom-menu, featured-images, threaded-comments, translation-ready, block-styles, wide-blocks

MMG Academy Edu WordPress Theme, Copyright 2026 Mukesh Gujjar
MMG Academy Edu is distributed under the terms of the GNU GPL v2 (or later)

A clean, accessible theme for K-12 academies serving grades 5 through 12, built with an object-oriented codebase and full WordPress coding-standards compliance.

== Description ==

Academy Edu is a general-purpose education theme designed for schools and academies covering middle school and high school (grades 5-12). The homepage highlights grade-band programs (5-6, 7-8, 9-10, 11-12), an admissions call-to-action, and latest news, while inner pages use a clean card-based layout suited to announcements, staff bios, and academic department pages.

The theme's PHP is organized around a small set of single-responsibility classes (setup, assets, widgets, customizer, nav walker) coordinated by one singleton bootstrap class, rather than a flat pile of functions in functions.php. All output is escaped, all input is sanitized, and all user-facing strings are translatable.

Features:

* Custom front page template with grade-band program cards
* Customizer panel for hero text, admissions button, contact info, and accent color
* Two widget areas (sidebar + footer)
* Custom nav walker with ARIA attributes
* Custom logo, custom header image, and post thumbnail support
* Translation-ready (text domain: mmg-academy-edu)
* No tracking, no third-party calls, no bundled premium upsells

== Installation ==

1. In your WordPress admin, go to Appearance > Themes > Add New > Upload Theme.
2. Choose the mmg-academy-edu.zip file and click Install Now.
3. Activate the theme.
4. Go to Appearance > Customize > Academy Edu Settings to set your hero text, admissions link, and contact info.
5. Go to Appearance > Menus to assign a Primary Menu and Footer Menu.
6. Go to Appearance > Widgets to add widgets to the Primary Sidebar and Footer Widgets areas.

== Frequently Asked Questions ==

= Does this theme support the block editor / full site editing? =
It supports the block editor (Gutenberg) with wide-alignment and editor-style support. It is a classic (non-FSE) theme, not a block theme.

= Can I use it for a school with a different grade range? =
Yes. The grade bands shown on the front page are generated through a PHP filter (`mmg_academy_edu_grade_bands`), so a child theme or small snippet plugin can relabel or add bands without editing core template files.

= Is it translation ready? =
Yes, all strings use the `mmg-academy-edu` text domain and the theme loads a .mo/.po file from the /languages directory if present.

== Changelog ==

= 1.0.7 =
* Added an explicit copyright and license notice to readme.txt (previously only the License/License URI header fields were present, no prose statement).

= 1.0.6 =
* Removed the theme homepage URL header field — the wordpress.org submission scanner requires it absent, even when pointed at wordpress.org itself, which is what triggered the "reserved for default and bundled themes" rejection.
* Tested up to now lists a major version only (7.0), not a patch version.

= 1.0.5 =
* Replaced the screenshot with an actual browser render of the theme's real style.css and markup (previous version was a hand-drawn mockup, flagged in review).

= 1.0.4 =
* Fixed skip-link overlapping the WP admin bar when logged in.
* Submenus are now visible on keyboard focus, not just mouse hover (:focus-within).
* Replaced the screenshot with a real render of the theme's actual markup and CSS.
* Fixed long post/page titles causing horizontal overflow.
* front-page.php now respects Settings > Reading: shows the standard post index when "Your latest posts" is selected, and uses an isolated query (instead of the corrupted main query) for the "Latest News" section when a static front page is assigned. The assigned front page's own editor content is now also rendered.
* Bumped Tested up to: 7.0.1.

= 1.0.3 =
* Added, then later removed, a theme homepage URL header field (see 1.0.6) after conflicting guidance between the Theme Check plugin and the submission scanner.

= 1.0.2 =
* Renamed all PHP classes, functions, hooks, and constants to a unique mmg_academy_edu / MMG_Academy_Edu / MMG_ACADEMY_EDU prefix (previously mismatched the theme slug).
* Added visible keyboard-focus states for links, nav items, buttons, and form fields.
* Removed development-only files (.github, .gitignore) from the distributed package.

= 1.0.1 =
* Renamed theme/text-domain to mmg-academy-edu to match the theme slug.
* Removed the non-default theme homepage URL header field.
* Added explicit GPL copyright notice block.
* Removed unofficial "e-learning" tag.
* Added custom-background support, add_editor_style(), register_block_style(), register_block_pattern().
* Added tag display on single posts and core CSS classes (.wp-caption, .gallery-caption, .sticky, .bypostauthor).

= 1.0.0 =
* Initial release.

== Credits ==

* Based on WordPress core theme-development APIs only; no third-party libraries bundled.
* Icons/screenshot: replace placeholder screenshot.png with your own 1200x900 screenshot before distribution.
