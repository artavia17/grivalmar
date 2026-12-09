<?php
/**
 * Render del bloque grivalmar/formulario-contacto.
 *
 * Imprime el formulario: los campos (bloques grivalmar/campo-formulario, ya
 * renderizados en $content), la verificación antibots, el campo trampa, el
 * botón y la región del aviso. Lo recibe inc/contacto.php (admin-post.php),
 * que lee los campos y el destino del bloque guardado en la página, no de lo
 * que manda el navegador, y vuelve a validar todo.
 *
 * Sin JavaScript valida el navegador (required, maxlength, pattern); con
 * JavaScript, view.js muestra los avisos debajo de cada campo.
 *
 * @package Grivalmar
 *
 * @var array    $attributes Atributos del bloque.
 * @var string   $content    Campos ya renderizados.
 * @var WP_Block $block      Bloque.
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'grivalmar_contacto_textos' ) ) {
	return;
}

$grivalmar_textos  = grivalmar_contacto_textos( $attributes );
$grivalmar_huella  = grivalmar_contacto_huella( $block->parsed_block );
$grivalmar_limites = grivalmar_contacto_limites();
$grivalmar_desafio = grivalmar_contacto_nuevo_desafio();
$grivalmar_pagina  = get_queried_object_id() ? get_queried_object_id() : get_the_ID();
$grivalmar_prefijo = wp_unique_id( 'grivalmar-contacto-' );
$grivalmar_clase   = 'wp-block-grivalmar-formulario-contacto';

// Aviso al volver de un envío sin JavaScript (?contacto=enviado, =revisar…).
$grivalmar_resultado = isset( $_GET['contacto'] ) ? sanitize_key( wp_unslash( $_GET['contacto'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Solo elige qué aviso mostrar.
$grivalmar_aviso     = grivalmar_contacto_aviso_de_codigo( $grivalmar_resultado, $grivalmar_textos );

$grivalmar_atributos_formulario = get_block_wrapper_attributes(
	array(
		'id'            => 'formulario-' . $grivalmar_huella,
		'action'        => esc_url( admin_url( 'admin-post.php' ) ),
		'method'        => 'post',
		'data-desafio'  => esc_url( rest_url( 'grivalmar/v1/contacto/desafio' ) ),
		'data-mensajes' => wp_json_encode( grivalmar_contacto_avisos() ),
	)
);
?>
<form <?php echo $grivalmar_atributos_formulario; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Lo escapa WordPress. ?>>
	<input type="hidden" name="action" value="<?php echo esc_attr( GRIVALMAR_CONTACTO_ACCION ); ?>">
	<input type="hidden" name="pagina" value="<?php echo esc_attr( (string) $grivalmar_pagina ); ?>">
	<input type="hidden" name="formulario" value="<?php echo esc_attr( $grivalmar_huella ); ?>">
	<input type="hidden" name="desafio" value="<?php echo esc_attr( $grivalmar_desafio['token'] ); ?>">

	<?php // Campo trampa: las personas no lo ven ni lo recorren con el teclado; los robots lo completan. ?>
	<div class="<?php echo esc_attr( $grivalmar_clase . '__trampa' ); ?>" aria-hidden="true">
		<label for="<?php echo esc_attr( $grivalmar_prefijo . '-sitio' ); ?>"><?php esc_html_e( 'No completar este campo', 'grivalmar' ); ?></label>
		<input type="text" id="<?php echo esc_attr( $grivalmar_prefijo . '-sitio' ); ?>" name="sitio_web" value="" tabindex="-1" autocomplete="off">
	</div>

	<div class="<?php echo esc_attr( $grivalmar_clase . '__campos' ); ?>">
		<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Campos renderizados por su bloque (render.php de campo-formulario), que escapa todo. ?>
	</div>

	<?php // Verificación: una suma o resta firmada en el servidor (ver inc/contacto.php). Fija: no es un campo que se pueda quitar. ?>
	<div class="<?php echo esc_attr( $grivalmar_clase . '__campos ' . $grivalmar_clase . '__campos--fijos' ); ?>">
		<div class="<?php echo esc_attr( $grivalmar_clase . '__campo ' . $grivalmar_clase . '__campo--ancho ' . $grivalmar_clase . '__verificacion' ); ?>">
			<label class="<?php echo esc_attr( $grivalmar_clase . '__etiqueta' ); ?>" for="<?php echo esc_attr( $grivalmar_prefijo . '-verificacion' ); ?>">
				<?php
				printf(
					/* translators: %s: operación, por ejemplo "7 + 5". */
					esc_html__( 'Para saber que no eres un robot: ¿cuánto es %s?', 'grivalmar' ),
					'<span class="' . esc_attr( $grivalmar_clase . '__operacion' ) . '">' . esc_html( $grivalmar_desafio['operacion'] ) . '</span>'
				);
				echo '<span class="' . esc_attr( $grivalmar_clase . '__requerido' ) . '" aria-hidden="true">*</span>';
				?>
			</label>
			<input type="text" id="<?php echo esc_attr( $grivalmar_prefijo . '-verificacion' ); ?>" name="verificacion" data-tipo="verificacion" inputmode="numeric" pattern="[0-9]{1,3}" maxlength="<?php echo esc_attr( (string) $grivalmar_limites['verificacion'] ); ?>" autocomplete="off" required>
		</div>
	</div>

	<button type="submit" class="<?php echo esc_attr( $grivalmar_clase . '__enviar wp-element-button' ); ?>"><?php echo esc_html( $grivalmar_textos['textoBoton'] ); ?></button>

	<p class="<?php echo esc_attr( $grivalmar_clase . '__estado' ); ?>" role="status"<?php echo $grivalmar_aviso ? ' data-tipo="' . esc_attr( $grivalmar_aviso['tipo'] ) . '"' : ''; ?>><?php echo $grivalmar_aviso ? esc_html( $grivalmar_aviso['texto'] ) : ''; ?></p>
</form>
