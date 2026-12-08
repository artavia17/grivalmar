<?php
/**
 * Idiomas: URLs, consultas y redirecciones.
 *
 * - /en/about-us/: antes de que WordPress lea la URL se le quita el prefijo
 *   del idioma (y se devuelve después), así WordPress resuelve la página
 *   con sus reglas de siempre. Después se elige la página de ese idioma.
 * - Los enlaces de cada contenido llevan el prefijo de su idioma.
 * - La portada de cada idioma es la traducción de la portada (Ajustes →
 *   Lectura) y vive en /en/.
 * - Las listas (búsqueda, archivos, menús) muestran solo el idioma actual.
 * - Un contenido pedido con la URL de otro idioma redirige a la suya (301).
 * - En la raíz, la primera visita va a la portada del idioma del navegador
 *   (302). Nunca en otras páginas, ni si se llega desde el propio sitio, ni
 *   si el visitante ya eligió idioma con el selector (cookie).
 *
 * @package Grivalmar
 */

defined( 'ABSPATH' ) || exit;

/*
 * -------------------------------------------------------------------------
 * Lectura de la URL
 * -------------------------------------------------------------------------
 */

/**
 * Quita el prefijo de idioma de una ruta: /en/about-us/?a=1 → /about-us/?a=1.
 *
 * @param string $uri    Ruta.
 * @param string $codigo Código del idioma.
 * @return string
 */
function grivalmar_uri_sin_prefijo( $uri, $codigo ) {
	$base   = grivalmar_ruta_base();
	$ruta   = (string) strtok( $uri, '?#' );
	$cola   = substr( $uri, strlen( $ruta ) );
	$previo = '';

	if ( '' !== $base && str_starts_with( $ruta, $base ) ) {
		$previo = $base;
		$ruta   = substr( $ruta, strlen( $base ) );
	}

	if ( "/$codigo" === $ruta || str_starts_with( $ruta, "/$codigo/" ) ) {
		$ruta = substr( $ruta, strlen( "/$codigo" ) );
		$ruta = '' === $ruta ? '/' : $ruta;
	}

	return $previo . $ruta . $cola;
}

/**
 * Antes de que WordPress lea la URL, le quita el prefijo del idioma.
 *
 * @param bool $leer Si WordPress debe leer la URL.
 * @return bool
 */
function grivalmar_quitar_prefijo_de_la_peticion( $leer ) {
	if ( ! grivalmar_es_frontend() || ! grivalmar_es_multilingue() ) {
		return $leer;
	}

	$codigo = grivalmar_idioma_actual();

	if ( $codigo === grivalmar_idioma_predeterminado() || empty( $_SERVER['REQUEST_URI'] ) ) {
		return $leer;
	}

	$GLOBALS['grivalmar_uri_original'] = $_SERVER['REQUEST_URI']; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- Se guarda tal cual para devolverlo.
	$_SERVER['REQUEST_URI']            = grivalmar_uri_sin_prefijo( wp_unslash( $_SERVER['REQUEST_URI'] ), $codigo ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- WordPress la valida al leerla.

	if ( ! empty( $_SERVER['PATH_INFO'] ) ) {
		$GLOBALS['grivalmar_path_info_original'] = $_SERVER['PATH_INFO']; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		$_SERVER['PATH_INFO']                    = grivalmar_uri_sin_prefijo( wp_unslash( $_SERVER['PATH_INFO'] ), $codigo ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	}

	return $leer;
}
add_filter( 'do_parse_request', 'grivalmar_quitar_prefijo_de_la_peticion', 1 );

/**
 * Devuelve la URL original apenas WordPress terminó de leerla (la usan la
 * redirección canónica y la paginación).
 */
function grivalmar_restaurar_peticion() {
	if ( isset( $GLOBALS['grivalmar_uri_original'] ) ) {
		$_SERVER['REQUEST_URI'] = $GLOBALS['grivalmar_uri_original'];
		unset( $GLOBALS['grivalmar_uri_original'] );
	}

	if ( isset( $GLOBALS['grivalmar_path_info_original'] ) ) {
		$_SERVER['PATH_INFO'] = $GLOBALS['grivalmar_path_info_original'];
		unset( $GLOBALS['grivalmar_path_info_original'] );
	}
}
add_action( 'parse_request', 'grivalmar_restaurar_peticion', 0 );

/**
 * Busca un contenido por su ruta (padre/hijo) dentro de un idioma.
 *
 * Normaliza la ruta igual que get_page_by_path() de WordPress.
 *
 * @param string $ruta   Ruta (about-us o padre/hijo).
 * @param string $tipo   Tipo de contenido.
 * @param string $codigo Código del idioma.
 * @return int ID, o 0 si no hay.
 */
function grivalmar_buscar_por_ruta( $ruta, $tipo, $codigo ) {
	$ruta   = str_replace( array( '%2F', '%20' ), array( '/', ' ' ), rawurlencode( urldecode( (string) $ruta ) ) );
	$partes = array_map( 'sanitize_title_for_query', explode( '/', trim( $ruta, '/' ) ) );
	$slug   = end( $partes );

	if ( '' === $slug ) {
		return 0;
	}

	$candidatos = get_posts(
		array(
			'post_type'            => $tipo,
			'name'                 => $slug,
			'post_status'          => array( 'publish', 'private' ),
			'numberposts'          => -1,
			'grivalmar_sin_idioma' => true,
		)
	);

	foreach ( $candidatos as $candidato ) {
		if ( grivalmar_idioma_de_post( $candidato ) !== $codigo ) {
			continue;
		}

		if ( ! is_post_type_hierarchical( $tipo ) || strtolower( get_page_uri( $candidato ) ) === strtolower( implode( '/', $partes ) ) ) {
			return (int) $candidato->ID;
		}
	}

	return 0;
}

/**
 * Elige la página o entrada del idioma de la URL cuando dos traducciones
 * comparten el slug. Si no existe en ese idioma, WordPress sigue con la que
 * encuentre y grivalmar_redirigir_a_su_idioma() la manda a su URL.
 *
 * @param array $vars Variables de la consulta.
 * @return array
 */
function grivalmar_resolver_por_idioma( $vars ) {
	if ( ! grivalmar_es_frontend() || ! grivalmar_es_multilingue() ) {
		return $vars;
	}

	$codigo = grivalmar_idioma_actual();

	if ( ! empty( $vars['pagename'] ) && empty( $vars['post_type'] ) ) {
		$id = grivalmar_buscar_por_ruta( $vars['pagename'], 'page', $codigo );
		if ( $id ) {
			$vars['page_id'] = $id;
			unset( $vars['pagename'] );
		}
	} elseif ( ! empty( $vars['name'] ) ) {
		$tipo = empty( $vars['post_type'] ) ? 'post' : $vars['post_type'];
		if ( is_string( $tipo ) && grivalmar_es_traducible( $tipo ) ) {
			$id = grivalmar_buscar_por_ruta( $vars['name'], $tipo, $codigo );
			if ( $id ) {
				$vars['p'] = $id;
				unset( $vars['name'] );
				if ( 'post' !== $tipo ) {
					$vars['post_type'] = $tipo;
				}
			}
		}
	}

	return $vars;
}
add_filter( 'request', 'grivalmar_resolver_por_idioma' );

/*
 * -------------------------------------------------------------------------
 * Consultas: solo el idioma actual
 * -------------------------------------------------------------------------
 */

/**
 * Condición de la consulta para un idioma. El principal incluye el
 * contenido sin idioma asignado.
 *
 * @param string $codigo Código del idioma.
 * @return array
 */
function grivalmar_condicion_idioma( $codigo ) {
	$condicion = array(
		'taxonomy' => GRIVALMAR_TAX_IDIOMA,
		'field'    => 'slug',
		'terms'    => array( $codigo ),
	);

	if ( grivalmar_idioma_predeterminado() !== $codigo ) {
		return $condicion;
	}

	return array(
		'relation' => 'OR',
		$condicion,
		array(
			'taxonomy' => GRIVALMAR_TAX_IDIOMA,
			'operator' => 'NOT EXISTS',
		),
	);
}

/**
 * Indica si una consulta es la que usa el bloque Navegación sin menú
 * elegido (toma el último menú publicado).
 *
 * @param WP_Query $consulta Consulta.
 * @return bool
 */
function grivalmar_es_consulta_menu_por_defecto( $consulta ) {
	return 'wp_navigation' === $consulta->get( 'post_type' )
		&& 1 === (int) $consulta->get( 'posts_per_page' )
		&& 'date' === $consulta->get( 'orderby' )
		&& ! $consulta->get( 'p' );
}

/**
 * Agrega la condición de idioma a una consulta.
 *
 * @param WP_Query $consulta Consulta.
 * @param string   $codigo   Código del idioma.
 */
function grivalmar_agregar_condicion_idioma( $consulta, $codigo ) {
	$condiciones = $consulta->get( 'tax_query' );
	$propia      = grivalmar_condicion_idioma( $codigo );

	$consulta->set(
		'tax_query',
		empty( $condiciones ) ? array( $propia ) : array(
			'relation' => 'AND',
			$condiciones,
			$propia,
		)
	);
}

/**
 * Filtra por idioma las consultas de contenido traducible del frontend.
 *
 * No toca: las consultas por ID o por slug (las resuelve
 * grivalmar_resolver_por_idioma), el sitemap (lista todos los idiomas) ni
 * las internas del tema (grivalmar_sin_idioma). En el escritorio y la API
 * solo fija el menú por defecto del bloque Navegación en el idioma
 * principal, para que el editor no muestre un menú traducido.
 *
 * @param WP_Query $consulta Consulta.
 */
function grivalmar_filtrar_consulta_por_idioma( $consulta ) {
	if ( ! grivalmar_es_multilingue() || $consulta->get( 'grivalmar_sin_idioma' ) ) {
		return;
	}

	if ( ! grivalmar_es_frontend() ) {
		if ( grivalmar_es_consulta_menu_por_defecto( $consulta ) ) {
			grivalmar_agregar_condicion_idioma( $consulta, grivalmar_idioma_predeterminado() );
		}
		return;
	}

	if ( ! empty( $GLOBALS['wp']->query_vars['sitemap'] ) ) {
		return;
	}

	foreach ( array( 'p', 'page_id', 'pagename', 'name', 'attachment_id', 'post__in' ) as $por_id ) {
		if ( $consulta->get( $por_id ) ) {
			return;
		}
	}

	$tipos = $consulta->get( 'post_type' );
	$tipos = empty( $tipos ) ? array( 'post' ) : (array) $tipos;

	if ( ! in_array( 'any', $tipos, true ) && ! array_intersect( $tipos, grivalmar_tipos_traducibles() ) ) {
		return;
	}

	grivalmar_agregar_condicion_idioma( $consulta, grivalmar_idioma_actual() );
}
add_action( 'pre_get_posts', 'grivalmar_filtrar_consulta_por_idioma' );

/*
 * -------------------------------------------------------------------------
 * Portada y página de entradas de cada idioma
 * -------------------------------------------------------------------------
 */

/**
 * Lee una opción de página (portada, entradas) sin el cambio por idioma.
 *
 * @param string $opcion page_on_front o page_for_posts.
 * @return int
 */
function grivalmar_pagina_original( $opcion ) {
	$GLOBALS['grivalmar_sin_portada_traducida'] = true;
	$id = (int) get_option( $opcion );
	unset( $GLOBALS['grivalmar_sin_portada_traducida'] );

	return $id;
}

/**
 * En el frontend de otro idioma, la portada (y la página de entradas) es su
 * traducción publicada. Así /en/ muestra la portada en inglés y
 * is_front_page() funciona.
 *
 * @param mixed $id ID de la página.
 * @return mixed
 */
function grivalmar_portada_del_idioma( $id ) {
	static $cache    = array();
	static $buscando = false;

	// WP_Query lee esta opción al armar cualquier consulta, también la que
	// busca la traducción: sin esta guarda se llamaría a sí mismo sin fin.
	if ( $buscando || ! empty( $GLOBALS['grivalmar_sin_portada_traducida'] ) || ! $id || ! grivalmar_es_frontend() || ! grivalmar_es_multilingue() ) {
		return $id;
	}

	$codigo = grivalmar_idioma_actual();
	$clave  = $codigo . ':' . (int) $id;

	if ( ! isset( $cache[ $clave ] ) ) {
		$buscando = true;

		$traduccion      = $codigo === grivalmar_idioma_de_post( (int) $id ) ? 0 : grivalmar_traduccion( (int) $id, $codigo );
		$cache[ $clave ] = $traduccion ? $traduccion : (int) $id;

		$buscando = false;
	}

	return $cache[ $clave ];
}
add_filter( 'option_page_on_front', 'grivalmar_portada_del_idioma' );
add_filter( 'option_page_for_posts', 'grivalmar_portada_del_idioma' );

/**
 * Indica si un contenido es la portada (Ajustes → Lectura) o una traducción
 * publicada de ella.
 *
 * @param WP_Post $post Contenido.
 * @return bool
 */
function grivalmar_es_portada( $post ) {
	if ( 'page' !== $post->post_type || 'publish' !== $post->post_status || 'page' !== get_option( 'show_on_front' ) ) {
		return false;
	}

	$portada = grivalmar_pagina_original( 'page_on_front' );

	return $portada && in_array( (int) $post->ID, grivalmar_traducciones( $portada, true ), true );
}

/*
 * -------------------------------------------------------------------------
 * Enlaces
 * -------------------------------------------------------------------------
 */

/**
 * Enlace de un contenido con el prefijo de su idioma.
 *
 * @param string      $url  Enlace.
 * @param int|WP_Post $post Contenido.
 * @return string
 */
function grivalmar_enlace_con_idioma( $url, $post ) {
	if ( ! grivalmar_es_multilingue() ) {
		return $url;
	}

	$post = get_post( $post );
	if ( ! $post || ! grivalmar_es_traducible( $post->post_type ) ) {
		return $url;
	}

	$codigo = grivalmar_idioma_de_post( $post );

	if ( grivalmar_es_portada( $post ) ) {
		return grivalmar_url_inicio_idioma( $codigo );
	}

	return grivalmar_url_para_idioma( $url, $codigo );
}
add_filter( 'page_link', 'grivalmar_enlace_con_idioma', 20, 2 );
add_filter( 'post_link', 'grivalmar_enlace_con_idioma', 20, 2 );
add_filter( 'post_type_link', 'grivalmar_enlace_con_idioma', 20, 2 );

/**
 * En el frontend, la portada del sitio es la del idioma actual: el logo, la
 * búsqueda y "Volver al inicio" llevan a /en/ en las páginas en inglés.
 *
 * Solo cambia home_url() sin ruta (o con "/"), y solo después de leer la URL
 * (WordPress usa home_url() para leerla).
 *
 * @param string $url  URL.
 * @param string $ruta Ruta pedida.
 * @return string
 */
function grivalmar_inicio_del_idioma( $url, $ruta ) {
	if ( ( '' !== $ruta && '/' !== $ruta ) || ! did_action( 'parse_request' ) || ! grivalmar_es_frontend() || ! grivalmar_es_multilingue() ) {
		return $url;
	}

	return grivalmar_url_para_idioma( $url, grivalmar_idioma_actual() );
}
add_filter( 'home_url', 'grivalmar_inicio_del_idioma', 10, 2 );

/**
 * Paginación y enlaces de categorías dentro del idioma actual.
 *
 * @param string $url URL.
 * @return string
 */
function grivalmar_enlace_en_idioma_actual( $url ) {
	if ( ! grivalmar_es_frontend() || ! grivalmar_es_multilingue() ) {
		return $url;
	}

	return grivalmar_url_para_idioma( $url, grivalmar_idioma_actual() );
}
add_filter( 'get_pagenum_link', 'grivalmar_enlace_en_idioma_actual' );
add_filter( 'term_link', 'grivalmar_enlace_en_idioma_actual' );
add_filter( 'post_type_archive_link', 'grivalmar_enlace_en_idioma_actual' );

/*
 * -------------------------------------------------------------------------
 * Redirecciones
 * -------------------------------------------------------------------------
 */

/**
 * Redirecciones de idioma (antes que la canónica de WordPress).
 */
function grivalmar_redirecciones_de_idioma() {
	if ( ! grivalmar_es_multilingue() ) {
		return;
	}

	grivalmar_redirigir_a_su_idioma();
	grivalmar_redirigir_por_navegador();
}
add_action( 'template_redirect', 'grivalmar_redirecciones_de_idioma', 1 );

/**
 * Un contenido pedido con la URL de otro idioma va a la suya (301):
 * /en/quienes-somos/ (sin traducción) → /quienes-somos/.
 */
function grivalmar_redirigir_a_su_idioma() {
	if ( ! is_singular() || is_preview() ) {
		return;
	}

	$post = get_queried_object();

	if ( ! $post instanceof WP_Post || ! grivalmar_es_traducible( $post->post_type ) ) {
		return;
	}

	if ( grivalmar_idioma_de_post( $post ) !== grivalmar_idioma_actual() ) {
		wp_safe_redirect( get_permalink( $post ), 301, 'Grivalmar' );
		exit;
	}
}

/**
 * Idioma preferido del navegador entre los del sitio (Accept-Language).
 *
 * Respeta el orden de preferencia (q). Acepta coincidencias exactas (en-US),
 * por locale (en_US) o por idioma base (en).
 *
 * @return string Código, o '' si ninguno coincide.
 */
function grivalmar_idioma_del_navegador() {
	$cabecera = isset( $_SERVER['HTTP_ACCEPT_LANGUAGE'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_ACCEPT_LANGUAGE'] ) ) : '';
	if ( '' === $cabecera ) {
		return '';
	}

	$pedidos = array();
	foreach ( explode( ',', $cabecera ) as $posicion => $parte ) {
		$trozos = explode( ';', trim( $parte ) );
		$etiqueta = strtolower( trim( $trozos[0] ) );
		$peso     = 1.0;

		foreach ( array_slice( $trozos, 1 ) as $parametro ) {
			if ( preg_match( '/^\s*q=([0-9.]+)\s*$/i', $parametro, $q ) ) {
				$peso = (float) $q[1];
			}
		}

		if ( '' !== $etiqueta && '*' !== $etiqueta && $peso > 0 ) {
			$pedidos[] = array( $etiqueta, $peso, $posicion );
		}
	}

	usort(
		$pedidos,
		static function ( $a, $b ) {
			return array( $b[1], $a[2] ) <=> array( $a[1], $b[2] );
		}
	);

	foreach ( $pedidos as $pedido ) {
		$etiqueta = $pedido[0];
		$base     = explode( '-', $etiqueta )[0];

		foreach ( grivalmar_idiomas() as $codigo => $idioma ) {
			$locale = strtolower( str_replace( '_', '-', grivalmar_locale_de_idioma( $codigo ) ) );

			if ( $etiqueta === $codigo || $etiqueta === $locale ) {
				return $codigo;
			}
		}

		foreach ( grivalmar_idiomas() as $codigo => $idioma ) {
			$locale_base = explode( '-', strtolower( str_replace( '_', '-', grivalmar_locale_de_idioma( $codigo ) ) ) )[0];

			if ( $base === $codigo || $base === $locale_base ) {
				return $codigo;
			}
		}
	}

	return '';
}

/**
 * Indica si se llegó desde una página pública del propio sitio.
 *
 * El escritorio y el inicio de sesión no cuentan: abrir el sitio desde
 * "Visitar sitio" es entrar al sitio, no navegar dentro de él. Antes contaban
 * y desde el escritorio nunca se redirigía por el idioma del navegador.
 *
 * @param string|false $referencia URL de la página anterior.
 * @return bool
 */
function grivalmar_es_navegacion_interna( $referencia ) {
	if ( ! $referencia || wp_parse_url( $referencia, PHP_URL_HOST ) !== wp_parse_url( home_url(), PHP_URL_HOST ) ) {
		return false;
	}

	$ruta = (string) wp_parse_url( $referencia, PHP_URL_PATH );

	foreach ( array( admin_url(), wp_login_url() ) as $privada ) {
		$base = untrailingslashit( (string) wp_parse_url( $privada, PHP_URL_PATH ) );

		if ( '' !== $base && str_starts_with( $ruta, $base ) ) {
			return false;
		}
	}

	return true;
}

/**
 * Primera visita a la raíz: va a la portada del idioma elegido (cookie) o
 * del navegador (302).
 *
 * La raíz es la portada del idioma principal y el x-default de hreflang.
 * Los buscadores (que no mandan idioma ni cookie) ven el idioma principal y
 * encuentran los demás por hreflang y por los enlaces del selector.
 */
function grivalmar_redirigir_por_navegador() {
	if ( ! is_front_page() || is_paged() || grivalmar_idioma_actual() !== grivalmar_idioma_predeterminado() ) {
		return;
	}

	$metodo = isset( $_SERVER['REQUEST_METHOD'] ) ? strtoupper( sanitize_key( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) ) : 'GET';
	if ( ! in_array( $metodo, array( 'GET', 'HEAD' ), true ) || ! empty( $_GET ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Solo se mira si hay parámetros.
		return;
	}

	// La respuesta de la raíz depende del idioma del navegador y de la cookie.
	header( 'Vary: Accept-Language, Cookie', false );

	// Navegación dentro del sitio público (el selector "ES", el logo): no se
	// redirige, aunque falle la cookie. Venir del escritorio sí cuenta como
	// entrar al sitio.
	if ( grivalmar_es_navegacion_interna( wp_get_raw_referer() ) ) {
		return;
	}

	$elegido = isset( $_COOKIE[ GRIVALMAR_COOKIE_IDIOMA ] ) ? sanitize_key( wp_unslash( $_COOKIE[ GRIVALMAR_COOKIE_IDIOMA ] ) ) : '';
	$destino = grivalmar_es_idioma( $elegido ) ? $elegido : grivalmar_idioma_del_navegador();

	if ( '' === $destino || grivalmar_idioma_predeterminado() === $destino ) {
		return;
	}

	// Solo si ese idioma tiene su portada publicada.
	if ( 'page' === get_option( 'show_on_front' ) && ! grivalmar_traduccion( grivalmar_pagina_original( 'page_on_front' ), $destino ) ) {
		return;
	}

	nocache_headers();
	wp_safe_redirect( grivalmar_url_inicio_idioma( $destino ), 302, 'Grivalmar' );
	exit;
}
