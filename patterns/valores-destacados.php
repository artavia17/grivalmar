<?php
/**
 * Title: Declaración destacada (tarjeta oscura con insignias)
 * Slug: grivalmar/valores-destacados
 * Categories: grivalmar
 * Keywords: valores, declaración, responsabilidad social, insignias, tarjeta
 * Viewport Width: 1440
 * Description: Tarjeta oscura con un antetítulo, una frase destacada, una fila de insignias, una línea y un texto.
 *
 * Contenido de ejemplo tomado del diseño de Responsabilidad social. El Grupo
 * lleva el estilo "Tarjeta de llamado" (fondo oscuro); la frase es un H2 sin
 * tamaño elegido (lo pone el estilo: tarjetaLlamado.declaracion); las insignias (de contorno, sin ícono) van en un Grupo en
 * fila con salto de línea; el separador toma el color del texto al 16 %. Sin
 * relleno arriba: va después de una sección que ya deja su aire abajo.
 *
 * @package Grivalmar
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","metadata":{"name":"<?php echo esc_attr__( 'Valores', 'grivalmar' ); ?>"},"align":"wide","style":{"spacing":{"padding":{"bottom":"var:preset|spacing|seccion"}}},"layout":{"type":"default"}} -->
<section class="wp-block-group alignwide" style="padding-bottom:var(--wp--preset--spacing--seccion)"><!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Tarjeta', 'grivalmar' ); ?>"},"className":"is-style-tarjeta-llamado","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-tarjeta-llamado"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"acento-azul-oscuro"} -->
<p class="is-style-eyebrow has-acento-azul-oscuro-color has-text-color"><?php echo esc_html__( 'No es una acción aislada', 'grivalmar' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Es un reflejo de los valores que guían a Grivalmar y de nuestro deseo de contribuir al bienestar de las comunidades en las que operamos.', 'grivalmar' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Insignias', 'grivalmar' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group"><!-- wp:grivalmar/badge {"texto":"<?php echo esc_attr__( 'Responsabilidad', 'grivalmar' ); ?>","icono":""} /-->

<!-- wp:grivalmar/badge {"texto":"<?php echo esc_attr__( 'Solidaridad', 'grivalmar' ); ?>","icono":""} /-->

<!-- wp:grivalmar/badge {"texto":"<?php echo esc_attr__( 'Bienestar de la comunidad', 'grivalmar' ); ?>","icono":""} /--></div>
<!-- /wp:group -->

<!-- wp:separator {"className":"is-style-wide"} -->
<hr class="wp-block-separator has-alpha-channel-opacity is-style-wide"/>
<!-- /wp:separator -->

<!-- wp:paragraph {"textColor":"texto-suave","fontSize":"small"} -->
<p class="has-texto-suave-color has-text-color has-small-font-size"><?php echo esc_html__( 'Seguiremos apoyando a la Fundación AMAS y a la Aldea de Niños Cristo Rey, porque queremos ser una empresa que no solo genera valor económico, sino también impacto social positivo.', 'grivalmar' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
