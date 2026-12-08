<?php
/**
 * Render del bloque grivalmar/selector-idioma (Selector de idioma).
 *
 * Un enlace por idioma (inc/idiomas/seo.php → grivalmar_enlaces_de_idioma):
 * a la página actual en ese idioma o, si no está traducida, a la portada de
 * ese idioma. Con menos de dos idiomas no se imprime nada.
 *
 * Cada enlace lleva lang y hreflang (los lectores de pantalla pronuncian
 * bien el nombre y Google entiende a dónde lleva). El código visible ("EN")
 * se completa con el nombre ("English") solo para lectores de pantalla. El
 * idioma actual lleva aria-current.
 *
 * @package Grivalmar
 *
 * @var array $attributes Atributos del bloque.
 */

defined( 'ABSPATH' ) || exit;

$grivalmar_enlaces = function_exists( 'grivalmar_enlaces_de_idioma' ) ? grivalmar_enlaces_de_idioma() : array();

if ( count( $grivalmar_enlaces ) < 2 ) {
	return;
}

$grivalmar_nombre = isset( $attributes['mostrar'] ) && 'nombre' === $attributes['mostrar'];
$grivalmar_items  = array();

foreach ( $grivalmar_enlaces as $grivalmar_enlace ) {
	$grivalmar_lang  = str_replace( '_', '-', $grivalmar_enlace['locale'] );
	$grivalmar_texto = $grivalmar_nombre
		? esc_html( $grivalmar_enlace['nombre'] )
		: esc_html( strtoupper( $grivalmar_enlace['codigo'] ) ) . '<span class="screen-reader-text"> ' . esc_html( $grivalmar_enlace['nombre'] ) . '</span>';

	$grivalmar_items[] = sprintf(
		'<a href="%1$s" lang="%2$s" hreflang="%3$s" data-grivalmar-idioma="%3$s"%4$s>%5$s</a>',
		esc_url( $grivalmar_enlace['url'] ),
		esc_attr( $grivalmar_lang ),
		esc_attr( $grivalmar_enlace['codigo'] ),
		$grivalmar_enlace['actual'] ? ' aria-current="true"' : '',
		$grivalmar_texto
	);
}

$grivalmar_envoltorio = get_block_wrapper_attributes(
	array(
		'class'                    => 'grivalmar-idiomas',
		'data-grivalmar-cookie'    => GRIVALMAR_COOKIE_IDIOMA,
		'data-grivalmar-ruta'      => COOKIEPATH,
		'data-grivalmar-duracion'  => (string) YEAR_IN_SECONDS,
	)
);
?>
<p <?php echo $grivalmar_envoltorio; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Lo escapa WordPress. ?>><?php echo implode( ' <span class="grivalmar-idiomas__separador" aria-hidden="true">|</span> ', $grivalmar_items ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Cada parte se escapó arriba. ?></p>
