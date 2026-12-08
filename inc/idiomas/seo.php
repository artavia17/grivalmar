<?php
/**
 * Idiomas: versiones de la página actual (hreflang y selector).
 *
 * - grivalmar_versiones_de_idioma(): la URL de la página actual en cada
 *   idioma en que está publicada. La usan los <link rel="alternate"
 *   hreflang> del <head> (inc/seo.php) y el bloque "Selector de idioma".
 * - hreflang usa el código del idioma (es, en). x-default apunta a la
 *   versión del idioma principal: en la portada es la raíz, que lleva a cada
 *   visitante a su idioma.
 *
 * @package Grivalmar
 */

defined( 'ABSPATH' ) || exit;

/**
 * URL de la página actual en cada idioma publicado.
 *
 * - Contenido traducible: sus traducciones publicadas.
 * - Portada con las últimas entradas: la portada de cada idioma.
 * - Otras páginas (búsqueda, 404, archivos): ninguna (no son la misma página).
 *
 * @return array<string, string> Código → URL, en el orden de los idiomas.
 */
function grivalmar_versiones_de_idioma() {
	static $versiones = null;

	if ( null !== $versiones ) {
		return $versiones;
	}

	$versiones = array();

	if ( ! grivalmar_es_multilingue() ) {
		return $versiones;
	}

	if ( is_singular() ) {
		$post = get_queried_object();

		if ( $post instanceof WP_Post && grivalmar_es_traducible( $post->post_type ) && ! post_password_required( $post ) ) {
			foreach ( grivalmar_traducciones( $post->ID, true ) as $codigo => $id ) {
				$versiones[ $codigo ] = get_permalink( $id );
			}
		}
	} elseif ( is_front_page() && is_home() && ! is_paged() ) {
		foreach ( array_keys( grivalmar_idiomas() ) as $codigo ) {
			$versiones[ $codigo ] = grivalmar_url_inicio_idioma( $codigo );
		}
	}

	return $versiones;
}

/**
 * Etiquetas <link rel="alternate" hreflang> de la página actual.
 *
 * Solo si hay al menos dos versiones (una página sin traducir no las necesita).
 *
 * @return string[] Etiquetas HTML ya escapadas.
 */
function grivalmar_etiquetas_hreflang() {
	$versiones = grivalmar_versiones_de_idioma();

	if ( count( $versiones ) < 2 ) {
		return array();
	}

	$etiquetas = array();
	foreach ( $versiones as $codigo => $url ) {
		$etiquetas[] = sprintf( '<link rel="alternate" hreflang="%s" href="%s">', esc_attr( $codigo ), esc_url( $url ) );
	}

	$predeterminado = grivalmar_idioma_predeterminado();
	if ( isset( $versiones[ $predeterminado ] ) ) {
		$etiquetas[] = sprintf( '<link rel="alternate" hreflang="x-default" href="%s">', esc_url( $versiones[ $predeterminado ] ) );
	}

	return $etiquetas;
}

/**
 * Locales de las otras versiones (og:locale:alternate).
 *
 * @return string[]
 */
function grivalmar_locales_alternativos() {
	$locales = array();

	foreach ( array_keys( grivalmar_versiones_de_idioma() ) as $codigo ) {
		if ( $codigo !== grivalmar_idioma_actual() ) {
			$locales[] = grivalmar_locale_de_idioma( $codigo );
		}
	}

	return count( grivalmar_versiones_de_idioma() ) > 1 ? $locales : array();
}

/**
 * Enlaces del selector de idioma.
 *
 * Cada idioma lleva a la versión de la página actual en ese idioma o, si
 * no está traducida, a la portada de ese idioma. Un idioma sin portada
 * publicada no se muestra (llevaría a otra página en el idioma principal).
 *
 * @return array<string, array{url:string, nombre:string, codigo:string, locale:string, actual:bool}>
 */
function grivalmar_enlaces_de_idioma() {
	$enlaces = array();

	if ( ! grivalmar_es_multilingue() ) {
		return $enlaces;
	}

	$versiones = grivalmar_versiones_de_idioma();
	$actual    = grivalmar_idioma_actual();
	$portada   = 'page' === get_option( 'show_on_front' ) ? grivalmar_pagina_original( 'page_on_front' ) : 0;

	foreach ( grivalmar_idiomas() as $codigo => $idioma ) {
		if ( isset( $versiones[ $codigo ] ) ) {
			$url = $versiones[ $codigo ];
		} elseif ( ! $portada || grivalmar_traduccion( $portada, $codigo ) || grivalmar_idioma_de_post( $portada ) === $codigo ) {
			$url = grivalmar_url_inicio_idioma( $codigo );
		} else {
			continue;
		}

		$enlaces[ $codigo ] = array(
			'url'    => $url,
			'nombre' => $idioma['nombre'],
			'codigo' => $codigo,
			'locale' => grivalmar_locale_de_idioma( $codigo ),
			'actual' => $codigo === $actual,
		);
	}

	return $enlaces;
}
