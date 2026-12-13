<?php
/**
 * Plugin Name:       Total SEO (Demo)
 * Description:       DEMO: reduced features, works for 14 days after the first run. Lightweight, modular SEO for WordPress: meta tags, Open Graph, sitemap, robots.txt, 301 redirects, schema, content analysis and optional AI. Add-ons: Speed, Cookies, Shop and Tools.
 * Version:           0.18.0
 * Requires at least: 6.0
 * Requires PHP:      8.0
 * Plugin URI:        https://mintuicion.com
 * Author:            Juan Jiménez-Castellanos Carmona (Mintuicion)
 * Author URI:        https://mintuicion.com
 * License:           Evaluation use only (see LICENSE)
 * Text Domain:       total-seo
 * Domain Path:       /languages
 *
 * @package TotalSEO
 */

defined( 'ABSPATH' ) || exit;

if ( defined( 'TSEO_VERSION' ) ) {
	// Another copy (for example the complete bundle) is already active: do not load a second one.
	add_action(
		'admin_notices',
		static function (): void {
			echo '<div class="notice notice-warning"><p>' . esc_html__( 'Total SEO is already active from another folder (for example the complete bundle). Deactivate one of them.', 'total-seo' ) . '</p></div>';
		}
	);
	return;
}

define( 'TSEO_VERSION', '0.18.0' );
define( 'TSEO_DB_VERSION', '5' );
define( 'TSEO_FILE', __FILE__ );
define( 'TSEO_DIR', plugin_dir_path( __FILE__ ) );
define( 'TSEO_URL', plugin_dir_url( __FILE__ ) );

if ( ! class_exists( 'TotalSEO\Loader', false ) ) {
	require __DIR__ . '/src/Loader.php';
}
TotalSEO\Loader::add( __DIR__ . '/src/' );
TotalSEO\Demo::init( array( 'schema', 'ai', 'autopilot', 'google', 'links', 'indexnow', 'hreflang', 'contenttools' ), array( 'import' ) );

register_activation_hook( __FILE__, array( 'TotalSEO\\Installer', 'activate' ) );
register_deactivation_hook( __FILE__, array( 'TotalSEO\\Installer', 'deactivate' ) );

add_action(
	'plugins_loaded',
	static function (): void {
		( new TotalSEO\Plugin() )->boot();
	}
);
