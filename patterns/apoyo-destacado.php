<?php
/**
 * Title: Texto con tarjeta destacada
 * Slug: grivalmar/apoyo-destacado
 * Categories: grivalmar
 * Keywords: fundación, apoyo, responsabilidad social, tarjeta, destacado
 * Viewport Width: 1440
 * Description: Un antetítulo, un título y un texto a la izquierda, y una tarjeta oscura destacada a la derecha con un antetítulo, un título y un texto.
 *
 * Contenido de ejemplo tomado del diseño de Responsabilidad social. Columnas
 * (dos tercios y un tercio, centradas a lo alto): un Grupo "Encabezado"
 * alineado a la izquierda y un Grupo con el estilo "Tarjeta con ícono" sin
 * ícono (el antetítulo en "Acento azul sobre oscuro"). En el iPad parado las
 * columnas se apilan.
 *
 * @package Grivalmar
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","metadata":{"name":"<?php echo esc_attr__( 'A quién apoyamos', 'grivalmar' ); ?>"},"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|seccion","bottom":"var:preset|spacing|seccion"}}},"layout":{"type":"default"}} -->
<section class="wp-block-group alignwide" style="padding-top:var(--wp--preset--spacing--seccion);padding-bottom:var(--wp--preset--spacing--seccion)"><!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|70"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"64%","metadata":{"name":"<?php echo esc_attr__( 'Texto', 'grivalmar' ); ?>"}} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:64%"><!-- wp:group {"className":"is-style-encabezado","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-encabezado"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"acento-claro"} -->
<p class="is-style-eyebrow has-acento-claro-color has-text-color"><?php echo esc_html__( 'A quién apoyamos', 'grivalmar' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Apoyamos de forma constante a la Fundación AMAS', 'grivalmar' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"texto-secundario"} -->
<p class="has-texto-secundario-color has-text-color"><?php echo esc_html__( 'AMAS dirige sus esfuerzos hacia la Aldea de Niños Cristo Rey, que acoge a niños en situación de vulnerabilidad. Nuestro respaldo se traduce en acciones concretas a lo largo del año.', 'grivalmar' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"36%","metadata":{"name":"<?php echo esc_attr__( 'Tarjeta', 'grivalmar' ); ?>"}} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:36%"><!-- wp:group {"className":"is-style-tarjeta-icono","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-tarjeta-icono"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"acento-azul-oscuro"} -->
<p class="is-style-eyebrow has-acento-azul-oscuro-color has-text-color"><?php echo esc_html__( 'Desde 2025', 'grivalmar' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html__( 'Una fiesta anual dedicada a los niños de la fundación', 'grivalmar' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"texto-suave"} -->
<p class="has-texto-suave-color has-text-color"><?php echo esc_html__( 'Una iniciativa que queremos repetir cada año, junto con donaciones y campañas de apoyo.', 'grivalmar' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
