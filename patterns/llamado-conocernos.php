<?php
/**
 * Title: Llamado a la acción en fila (tarjeta oscura)
 * Slug: grivalmar/llamado-conocernos
 * Categories: grivalmar
 * Keywords: llamado, contacto, café, whatsapp, conocernos, quiénes somos
 * Viewport Width: 1440
 * Description: Tarjeta oscura con un título y un texto a la izquierda y un botón a la derecha.
 *
 * Contenido de ejemplo tomado del diseño de Quiénes somos. El Grupo lleva el
 * estilo "Tarjeta de llamado" y adentro un Grupo en fila (separados a los
 * extremos y centrados a lo alto) con el texto y el botón; en el teléfono,
 * el botón pasa abajo, a todo el ancho. "Tomémonos un café" (Primario con el
 * ícono de chat) abre el WhatsApp de Ecuador, como los otros botones de
 * chat. Sin relleno arriba: va después de una sección que ya deja su aire
 * abajo (ver "Ritmo entre secciones").
 *
 * @package Grivalmar
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","metadata":{"name":"<?php echo esc_attr__( 'Llamado a la acción', 'grivalmar' ); ?>"},"align":"wide","style":{"spacing":{"padding":{"bottom":"var:preset|spacing|seccion"}}},"layout":{"type":"default"}} -->
<section class="wp-block-group alignwide" style="padding-bottom:var(--wp--preset--spacing--seccion)"><!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Tarjeta', 'grivalmar' ); ?>"},"className":"is-style-tarjeta-llamado","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-tarjeta-llamado"><!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Fila', 'grivalmar' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Texto', 'grivalmar' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( '¿Quieres conocernos?', 'grivalmar' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"texto-suave"} -->
<p class="has-texto-suave-color has-text-color"><?php echo esc_html__( 'Nos interesa conocer cómo trabajas para acompañarte en la elección de tus insumos y coordinar su suministro.', 'grivalmar' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-primario has-icono-mensaje"} -->
<div class="wp-block-button is-style-primario has-icono-mensaje"><a class="wp-block-button__link wp-element-button" href="https://wa.me/593985808909" target="_blank" rel="noreferrer noopener"><?php echo esc_html__( 'Tomémonos un café', 'grivalmar' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
