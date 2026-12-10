<?php
/**
 * Title: Llamado a la acción (tarjeta oscura)
 * Slug: grivalmar/llamado-producto
 * Categories: grivalmar
 * Keywords: llamado, contacto, whatsapp, distribuir, pedido, cosecha
 * Viewport Width: 1440
 * Description: Tarjeta oscura con un título con una parte resaltada y, al lado, un texto, dos botones (WhatsApp y distribuir) y una nota.
 *
 * Contenido de ejemplo tomado del diseño de la página Grillo MÁS. El Grupo
 * lleva el estilo "Tarjeta de llamado" (fondo oscuro y acento amarillo) y
 * adentro unas Columnas: el título en la primera y el texto, los botones y
 * la nota en la segunda. "¿Lo conversamos?" (estilo Primario con el ícono de
 * chat) abre el WhatsApp de Ecuador; "Distribuir Grillo MÁS" (Secundario)
 * lleva a Contacto con "Alianza comercial" elegida y el mensaje escrito
 * (grivalmar_url_contacto(), 09/12/2026). Sin
 * relleno arriba: va después de una sección que ya deja su aire abajo (ver
 * "Ritmo entre secciones").
 *
 * @package Grivalmar
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","metadata":{"name":"<?php echo esc_attr__( 'Llamado a la acción', 'grivalmar' ); ?>"},"align":"wide","style":{"spacing":{"padding":{"bottom":"var:preset|spacing|seccion"}}},"layout":{"type":"default"}} -->
<section class="wp-block-group alignwide" style="padding-bottom:var(--wp--preset--spacing--seccion)"><!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Tarjeta', 'grivalmar' ); ?>"},"className":"is-style-tarjeta-llamado","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-tarjeta-llamado"><!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|70"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","metadata":{"name":"<?php echo esc_attr__( 'Título', 'grivalmar' ); ?>"}} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( '¿Necesitas Grillo MÁS para', 'grivalmar' ); ?> <span class="grivalmar-acento"><?php echo esc_html__( 'tu próxima cosecha?', 'grivalmar' ); ?></span></h2>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","metadata":{"name":"<?php echo esc_attr__( 'Texto', 'grivalmar' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:paragraph {"textColor":"texto-suave"} -->
<p class="has-texto-suave-color has-text-color"><?php echo esc_html__( 'Cuéntanos qué volumen necesitas y para cuándo. Coordinamos las entregas contigo y te acompañamos en el uso del producto.', 'grivalmar' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-primario has-icono-mensaje"} -->
<div class="wp-block-button is-style-primario has-icono-mensaje"><a class="wp-block-button__link wp-element-button" href="https://wa.me/593985808909" target="_blank" rel="noreferrer noopener"><?php echo esc_html__( '¿Lo conversamos?', 'grivalmar' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-secundario"} -->
<div class="wp-block-button is-style-secundario"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( grivalmar_url_contacto( array( 'tipo' => __( 'Alianza comercial', 'grivalmar' ), 'mensaje' => __( 'Hola, me interesa distribuir Grillo MÁS.', 'grivalmar' ) ) ) ); ?>"><?php echo esc_html__( 'Distribuir Grillo MÁS', 'grivalmar' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:paragraph {"textColor":"texto-suave"} -->
<p class="has-texto-suave-color has-text-color"><?php echo esc_html__( 'Hablas directamente con una persona del equipo que da seguimiento a tu pedido.', 'grivalmar' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
