<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WPCV_Activator {

	public static function activate() {
		self::create_tables();
		self::set_default_options();
		update_option( 'wpcv_db_version', WPCV_VERSION );
	}

	private static function create_tables() {
		global $wpdb;

		$table_name      = $wpdb->prefix . WPCV_TABLE_NAME;
		$charset_collate = $wpdb->get_charset_collate();

		$sql = "CREATE TABLE $table_name (
			id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
			nombre varchar(100) NOT NULL,
			email varchar(100) NOT NULL,
			mensaje text NOT NULL,
			estado varchar(20) NOT NULL DEFAULT 'pendiente',
			creado_en datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
			PRIMARY KEY  (id),
			KEY estado (estado)
		) $charset_collate;";

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		dbDelta( $sql );
	}

	private static function set_default_options() {
		add_option( 'wpcv_moderacion', '1' );
		add_option( 'wpcv_max_mensajes', 100 );
	}
}
