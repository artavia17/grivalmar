<?php
/**
 * Title: Quiénes somos (tarjeta con foto)
 * Slug: grivalmar/quienes-somos
 * Categories: grivalmar, about
 * Keywords: quiénes somos, nosotros, empresa, tarjeta, foto
 * Viewport Width: 1440
 * Description: Tarjeta blanca con una foto y, al lado, antetítulo, título con acento, dos párrafos y un botón. Si va justo después del hero, sube sobre él.
 *
 * Contenido de ejemplo tomado del diseño. Al insertarlo, todo se edita en la
 * página: textos, enlace del botón y foto (que no viene incluida: se elige
 * en la barra lateral del bloque Imagen responsive, con su texto alternativo).
 * El aspecto es el estilo "Tarjeta" del Grupo (styles/blocks/grupo-tarjeta.json
 * y src/secciones/tarjeta.scss).
 *
 * @package Grivalmar
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","metadata":{"name":"<?php echo esc_attr__( 'Quiénes somos', 'grivalmar' ); ?>"},"align":"wide","className":"is-style-tarjeta","layout":{"type":"default"}} -->
<section class="wp-block-group alignwide is-style-tarjeta"><!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns"><!-- wp:column {"metadata":{"name":"<?php echo esc_attr__( 'Foto', 'grivalmar' ); ?>"}} -->
<div class="wp-block-column"><!-- wp:grivalmar/imagen-responsive {"className":"is-ampliable"} /--></div>
<!-- /wp:column -->

<!-- wp:column {"metadata":{"name":"<?php echo esc_attr__( 'Texto', 'grivalmar' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"acento-claro"} -->
<p class="is-style-eyebrow has-acento-claro-color has-text-color"><?php echo esc_html__( 'Quiénes somos', 'grivalmar' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo wp_kses_post( __( 'Experiencia, respaldo técnico y <span class="grivalmar-acento">suministro que responde a tu proceso</span>', 'grivalmar' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Somos Grivalmar. Comercializamos insumos químicos y materias primas para procesos industriales en Latinoamérica. Nuestro equipo reúne más de 15 años de experiencia combinada. Contamos con conocimiento técnico y productos certificados para atender las necesidades de tu industria.', 'grivalmar' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Nos interesa conocer cómo trabajas para acompañarte en la elección de tus insumos y coordinar su suministro. Durante ese proceso, tienes contacto directo con un equipo que da seguimiento y busca soluciones contigo.', 'grivalmar' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-primario has-icono-mensaje"} -->
<div class="wp-block-button is-style-primario has-icono-mensaje"><a class="wp-block-button__link wp-element-button"><?php echo esc_html__( 'Tomémonos un café', 'grivalmar' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
