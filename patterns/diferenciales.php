<?php
/**
 * Title: Diferenciales (tres frases)
 * Slug: grivalmar/diferenciales
 * Categories: grivalmar, about
 * Keywords: diferenciales, beneficios, valores, frases, columnas
 * Viewport Width: 1440
 * Description: Tres frases cortas centradas, cada una con una palabra grande y su complemento debajo. En mobile van una debajo de la otra.
 *
 * Contenido de ejemplo tomado del diseño. Al insertarlo, todo se edita en la
 * página. El grupo usa el estilo "Frases": aire arriba y abajo en
 * styles/blocks/grupo-frases.json y, en src/secciones/frases.scss, líneas
 * entre las frases (horizontales en mobile, verticales en laptop y
 * escritorio). Las palabras grandes son títulos H3 con el estilo "Destacado"
 * (styles/blocks/titulo-destacado.json); las frases, párrafos en el color
 * "Texto secundario".
 *
 * @package Grivalmar
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","metadata":{"name":"<?php echo esc_attr__( 'Diferenciales', 'grivalmar' ); ?>"},"align":"wide","className":"is-style-frases","layout":{"type":"default"}} -->
<section class="wp-block-group alignwide is-style-frases"><!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|70","left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns"><!-- wp:column {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"className":"is-style-destacado","style":{"typography":{"textAlign":"center"}}} -->
<h3 class="wp-block-heading has-text-align-center is-style-destacado"><?php echo esc_html__( 'Contacto directo', 'grivalmar' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}},"textColor":"texto-secundario"} -->
<p class="has-text-align-center has-texto-secundario-color has-text-color"><?php echo esc_html__( 'con una persona que da seguimiento', 'grivalmar' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"className":"is-style-destacado","style":{"typography":{"textAlign":"center"}}} -->
<h3 class="wp-block-heading has-text-align-center is-style-destacado"><?php echo esc_html__( 'Asesoría', 'grivalmar' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}},"textColor":"texto-secundario"} -->
<p class="has-text-align-center has-texto-secundario-color has-text-color"><?php echo esc_html__( 'técnica en cada requerimiento', 'grivalmar' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"className":"is-style-destacado","style":{"typography":{"textAlign":"center"}}} -->
<h3 class="wp-block-heading has-text-align-center is-style-destacado"><?php echo esc_html__( 'Acompañamiento', 'grivalmar' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}},"textColor":"texto-secundario"} -->
<p class="has-text-align-center has-texto-secundario-color has-text-color"><?php echo esc_html__( 'antes, durante y después de la entrega', 'grivalmar' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
