<?php
/**
 * Title: Cifras (fila de datos)
 * Slug: grivalmar/cifras
 * Categories: grivalmar
 * Keywords: cifras, datos, números, años, oficinas, industrias, quiénes somos
 * Viewport Width: 1440
 * Description: Una fila de datos cortos (valor y descripción) separados por líneas finas, con una línea abajo.
 *
 * Contenido de ejemplo tomado del diseño de Quiénes somos. La sección lleva
 * el estilo de Grupo "Cifras" (a todo el ancho, con una línea abajo); cada
 * cifra es un Grupo con dos párrafos: el valor y la descripción. Para sumar
 * una, se duplica un Grupo "Cifra". En el teléfono van una por renglón (el
 * valor a la izquierda y la descripción a la derecha) y desde tablet, de a
 * cuatro. Sin título propio: la sección se nombra con
 * aria-label para los lectores de pantalla.
 *
 * @package Grivalmar
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","metadata":{"name":"<?php echo esc_attr__( 'Cifras', 'grivalmar' ); ?>"},"ariaLabel":"<?php echo esc_attr__( 'Grivalmar en cifras', 'grivalmar' ); ?>","align":"full","className":"is-style-cifras","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull is-style-cifras" aria-label="<?php echo esc_attr__( 'Grivalmar en cifras', 'grivalmar' ); ?>"><!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Lista', 'grivalmar' ); ?>"},"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Cifra', 'grivalmar' ); ?>"},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph -->
<p><?php echo esc_html__( '+15 años', 'grivalmar' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"texto-suave"} -->
<p class="has-texto-suave-color has-text-color"><?php echo esc_html__( 'de experiencia combinada en el equipo', 'grivalmar' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Cifra', 'grivalmar' ); ?>"},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph -->
<p><?php echo esc_html__( '2 oficinas', 'grivalmar' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"texto-suave"} -->
<p class="has-texto-suave-color has-text-color"><?php echo esc_html__( 'en Estados Unidos y Ecuador', 'grivalmar' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Cifra', 'grivalmar' ); ?>"},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph -->
<p><?php echo esc_html__( 'Distribuidor oficial', 'grivalmar' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"texto-suave"} -->
<p class="has-texto-suave-color has-text-color"><?php echo esc_html__( 'de Grillo MÁS', 'grivalmar' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Cifra', 'grivalmar' ); ?>"},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph -->
<p><?php echo esc_html__( '4 industrias', 'grivalmar' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"texto-suave"} -->
<p class="has-texto-suave-color has-text-color"><?php echo esc_html__( 'acuicultura, alimentos y nutrición animal', 'grivalmar' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
