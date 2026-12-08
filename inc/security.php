<?php
/**
 * Seguridad básica del tema.
 *
 * - Oculta la versión de WordPress (meta generator, feeds y ?ver= de los assets de core).
 * - Desactiva XML-RPC por completo (incluidos los pingbacks).
 *
 * DISALLOW_FILE_EDIT va en wp-config.php, no acá: ver README.md.
 *
 * @package Grivalmar
 */

defined( 'ABSPATH' ) || exit;

// Sin <meta name="generator"> en el <head> ni en los feeds.
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );

/**
 * Reemplaza ?ver=<versión de WordPress> en los assets por un hash.
 *
 * Se mantiene el cache busting (el hash cambia cuando WordPress se actualiza)
 * sin revelar la versión.
 *
 * @param string $src URL del asset.
 * @return string
 */
function grivalmar_ocultar_version_assets( $src ) {
	if ( ! $src || false === strpos( $src, 'ver=' ) ) {
		return $src;
	}

	$version = get_bloginfo( 'version' );
	$query   = array();
	wp_parse_str( (string) wp_parse_url( $src, PHP_URL_QUERY ), $query );

	if ( isset( $query['ver'] ) && $query['ver'] === $version ) {
		$src = add_query_arg( 'ver', substr( wp_hash( $version ), 0, 8 ), $src );
	}

	return $src;
}
add_filter( 'style_loader_src', 'grivalmar_ocultar_version_assets', 9999 );
add_filter( 'script_loader_src', 'grivalmar_ocultar_version_assets', 9999 );

/*
 * XML-RPC: xmlrpc_enabled solo apaga los métodos con usuario y contraseña;
 * vaciar la lista de métodos apaga también los pingbacks. Aun así el
 * servidor sigue respondiendo sus métodos internos (system.*), por eso
 * además se corta cualquier petición a xmlrpc.php con un 403.
 */
add_filter( 'xmlrpc_enabled', '__return_false' );
add_filter( 'xmlrpc_methods', '__return_empty_array' );

/**
 * Responde 403 a cualquier petición a xmlrpc.php.
 */
function grivalmar_bloquear_xmlrpc() {
	if ( ! defined( 'XMLRPC_REQUEST' ) || ! XMLRPC_REQUEST ) {
		return;
	}

	// wp_die() acá no sirve: en este punto todavía no existe el servidor XML-RPC y respondería 200 vacío.
	status_header( 403 );
	header( 'Content-Type: text/plain; charset=utf-8' );
	echo esc_html__( 'XML-RPC está desactivado en este sitio.', 'grivalmar' );
	exit;
}
add_action( 'init', 'grivalmar_bloquear_xmlrpc', 0 );

/**
 * Quita la cabecera X-Pingback, que anuncia la URL de XML-RPC.
 *
 * @param array $cabeceras Cabeceras HTTP.
 * @return array
 */
function grivalmar_quitar_x_pingback( $cabeceras ) {
	unset( $cabeceras['X-Pingback'] );

	return $cabeceras;
}
add_filter( 'wp_headers', 'grivalmar_quitar_x_pingback' );
