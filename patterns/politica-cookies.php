<?php
/**
 * Title: Política de cookies
 * Slug: grivalmar/politica-cookies
 * Categories: grivalmar
 * Keywords: cookies, privacidad, política, legal
 * Viewport Width: 1440
 * Description: Política de cookies: franja gris con el título, los tipos de cookies y las cookies del sitio en tarjetas, y una tarjeta oscura para cambiar la elección.
 *
 * Texto base escrito el 09/12/2026 a partir de las cookies que el sitio usa
 * de verdad (inc/cookies.php y el selector de idioma). Lo debe revisar el
 * cliente o su asesor legal. Si se agregan cookies de análisis o marketing,
 * hay que sumarlas a "Cookies que guarda el sitio".
 *
 * Diseño (rehecho el mismo día: el usuario vio la primera versión, texto
 * corrido con una tabla, "muy fea"): solo piezas del sitio.
 * - Franja gris a todo el ancho (sube detrás de la cabecera, como Contacto):
 *   en dos columnas alineadas abajo, el antetítulo y el H1 a la izquierda y
 *   el texto y la fecha a la derecha (como los encabezados de abajo).
 * - "Tipos de cookies": encabezado con texto al costado (como Oficinas) y
 *   tres "Tarjeta con borde" con una insignia ("Siempre activas" en azul,
 *   "Solo si las aceptas" de contorno), título y texto.
 * - "Cookies que guarda el sitio": tres "Tarjeta con borde" con el nombre
 *   en palabras, para qué sirve, una línea y el nombre técnico y la
 *   duración.
 * - "Tarjeta de llamado" (oscura) para cambiar la elección: el botón lleva
 *   a #configurar-cookies (reabre el aviso) y la nota da el correo.
 *
 * @package Grivalmar
 */

defined( 'ABSPATH' ) || exit;

$grivalmar_insignia = static function ( $texto, $azul ) {
	$atributos = array(
		'texto' => $texto,
		'icono' => '',
	);
	if ( $azul ) {
		$atributos['className'] = 'is-style-azul';
	}
	return wp_json_encode( $atributos, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
};

$grivalmar_tipos = array(
	array( __( 'Siempre activas', 'grivalmar' ), true, __( 'Necesarias', 'grivalmar' ), __( 'Guardan el idioma que elegiste y tu elección sobre las cookies. Sin ellas el sitio no funciona bien.', 'grivalmar' ) ),
	array( __( 'Solo si las aceptas', 'grivalmar' ), false, __( 'Análisis', 'grivalmar' ), __( 'Nos dicen, de forma anónima, cuántas personas visitan el sitio y qué páginas usan, para mejorarlo.', 'grivalmar' ) ),
	array( __( 'Solo si las aceptas', 'grivalmar' ), false, __( 'Marketing', 'grivalmar' ), __( 'Permiten mostrarte contenido y anuncios relacionados con Grivalmar en otros sitios.', 'grivalmar' ) ),
);

$grivalmar_cookies = array(
	array( __( 'Tu elección sobre las cookies', 'grivalmar' ), __( 'Recuerda qué tipos de cookies aceptaste, para no volver a preguntarte.', 'grivalmar' ), 'grivalmar_cookies', __( '6 meses', 'grivalmar' ) ),
	array( __( 'Idioma', 'grivalmar' ), __( 'Recuerda si elegiste ver el sitio en español o en inglés.', 'grivalmar' ), 'grivalmar_idioma', __( '1 año', 'grivalmar' ) ),
	array( __( 'Sesión del panel', 'grivalmar' ), __( 'Solo para el equipo que administra el sitio: mantienen la sesión iniciada.', 'grivalmar' ), 'wordpress_*, wp-settings-*', __( 'La sesión o hasta 1 año', 'grivalmar' ) ),
);
?>
<!-- wp:group {"tagName":"section","metadata":{"name":"<?php echo esc_attr__( 'Encabezado', 'grivalmar' ); ?>"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|seccion-fondo","bottom":"var:preset|spacing|seccion-fondo"}}},"backgroundColor":"superficie","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull has-superficie-background-color has-background" style="padding-top:var(--wp--preset--spacing--seccion-fondo);padding-bottom:var(--wp--preset--spacing--seccion-fondo)"><!-- wp:columns {"verticalAlignment":"bottom","align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|70"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-bottom"><!-- wp:column {"verticalAlignment":"bottom","width":"58%","metadata":{"name":"<?php echo esc_attr__( 'Título', 'grivalmar' ); ?>"}} -->
<div class="wp-block-column is-vertically-aligned-bottom" style="flex-basis:58%"><!-- wp:group {"className":"is-style-encabezado","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-encabezado"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"acento-claro"} -->
<p class="is-style-eyebrow has-acento-claro-color has-text-color"><?php echo esc_html__( 'Privacidad', 'grivalmar' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php echo esc_html__( 'Política de cookies', 'grivalmar' ); ?></h1>
<!-- /wp:heading --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"bottom","width":"42%","metadata":{"name":"<?php echo esc_attr__( 'Texto', 'grivalmar' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-column is-vertically-aligned-bottom" style="flex-basis:42%"><!-- wp:paragraph {"textColor":"texto-secundario"} -->
<p class="has-texto-secundario-color has-text-color"><?php echo esc_html__( 'Las cookies son pequeños archivos de texto que un sitio guarda en tu navegador para recordar información entre una visita y otra. Aquí te contamos cuáles usamos, para qué sirven y cómo cambiar tu elección.', 'grivalmar' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"texto-suave","fontSize":"small"} -->
<p class="has-texto-suave-color has-text-color has-small-font-size"><?php echo esc_html__( 'Última actualización: 9 de diciembre de 2026.', 'grivalmar' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","metadata":{"name":"<?php echo esc_attr__( 'Tipos de cookies', 'grivalmar' ); ?>"},"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|seccion","bottom":"var:preset|spacing|seccion"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<section class="wp-block-group alignwide" style="padding-top:var(--wp--preset--spacing--seccion);padding-bottom:var(--wp--preset--spacing--seccion)"><!-- wp:columns {"verticalAlignment":"bottom","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|70"}}}} -->
<div class="wp-block-columns are-vertically-aligned-bottom"><!-- wp:column {"verticalAlignment":"bottom","width":"66.66%","metadata":{"name":"<?php echo esc_attr__( 'Encabezado', 'grivalmar' ); ?>"}} -->
<div class="wp-block-column is-vertically-aligned-bottom" style="flex-basis:66.66%"><!-- wp:group {"className":"is-style-encabezado","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-encabezado"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"acento-claro"} -->
<p class="is-style-eyebrow has-acento-claro-color has-text-color"><?php echo esc_html__( 'Tipos de cookies', 'grivalmar' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Hoy solo usamos las necesarias', 'grivalmar' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"bottom","width":"33.33%","metadata":{"name":"<?php echo esc_attr__( 'Texto', 'grivalmar' ); ?>"}} -->
<div class="wp-block-column is-vertically-aligned-bottom" style="flex-basis:33.33%"><!-- wp:paragraph {"textColor":"texto-secundario"} -->
<p class="has-texto-secundario-color has-text-color"><?php echo esc_html__( 'No usamos cookies de análisis ni de marketing. Si un día las agregamos, solo se activarán si las aceptas.', 'grivalmar' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Tarjetas', 'grivalmar' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"grid","columnCount":3}} -->
<div class="wp-block-group"><?php foreach ( $grivalmar_tipos as $grivalmar_indice => $grivalmar_tipo ) : ?><?php echo 0 === $grivalmar_indice ? '' : "\n\n"; ?><!-- wp:group {"metadata":{"name":"<?php echo esc_attr( $grivalmar_tipo[2] ); ?>"},"className":"is-style-tarjeta-borde","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-tarjeta-borde"><!-- wp:grivalmar/badge <?php echo $grivalmar_insignia( $grivalmar_tipo[0], $grivalmar_tipo[1] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON codificado con wp_json_encode. ?> /-->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html( $grivalmar_tipo[2] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"texto-suave"} -->
<p class="has-texto-suave-color has-text-color"><?php echo esc_html( $grivalmar_tipo[3] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><?php endforeach; ?></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","metadata":{"name":"<?php echo esc_attr__( 'Cookies del sitio', 'grivalmar' ); ?>"},"align":"wide","style":{"spacing":{"padding":{"bottom":"var:preset|spacing|seccion"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<section class="wp-block-group alignwide" style="padding-bottom:var(--wp--preset--spacing--seccion)"><!-- wp:group {"className":"is-style-encabezado","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-encabezado"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"acento-claro"} -->
<p class="is-style-eyebrow has-acento-claro-color has-text-color"><?php echo esc_html__( 'En detalle', 'grivalmar' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Cookies que guarda el sitio', 'grivalmar' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Tarjetas', 'grivalmar' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"grid","columnCount":3}} -->
<div class="wp-block-group"><?php foreach ( $grivalmar_cookies as $grivalmar_indice => $grivalmar_cookie ) : ?><?php echo 0 === $grivalmar_indice ? '' : "\n\n"; ?><!-- wp:group {"metadata":{"name":"<?php echo esc_attr( $grivalmar_cookie[0] ); ?>"},"className":"is-style-tarjeta-borde","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-tarjeta-borde"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html( $grivalmar_cookie[0] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"texto-suave"} -->
<p class="has-texto-suave-color has-text-color"><?php echo esc_html( $grivalmar_cookie[1] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:separator {"className":"is-style-wide","backgroundColor":"borde"} -->
<hr class="wp-block-separator has-text-color has-borde-color has-alpha-channel-opacity has-borde-background-color has-background is-style-wide"/>
<!-- /wp:separator -->

<!-- wp:paragraph -->
<p><strong><?php echo esc_html__( 'Duración:', 'grivalmar' ); ?></strong> <?php echo esc_html( $grivalmar_cookie[3] ); ?><br><strong><?php echo esc_html__( 'Nombre:', 'grivalmar' ); ?></strong> <code><?php echo esc_html( $grivalmar_cookie[2] ); ?></code></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><?php endforeach; ?></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","metadata":{"name":"<?php echo esc_attr__( 'Cambiar tu elección', 'grivalmar' ); ?>"},"align":"wide","style":{"spacing":{"padding":{"bottom":"var:preset|spacing|seccion"}}},"layout":{"type":"default"}} -->
<section class="wp-block-group alignwide" style="padding-bottom:var(--wp--preset--spacing--seccion)"><!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Tarjeta', 'grivalmar' ); ?>"},"className":"is-style-tarjeta-llamado","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-tarjeta-llamado"><!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|70"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","metadata":{"name":"<?php echo esc_attr__( 'Título', 'grivalmar' ); ?>"}} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( '¿Quieres cambiar', 'grivalmar' ); ?> <span class="grivalmar-acento"><?php echo esc_html__( 'tu elección?', 'grivalmar' ); ?></span></h2>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","metadata":{"name":"<?php echo esc_attr__( 'Texto', 'grivalmar' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:paragraph {"textColor":"texto-suave"} -->
<p class="has-texto-suave-color has-text-color"><?php echo esc_html__( 'Puedes cambiarla cuando quieras desde aquí o con "Configurar cookies", al pie de cada página. También puedes borrar o bloquear las cookies desde tu navegador; si bloqueas las necesarias, algunas partes del sitio podrían no funcionar bien.', 'grivalmar' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-claro"} -->
<div class="wp-block-button is-style-claro"><a class="wp-block-button__link wp-element-button" href="#configurar-cookies"><?php echo esc_html__( 'Configurar cookies', 'grivalmar' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:paragraph {"textColor":"texto-suave"} -->
<p class="has-texto-suave-color has-text-color"><?php echo wp_kses_post( __( '¿Preguntas sobre esta política? Escríbenos a <a href="mailto:info@grivalmar.com">info@grivalmar.com</a>.', 'grivalmar' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
