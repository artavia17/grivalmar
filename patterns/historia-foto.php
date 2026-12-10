<?php
/**
 * Title: Foto con texto (antetítulo, título y párrafo)
 * Slug: grivalmar/historia-foto
 * Categories: grivalmar
 * Keywords: foto, historia, texto, responsabilidad social, fiesta
 * Viewport Width: 1440
 * Description: Una foto a la izquierda y, a la derecha, un antetítulo, un título y un párrafo.
 *
 * Contenido de ejemplo tomado del diseño de Responsabilidad social. Las
 * Columnas llevan el estilo "Foto lateral" (la foto llena el alto del texto
 * desde el iPad acostado; apiladas, va primero); la foto es una Imagen
 * responsive "Redondeada" y se elige en la barra lateral. Para poner la foto
 * a la derecha, se mueve su columna.
 *
 * @package Grivalmar
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","metadata":{"name":"<?php echo esc_attr__( 'Nueva tradición', 'grivalmar' ); ?>"},"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|seccion","bottom":"var:preset|spacing|seccion"}}},"layout":{"type":"default"}} -->
<section class="wp-block-group alignwide" style="padding-top:var(--wp--preset--spacing--seccion);padding-bottom:var(--wp--preset--spacing--seccion)"><!-- wp:columns {"verticalAlignment":"center","className":"is-style-foto-lateral","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60","left":"var:preset|spacing|70"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center is-style-foto-lateral"><!-- wp:column {"metadata":{"name":"<?php echo esc_attr__( 'Foto', 'grivalmar' ); ?>"}} -->
<div class="wp-block-column"><!-- wp:grivalmar/imagen-responsive {"className":"is-style-redondeada is-ampliable","metadata":{"name":"<?php echo esc_attr__( 'Foto', 'grivalmar' ); ?>"}} /--></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","metadata":{"name":"<?php echo esc_attr__( 'Texto', 'grivalmar' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"acento-claro"} -->
<p class="is-style-eyebrow has-acento-claro-color has-text-color">2025</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Iniciamos una nueva tradición', 'grivalmar' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"texto-secundario"} -->
<p class="has-texto-secundario-color has-text-color"><?php echo esc_html__( 'Organizamos la primera fiesta dedicada exclusivamente a los niños de la fundación. Nuestra idea es repetir esta celebración cada año y consolidarla como parte permanente de nuestro compromiso con AMAS.', 'grivalmar' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
