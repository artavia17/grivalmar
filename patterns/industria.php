<?php
/**
 * Title: Industria (foto con insignia y texto con checks)
 * Slug: grivalmar/industria
 * Categories: grivalmar
 * Keywords: industria, soluciones, acuicultura, checks, foto, insignia
 * Viewport Width: 1440
 * Description: Una foto con una insignia a la izquierda y, a la derecha, un antetítulo numerado, un título, un texto, una lista con checks y un enlace con flecha.
 *
 * Contenido de ejemplo tomado del diseño de Soluciones (01 · Acuicultura).
 * La sección lleva un ancla (Avanzado → Ancla HTML) para el Índice de la
 * página. Las Columnas llevan el estilo "Foto lateral": la foto (Imagen
 * responsive "Redondeada", se elige en la barra lateral) llena el alto del
 * texto desde el iPad acostado, y la Insignia "Azul" que va después de la
 * foto se ubica sobre ella, abajo a la izquierda. La lista lleva el estilo
 * "Checks" y el enlace, el estilo de párrafo "Enlace con flecha".
 *
 * @package Grivalmar
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","metadata":{"name":"<?php echo esc_attr__( 'Acuicultura', 'grivalmar' ); ?>"},"anchor":"acuicultura","align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|seccion","bottom":"var:preset|spacing|seccion"}}},"layout":{"type":"default"}} -->
<section id="acuicultura" class="wp-block-group alignwide" style="padding-top:var(--wp--preset--spacing--seccion);padding-bottom:var(--wp--preset--spacing--seccion)"><!-- wp:columns {"verticalAlignment":"center","className":"is-style-foto-lateral","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60","left":"var:preset|spacing|70"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center is-style-foto-lateral"><!-- wp:column {"metadata":{"name":"<?php echo esc_attr__( 'Foto', 'grivalmar' ); ?>"}} -->
<div class="wp-block-column"><!-- wp:grivalmar/imagen-responsive {"className":"is-style-redondeada is-ampliable","metadata":{"name":"<?php echo esc_attr__( 'Foto', 'grivalmar' ); ?>"}} /-->

<!-- wp:grivalmar/badge {"texto":"<?php echo esc_attr__( 'Acuicultura', 'grivalmar' ); ?>","icono":"","className":"is-style-azul"} /--></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","metadata":{"name":"<?php echo esc_attr__( 'Texto', 'grivalmar' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"acento-claro"} -->
<p class="is-style-eyebrow has-acento-claro-color has-text-color"><?php echo esc_html__( '01 · Acuicultura', 'grivalmar' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Insumos para el tratamiento del camarón en cosecha y proceso', 'grivalmar' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"texto-secundario"} -->
<p class="has-texto-secundario-color has-text-color"><?php echo esc_html__( 'En acuicultura, Grillo MÁS se utiliza en el tratamiento del camarón durante la cosecha y el proceso. Lo vendemos directamente, con disponibilidad inmediata en Ecuador.', 'grivalmar' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"is-style-checks"} -->
<ul class="wp-block-list is-style-checks"><!-- wp:list-item -->
<li><?php echo esc_html__( 'Distribuidores oficiales de Grillo MÁS', 'grivalmar' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo esc_html__( 'Asesoría técnica para tu proceso', 'grivalmar' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo esc_html__( 'Entregas según tu calendario de cosecha', 'grivalmar' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:paragraph {"className":"is-style-enlace-flecha","textColor":"acento-claro"} -->
<p class="is-style-enlace-flecha has-acento-claro-color has-text-color"><a href="<?php echo esc_url( home_url( '/grillo-mas/' ) ); ?>"><?php echo esc_html__( 'Conoce Grillo MÁS', 'grivalmar' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
