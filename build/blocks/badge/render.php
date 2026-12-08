<?php
/**
 * Render del bloque grivalmar/badge (Insignia).
 *
 * @package Grivalmar
 *
 * @var array $attributes Atributos del bloque.
 */

defined( 'ABSPATH' ) || exit;

$grivalmar_texto = isset( $attributes['texto'] ) ? (string) $attributes['texto'] : '';

// Sin texto no se imprime nada.
if ( '' === trim( wp_strip_all_tags( $grivalmar_texto ) ) ) {
	return;
}

$grivalmar_icono = isset( $attributes['icono'] ) ? sanitize_html_class( $attributes['icono'] ) : '';
?>
<p <?php echo get_block_wrapper_attributes(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Lo escapa WordPress. ?>>
	<?php if ( '' !== $grivalmar_icono ) : ?>
		<span class="<?php echo esc_attr( 'grivalmar-icono grivalmar-icono--' . $grivalmar_icono ); ?>" aria-hidden="true"></span>
	<?php endif; ?>
	<span class="wp-block-grivalmar-badge__texto"><?php echo wp_kses_post( $grivalmar_texto ); ?></span>
</p>
