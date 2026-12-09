<?php
/**
 * Title: Pie de página
 * Slug: grivalmar/pie
 * Inserter: no
 * Description: Franja azul marino con la marca (logo, frase y redes), un mensaje con el botón de WhatsApp, las oficinas y la línea de derechos. La carga la parte de plantilla "Pie de página" (parts/footer.html).
 *
 * Los textos salen del tema traducidos (languages/): en las páginas en
 * inglés el pie sale en inglés. Si la parte se edita en el Editor del sitio,
 * los textos quedan fijos: para otro idioma se crea la parte "footer-{código}"
 * (inc/idiomas/plantillas.php).
 *
 * El grupo lleva el estilo "Pie" (fondo `primario`, texto blanco, enlaces
 * sin subrayado) y la clase `is-contexto-oscuro` ("Texto suave" en su versión
 * sobre oscuro). Las tres partes van en Columnas; en el teléfono, una debajo
 * de la otra y alineadas a la izquierda (elegido por el usuario el
 * 09/12/2026). El logo es el del sitio con el estilo "Blanco". La línea de
 * derechos es el bloque "Derechos reservados": el año cambia solo.
 *
 * La frase de la marca, el mensaje y los derechos no tienen tamaño elegido ni
 * el grupo relleno abajo: los pone el estilo "Pie" (src/secciones/pie.scss),
 * que los agranda desde laptop (el tamaño elegido en el editor lleva
 * !important y no dejaría escalarlo).
 *
 * Los enlaces de las redes apuntan a "#" hasta tener los perfiles; el botón
 * lleva al WhatsApp de Ecuador, como el de "Contacto".
 *
 * @package Grivalmar
 */

defined( 'ABSPATH' ) || exit;

$grivalmar_redes = array( 'LinkedIn', 'Facebook', 'Instagram' );
?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Pie de página', 'grivalmar' ); ?>"},"align":"full","className":"is-style-pie is-contexto-oscuro","style":{"spacing":{"padding":{"top":"var:preset|spacing|seccion-fondo"},"blockGap":"var:preset|spacing|60"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-pie is-contexto-oscuro" style="padding-top:var(--wp--preset--spacing--seccion-fondo)"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60","left":"var:preset|spacing|70"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"metadata":{"name":"<?php echo esc_attr__( 'Marca', 'grivalmar' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
<div class="wp-block-column"><!-- wp:site-logo {"width":152,"className":"is-style-blanco"} /-->

<!-- wp:paragraph {"textColor":"texto-suave"} -->
<p class="has-texto-suave-color has-text-color"><?php echo esc_html__( 'Químicos y materias primas para que tu operación siga adelante.', 'grivalmar' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Redes', 'grivalmar' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group"><?php foreach ( $grivalmar_redes as $grivalmar_red ) : ?><!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"}},"fontSize":"small"} -->
<p class="has-small-font-size" style="font-weight:600"><a href="#"><?php echo esc_html( $grivalmar_red ); ?></a></p>
<!-- /wp:paragraph -->

<?php endforeach; ?></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"metadata":{"name":"<?php echo esc_attr__( 'Mensaje', 'grivalmar' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
<div class="wp-block-column"><!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"}}} -->
<p style="font-weight:600"><?php echo esc_html__( 'Sabemos que las necesidades de tu operación no siempre pueden esperar. Escríbenos cuando lo necesites: estamos pendientes para atender tus consultas, buscar alternativas y dar seguimiento.', 'grivalmar' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-claro"} -->
<div class="wp-block-button is-style-claro"><a class="wp-block-button__link wp-element-button" href="https://wa.me/593985808909" target="_blank" rel="noreferrer noopener"><?php echo esc_html__( 'Escríbenos por WhatsApp', 'grivalmar' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"metadata":{"name":"<?php echo esc_attr__( 'Oficinas', 'grivalmar' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"texto-suave"} -->
<p class="is-style-eyebrow has-texto-suave-color has-text-color"><?php echo esc_html__( 'Oficinas', 'grivalmar' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"metadata":{"name":"USA"},"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"}},"fontSize":"small"} -->
<p class="has-small-font-size" style="font-weight:600"><?php echo esc_html__( 'USA', 'grivalmar' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"texto-suave","fontSize":"small"} -->
<p class="has-texto-suave-color has-text-color has-small-font-size">25420 Kuykendahl Rd.<br>Ste. B 100<br>The Woodlands, TX</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Ecuador"},"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"}},"fontSize":"small"} -->
<p class="has-small-font-size" style="font-weight:600"><?php echo esc_html__( 'Ecuador', 'grivalmar' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"texto-suave","fontSize":"small"} -->
<p class="has-texto-suave-color has-text-color has-small-font-size"><?php echo esc_html__( 'Edificio Los Arcos, Oficina 109', 'grivalmar' ); ?><br><?php echo esc_html__( 'Guayaquil, Ecuador', 'grivalmar' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:separator {"align":"wide","className":"is-style-wide"} -->
<hr class="wp-block-separator alignwide has-alpha-channel-opacity is-style-wide"/>
<!-- /wp:separator -->

<!-- wp:grivalmar/derechos {"align":"wide","textColor":"texto-suave","style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} /--></div>
<!-- /wp:group -->
