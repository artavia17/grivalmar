<?php
/**
 * Render del bloque grivalmar/imagen-responsive.
 *
 * @package Grivalmar
 *
 * @var array $attributes Atributos del bloque.
 */

defined( 'ABSPATH' ) || exit;

$grivalmar_picture = grivalmar_responsive_picture(
	isset( $attributes['imagen'] ) ? $attributes['imagen'] : array(),
	array(
		'sizes'     => grivalmar_sizes_por_alineacion( isset( $attributes['align'] ) ? $attributes['align'] : '' ),
		'tamano'    => 'grivalmar-hero',
		'prioridad' => ! empty( $attributes['prioridad'] ),
	)
);

// Sin imagen de desktop no se imprime nada.
if ( '' === $grivalmar_picture ) {
	return;
}
?>
<figure <?php echo get_block_wrapper_attributes(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Lo escapa WordPress. ?>>
	<?php echo $grivalmar_picture; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Filtrado con wp_kses en grivalmar_responsive_picture(). ?>
</figure>
