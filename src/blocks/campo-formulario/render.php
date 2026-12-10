<?php
/**
 * Render del bloque grivalmar/campo-formulario: un campo del Formulario de
 * contacto.
 *
 * El campo se normaliza con grivalmar_contacto_campo_normalizado()
 * (inc/contacto.php), lo mismo que usa el servidor al recibir el envío: tipo,
 * nombre, largo máximo, opciones y si es obligatorio salen de ahí.
 *
 * El valor viaja como campos[<nombre>]. Los obligatorios llevan `required`
 * y un asterisco (decorativo: el `required` es lo que leen los lectores de
 * pantalla). Los de texto tienen `maxlength`, y el correo, el teléfono y el
 * número, su formato (`pattern`). `data-tipo` le dice a view.js qué regla usar.
 *
 * Valor inicial (09/12/2026): si la dirección trae ?<nombre>=<valor>, el campo
 * aparece con eso elegido o escrito (grivalmar_contacto_valor_inicial(), en
 * inc/contacto.php). Lo usan los botones que llevan a Contacto con el tipo de
 * consulta ya elegido.
 *
 * @package Grivalmar
 *
 * @var array $attributes Atributos del bloque.
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'grivalmar_contacto_campo_normalizado' ) ) {
	return;
}

$grivalmar_campo = grivalmar_contacto_campo_normalizado( $attributes );

// Una lista sin opciones no se muestra (tampoco se valida).
if ( null === $grivalmar_campo ) {
	return;
}

$grivalmar_clase   = 'wp-block-grivalmar-formulario-contacto';
$grivalmar_tipo    = $grivalmar_campo['tipo'];
$grivalmar_id      = wp_unique_id( 'grivalmar-campo-' );
$grivalmar_inicial = function_exists( 'grivalmar_contacto_valor_inicial' ) ? grivalmar_contacto_valor_inicial( $grivalmar_campo ) : '';

$grivalmar_clases = $grivalmar_clase . '__campo';
if ( $grivalmar_campo['completo'] ) {
	$grivalmar_clases .= ' ' . $grivalmar_clase . '__campo--ancho';
}
if ( 'casilla' === $grivalmar_tipo ) {
	$grivalmar_clases .= ' ' . $grivalmar_clase . '__campo--casilla';
}

// Formato de los tipos que lo tienen: el mismo que valida el servidor.
$grivalmar_formatos = array(
	'correo'   => array( '[^@\s]+@[^@\s]+\.[A-Za-z]{2,}', 'email' ),
	'telefono' => array( '[0-9+\(\)\-.\s]*', 'tel' ),
	'numero'   => array( '[0-9]*', 'numeric' ),
);
$grivalmar_html_tipo = array(
	'correo'   => 'email',
	'telefono' => 'tel',
);

$grivalmar_asterisco = $grivalmar_campo['obligatorio'] ? '<span class="' . esc_attr( $grivalmar_clase . '__requerido' ) . '" aria-hidden="true">*</span>' : '';
$grivalmar_etiqueta  = esc_html( $grivalmar_campo['etiqueta'] ) . $grivalmar_asterisco;

// Atributos comunes a todos los controles.
$grivalmar_comunes = sprintf(
	'id="%1$s" name="%2$s" data-tipo="%3$s"%4$s',
	esc_attr( $grivalmar_id ),
	esc_attr( 'campos[' . $grivalmar_campo['nombre'] . ']' ),
	esc_attr( $grivalmar_tipo ),
	$grivalmar_campo['obligatorio'] ? ' required' : ''
);
if ( '' !== $grivalmar_campo['autocompletar'] && 'casilla' !== $grivalmar_tipo ) {
	$grivalmar_comunes .= ' autocomplete="' . esc_attr( $grivalmar_campo['autocompletar'] ) . '"';
}
if ( $grivalmar_campo['maximo'] ) {
	$grivalmar_comunes .= ' maxlength="' . esc_attr( (string) $grivalmar_campo['maximo'] ) . '"';
}
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => $grivalmar_clases ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Lo escapa WordPress. ?>>
	<?php if ( 'casilla' === $grivalmar_tipo ) : ?>
		<label class="<?php echo esc_attr( $grivalmar_clase . '__casilla' ); ?>" for="<?php echo esc_attr( $grivalmar_id ); ?>">
			<input type="checkbox" value="1" <?php checked( '1', $grivalmar_inicial ); ?> <?php echo $grivalmar_comunes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escapado al armarlo. ?>>
			<span class="<?php echo esc_attr( $grivalmar_clase . '__etiqueta' ); ?>"><?php echo $grivalmar_etiqueta; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escapado al armarlo. ?></span>
		</label>
	<?php else : ?>
		<label class="<?php echo esc_attr( $grivalmar_clase . '__etiqueta' ); ?>" for="<?php echo esc_attr( $grivalmar_id ); ?>"><?php echo $grivalmar_etiqueta; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escapado al armarlo. ?></label>
		<?php if ( 'lista' === $grivalmar_tipo ) : ?>
			<span class="<?php echo esc_attr( $grivalmar_clase . '__selector' ); ?>">
				<select <?php echo $grivalmar_comunes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escapado al armarlo. ?>>
					<?php if ( ! $grivalmar_campo['obligatorio'] ) : ?>
						<option value=""><?php echo esc_html( '—' ); ?></option>
					<?php endif; ?>
					<?php foreach ( $grivalmar_campo['opciones'] as $grivalmar_opcion ) : ?>
						<option value="<?php echo esc_attr( $grivalmar_opcion ); ?>"<?php selected( $grivalmar_opcion, $grivalmar_inicial ); ?>><?php echo esc_html( $grivalmar_opcion ); ?></option>
					<?php endforeach; ?>
				</select>
			</span>
		<?php elseif ( 'textoLargo' === $grivalmar_tipo ) : ?>
			<textarea rows="5" <?php echo $grivalmar_comunes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escapado al armarlo. ?>><?php echo esc_textarea( $grivalmar_inicial ); ?></textarea>
		<?php else : ?>
			<input
				type="<?php echo esc_attr( isset( $grivalmar_html_tipo[ $grivalmar_tipo ] ) ? $grivalmar_html_tipo[ $grivalmar_tipo ] : 'text' ); ?>"
				<?php echo $grivalmar_comunes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escapado al armarlo. ?>
				<?php if ( '' !== $grivalmar_inicial ) : ?>
					value="<?php echo esc_attr( $grivalmar_inicial ); ?>"
				<?php endif; ?>
				<?php if ( isset( $grivalmar_formatos[ $grivalmar_tipo ] ) ) : ?>
					pattern="<?php echo esc_attr( $grivalmar_formatos[ $grivalmar_tipo ][0] ); ?>"
					inputmode="<?php echo esc_attr( $grivalmar_formatos[ $grivalmar_tipo ][1] ); ?>"
				<?php endif; ?>
			>
		<?php endif; ?>
	<?php endif; ?>
</div>
