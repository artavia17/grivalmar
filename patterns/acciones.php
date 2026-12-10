<?php
/**
 * Title: Acciones (franja gris con tarjetas blancas)
 * Slug: grivalmar/acciones
 * Categories: grivalmar
 * Keywords: acciones, responsabilidad social, tarjetas, íconos, fundación
 * Viewport Width: 1440
 * Description: Franja gris con un antetítulo y un título, y tres tarjetas blancas con un ícono en un cuadro celeste, un título y un texto. En el teléfono, un slider.
 *
 * Contenido de ejemplo tomado del diseño de Responsabilidad social. Franja a
 * todo el ancho con fondo "superficie" y el Grupo "Encabezado"; las tarjetas
 * van en un Grupo con layout de grilla de 3 columnas y el estilo
 * "Deslizable" (en el teléfono, el slider de Inicio). Cada una lleva el
 * estilo "Tarjeta con borde" (sobre la franja, sin borde) y un bloque Ícono
 * con el estilo "En cuadro". Para sumar una, se duplica una.
 *
 * @package Grivalmar
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","metadata":{"name":"<?php echo esc_attr__( 'Cómo ayudamos', 'grivalmar' ); ?>"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|seccion-fondo","bottom":"var:preset|spacing|seccion-fondo"},"blockGap":"var:preset|spacing|50"}},"backgroundColor":"superficie","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull has-superficie-background-color has-background" style="padding-top:var(--wp--preset--spacing--seccion-fondo);padding-bottom:var(--wp--preset--spacing--seccion-fondo)"><!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Encabezado', 'grivalmar' ); ?>"},"align":"wide","className":"is-style-encabezado","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide is-style-encabezado"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"acento-claro"} -->
<p class="is-style-eyebrow has-acento-claro-color has-text-color"><?php echo esc_html__( 'Cómo ayudamos', 'grivalmar' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Acciones concretas durante todo el año', 'grivalmar' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Tarjetas', 'grivalmar' ); ?>"},"align":"wide","className":"is-style-deslizable","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"grid","columnCount":3}} -->
<div class="wp-block-group alignwide is-style-deslizable"><!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Acción', 'grivalmar' ); ?>"},"className":"is-style-tarjeta-borde","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-tarjeta-borde"><!-- wp:icon {"icon":"grivalmar/regalo","className":"is-style-cuadro"} /-->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html__( 'Fiesta anual', 'grivalmar' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"texto-suave"} -->
<p class="has-texto-suave-color has-text-color"><?php echo esc_html__( 'Un espacio de alegría, juego y celebración para los niños de la fundación, que busca regalarles momentos de felicidad y demostrarles que no están solos.', 'grivalmar' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Acción', 'grivalmar' ); ?>"},"className":"is-style-tarjeta-borde","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-tarjeta-borde"><!-- wp:icon {"icon":"grivalmar/cubiertos","className":"is-style-cuadro"} /-->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html__( 'Almuerzo Benéfico de AMAS', 'grivalmar' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"texto-suave"} -->
<p class="has-texto-suave-color has-text-color"><?php echo esc_html__( 'Contribuimos con donaciones para este evento, que reúne apoyo para la fundación.', 'grivalmar' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Acción', 'grivalmar' ); ?>"},"className":"is-style-tarjeta-borde","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-tarjeta-borde"><!-- wp:icon {"icon":"grivalmar/corazon","className":"is-style-cuadro"} /-->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html__( 'Campañas de la fundación', 'grivalmar' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"texto-suave"} -->
<p class="has-texto-suave-color has-text-color"><?php echo esc_html__( 'Participamos activamente en las diferentes campañas que organiza la Fundación AMAS a lo largo del año.', 'grivalmar' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
