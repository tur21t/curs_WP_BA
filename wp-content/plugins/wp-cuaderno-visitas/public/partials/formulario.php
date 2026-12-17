<?php
/**
 * Vista: formulario público y lista de mensajes aprobados.
 *
 * @var array  $mensajes
 * @var string $notice
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="wpcv-public">
	<?php if ( $notice ) : ?>
		<div class="wpcv-notice" role="status"><?php echo esc_html( $notice ); ?></div>
	<?php endif; ?>

	<form id="wpcv-form" class="wpcv-form" method="post">
		<?php wp_nonce_field( 'wpcv_form', 'wpcv_nonce' ); ?>
		<input type="hidden" name="wpcv_enviar" value="1" />

		<p>
			<label for="wpcv_nombre"><?php esc_html_e( 'Tu nombre', 'wp-cuaderno-visitas' ); ?></label>
			<input type="text" id="wpcv_nombre" name="wpcv_nombre" required maxlength="100" />
		</p>

		<p>
			<label for="wpcv_email"><?php esc_html_e( 'Tu email', 'wp-cuaderno-visitas' ); ?></label>
			<input type="email" id="wpcv_email" name="wpcv_email" required maxlength="100" />
		</p>

		<p>
			<label for="wpcv_mensaje"><?php esc_html_e( 'Tu mensaje', 'wp-cuaderno-visitas' ); ?></label>
			<textarea id="wpcv_mensaje" name="wpcv_mensaje" rows="4" required></textarea>
		</p>

		<p>
			<button type="submit" class="wpcv-btn"><?php esc_html_e( 'Enviar mensaje', 'wp-cuaderno-visitas' ); ?></button>
		</p>

		<div id="wpcv-ajax-notice" class="wpcv-notice" style="display:none;" role="status"></div>
	</form>

	<div class="wpcv-lista">
		<h3><?php esc_html_e( 'Mensajes recientes', 'wp-cuaderno-visitas' ); ?></h3>

		<?php if ( empty( $mensajes ) ) : ?>
			<p><?php esc_html_e( 'Sé el primero en dejar un mensaje.', 'wp-cuaderno-visitas' ); ?></p>
		<?php else : ?>
			<?php foreach ( $mensajes as $msg ) : ?>
				<article class="wpcv-mensaje">
					<header>
						<strong><?php echo esc_html( $msg->nombre ); ?></strong>
						<time datetime="<?php echo esc_attr( $msg->creado_en ); ?>">
							<?php echo esc_html( mysql2date( get_option( 'date_format' ), $msg->creado_en ) ); ?>
						</time>
					</header>
					<p><?php echo esc_html( $msg->mensaje ); ?></p>
				</article>
			<?php endforeach; ?>
		<?php endif; ?>
	</div>
</div>
