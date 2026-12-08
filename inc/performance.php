<?php
/**
 * Rendimiento.
 *
 * - Limpia el <head>: emojis, oEmbed discovery, wlwmanifest, RSD y shortlink.
 * - Precarga la fuente Inter (los archivos se declaran en theme.json).
 * - Carga los estilos de cada bloque solo en las páginas que lo usan.
 * - No carga jQuery en el frontend salvo que algún script la necesite.
 *
 * @package Grivalmar
 */

defined( 'ABSPATH' ) || exit;

/**
 * Quita del <head> lo que el sitio no usa.
 */
function grivalmar_limpiar_head() {
	// Emojis: los navegadores actuales los muestran sin ayuda.
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'embed_head', 'print_emoji_detection_script' );
	remove_action( 'enqueue_embed_scripts', 'wp_enqueue_emoji_styles' );
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
	add_filter( 'emoji_svg_url', '__return_false' ); // Quita también el dns-prefetch a s.w.org.

	// oEmbed discovery: evita que otros sitios incrusten nuestras páginas con un <link>.
	remove_action( 'wp_head', 'wp_oembed_add_discovery_links', 4 );
	remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
	remove_action( 'wp_head', 'wp_oembed_add_host_js' );

	// Really Simple Discovery y Windows Live Writer (clientes de escritorio antiguos).
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wlwmanifest_link' ); // Ya no existe en WordPress reciente; se deja por si vuelve.

	// Shortlink (?p=123) en el <head> y en la cabecera HTTP.
	remove_action( 'wp_head', 'wp_shortlink_wp_head', 10 );
	remove_action( 'template_redirect', 'wp_shortlink_header', 11 );
}
add_action( 'init', 'grivalmar_limpiar_head' );

/**
 * Archivos de fuente a precargar: los de estilo normal declarados en theme.json.
 *
 * Así theme.json es la única fuente de las rutas: si se cambia una fuente
 * allá, la precarga se actualiza sola.
 *
 * @return string[] URLs de los archivos .woff2.
 */
function grivalmar_fuentes_a_precargar() {
	$familias = wp_get_global_settings( array( 'typography', 'fontFamilies', 'theme' ) );
	$urls     = array();

	foreach ( (array) $familias as $familia ) {
		if ( empty( $familia['fontFace'] ) ) {
			continue;
		}

		foreach ( $familia['fontFace'] as $cara ) {
			if ( isset( $cara['fontStyle'] ) && 'normal' !== $cara['fontStyle'] ) {
				continue; // Las itálicas se cargan solo cuando aparecen.
			}

			foreach ( (array) $cara['src'] as $src ) {
				if ( 0 !== strpos( $src, 'file:./' ) || '.woff2' !== substr( $src, -6 ) ) {
					continue;
				}

				$relativa = substr( $src, strlen( 'file:./' ) );
				if ( file_exists( get_theme_file_path( $relativa ) ) ) {
					$urls[] = get_theme_file_uri( $relativa ); // Misma URL que usa el @font-face de WordPress.
				}
			}
		}
	}

	return array_unique( $urls );
}

/**
 * Imprime los <link rel="preload"> de las fuentes principales.
 */
function grivalmar_precargar_fuentes() {
	foreach ( grivalmar_fuentes_a_precargar() as $url ) {
		printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( $url ) );
	}
}
add_action( 'wp_head', 'grivalmar_precargar_fuentes', 1 );

// Cada bloque de core carga su CSS solo si está en la página (los temas de bloques ya lo hacen; se deja explícito).
add_filter( 'should_load_separate_core_block_assets', '__return_true' );

/**
 * No carga jQuery en el frontend salvo como dependencia.
 *
 * wp_dequeue_script() solo quita la carga directa: si algún script la
 * declara como dependencia, WordPress la sigue cargando y nada se rompe.
 */
function grivalmar_sin_jquery() {
	wp_dequeue_script( 'jquery' );
}
add_action( 'wp_enqueue_scripts', 'grivalmar_sin_jquery', PHP_INT_MAX );
