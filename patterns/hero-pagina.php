<?php
/**
 * Title: Hero de página (Quiénes somos)
 * Slug: grivalmar/hero-pagina
 * Categories: grivalmar, featured
 * Keywords: hero, página, portada, quiénes somos, banner
 * Viewport Width: 1440
 * Description: Portada de una página interna con foto de fondo: antetítulo, título con una parte resaltada, texto y un botón, en una columna a la izquierda.
 *
 * Es el bloque Hero con el diseño "Página" (variación "Hero de página").
 * Contenido de ejemplo tomado del diseño de Quiénes somos. La foto de fondo
 * se elige en la barra lateral (en Quiénes somos, la misma de Inicio). La
 * parte resaltada del título lleva el formato "Acento" (en celeste en este
 * diseño) y el antetítulo el color "Acento azul sobre oscuro". El botón lleva
 * al WhatsApp de Ecuador, como el de "Contacto".
 *
 * @package Grivalmar
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:grivalmar/hero {"diseno":"pagina"} -->
<!-- wp:group {"templateLock":false,"metadata":{"name":"<?php echo esc_attr__( 'Contenido', 'grivalmar' ); ?>"},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"acento-azul-oscuro"} -->
<p class="is-style-eyebrow has-acento-azul-oscuro-color has-text-color"><?php echo esc_html__( 'Quiénes somos', 'grivalmar' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php echo esc_html__( 'Comercializamos químicos y materias primas.', 'grivalmar' ); ?> <span class="grivalmar-acento"><?php echo esc_html__( 'Nos involucramos para que tu operación siga en marcha.', 'grivalmar' ); ?></span></h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Cuéntanos qué necesitas y para cuándo: te atendemos directamente y coordinamos el suministro contigo. Si surge una urgencia, nos movemos para buscar una solución.', 'grivalmar' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-primario has-icono-mensaje"} -->
<div class="wp-block-button is-style-primario has-icono-mensaje"><a class="wp-block-button__link wp-element-button" href="https://wa.me/593985808909" target="_blank" rel="noreferrer noopener"><?php echo esc_html__( '¿Lo conversamos?', 'grivalmar' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
<!-- /wp:grivalmar/hero -->
