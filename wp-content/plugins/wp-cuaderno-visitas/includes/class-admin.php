<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WPCV_Admin {

	private $database;

	public function __construct() {
		$this->database = new WPCV_Database();

		add_action( 'admin_menu', array( $this, 'registrar_menu' ) );
		add_action( 'admin_init', array( $this, 'procesar_acciones' ) );
		add_action( 'admin_init', array( $this, 'registrar_ajustes' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'cargar_assets' ) );
	}

	public function registrar_menu() {
		add_menu_page(
			__( 'Cuaderno de Visitas', 'wp-cuaderno-visitas' ),
			__( 'Cuaderno de Visitas', 'wp-cuaderno-visitas' ),
			'manage_options',
			'wpcv-mensajes',
			array( $this, 'render_lista' ),
			'dashicons-book-alt',
			26
		);

		add_submenu_page(
			'wpcv-mensajes',
			__( 'Mensajes', 'wp-cuaderno-visitas' ),
			__( 'Mensajes', 'wp-cuaderno-visitas' ),
			'manage_options',
			'wpcv-mensajes',
			array( $this, 'render_lista' )
		);

		add_submenu_page(
			'wpcv-mensajes',
			__( 'Ajustes', 'wp-cuaderno-visitas' ),
			__( 'Ajustes', 'wp-cuaderno-visitas' ),
			'manage_options',
			'wpcv-ajustes',
			array( $this, 'render_ajustes' )
		);
	}

	public function registrar_ajustes() {
		register_setting(
			'wpcv_ajustes',
			'wpcv_moderacion',
			array(
				'type'              => 'string',
				'sanitize_callback' => array( $this, 'sanitizar_checkbox' ),
				'default'           => '1',
			)
		);

		register_setting(
			'wpcv_ajustes',
			'wpcv_max_mensajes',
			array(
				'type'              => 'integer',
				'sanitize_callback' => 'absint',
				'default'           => 100,
			)
		);
	}

	public function sanitizar_checkbox( $value ) {
		return '1' === $value ? '1' : '0';
	}

	public function procesar_acciones() {
		if ( ! isset( $_GET['page'] ) || 'wpcv-mensajes' !== $_GET['page'] ) {
			return;
		}

		if ( ! isset( $_GET['wpcv_action'], $_GET['id'], $_GET['_wpnonce'] ) ) {
			return;
		}

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Sin permisos.', 'wp-cuaderno-visitas' ) );
		}

		$id     = absint( $_GET['id'] );
		$action = sanitize_text_field( wp_unslash( $_GET['wpcv_action'] ) );
		$nonce  = sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) );

		if ( ! wp_verify_nonce( $nonce, 'wpcv_accion_' . $id ) ) {
			wp_die( esc_html__( 'Nonce inválido.', 'wp-cuaderno-visitas' ) );
		}

		switch ( $action ) {
			case 'aprobar':
				$this->database->actualizar_estado( $id, 'aprobado' );
				break;
			case 'rechazar':
				$this->database->actualizar_estado( $id, 'rechazado' );
				break;
			case 'eliminar':
				$this->database->eliminar_mensaje( $id );
				break;
		}

		wp_safe_redirect( admin_url( 'admin.php?page=wpcv-mensajes&wpcv_notice=ok' ) );
		exit;
	}

	public function cargar_assets( $hook ) {
		if ( strpos( $hook, 'wpcv-' ) === false ) {
			return;
		}

		wp_enqueue_style(
			'wpcv-admin',
			WPCV_PLUGIN_URL . 'admin/css/admin.css',
			array(),
			WPCV_VERSION
		);

		wp_enqueue_script(
			'wpcv-admin',
			WPCV_PLUGIN_URL . 'admin/js/admin.js',
			array(),
			WPCV_VERSION,
			true
		);
	}

	public function render_lista() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$mensajes = $this->database->obtener_mensajes();

		include WPCV_PLUGIN_DIR . 'admin/partials/lista-mensajes.php';
	}

	public function render_ajustes() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$moderacion   = get_option( 'wpcv_moderacion', '1' );
		$max_mensajes = get_option( 'wpcv_max_mensajes', 100 );
		?>
		<div class="wrap wpcv-admin">
			<h1><?php esc_html_e( 'Ajustes del Cuaderno de Visitas', 'wp-cuaderno-visitas' ); ?></h1>
			<form method="post" action="options.php">
				<?php settings_fields( 'wpcv_ajustes' ); ?>
				<table class="form-table">
					<tr>
						<th scope="row"><?php esc_html_e( 'Moderación', 'wp-cuaderno-visitas' ); ?></th>
						<td>
							<label>
								<input type="checkbox" name="wpcv_moderacion" value="1" <?php checked( $moderacion, '1' ); ?> />
								<?php esc_html_e( 'Los mensajes requieren aprobación del administrador', 'wp-cuaderno-visitas' ); ?>
							</label>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Máximo de mensajes', 'wp-cuaderno-visitas' ); ?></th>
						<td>
							<input type="number" name="wpcv_max_mensajes" value="<?php echo esc_attr( $max_mensajes ); ?>" min="1" max="10000" class="small-text" />
						</td>
					</tr>
				</table>
				<?php submit_button(); ?>
			</form>
		</div>
		<?php
	}
}
