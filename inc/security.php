<?php
/**
 * Seguridad básica del tema.
 *
 * - Oculta la versión de WordPress (meta generator, feeds y ?ver= de los assets de core).
 * - Desactiva XML-RPC por completo (incluidos los pingbacks).
 * - API REST cerrada para quien no inició sesión, salvo las rutas del tema
 *   (09/12/2026, pedido del usuario: "deshabilita la API, para que no puedan
 *   ver los usuarios").
 * - Nadie de afuera puede averiguar los usuarios: sin ?author=, sin
 *   archivos de autor, sin autor en oEmbed y con un error de ingreso que no
 *   dice si el usuario existe.
 *
 * Los comentarios se apagan en comentarios.php y la dirección de ingreso
 * propia está en acceso.php.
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

/*
 * API REST (09/12/2026). No se apaga del todo: el editor de bloques la usa
 * (con la sesión iniciada) y el formulario de contacto pide su desafío a
 * grivalmar/v1. Para quien no inició sesión, cualquier otra ruta responde
 * 401: ni /wp/v2/users ni ninguna lista de contenido. Sin el enlace a la API
 * en el <head> ni en las cabeceras.
 */

/**
 * Espacios de la API abiertos a los visitantes.
 */
const GRIVALMAR_REST_PUBLICAS = array( 'grivalmar/v1' );

/**
 * Corta las rutas de la API a quien no inició sesión, salvo las del tema.
 *
 * @param mixed           $resultado Respuesta (null si nadie respondió).
 * @param WP_REST_Server  $servidor  Servidor.
 * @param WP_REST_Request $peticion  Petición.
 * @return mixed
 */
function grivalmar_rest_solo_con_sesion( $resultado, $servidor, $peticion ) {
	if ( null !== $resultado || is_user_logged_in() ) {
		return $resultado;
	}

	$ruta = ltrim( (string) $peticion->get_route(), '/' );

	foreach ( GRIVALMAR_REST_PUBLICAS as $espacio ) {
		if ( 0 === strpos( $ruta, $espacio . '/' ) ) {
			return $resultado;
		}
	}

	return new WP_Error( 'rest_no_disponible', __( 'No disponible.', 'grivalmar' ), array( 'status' => 401 ) );
}
add_filter( 'rest_pre_dispatch', 'grivalmar_rest_solo_con_sesion', 10, 3 );

// Sin el enlace a la API en el <head>, en las cabeceras ni en el RSD.
remove_action( 'wp_head', 'rest_output_link_wp_head', 10 );
remove_action( 'template_redirect', 'rest_output_link_header', 11 );
remove_action( 'xmlrpc_rsd_apis', 'rest_output_rsd' );

/**
 * Sin archivos de autor ni ?author=: los dos revelan el nombre de usuario
 * (?author=1 redirige a /author/<usuario>/). Responden 404 antes de la
 * redirección canónica.
 */
function grivalmar_sin_autores() {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Solo se mira si está.
	if ( is_admin() || ( ! is_author() && ! isset( $_GET['author'] ) ) ) {
		return;
	}

	global $wp_query;
	$wp_query->set_404();
	status_header( 404 );
	nocache_headers();
}
add_action( 'template_redirect', 'grivalmar_sin_autores', 1 );

/**
 * oEmbed sin el nombre ni el enlace del autor.
 *
 * @param array $datos Datos de la respuesta.
 * @return array
 */
function grivalmar_oembed_sin_autor( $datos ) {
	unset( $datos['author_name'], $datos['author_url'] );
	return $datos;
}
add_filter( 'oembed_response_data', 'grivalmar_oembed_sin_autor' );

/**
 * El error al ingresar no dice si el usuario existe o si falló la
 * contraseña (solo en el formulario de ingreso, no en el de recuperar la
 * contraseña).
 *
 * @param string $mensaje Mensaje de error.
 * @return string
 */
function grivalmar_error_ingreso_generico( $mensaje ) {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Solo se lee la acción.
	$accion = isset( $_REQUEST['action'] ) ? sanitize_key( wp_unslash( $_REQUEST['action'] ) ) : 'login';

	if ( 'login' !== $accion || '' === trim( wp_strip_all_tags( (string) $mensaje ) ) ) {
		return $mensaje;
	}

	return esc_html__( 'El usuario o la contraseña no son correctos.', 'grivalmar' );
}
add_filter( 'login_errors', 'grivalmar_error_ingreso_generico' );
