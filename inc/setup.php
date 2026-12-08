<?php
/**
 * Configuración básica del tema.
 *
 * @package Grivalmar
 */

defined( 'ABSPATH' ) || exit;

/**
 * Declara los soportes del tema.
 *
 * Los temas de bloques ya activan varios de estos por defecto; se declaran
 * explícitamente para que quede claro de qué depende el tema.
 */
function grivalmar_setup() {
	// WordPress imprime el <title>; el SEO lo ajusta en inc/seo.php.
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
	);
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );

	// Los estilos complementarios también se ven en el editor.
	add_editor_style( array( 'assets/css/theme.css', 'build/cabecera/index.css', 'build/secciones/index.css' ) );

	// Las páginas tienen extracto: la meta descripción lo usa como respaldo.
	add_post_type_support( 'page', 'excerpt' );

	// Textos del tema en otros idiomas: languages/{locale}.po (ver README).
	load_theme_textdomain( 'grivalmar', GRIVALMAR_DIR . '/languages' );
}
add_action( 'after_setup_theme', 'grivalmar_setup' );

/**
 * Breakpoints nativos de WordPress (settings.viewport) a partir de los del tema.
 *
 * WordPress 7.1 usa settings.viewport para "Ocultar en mobile / tablet /
 * desktop" de cada bloque y para los estados @mobile y @tablet de theme.json.
 * Sus valores son anchos máximos (480px y 782px por defecto), que no coinciden
 * con los del diseño. Para no definir los cortes dos veces, se calculan desde
 * settings.custom.breakpoints, la única fuente: mobile termina justo antes de
 * tablet y tablet justo antes de desktop.
 *
 * @param WP_Theme_JSON_Data $theme_json Datos del theme.json del tema.
 * @return WP_Theme_JSON_Data
 */
function grivalmar_viewport_nativo( $theme_json ) {
	$datos       = $theme_json->get_data();
	$breakpoints = $datos['settings']['custom']['breakpoints'] ?? array();

	if ( empty( $breakpoints['tablet'] ) || empty( $breakpoints['desktop'] ) ) {
		return $theme_json;
	}

	// 0,02 menos: el rango "hasta" termina antes de que empiece el siguiente.
	$hasta = static function ( $desde ) {
		return ( absint( $desde ) - 0.02 ) . 'px';
	};

	return $theme_json->update_with(
		array(
			'version'  => 3,
			'settings' => array(
				'viewport' => array(
					'mobile' => $hasta( $breakpoints['tablet'] ),
					'tablet' => $hasta( $breakpoints['desktop'] ),
				),
			),
		)
	);
}
add_filter( 'wp_theme_json_data_theme', 'grivalmar_viewport_nativo' );
