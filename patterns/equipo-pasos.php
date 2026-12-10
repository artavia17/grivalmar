<?php
/**
 * Title: Cómo trabajamos contigo (foto y pasos)
 * Slug: grivalmar/equipo-pasos
 * Categories: grivalmar
 * Keywords: pasos, cómo trabajamos, equipo, foto, quiénes somos, proceso
 * Viewport Width: 1440
 * Description: Una foto a la izquierda y, a la derecha, un antetítulo, un título y una lista de pasos numerados separados por líneas.
 *
 * Contenido de ejemplo tomado del diseño de Quiénes somos. Las Columnas llevan
 * el estilo "Foto lateral" (la foto llena el alto del texto desde el iPad
 * acostado); la foto es una Imagen responsive con el estilo "Redondeada" y se
 * elige en la barra lateral. Los pasos van en un Grupo con el estilo "Pasos":
 * cada uno es un Grupo con el número, un título (H3) y un párrafo. Para sumar
 * un paso, se duplica uno y se cambia su número.
 *
 * @package Grivalmar
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","metadata":{"name":"<?php echo esc_attr__( 'Cómo trabajamos contigo', 'grivalmar' ); ?>"},"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|seccion","bottom":"var:preset|spacing|seccion"}}},"layout":{"type":"default"}} -->
<section class="wp-block-group alignwide" style="padding-top:var(--wp--preset--spacing--seccion);padding-bottom:var(--wp--preset--spacing--seccion)"><!-- wp:columns {"className":"is-style-foto-lateral","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60","left":"var:preset|spacing|70"}}}} -->
<div class="wp-block-columns is-style-foto-lateral"><!-- wp:column {"metadata":{"name":"<?php echo esc_attr__( 'Foto', 'grivalmar' ); ?>"}} -->
<div class="wp-block-column"><!-- wp:grivalmar/imagen-responsive {"className":"is-style-redondeada is-ampliable","metadata":{"name":"<?php echo esc_attr__( 'Foto', 'grivalmar' ); ?>"}} /--></div>
<!-- /wp:column -->

<!-- wp:column {"metadata":{"name":"<?php echo esc_attr__( 'Texto', 'grivalmar' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"acento-claro"} -->
<p class="is-style-eyebrow has-acento-claro-color has-text-color"><?php echo esc_html__( 'Cómo trabajamos contigo', 'grivalmar' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Somos un equipo que escucha, coordina y da seguimiento', 'grivalmar' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Pasos', 'grivalmar' ); ?>"},"className":"is-style-pasos","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-pasos"><!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Paso', 'grivalmar' ); ?>"},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph -->
<p>01</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html__( 'Escuchamos', 'grivalmar' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"texto-secundario"} -->
<p class="has-texto-secundario-color has-text-color"><?php echo esc_html__( 'Cuéntanos qué necesitas y para cuándo. Nos interesa entender cómo trabaja tu operación.', 'grivalmar' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Paso', 'grivalmar' ); ?>"},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph -->
<p>02</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html__( 'Coordinamos', 'grivalmar' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"texto-secundario"} -->
<p class="has-texto-secundario-color has-text-color"><?php echo esc_html__( 'Planteamos las opciones de suministro y coordinamos la entrega contigo.', 'grivalmar' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Paso', 'grivalmar' ); ?>"},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph -->
<p>03</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html__( 'Damos seguimiento', 'grivalmar' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"texto-secundario"} -->
<p class="has-texto-secundario-color has-text-color"><?php echo esc_html__( 'Te acompañamos antes, durante y después de la entrega. Si surge un imprevisto, buscamos alternativas.', 'grivalmar' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
