<?php
/**
 * WordPress front controller, deliberately NOT index.php.
 *
 * Copy to the docroot alongside the legacy index.php.
 *
 * WHY A SECOND LOADER
 * ───────────────────
 * The usual "WordPress in a subdirectory" setup replaces the docroot index.php
 * with this. Here that would hand WordPress the home page on day one, together
 * with every URL, in a single irreversible-feeling step.
 *
 * Keeping it as its own file splits that into two independent levers:
 *
 *   .htaccess  decides which PATHS go to WordPress   (one line per path)
 *   index.php  decides who owns the HOME PAGE        (untouched for now)
 *
 * So URLs move across one at a time while the legacy home page, and everything
 * not explicitly listed, carries on exactly as before. When WordPress is ready to
 * own the home page too, the last step is to overwrite index.php with this file's
 * contents — a change of one file, by then the only thing left.
 */

define('WP_USE_THEMES', true);

require __DIR__ . '/wordpress/wp-blog-header.php';
