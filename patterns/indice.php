<?php
/**
 * Title: Índice de la página (fila numerada)
 * Slug: grivalmar/indice
 * Categories: grivalmar
 * Keywords: índice, industrias, navegación, anclas, soluciones
 * Viewport Width: 1440
 * Description: Una fila de enlaces numerados a las secciones de la página, separados por líneas finas, con una línea abajo.
 *
 * Contenido de ejemplo tomado del diseño de Soluciones. La sección lleva el
 * estilo de Grupo "Índice" (a todo el ancho, con una línea abajo); cada ítem
 * es un Grupo con dos párrafos: el número y el título, que enlaza al ancla
 * de su sección (en el bloque de esa sección: Avanzado → Ancla HTML). Para
 * sumar uno, se duplica un Grupo "Ítem". La sección se nombra con
 * aria-label para los lectores de pantalla.
 *
 * @package Grivalmar
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","metadata":{"name":"<?php echo esc_attr__( 'Índice', 'grivalmar' ); ?>"},"ariaLabel":"<?php echo esc_attr__( 'Industrias', 'grivalmar' ); ?>","align":"full","className":"is-style-indice","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull is-style-indice" aria-label="<?php echo esc_attr__( 'Industrias', 'grivalmar' ); ?>"><!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Lista', 'grivalmar' ); ?>"},"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Ítem', 'grivalmar' ); ?>"},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph -->
<p>01</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="#acuicultura"><?php echo esc_html__( 'Acuicultura', 'grivalmar' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Ítem', 'grivalmar' ); ?>"},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph -->
<p>02</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="#nutricion-animal"><?php echo esc_html__( 'Nutrición animal', 'grivalmar' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Ítem', 'grivalmar' ); ?>"},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph -->
<p>03</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="#alimentos-procesos-industriales"><?php echo esc_html__( 'Alimentos y procesos industriales', 'grivalmar' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
