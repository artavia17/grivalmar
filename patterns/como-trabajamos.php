<?php
/**
 * Title: Cómo trabajamos (lista con íconos)
 * Slug: grivalmar/como-trabajamos
 * Categories: grivalmar, about
 * Keywords: cómo trabajamos, proceso, servicios, lista, íconos
 * Viewport Width: 1440
 * Description: Franja gris a todo el ancho con antetítulo, título y párrafo centrados, y debajo una lista de puntos con ícono, título y texto, separados por líneas finas.
 *
 * Contenido de ejemplo tomado del diseño. Al insertarlo, todo se edita en la
 * página: textos, íconos (bloque Ícono: colección "Grivalmar", inc/iconos.php)
 * y cantidad de puntos (se duplica un Grupo "Punto"). La lista usa el estilo
 * "Filas" del Grupo (styles/blocks/grupo-filas.json y
 * src/secciones/filas.scss).
 *
 * @package Grivalmar
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","metadata":{"name":"<?php echo esc_attr__( 'Cómo trabajamos', 'grivalmar' ); ?>"},"align":"full","backgroundColor":"superficie","style":{"spacing":{"padding":{"top":"var:preset|spacing|seccion-fondo","bottom":"var:preset|spacing|seccion-fondo"},"blockGap":"var:preset|spacing|70"}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull has-superficie-background-color has-background" style="padding-top:var(--wp--preset--spacing--seccion-fondo);padding-bottom:var(--wp--preset--spacing--seccion-fondo)"><!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Encabezado', 'grivalmar' ); ?>"},"className":"is-style-encabezado","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-encabezado"><!-- wp:paragraph {"className":"is-style-eyebrow","style":{"typography":{"textAlign":"center"}},"textColor":"acento-claro"} -->
<p class="has-text-align-center is-style-eyebrow has-acento-claro-color has-text-color"><?php echo esc_html__( 'Cómo trabajamos', 'grivalmar' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"style":{"typography":{"textAlign":"center"}}} -->
<h2 class="wp-block-heading has-text-align-center"><?php echo esc_html__( 'Un solo equipo para especificar, abastecer y dar seguimiento', 'grivalmar' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}},"textColor":"texto-secundario"} -->
<p class="has-text-align-center has-texto-secundario-color has-text-color"><?php echo esc_html__( 'Cada cliente opera distinto. Por eso coordinamos el producto, los volúmenes y los tiempos de entrega según los requerimientos técnicos de tu proceso.', 'grivalmar' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Puntos', 'grivalmar' ); ?>"},"align":"wide","className":"is-style-filas","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide is-style-filas"><!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Punto', 'grivalmar' ); ?>"},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"grivalmar/matraz"} /-->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html__( 'Asesoría técnica de producto', 'grivalmar' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Revisamos tu proceso junto a tu equipo y te recomendamos el insumo y la presentación que mejor se ajustan a lo que necesitas.', 'grivalmar' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Punto', 'grivalmar' ); ?>"},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"grivalmar/calendario-check"} /-->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html__( 'Abastecimiento programado', 'grivalmar' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Planificamos volúmenes y fechas de entrega según tu calendario de cosecha o producción, para que el producto esté disponible cuando tu operación lo necesita.', 'grivalmar' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Punto', 'grivalmar' ); ?>"},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"grivalmar/camion"} /-->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html__( 'Coordinación logística', 'grivalmar' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Coordinamos el traslado desde el fabricante hasta tu planta y damos seguimiento a cada embarque.', 'grivalmar' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Punto', 'grivalmar' ); ?>"},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"grivalmar/documento"} /-->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html__( 'Documentación y calidad', 'grivalmar' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Te entregamos fichas técnicas, hojas de seguridad y certificados de los productos que comercializamos.', 'grivalmar' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Punto', 'grivalmar' ); ?>"},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"grivalmar/mensaje"} /-->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html__( 'Seguimiento cercano', 'grivalmar' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Escríbenos cuando lo necesites. Te acompañamos antes, durante y después de la entrega, y si surge una urgencia, nos movemos para buscar una solución.', 'grivalmar' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
