<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WPCV_Deactivator {

	public static function deactivate() {
		wp_clear_scheduled_hook( 'wpcv_limpiar_mensajes_antiguos' );
	}
}
