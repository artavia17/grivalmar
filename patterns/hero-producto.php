<?php
/**
 * Title: Hero de producto (Grillo MÁS)
 * Slug: grivalmar/hero-producto
 * Categories: grivalmar, featured
 * Keywords: hero, producto, grillo, ficha, portada
 * Viewport Width: 1440
 * Description: Portada de un producto sobre fondo oscuro: logo e ilustración del producto, insignias, título, texto, botón con una nota y una ficha con tres datos.
 *
 * Es el bloque Hero con el diseño "Producto" (variación "Hero de producto").
 * Contenido de ejemplo tomado del diseño de Grillo MÁS. Al insertarlo, el
 * logo (Imagen) y la ilustración (Imagen responsive, decorativa: sin texto
 * alternativo) se eligen en la Biblioteca de medios; la parte resaltada del
 * título lleva el formato "Acento" (en amarillo, por el fondo oscuro). Las
 * insignias "Producto estrella" y "Disponibilidad inmediata" llevan el estilo
 * "Azul"; los datos, el estilo de Grupo "Dato". Para sumar un dato, duplicar
 * uno. El botón lleva a la página Contacto con "Requerimiento de producto"
 * elegido y el pedido de la ficha técnica escrito (grivalmar_url_contacto(),
 * 09/12/2026; antes iba al WhatsApp de Ecuador).
 *
 * @package Grivalmar
 */

defined( 'ABSPATH' ) || exit;

$grivalmar_insignia = static function ( $texto, $azul ) {
	$atributos = array(
		'texto' => $texto,
		'icono' => '',
	);
	if ( $azul ) {
		$atributos['className'] = 'is-style-azul';
	}
	return wp_json_encode( $atributos, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
};

$grivalmar_datos = array(
	array( __( 'Origen', 'grivalmar' ), __( 'Fabricado 100% en Alemania', 'grivalmar' ) ),
	array( __( 'Presentación', 'grivalmar' ), __( 'Saco de 25 kg', 'grivalmar' ) ),
	array( __( 'Trazabilidad', 'grivalmar' ), __( 'Lote e intralote en cada saco', 'grivalmar' ) ),
);
?>
<!-- wp:grivalmar/hero {"diseno":"producto","capaOpacidad":100,"metadata":{"name":"<?php echo esc_attr__( 'Hero de producto', 'grivalmar' ); ?>"}} -->
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Marca', 'grivalmar' ); ?>"},"templateLock":false,"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:image {"sizeSlug":"full","metadata":{"name":"<?php echo esc_attr__( 'Logo del producto', 'grivalmar' ); ?>"},"className":"is-ampliable"} -->
<figure class="wp-block-image size-full is-ampliable"><img alt=""/></figure>
<!-- /wp:image -->

<!-- wp:grivalmar/imagen-responsive {"metadata":{"name":"<?php echo esc_attr__( 'Ilustración', 'grivalmar' ); ?>"},"className":"is-ampliable"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Contenido', 'grivalmar' ); ?>"},"templateLock":false,"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Insignias', 'grivalmar' ); ?>"},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group"><!-- wp:grivalmar/badge <?php echo $grivalmar_insignia( __( 'Producto estrella', 'grivalmar' ), true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON codificado con wp_json_encode. ?> /-->

<!-- wp:grivalmar/badge <?php echo $grivalmar_insignia( __( 'Distribuidor oficial', 'grivalmar' ), false ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON codificado con wp_json_encode. ?> /--></div>
<!-- /wp:group -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php echo wp_kses_post( __( 'Metabisulfito de sodio para cuidar tu camarón <span class="grivalmar-acento">desde la cosecha</span>', 'grivalmar' ) ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Grillo MÁS está diseñado para la industria camaronera: optimiza el tratamiento del camarón y ayuda a prevenir la melanosis. Como distribuidores oficiales, te asesoramos en su uso y coordinamos las entregas según tu calendario de cosecha.', 'grivalmar' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-primario has-icono-mensaje"} -->
<div class="wp-block-button is-style-primario has-icono-mensaje"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( grivalmar_url_contacto( array( 'tipo' => __( 'Requerimiento de producto', 'grivalmar' ), 'mensaje' => __( 'Hola, quisiera recibir la ficha técnica de Grillo MÁS.', 'grivalmar' ) ) ) ); ?>"><?php echo esc_html__( 'Pide la ficha técnica', 'grivalmar' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:paragraph {"textColor":"texto-suave","fontSize":"x-small"} -->
<p class="has-texto-suave-color has-text-color has-x-small-font-size"><?php echo esc_html__( 'Hablas directamente con una persona del equipo que da seguimiento a tu pedido.', 'grivalmar' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Ficha', 'grivalmar' ); ?>"},"templateLock":false,"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"texto-suave"} -->
<p class="is-style-eyebrow has-texto-suave-color has-text-color"><?php echo esc_html__( 'Ficha del producto', 'grivalmar' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:grivalmar/badge <?php echo $grivalmar_insignia( __( 'Disponibilidad inmediata', 'grivalmar' ), true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON codificado con wp_json_encode. ?> /-->

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Datos', 'grivalmar' ); ?>"},"layout":{"type":"default"}} -->
<div class="wp-block-group"><?php foreach ( $grivalmar_datos as $grivalmar_dato ) : ?><!-- wp:group {"className":"is-style-dato","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-dato"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"texto-suave"} -->
<p class="is-style-eyebrow has-texto-suave-color has-text-color"><?php echo esc_html( $grivalmar_dato[0] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html( $grivalmar_dato[1] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<?php endforeach; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:grivalmar/hero -->
