<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WPCV_Public {

	private $database;
	private $notice = '';

	public function __construct() {
		$this->database = new WPCV_Database();

		add_shortcode( 'cuaderno_visitas', array( $this, 'render_shortcode' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'registrar_assets' ) );
		add_action( 'template_redirect', array( $this, 'procesar_formulario' ) );

		add_action( 'wp_ajax_wpcv_enviar_mensaje', array( $this, 'ajax_enviar_mensaje' ) );
		add_action( 'wp_ajax_nopriv_wpcv_enviar_mensaje', array( $this, 'ajax_enviar_mensaje' ) );
	}

	public function registrar_assets() {
		wp_register_style(
			'wpcv-public',
			WPCV_PLUGIN_URL . 'public/css/public.css',
			array(),
			WPCV_VERSION
		);

		wp_register_script(
			'wpcv-public',
			WPCV_PLUGIN_URL . 'public/js/public.js',
			array(),
			WPCV_VERSION,
			true
		);

		wp_localize_script(
			'wpcv-public',
			'wpcvAjax',
			array(
				'url'    => admin_url( 'admin-ajax.php' ),
				'nonce'  => wp_create_nonce( 'wpcv_ajax' ),
				'i18n'   => array(
					'enviando' => __( 'Enviando...', 'wp-cuaderno-visitas' ),
					'error'    => __( 'Error al enviar el mensaje.', 'wp-cuaderno-visitas' ),
				),
			)
		);
	}

	public function procesar_formulario() {
		if ( 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) ) {
			return;
		}

		if ( ! isset( $_POST['wpcv_enviar'] ) ) {
			return;
		}

		$resultado = $this->validar_y_guardar( $_POST );
		if ( is_wp_error( $resultado ) ) {
			$this->notice = $resultado->get_error_message();
		} else {
			$this->notice = __( '¡Mensaje enviado correctamente!', 'wp-cuaderno-visitas' );
		}
	}

	private function validar_y_guardar( $data ) {
		if ( ! isset( $data['wpcv_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $data['wpcv_nonce'] ) ), 'wpcv_form' ) ) {
			return new WP_Error( 'nonce', __( 'Sesión no válida. Recarga la página.', 'wp-cuaderno-visitas' ) );
		}

		$nombre  = sanitize_text_field( wp_unslash( $data['wpcv_nombre'] ?? '' ) );
		$email   = sanitize_email( wp_unslash( $data['wpcv_email'] ?? '' ) );
		$mensaje = sanitize_textarea_field( wp_unslash( $data['wpcv_mensaje'] ?? '' ) );

		if ( empty( $nombre ) || empty( $email ) || empty( $mensaje ) ) {
			return new WP_Error( 'campos', __( 'Todos los campos son obligatorios.', 'wp-cuaderno-visitas' ) );
		}

		if ( ! is_email( $email ) ) {
			return new WP_Error( 'email', __( 'El email no es válido.', 'wp-cuaderno-visitas' ) );
		}

		$result = $this->database->insertar_mensaje( $nombre, $email, $mensaje );

		if ( is_wp_error( $result ) ) {
			return $result;
		}

		if ( ! $result ) {
			return new WP_Error( 'db', __( 'No se pudo guardar el mensaje.', 'wp-cuaderno-visitas' ) );
		}

		return true;
	}

	public function ajax_enviar_mensaje() {
		check_ajax_referer( 'wpcv_ajax', 'nonce' );

		$resultado = $this->validar_y_guardar( $_POST );

		if ( is_wp_error( $resultado ) ) {
			wp_send_json_error( array( 'message' => $resultado->get_error_message() ) );
		}

		wp_send_json_success( array(
			'message' => __( '¡Mensaje enviado correctamente!', 'wp-cuaderno-visitas' ),
		) );
	}

	public function render_shortcode() {
		wp_enqueue_style( 'wpcv-public' );
		wp_enqueue_script( 'wpcv-public' );

		$mensajes = $this->database->obtener_mensajes_publicos();
		$notice   = $this->notice;

		ob_start();
		include WPCV_PLUGIN_DIR . 'public/partials/formulario.php';
		return ob_get_clean();
	}
}
