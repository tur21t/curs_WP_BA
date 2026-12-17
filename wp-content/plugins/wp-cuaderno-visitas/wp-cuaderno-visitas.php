<?php
/**
 * Plugin Name:       Cuaderno de Visitas
 * Plugin URI:        https://ejemplo.com/cuaderno-visitas
 * Description:       Permite a los visitantes dejar mensajes y al admin gestionarlos.
 * Version:           1.0.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Ejercicio WP
 * Author URI:        https://ejemplo.com
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       wp-cuaderno-visitas
 * Domain Path:       /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'WPCV_VERSION', '1.0.0' );
define( 'WPCV_PLUGIN_FILE', __FILE__ );
define( 'WPCV_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'WPCV_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'WPCV_TABLE_NAME', 'wpcv_mensajes' );

require_once WPCV_PLUGIN_DIR . 'includes/class-activator.php';
require_once WPCV_PLUGIN_DIR . 'includes/class-deactivator.php';

register_activation_hook( WPCV_PLUGIN_FILE, array( 'WPCV_Activator', 'activate' ) );
register_deactivation_hook( WPCV_PLUGIN_FILE, array( 'WPCV_Deactivator', 'deactivate' ) );

/**
 * Inicializa el plugin.
 */
function wpcv_init() {
	load_plugin_textdomain(
		'wp-cuaderno-visitas',
		false,
		dirname( plugin_basename( WPCV_PLUGIN_FILE ) ) . '/languages'
	);

	require_once WPCV_PLUGIN_DIR . 'includes/class-database.php';
	require_once WPCV_PLUGIN_DIR . 'includes/class-admin.php';
	require_once WPCV_PLUGIN_DIR . 'includes/class-public.php';

	new WPCV_Database();
	new WPCV_Admin();
	new WPCV_Public();
}
add_action( 'plugins_loaded', 'wpcv_init' );
