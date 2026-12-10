<?php
/**
 * Render del bloque grivalmar/hero.
 *
 * Estructura:
 *   <section class="wp-block-grivalmar-hero is-contexto-oscuro …">
 *     <picture> fondo por dispositivo (prioritario: es lo primero que se ve)
 *     <span> capa de color de la paleta, con su opacidad
 *     <div class="…__contenido"> las cuatro zonas (InnerBlocks)
 *   </section>
 *
 * @package Grivalmar
 *
 * @var array  $attributes Atributos del bloque.
 * @var string $content    HTML de los bloques internos.
 */

defined( 'ABSPATH' ) || exit;

// Fondo: siempre prioritario (eager + fetchpriority="high") y decorativo (alt vacío).
$grivalmar_fondo = grivalmar_responsive_picture(
	isset( $attributes['imagen'] ) ? $attributes['imagen'] : array(),
	array(
		'sizes'     => '100vw',
		'tamano'    => 'grivalmar-hero',
		'prioridad' => true,
		'fondo'     => true,
	)
);

// Capa: un color de la paleta (por su slug) y la opacidad de 0 a 100.
$grivalmar_capa_color    = isset( $attributes['capaColor'] ) ? sanitize_html_class( $attributes['capaColor'] ) : '';
$grivalmar_capa_opacidad = isset( $attributes['capaOpacidad'] ) ? max( 0, min( 100, (int) $attributes['capaOpacidad'] ) ) : 70;

// Diseño: "portada" (por defecto), "producto" o "pagina" (ver edit.js y
// style.scss).
$grivalmar_diseno = isset( $attributes['diseno'] ) && in_array( $attributes['diseno'], array( 'producto', 'pagina' ), true ) ? $attributes['diseno'] : 'portada';

// Animación de entrada (fundido corto del contenido): style.scss.
$grivalmar_clases = 'is-contexto-oscuro is-diseno-' . $grivalmar_diseno;
if ( ! empty( $attributes['animacion'] ) ) {
	$grivalmar_clases .= ' has-animacion-entrada';
}
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => $grivalmar_clases ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Lo escapa WordPress. ?>>
	<?php echo $grivalmar_fondo; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Filtrado con wp_kses en grivalmar_responsive_picture(). ?>
	<?php if ( '' !== $grivalmar_capa_color ) : ?>
		<span
			class="<?php echo esc_attr( 'wp-block-grivalmar-hero__capa has-background has-' . $grivalmar_capa_color . '-background-color' ); ?>"
			style="<?php echo esc_attr( 'opacity:' . ( $grivalmar_capa_opacidad / 100 ) ); ?>"
			aria-hidden="true"
		></span>
	<?php endif; ?>
	<div class="wp-block-grivalmar-hero__contenido">
		<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- HTML de bloques, ya renderizado por WordPress. ?>
	</div>
</section>
