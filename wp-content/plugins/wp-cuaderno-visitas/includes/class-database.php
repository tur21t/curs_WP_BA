<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WPCV_Database {

	public function __construct() {}

	private function get_table_name() {
		global $wpdb;
		return $wpdb->prefix . WPCV_TABLE_NAME;
	}

	public function insertar_mensaje( $nombre, $email, $mensaje ) {
		global $wpdb;

		if ( $this->contar_mensajes() >= (int) get_option( 'wpcv_max_mensajes', 100 ) ) {
			return new WP_Error( 'limite', __( 'Se alcanzó el límite de mensajes.', 'wp-cuaderno-visitas' ) );
		}

		$moderacion = get_option( 'wpcv_moderacion', '1' );
		$estado     = ( '1' === $moderacion ) ? 'pendiente' : 'aprobado';

		$result = $wpdb->insert(
			$this->get_table_name(),
			array(
				'nombre'  => $nombre,
				'email'   => $email,
				'mensaje' => $mensaje,
				'estado'  => $estado,
			),
			array( '%s', '%s', '%s', '%s' )
		);

		return $result ? $wpdb->insert_id : false;
	}

	public function obtener_mensajes( $estado = '' ) {
		global $wpdb;

		$table = $this->get_table_name();

		if ( $estado ) {
			return $wpdb->get_results(
				$wpdb->prepare(
					"SELECT * FROM {$table} WHERE estado = %s ORDER BY creado_en DESC",
					$estado
				)
			);
		}

		return $wpdb->get_results( "SELECT * FROM {$table} ORDER BY creado_en DESC" ); // phpcs:ignore
	}

	public function obtener_mensajes_publicos() {
		return $this->obtener_mensajes( 'aprobado' );
	}

	public function actualizar_estado( $id, $estado ) {
		global $wpdb;

		$estados_validos = array( 'pendiente', 'aprobado', 'rechazado' );
		if ( ! in_array( $estado, $estados_validos, true ) ) {
			return false;
		}

		return $wpdb->update(
			$this->get_table_name(),
			array( 'estado' => $estado ),
			array( 'id' => $id ),
			array( '%s' ),
			array( '%d' )
		);
	}

	public function eliminar_mensaje( $id ) {
		global $wpdb;

		return $wpdb->delete(
			$this->get_table_name(),
			array( 'id' => $id ),
			array( '%d' )
		);
	}

	public function contar_mensajes() {
		global $wpdb;

		$table = $this->get_table_name();
		return (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table}" ); // phpcs:ignore
	}
}
