<?php
/**
 * Limpieza al eliminar el plugin.
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

global $wpdb;

$table_name = $wpdb->prefix . 'wpcv_mensajes';
$wpdb->query( "DROP TABLE IF EXISTS {$table_name}" ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared

delete_option( 'wpcv_db_version' );
delete_option( 'wpcv_moderacion' );
delete_option( 'wpcv_max_mensajes' );
