<?php
/**
 * Title: Nuestro negocio (título y texto centrados)
 * Slug: grivalmar/nuestro-negocio
 * Categories: grivalmar, text
 * Keywords: nuestro negocio, mensaje, título, texto centrado, cierre
 * Viewport Width: 1440
 * Description: Título en azul y dos párrafos centrados. El último lleva el estilo "Cierre": va más separado, como frase de cierre.
 *
 * Contenido de ejemplo tomado del diseño. Al insertarlo, todo se edita en la
 * página. La sección usa el estilo "Encabezado" del Grupo
 * (styles/blocks/grupo-encabezado.json y src/secciones/encabezado.scss) y el
 * último párrafo el estilo "Cierre" (styles/blocks/parrafo-cierre.json y
 * src/secciones/cierre.scss). Sin relleno arriba: va después de "Producto
 * estrella", que ya deja su aire abajo.
 *
 * @package Grivalmar
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","metadata":{"name":"<?php echo esc_attr__( 'Nuestro negocio', 'grivalmar' ); ?>"},"align":"wide","className":"is-style-encabezado","style":{"spacing":{"padding":{"bottom":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|40"}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignwide is-style-encabezado" style="padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:heading {"style":{"typography":{"textAlign":"center"}},"textColor":"acento-claro"} -->
<h2 class="wp-block-heading has-text-align-center has-acento-claro-color has-text-color"><?php echo esc_html__( 'Nuestro negocio es que el tuyo siga en marcha.', 'grivalmar' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}},"textColor":"texto-secundario"} -->
<p class="has-text-align-center has-texto-secundario-color has-text-color"><?php echo esc_html__( 'En Grivalmar buscamos los insumos que tu operación necesita: para acuicultura, tratamiento de agua, nutrición animal o la industria en la que trabajes. Cuéntanos qué necesitas resolver.', 'grivalmar' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-cierre","style":{"typography":{"textAlign":"center"}}} -->
<p class="has-text-align-center is-style-cierre"><?php echo esc_html__( 'Nos movemos con agilidad para ayudarte, también cuando surge una urgencia, porque sabemos que siempre las hay.', 'grivalmar' ); ?></p>
<!-- /wp:paragraph --></section>
<!-- /wp:group -->
