<?php
/**
 * Title: Productos respaldados (tarjeta oscura con logos)
 * Slug: grivalmar/productos-respaldados
 * Categories: grivalmar, featured
 * Keywords: productos, marcas, logos, estándares, grillo, saponina
 * Viewport Width: 1440
 * Description: Tarjeta oscura con un título centrado con una parte resaltada, una fila de logos de marcas y un botón.
 *
 * Contenido de ejemplo tomado del diseño. Al insertarlo, todo se edita en la
 * página: los logos se eligen en cada bloque Imagen (versiones para fondo
 * oscuro) y la parte resaltada del título se marca con el formato "Acento".
 * La tarjeta es un Grupo con el estilo "Tarjeta oscura"
 * (styles/blocks/grupo-tarjeta-oscura.json y
 * src/secciones/tarjeta-oscura.scss), que pone el acento en celeste; los
 * logos van en un Grupo en fila con el estilo "Logos". Para sumar un logo, se
 * duplica un bloque Imagen. Sin relleno arriba: va después de "Soluciones",
 * que ya deja su aire abajo.
 *
 * @package Grivalmar
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","metadata":{"name":"<?php echo esc_attr__( 'Productos respaldados', 'grivalmar' ); ?>"},"align":"wide","style":{"spacing":{"padding":{"bottom":"var:preset|spacing|seccion"}}},"layout":{"type":"default"}} -->
<section class="wp-block-group alignwide" style="padding-bottom:var(--wp--preset--spacing--seccion)"><!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Tarjeta', 'grivalmar' ); ?>"},"className":"is-style-tarjeta-oscura","layout":{"type":"flex","orientation":"vertical","justifyContent":"center"}} -->
<div class="wp-block-group is-style-tarjeta-oscura"><!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center"><?php echo esc_html__( 'Productos respaldados por', 'grivalmar' ); ?> <span class="grivalmar-acento"><?php echo esc_html__( 'estándares internacionales', 'grivalmar' ); ?></span></h2>
<!-- /wp:heading -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Logos', 'grivalmar' ); ?>"},"className":"is-style-logos","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"center"}} -->
<div class="wp-block-group is-style-logos"><!-- wp:image {"metadata":{"name":"<?php echo esc_attr__( 'Logo', 'grivalmar' ); ?>"},"className":"is-ampliable"} -->
<figure class="wp-block-image is-ampliable"><img alt=""/></figure>
<!-- /wp:image -->

<!-- wp:image {"metadata":{"name":"<?php echo esc_attr__( 'Logo', 'grivalmar' ); ?>"},"className":"is-ampliable"} -->
<figure class="wp-block-image is-ampliable"><img alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-azul"} -->
<div class="wp-block-button is-style-azul"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html__( 'Ver todos los productos', 'grivalmar' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
