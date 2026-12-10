<?php
/**
 * Title: Misión, compromiso y visión (tarjetas oscuras)
 * Slug: grivalmar/mision-vision
 * Categories: grivalmar
 * Keywords: misión, visión, compromiso, valores, quiénes somos, tarjetas
 * Viewport Width: 1440
 * Description: Franja gris con un antetítulo y un título a la izquierda, y tres tarjetas oscuras con un ícono, un título corto y un texto.
 *
 * Contenido de ejemplo tomado del diseño de Quiénes somos. La franja es un
 * Grupo a todo el ancho con fondo "superficie" y el relleno de una sección
 * con fondo; el encabezado lleva el estilo de Grupo "Encabezado" (alineado a
 * la izquierda); las tarjetas van en un Grupo con layout de grilla de 3
 * columnas y el estilo "Deslizable" (en el teléfono, el slider de Inicio), y
 * cada una lleva el estilo "Tarjeta con ícono". Los íconos
 * (bloques Imagen, decorativos: sin texto alternativo) se eligen en la
 * Biblioteca de medios. Para sumar una tarjeta, se duplica una.
 *
 * @package Grivalmar
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","metadata":{"name":"<?php echo esc_attr__( 'Misión, compromiso y visión', 'grivalmar' ); ?>"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|seccion-fondo","bottom":"var:preset|spacing|seccion-fondo"},"blockGap":"var:preset|spacing|50"}},"backgroundColor":"superficie","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull has-superficie-background-color has-background" style="padding-top:var(--wp--preset--spacing--seccion-fondo);padding-bottom:var(--wp--preset--spacing--seccion-fondo)"><!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Encabezado', 'grivalmar' ); ?>"},"align":"wide","className":"is-style-encabezado","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide is-style-encabezado"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"acento-claro"} -->
<p class="is-style-eyebrow has-acento-claro-color has-text-color"><?php echo esc_html__( 'Lo que nos mueve', 'grivalmar' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Misión, compromiso y visión', 'grivalmar' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Tarjetas', 'grivalmar' ); ?>"},"align":"wide","className":"is-style-deslizable","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"grid","columnCount":3}} -->
<div class="wp-block-group alignwide is-style-deslizable"><!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Misión', 'grivalmar' ); ?>"},"className":"is-style-tarjeta-icono","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-tarjeta-icono"><!-- wp:image {"metadata":{"name":"<?php echo esc_attr__( 'Ícono', 'grivalmar' ); ?>"}} -->
<figure class="wp-block-image"><img alt=""/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html__( 'Misión', 'grivalmar' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"texto-suave"} -->
<p class="has-texto-suave-color has-text-color"><?php echo esc_html__( 'Ofrecemos soluciones químicas, materias primas confiables y asesoramiento personalizado para mejorar los diferentes procesos de producción en diversas industrias.', 'grivalmar' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Compromiso', 'grivalmar' ); ?>"},"className":"is-style-tarjeta-icono","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-tarjeta-icono"><!-- wp:image {"metadata":{"name":"<?php echo esc_attr__( 'Ícono', 'grivalmar' ); ?>"}} -->
<figure class="wp-block-image"><img alt=""/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html__( 'Compromiso', 'grivalmar' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"texto-suave"} -->
<p class="has-texto-suave-color has-text-color"><?php echo esc_html__( 'Nuestro compromiso es ser reconocidos por nuestra excelencia, acompañamiento técnico y soluciones transformadoras en diversos sectores, respaldados por transparencia, calidad y confiabilidad.', 'grivalmar' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Visión', 'grivalmar' ); ?>"},"className":"is-style-tarjeta-icono","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-tarjeta-icono"><!-- wp:image {"metadata":{"name":"<?php echo esc_attr__( 'Ícono', 'grivalmar' ); ?>"}} -->
<figure class="wp-block-image"><img alt=""/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html__( 'Visión', 'grivalmar' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"texto-suave"} -->
<p class="has-texto-suave-color has-text-color"><?php echo esc_html__( 'Ser el referente líder en la comercialización de insumos acuícolas y productos químicos, impulsando la innovación y el crecimiento sostenible de las diferentes industrias que requieran de materias primas.', 'grivalmar' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
