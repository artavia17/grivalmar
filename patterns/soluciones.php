<?php
/**
 * Title: Soluciones (tarjetas con foto)
 * Slug: grivalmar/soluciones
 * Categories: grivalmar, featured
 * Keywords: soluciones, tarjetas, foto, industrias, slider, deslizable
 * Viewport Width: 1440
 * Description: Tres tarjetas con foto de fondo, título, texto y un enlace "Ver soluciones". En el teléfono se deslizan con el dedo.
 *
 * Contenido de ejemplo tomado del diseño. Al insertarlo, todo se edita en la
 * página; las fotos se eligen en la barra lateral de cada bloque Imagen
 * responsive. Cada tarjeta es un Grupo con el estilo "Tarjeta con foto"
 * (styles/blocks/grupo-tarjeta-foto.json y src/secciones/tarjeta-foto.scss) y
 * su enlace un párrafo "Enlace con flecha": toda la tarjeta lleva a ese
 * enlace. Las tarjetas van en un Grupo en grilla con el estilo "Deslizable"
 * (styles/blocks/grupo-deslizable.json, src/secciones/deslizable.scss y
 * deslizable.js), que en mobile es un slider. Para sumar una tarjeta, se
 * duplica una. Sin relleno arriba: va después de "Nuestro negocio", que ya
 * deja su aire abajo.
 *
 * @package Grivalmar
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","metadata":{"name":"<?php echo esc_attr__( 'Soluciones', 'grivalmar' ); ?>"},"ariaLabel":"<?php echo esc_attr__( 'Soluciones', 'grivalmar' ); ?>","align":"wide","style":{"spacing":{"padding":{"bottom":"var:preset|spacing|seccion"}}},"layout":{"type":"default"}} -->
<section class="wp-block-group alignwide" aria-label="<?php echo esc_attr__( 'Soluciones', 'grivalmar' ); ?>" style="padding-bottom:var(--wp--preset--spacing--seccion)"><!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Tarjetas', 'grivalmar' ); ?>"},"className":"is-style-deslizable","layout":{"type":"grid","columnCount":3}} -->
<div class="wp-block-group is-style-deslizable"><!-- wp:group {"tagName":"article","metadata":{"name":"<?php echo esc_attr__( 'Acuícola', 'grivalmar' ); ?>"},"className":"is-style-tarjeta-foto","layout":{"type":"default"}} -->
<article class="wp-block-group is-style-tarjeta-foto"><!-- wp:grivalmar/imagen-responsive /-->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html__( 'Acuícola', 'grivalmar' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Insumos para el tratamiento del camarón en cosecha y proceso, con Grillo MÁS como producto principal.', 'grivalmar' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-enlace-flecha"} -->
<p class="is-style-enlace-flecha"><a href="<?php echo esc_url( _x( '/soluciones/', 'Dirección de la página Soluciones', 'grivalmar' ) . '#acuicultura' ); ?>"><?php echo esc_html__( 'Ver soluciones', 'grivalmar' ); ?></a></p>
<!-- /wp:paragraph --></article>
<!-- /wp:group -->

<!-- wp:group {"tagName":"article","metadata":{"name":"<?php echo esc_attr__( 'Nutrición animal', 'grivalmar' ); ?>"},"className":"is-style-tarjeta-foto","layout":{"type":"default"}} -->
<article class="wp-block-group is-style-tarjeta-foto"><!-- wp:grivalmar/imagen-responsive /-->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html__( 'Nutrición animal', 'grivalmar' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Materias primas para la formulación y producción de alimento, con calidad consistente entre lotes.', 'grivalmar' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-enlace-flecha"} -->
<p class="is-style-enlace-flecha"><a href="<?php echo esc_url( _x( '/soluciones/', 'Dirección de la página Soluciones', 'grivalmar' ) . '#nutricion-animal' ); ?>"><?php echo esc_html__( 'Ver soluciones', 'grivalmar' ); ?></a></p>
<!-- /wp:paragraph --></article>
<!-- /wp:group -->

<!-- wp:group {"tagName":"article","metadata":{"name":"<?php echo esc_attr__( 'Productos químicos', 'grivalmar' ); ?>"},"className":"is-style-tarjeta-foto","layout":{"type":"default"}} -->
<article class="wp-block-group is-style-tarjeta-foto"><!-- wp:grivalmar/imagen-responsive /-->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html__( 'Productos químicos', 'grivalmar' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Insumos para tratamiento de agua, industria alimentaria y otros procesos productivos.', 'grivalmar' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-enlace-flecha"} -->
<p class="is-style-enlace-flecha"><a href="<?php echo esc_url( _x( '/soluciones/', 'Dirección de la página Soluciones', 'grivalmar' ) . '#alimentos-procesos-industriales' ); ?>"><?php echo esc_html__( 'Ver soluciones', 'grivalmar' ); ?></a></p>
<!-- /wp:paragraph --></article>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
