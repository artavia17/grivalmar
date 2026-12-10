<?php
/**
 * Title: Página no encontrada
 * Slug: grivalmar/404
 * Inserter: no
 * Description: Contenido de la plantilla 404. Se edita desde Editor del sitio → Plantillas → Página 404.
 *
 * Diseño (09/12/2026, elegido por el usuario: "franja gris, como la página
 * Contacto"): franja gris a todo el ancho que sube detrás de la cabecera
 * (cabecera.scss) con las Columnas "Texto y formulario": a la izquierda un
 * antetítulo "Error 404", el H1, un texto y el botón "Volver al inicio"
 * (estilo Azul); a la derecha un Panel blanco con enlaces a las páginas
 * principales (párrafos "Enlace con flecha"). Las direcciones son cadenas
 * traducibles ("Dirección de la página …"), así en inglés llevan a las
 * páginas en inglés.
 *
 * @package Grivalmar
 */

defined( 'ABSPATH' ) || exit;

$grivalmar_paginas = array(
	array( __( 'Quiénes somos', 'grivalmar' ), _x( '/quienes-somos/', 'Dirección de la página Quiénes somos', 'grivalmar' ) ),
	array( __( 'Soluciones', 'grivalmar' ), _x( '/soluciones/', 'Dirección de la página Soluciones', 'grivalmar' ) ),
	array( 'Grillo MÁS', _x( '/grillo-mas/', 'Dirección de la página Grillo MÁS', 'grivalmar' ) ),
	array( __( 'Responsabilidad social', 'grivalmar' ), _x( '/responsabilidad-social/', 'Dirección de la página Responsabilidad social', 'grivalmar' ) ),
	array( __( 'Contacto', 'grivalmar' ), grivalmar_url_contacto() ),
);
?>
<!-- wp:group {"tagName":"section","metadata":{"name":"<?php echo esc_attr__( 'Página no encontrada', 'grivalmar' ); ?>"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|seccion-fondo","bottom":"var:preset|spacing|seccion-fondo"}}},"backgroundColor":"superficie","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull has-superficie-background-color has-background" style="padding-top:var(--wp--preset--spacing--seccion-fondo);padding-bottom:var(--wp--preset--spacing--seccion-fondo)"><!-- wp:columns {"align":"wide","className":"is-style-texto-formulario","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60","left":"var:preset|spacing|70"}}}} -->
<div class="wp-block-columns alignwide is-style-texto-formulario"><!-- wp:column {"metadata":{"name":"<?php echo esc_attr__( 'Texto', 'grivalmar' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"acento-claro"} -->
<p class="is-style-eyebrow has-acento-claro-color has-text-color"><?php echo esc_html__( 'Error 404', 'grivalmar' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php echo wp_kses_post( __( 'No encontramos esta página. <span class="grivalmar-acento">Te ayudamos a seguir.</span>', 'grivalmar' ) ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"texto-secundario"} -->
<p class="has-texto-secundario-color has-text-color"><?php echo esc_html__( 'Puede que la dirección esté mal escrita o que la página ya no exista. Vuelve al inicio o elige una de estas páginas.', 'grivalmar' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-azul"} -->
<div class="wp-block-button is-style-azul"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html__( 'Volver al inicio', 'grivalmar' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"metadata":{"name":"<?php echo esc_attr__( 'Páginas', 'grivalmar' ); ?>"}} -->
<div class="wp-block-column"><!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Panel', 'grivalmar' ); ?>"},"className":"is-style-panel","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-panel"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Quizás buscabas', 'grivalmar' ); ?></h2>
<!-- /wp:heading -->
<?php foreach ( $grivalmar_paginas as $grivalmar_pagina ) : ?>

<!-- wp:paragraph {"className":"is-style-enlace-flecha"} -->
<p class="is-style-enlace-flecha"><a href="<?php echo esc_url( $grivalmar_pagina[1] ); ?>"><?php echo esc_html( $grivalmar_pagina[0] ); ?></a></p>
<!-- /wp:paragraph -->
<?php endforeach; ?></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
