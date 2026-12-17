<?php
/**
 * Vista: lista de mensajes en el admin.
 *
 * @var array  $mensajes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$estados_label = array(
	'pendiente' => __( 'Pendiente', 'wp-cuaderno-visitas' ),
	'aprobado'  => __( 'Aprobado', 'wp-cuaderno-visitas' ),
	'rechazado' => __( 'Rechazado', 'wp-cuaderno-visitas' ),
);
?>
<div class="wrap wpcv-admin">
	<h1><?php esc_html_e( 'Mensajes del Cuaderno de Visitas', 'wp-cuaderno-visitas' ); ?></h1>

	<?php if ( isset( $_GET['wpcv_notice'] ) ) : ?>
		<div class="notice notice-success is-dismissible">
			<p><?php esc_html_e( 'Acción realizada correctamente.', 'wp-cuaderno-visitas' ); ?></p>
		</div>
	<?php endif; ?>

	<?php if ( empty( $mensajes ) ) : ?>
		<p><?php esc_html_e( 'No hay mensajes todavía.', 'wp-cuaderno-visitas' ); ?></p>
	<?php else : ?>
		<table class="wp-list-table widefat fixed striped">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Nombre', 'wp-cuaderno-visitas' ); ?></th>
					<th><?php esc_html_e( 'Email', 'wp-cuaderno-visitas' ); ?></th>
					<th><?php esc_html_e( 'Mensaje', 'wp-cuaderno-visitas' ); ?></th>
					<th><?php esc_html_e( 'Estado', 'wp-cuaderno-visitas' ); ?></th>
					<th><?php esc_html_e( 'Fecha', 'wp-cuaderno-visitas' ); ?></th>
					<th><?php esc_html_e( 'Acciones', 'wp-cuaderno-visitas' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $mensajes as $msg ) : ?>
					<tr>
						<td><?php echo esc_html( $msg->nombre ); ?></td>
						<td><?php echo esc_html( $msg->email ); ?></td>
						<td><?php echo esc_html( wp_trim_words( $msg->mensaje, 15 ) ); ?></td>
						<td>
							<span class="wpcv-estado wpcv-estado--<?php echo esc_attr( $msg->estado ); ?>">
								<?php echo esc_html( $estados_label[ $msg->estado ] ?? $msg->estado ); ?>
							</span>
						</td>
						<td><?php echo esc_html( $msg->creado_en ); ?></td>
						<td class="wpcv-acciones">
							<?php if ( 'aprobado' !== $msg->estado ) : ?>
								<a href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin.php?page=wpcv-mensajes&wpcv_action=aprobar&id=' . $msg->id ), 'wpcv_accion_' . $msg->id ) ); ?>">
									<?php esc_html_e( 'Aprobar', 'wp-cuaderno-visitas' ); ?>
								</a>
							<?php endif; ?>
							<?php if ( 'rechazado' !== $msg->estado ) : ?>
								<a href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin.php?page=wpcv-mensajes&wpcv_action=rechazar&id=' . $msg->id ), 'wpcv_accion_' . $msg->id ) ); ?>">
									<?php esc_html_e( 'Rechazar', 'wp-cuaderno-visitas' ); ?>
								</a>
							<?php endif; ?>
							<a class="wpcv-eliminar" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin.php?page=wpcv-mensajes&wpcv_action=eliminar&id=' . $msg->id ), 'wpcv_accion_' . $msg->id ) ); ?>">
								<?php esc_html_e( 'Eliminar', 'wp-cuaderno-visitas' ); ?>
							</a>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	<?php endif; ?>
</div>
