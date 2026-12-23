<?php
/**
 * Single Provider Therapy theme bootstrap.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ANNEFPUGH_VERSION', wp_get_theme( get_template() )->get( 'Version' ) ); // From style.css, so the two can't drift.

// Hardening + spam protection, shared unchanged across themes (inc/site-guard/README.md).
require_once get_template_directory() . '/inc/site-guard/site-guard.php';
add_theme_support(
	'site-guard',
	array(
		'blog'          => false, // No category/tag/date archives or post feeds.
		'comments'      => false, // Comments closed everywhere.
		'legacy_option' => 'annefpugh_spam_protection', // Spam-protection keys saved before Site Guard.
	)
);

foreach ( array( 'template-functions', 'setup', 'post-types', 'customizer', 'custom-css', 'contact-form', 'schema', 'admin-practice-info', 'admin-service-order' ) as $annefpugh_file ) {
	require get_template_directory() . '/inc/' . $annefpugh_file . '.php';
}
