<?php
/**
 * Render del bloque grivalmar/derechos.
 *
 * "© {año} {NOMBRE DEL SITIO}. {frase}". El año es el de hoy (zona horaria
 * del sitio) y el nombre, el de Ajustes → Generales en mayúsculas, como el
 * Figma ("© 2026 GRIVALMAR."). La frase es la del bloque o, vacía, "Todos los
 * derechos reservados." traducida al idioma de la página.
 *
 * @package Grivalmar
 *
 * @var array $attributes Atributos del bloque.
 */

defined( 'ABSPATH' ) || exit;

$grivalmar_frase = isset( $attributes['texto'] ) ? trim( wp_strip_all_tags( (string) $attributes['texto'] ) ) : '';
if ( '' === $grivalmar_frase ) {
	$grivalmar_frase = __( 'Todos los derechos reservados.', 'grivalmar' );
}

$grivalmar_nombre = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
$grivalmar_nombre = function_exists( 'mb_strtoupper' ) ? mb_strtoupper( $grivalmar_nombre ) : strtoupper( $grivalmar_nombre );
?>
<p <?php echo get_block_wrapper_attributes(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Lo escapa WordPress. ?>>
	<?php
	printf(
		/* translators: 1: año, 2: nombre del sitio. */
		esc_html__( '© %1$s %2$s.', 'grivalmar' ),
		esc_html( wp_date( 'Y' ) ),
		esc_html( $grivalmar_nombre )
	);
	echo ' ' . esc_html( html_entity_decode( $grivalmar_frase, ENT_QUOTES, 'UTF-8' ) );
	?>
</p>
