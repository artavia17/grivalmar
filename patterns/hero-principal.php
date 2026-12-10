<?php
/**
 * Title: Hero principal
 * Slug: grivalmar/hero-principal
 * Categories: grivalmar, banner
 * Keywords: hero, portada, inicio, banner
 * Block Types: grivalmar/hero
 * Viewport Width: 1440
 * Description: Portada del Home: logo, insignia, título con acento, textos y dos botones sobre una foto de fondo.
 *
 * Contenido de ejemplo tomado del diseño. Al insertarlo, todo se edita en la
 * página: textos, enlaces de los botones, imágenes de fondo y capa.
 * La imagen de fondo no viene incluida: se elige en la barra lateral del hero.
 *
 * @package Grivalmar
 */

defined( 'ABSPATH' ) || exit;

$grivalmar_badge = wp_json_encode(
	array( 'texto' => __( 'Distribuidor oficial de Grillo MÁS', 'grivalmar' ) ),
	JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP
);
?>
<!-- wp:grivalmar/hero {"metadata":{"name":"<?php echo esc_attr__( 'Hero principal', 'grivalmar' ); ?>"}} -->
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Marca', 'grivalmar' ); ?>"},"templateLock":false,"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:site-logo {"width":320,"isLink":false,"metadata":{"blockVisibility":{"viewport":{"mobile":false,"tablet":false}}},"className":"is-style-blanco"} /-->

<!-- wp:grivalmar/badge <?php echo $grivalmar_badge; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON codificado con wp_json_encode. ?> /--></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Título', 'grivalmar' ); ?>"},"templateLock":false,"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php echo wp_kses_post( __( 'Químicos, materias primas, calidad y servicio <span class="grivalmar-acento">para que tu operación siga adelante.</span>', 'grivalmar' ) ); ?></h1>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Texto', 'grivalmar' ); ?>"},"templateLock":false,"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow"><?php echo esc_html__( 'Abastecimiento químico para la industria', 'grivalmar' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Cuéntanos qué necesitas y para cuándo. Te ayudamos a encontrar los insumos adecuados, coordinamos tu suministro y damos seguimiento.', 'grivalmar' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"metadata":{"blockVisibility":{"viewport":{"mobile":false}}},"textColor":"texto-suave","fontSize":"small"} -->
<p class="has-texto-suave-color has-text-color has-small-font-size"><?php echo esc_html__( 'Atendemos a empresas de acuicultura, alimentos, tratamiento de agua y nutrición animal en Latinoamérica. Si tu necesidad es otra, también queremos conocerla.', 'grivalmar' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Acciones', 'grivalmar' ); ?>"},"templateLock":false,"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-primario has-icono-mensaje"} -->
<div class="wp-block-button is-style-primario has-icono-mensaje"><a class="wp-block-button__link wp-element-button"><?php echo esc_html__( 'Hablemos hoy mismo', 'grivalmar' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-secundario"} -->
<div class="wp-block-button is-style-secundario"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( grivalmar_url_contacto( array( 'tipo' => __( 'Alianza comercial', 'grivalmar' ) ) ) ); ?>"><?php echo esc_html__( 'Ser aliado comercial', 'grivalmar' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
<!-- /wp:grivalmar/hero -->
