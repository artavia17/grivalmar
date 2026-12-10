<?php
/**
 * Title: Oficinas (dos tarjetas con dirección)
 * Slug: grivalmar/oficinas
 * Categories: grivalmar
 * Keywords: oficinas, dirección, ubicación, contacto, quiénes somos, estados unidos, ecuador
 * Viewport Width: 1440
 * Description: Un encabezado a la izquierda con un texto corto a la derecha, y dos tarjetas con borde, cada una con un ícono de ubicación, el nombre de la oficina, un texto, la dirección y el teléfono.
 *
 * Contenido de ejemplo tomado del diseño de Quiénes somos. El encabezado va
 * en Columnas (dos tercios y un tercio, alineadas abajo): el Grupo
 * "Encabezado" y un párrafo. Las tarjetas van en un Grupo con layout de
 * grilla de 2 columnas y cada una lleva el estilo "Tarjeta con borde"; el
 * ícono es el de ubicación de la colección Grivalmar. El teléfono es un
 * enlace "tel:". Para sumar una oficina, se duplica una tarjeta.
 *
 * @package Grivalmar
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","metadata":{"name":"<?php echo esc_attr__( 'Oficinas', 'grivalmar' ); ?>"},"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|seccion","bottom":"var:preset|spacing|seccion"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<section class="wp-block-group alignwide" style="padding-top:var(--wp--preset--spacing--seccion);padding-bottom:var(--wp--preset--spacing--seccion)"><!-- wp:columns {"verticalAlignment":"bottom","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|70"}}}} -->
<div class="wp-block-columns are-vertically-aligned-bottom"><!-- wp:column {"verticalAlignment":"bottom","width":"66.66%","metadata":{"name":"<?php echo esc_attr__( 'Encabezado', 'grivalmar' ); ?>"}} -->
<div class="wp-block-column is-vertically-aligned-bottom" style="flex-basis:66.66%"><!-- wp:group {"className":"is-style-encabezado","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-encabezado"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"acento-claro"} -->
<p class="is-style-eyebrow has-acento-claro-color has-text-color"><?php echo esc_html__( 'Dónde estamos', 'grivalmar' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Oficinas en Estados Unidos y Ecuador', 'grivalmar' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"bottom","width":"33.33%","metadata":{"name":"<?php echo esc_attr__( 'Texto', 'grivalmar' ); ?>"}} -->
<div class="wp-block-column is-vertically-aligned-bottom" style="flex-basis:33.33%"><!-- wp:paragraph {"textColor":"texto-secundario"} -->
<p class="has-texto-secundario-color has-text-color"><?php echo esc_html__( 'Atendemos a empresas en Latinoamérica desde nuestras dos oficinas.', 'grivalmar' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Tarjetas', 'grivalmar' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"grid","columnCount":2}} -->
<div class="wp-block-group"><!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Oficina', 'grivalmar' ); ?>"},"className":"is-style-tarjeta-borde","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-tarjeta-borde"><!-- wp:icon {"icon":"grivalmar/ubicacion"} /-->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Grivalmar USA</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"texto-suave"} -->
<p class="has-texto-suave-color has-text-color"><?php echo esc_html__( 'A través de Grivalmar USA abastecemos a empresas de manufactura, procesamiento industrial, alimentos y otros sectores que necesitan productos químicos.', 'grivalmar' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:separator {"className":"is-style-wide","backgroundColor":"borde"} -->
<hr class="wp-block-separator has-text-color has-borde-color has-alpha-channel-opacity has-borde-background-color has-background is-style-wide"/>
<!-- /wp:separator -->

<!-- wp:paragraph -->
<p>25420 Kuykendahl Rd., Ste. B 100<br>The Woodlands, TX<br><strong><a href="tel:+18329654749">+1 832-965-4749</a></strong></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Oficina', 'grivalmar' ); ?>"},"className":"is-style-tarjeta-borde","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-tarjeta-borde"><!-- wp:icon {"icon":"grivalmar/ubicacion"} /-->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html__( 'Grivalmar Ecuador S.A.S.', 'grivalmar' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"texto-suave"} -->
<p class="has-texto-suave-color has-text-color"><?php echo esc_html__( 'Calificada por el Ministerio del Interior para comercializar metabisulfito de sodio. Desde aquí vendemos Grillo MÁS, con disponibilidad inmediata en Ecuador.', 'grivalmar' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:separator {"className":"is-style-wide","backgroundColor":"borde"} -->
<hr class="wp-block-separator has-text-color has-borde-color has-alpha-channel-opacity has-borde-background-color has-background is-style-wide"/>
<!-- /wp:separator -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Edificio Los Arcos, Oficina 109', 'grivalmar' ); ?><br>Guayaquil, Ecuador<br><strong><a href="tel:+593985808909">+593 98580-8909</a></strong></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
