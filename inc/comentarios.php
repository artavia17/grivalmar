<?php
/**
 * Comentarios apagados en todo el sitio (09/12/2026, pedido del usuario:
 * "deshabilitar los comentarios para evitar spam de bots").
 *
 * El sitio no tiene blog ni comentarios. Además de cerrarlos:
 * - ningún tipo de contenido admite comentarios ni trackbacks;
 * - los comentarios que hubiera no se muestran;
 * - wp-comments-post.php responde 403 (los bots lo llaman directo);
 * - la API REST no tiene la ruta de comentarios;
 * - en wp-admin no están el menú Comentarios, su página, el ícono de la
 *   barra superior ni el bloque de comentarios del Escritorio;
 * - sin feed de comentarios.
 * Los pingbacks ya estaban apagados con XML-RPC (security.php).
 *
 * @package Grivalmar
 */

defined( 'ABSPATH' ) || exit;

add_filter( 'comments_open', '__return_false', 20 );
add_filter( 'pings_open', '__return_false', 20 );
add_filter( 'comments_array', '__return_empty_array', 20 );
add_filter( 'get_comments_number', '__return_zero', 20 );
add_filter( 'feed_links_show_comments_feed', '__return_false' );

/**
 * Quita el soporte de comentarios y trackbacks de todos los tipos de
 * contenido (también los que registren otros, por eso va tarde).
 */
function grivalmar_sin_soporte_comentarios() {
	foreach ( get_post_types() as $tipo ) {
		remove_post_type_support( $tipo, 'comments' );
		remove_post_type_support( $tipo, 'trackbacks' );
	}
}
add_action( 'init', 'grivalmar_sin_soporte_comentarios', 100 );

/**
 * Corta los envíos directos a wp-comments-post.php y el feed de
 * comentarios.
 */
function grivalmar_bloquear_envio_comentarios() {
	global $pagenow;

	if ( 'wp-comments-post.php' === $pagenow ) {
		status_header( 403 );
		nocache_headers();
		exit;
	}
}
add_action( 'init', 'grivalmar_bloquear_envio_comentarios', 0 );

/**
 * El feed de comentarios responde 404, sin contenido (set_404() deja que el
 * feed se imprima igual).
 */
function grivalmar_sin_feed_comentarios() {
	if ( is_comment_feed() ) {
		status_header( 404 );
		nocache_headers();
		exit;
	}
}
add_action( 'template_redirect', 'grivalmar_sin_feed_comentarios', 1 );

/**
 * Sin la ruta de comentarios en la API REST.
 *
 * @param array $rutas Rutas registradas.
 * @return array
 */
function grivalmar_rest_sin_comentarios( $rutas ) {
	foreach ( array_keys( $rutas ) as $ruta ) {
		if ( 0 === strpos( $ruta, '/wp/v2/comments' ) ) {
			unset( $rutas[ $ruta ] );
		}
	}
	return $rutas;
}
add_filter( 'rest_endpoints', 'grivalmar_rest_sin_comentarios' );

/**
 * wp-admin: sin el menú Comentarios ni su página.
 */
function grivalmar_admin_sin_comentarios() {
	remove_menu_page( 'edit-comments.php' );
}
add_action( 'admin_menu', 'grivalmar_admin_sin_comentarios', 999 );

/**
 * Si alguien entra a la página de comentarios, vuelve al Escritorio.
 */
function grivalmar_redirigir_pagina_comentarios() {
	global $pagenow;

	if ( 'edit-comments.php' === $pagenow || 'comment.php' === $pagenow ) {
		wp_safe_redirect( admin_url() );
		exit;
	}
}
add_action( 'admin_init', 'grivalmar_redirigir_pagina_comentarios' );

/**
 * Sin el bloque "Comentarios recientes" del Escritorio.
 */
function grivalmar_escritorio_sin_comentarios() {
	remove_meta_box( 'dashboard_recent_comments', 'dashboard', 'normal' );
}
add_action( 'wp_dashboard_setup', 'grivalmar_escritorio_sin_comentarios' );

/**
 * Sin el ícono de comentarios en la barra superior.
 *
 * @param WP_Admin_Bar $barra Barra.
 */
function grivalmar_barra_sin_comentarios( $barra ) {
	$barra->remove_node( 'comments' );
}
add_action( 'admin_bar_menu', 'grivalmar_barra_sin_comentarios', 999 );
