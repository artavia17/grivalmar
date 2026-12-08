<?php
/**
 * Idiomas: datos y funciones base.
 *
 * - Taxonomía "grivalmar_idioma" y sus campos (term meta).
 * - Lista de idiomas en caché (opción grivalmar_idiomas): se lee muy
 *   temprano, antes de que exista la taxonomía, para saber el idioma de la
 *   petición y cargar las traducciones de WordPress correctas.
 * - Idioma actual (según la URL) y cambio de locale en el frontend.
 * - Funciones para pasar una URL de un idioma a otro.
 *
 * @package Grivalmar
 */

defined( 'ABSPATH' ) || exit;

const GRIVALMAR_TAX_IDIOMA            = 'grivalmar_idioma';
const GRIVALMAR_META_GRUPO            = '_grivalmar_grupo';
const GRIVALMAR_META_LOCALE           = 'grivalmar_locale';
const GRIVALMAR_META_ORDEN            = 'grivalmar_orden';
const GRIVALMAR_META_LEMA             = 'grivalmar_lema';
const GRIVALMAR_OPCION_IDIOMAS        = 'grivalmar_idiomas';
const GRIVALMAR_OPCION_PREDETERMINADO = 'grivalmar_idioma_predeterminado';
const GRIVALMAR_COOKIE_IDIOMA         = 'grivalmar_idioma';

/*
 * -------------------------------------------------------------------------
 * Taxonomía y campos
 * -------------------------------------------------------------------------
 */

/**
 * Tipos de contenido que se traducen: los públicos (menos los adjuntos) y
 * los menús de navegación.
 *
 * @return string[]
 */
function grivalmar_tipos_traducibles() {
	$tipos = array_values( array_diff( get_post_types( array( 'public' => true ) ), array( 'attachment' ) ) );
	$tipos[] = 'wp_navigation';

	/**
	 * Permite agregar o quitar tipos de contenido traducibles.
	 *
	 * @param string[] $tipos Tipos de contenido.
	 */
	return array_unique( apply_filters( 'grivalmar_tipos_traducibles', $tipos ) );
}

/**
 * Indica si un tipo de contenido se traduce.
 *
 * @param string $tipo Tipo de contenido.
 * @return bool
 */
function grivalmar_es_traducible( $tipo ) {
	return in_array( $tipo, grivalmar_tipos_traducibles(), true );
}

/**
 * Registra la taxonomía de idiomas y sus campos.
 *
 * No es pública (no tiene archivo propio ni URL): solo clasifica el
 * contenido. Se administra en Ajustes → Idiomas (inc/idiomas/admin.php) y
 * cada página la cambia desde el panel "Idioma" del editor.
 */
function grivalmar_registrar_idiomas() {
	register_taxonomy(
		GRIVALMAR_TAX_IDIOMA,
		grivalmar_tipos_traducibles(),
		array(
			'labels'             => array(
				'name'                   => __( 'Idiomas', 'grivalmar' ),
				'singular_name'          => __( 'Idioma', 'grivalmar' ),
				'menu_name'              => __( 'Idiomas', 'grivalmar' ),
				'all_items'              => __( 'Todos los idiomas', 'grivalmar' ),
				'edit_item'              => __( 'Editar idioma', 'grivalmar' ),
				'view_item'              => __( 'Ver idioma', 'grivalmar' ),
				'update_item'            => __( 'Actualizar idioma', 'grivalmar' ),
				'add_new_item'           => __( 'Añadir idioma', 'grivalmar' ),
				'new_item_name'          => __( 'Nombre del idioma', 'grivalmar' ),
				'search_items'           => __( 'Buscar idiomas', 'grivalmar' ),
				'not_found'              => __( 'Todavía no hay idiomas.', 'grivalmar' ),
				'back_to_items'          => __( '← Volver a los idiomas', 'grivalmar' ),
				'slug_field_description' => __( 'Código del idioma, en minúsculas (es, en, pt). Va en la dirección de las páginas (/en/…) y le indica el idioma a Google (hreflang).', 'grivalmar' ),
			),
			'description'        => __( 'Idiomas del sitio.', 'grivalmar' ),
			'public'             => false,
			'publicly_queryable' => false,
			'hierarchical'       => false,
			'show_ui'            => true,
			'show_in_menu'       => false, // Va en Ajustes → Idiomas.
			'show_in_nav_menus'  => false,
			'show_tagcloud'      => false,
			'show_in_quick_edit' => false, // Se cambia en el panel "Idioma" del editor.
			'show_admin_column'  => true,  // Columna "Idiomas" en la lista de páginas, con filtro.
			'meta_box_cb'        => false,
			'show_in_rest'       => true,
			'rest_base'          => 'idiomas',
			'query_var'          => false,
			'rewrite'            => false,
			'capabilities'       => array(
				'manage_terms' => 'manage_options',
				'edit_terms'   => 'manage_options',
				'delete_terms' => 'manage_options',
				'assign_terms' => 'edit_posts',
			),
		)
	);

	$campos = array(
		GRIVALMAR_META_LOCALE => array(
			'type'              => 'string',
			'sanitize_callback' => 'grivalmar_sanitizar_locale',
		),
		GRIVALMAR_META_ORDEN  => array(
			'type'              => 'integer',
			'sanitize_callback' => 'grivalmar_sanitizar_orden',
		),
		GRIVALMAR_META_LEMA   => array(
			'type'              => 'string',
			'sanitize_callback' => 'sanitize_text_field',
		),
	);

	foreach ( $campos as $clave => $campo ) {
		register_term_meta(
			GRIVALMAR_TAX_IDIOMA,
			$clave,
			array_merge(
				$campo,
				array(
					'single'        => true,
					'show_in_rest'  => true,
					'auth_callback' => static function () {
						return current_user_can( 'manage_options' );
					},
				)
			)
		);
	}

	// Grupo de traducciones de cada contenido (lo administra el tema).
	foreach ( grivalmar_tipos_traducibles() as $tipo ) {
		register_post_meta(
			$tipo,
			GRIVALMAR_META_GRUPO,
			array(
				'type'              => 'integer',
				'single'            => true,
				'show_in_rest'      => false,
				'sanitize_callback' => 'absint',
			)
		);
	}
}
add_action( 'init', 'grivalmar_registrar_idiomas', 20 ); // Después de que se registren los tipos de contenido.

/**
 * Limpia el orden de un idioma (número entero).
 *
 * No usa intval() directamente: WordPress le pasa cuatro argumentos y las
 * funciones internas de PHP 8 no aceptan argumentos de más.
 *
 * @param mixed $valor Valor.
 * @return int
 */
function grivalmar_sanitizar_orden( $valor ) {
	return (int) $valor;
}

/**
 * Deja un locale de WordPress válido (es_CR, en_US, pt_BR…).
 *
 * @param string $valor Valor recibido.
 * @return string
 */
function grivalmar_sanitizar_locale( $valor ) {
	$valor = preg_replace( '/[^A-Za-z0-9_]/', '', (string) $valor );

	return '' === $valor ? 'en_US' : $valor;
}

/*
 * -------------------------------------------------------------------------
 * Lista de idiomas (caché en una opción)
 * -------------------------------------------------------------------------
 */

/**
 * Reconstruye la caché de idiomas desde los términos.
 *
 * Se guarda en una opción autocargada porque el idioma de la petición se
 * calcula antes de que se registre la taxonomía.
 */
function grivalmar_actualizar_cache_idiomas() {
	if ( ! taxonomy_exists( GRIVALMAR_TAX_IDIOMA ) ) {
		return;
	}

	$terminos = get_terms(
		array(
			'taxonomy'   => GRIVALMAR_TAX_IDIOMA,
			'hide_empty' => false,
		)
	);

	$idiomas = array();

	if ( ! is_wp_error( $terminos ) ) {
		foreach ( $terminos as $termino ) {
			$idiomas[ $termino->slug ] = array(
				'id'     => (int) $termino->term_id,
				'codigo' => $termino->slug,
				'nombre' => $termino->name,
				'locale' => (string) get_term_meta( $termino->term_id, GRIVALMAR_META_LOCALE, true ),
				'orden'  => (int) get_term_meta( $termino->term_id, GRIVALMAR_META_ORDEN, true ),
				'lema'   => (string) get_term_meta( $termino->term_id, GRIVALMAR_META_LEMA, true ),
			);
		}
	}

	// Orden del selector: campo "Orden" y, a igual orden, por nombre.
	uasort(
		$idiomas,
		static function ( $a, $b ) {
			return array( $a['orden'], $a['nombre'] ) <=> array( $b['orden'], $b['nombre'] );
		}
	);

	update_option( GRIVALMAR_OPCION_IDIOMAS, $idiomas, true );
	grivalmar_idiomas( true );
}

/**
 * Actualiza la caché cuando cambia un idioma o uno de sus campos.
 *
 * @param int    $objeto_id ID del término (o del meta).
 * @param int    $tt_id     ID de término-taxonomía.
 * @param string $taxonomia Taxonomía.
 */
function grivalmar_cache_idiomas_al_guardar( $objeto_id, $tt_id = 0, $taxonomia = '' ) {
	if ( GRIVALMAR_TAX_IDIOMA === $taxonomia ) {
		grivalmar_actualizar_cache_idiomas();
	}
}
add_action( 'created_term', 'grivalmar_cache_idiomas_al_guardar', 20, 3 );
add_action( 'edited_term', 'grivalmar_cache_idiomas_al_guardar', 20, 3 );
add_action( 'delete_term', 'grivalmar_cache_idiomas_al_guardar', 20, 3 );

/**
 * Actualiza la caché cuando cambia un campo de un idioma (también desde la API REST).
 *
 * @param int    $meta_id   ID del meta.
 * @param int    $termino   ID del término.
 * @param string $clave     Clave del meta.
 */
function grivalmar_cache_idiomas_al_cambiar_meta( $meta_id, $termino, $clave ) {
	if ( in_array( $clave, array( GRIVALMAR_META_LOCALE, GRIVALMAR_META_ORDEN, GRIVALMAR_META_LEMA ), true ) ) {
		grivalmar_actualizar_cache_idiomas();
	}
}
add_action( 'added_term_meta', 'grivalmar_cache_idiomas_al_cambiar_meta', 10, 3 );
add_action( 'updated_term_meta', 'grivalmar_cache_idiomas_al_cambiar_meta', 10, 3 );
add_action( 'deleted_term_meta', 'grivalmar_cache_idiomas_al_cambiar_meta', 10, 3 );

/**
 * Idiomas del sitio, ordenados como en el selector.
 *
 * @param bool $refrescar Vuelve a leer la opción.
 * @return array<string, array{id:int, codigo:string, nombre:string, locale:string, orden:int, lema:string}>
 */
function grivalmar_idiomas( $refrescar = false ) {
	static $idiomas = null;

	if ( null === $idiomas || $refrescar ) {
		$idiomas = get_option( GRIVALMAR_OPCION_IDIOMAS, array() );
		$idiomas = is_array( $idiomas ) ? $idiomas : array();
	}

	return $idiomas;
}

/**
 * Código del idioma principal (el que no lleva prefijo en la URL).
 *
 * @return string Código, o '' si no hay idiomas configurados.
 */
function grivalmar_idioma_predeterminado() {
	$idiomas = grivalmar_idiomas();
	$id      = (int) get_option( GRIVALMAR_OPCION_PREDETERMINADO );

	foreach ( $idiomas as $codigo => $idioma ) {
		if ( $idioma['id'] === $id ) {
			return $codigo;
		}
	}

	// Sin principal elegido: el primero de la lista.
	return $idiomas ? (string) array_key_first( $idiomas ) : '';
}

/**
 * Indica si el sitio tiene más de un idioma (si no, todo queda como antes:
 * sin prefijos, sin hreflang ni selector).
 *
 * @return bool
 */
function grivalmar_es_multilingue() {
	return count( grivalmar_idiomas() ) > 1;
}

/**
 * Indica si un código corresponde a un idioma del sitio.
 *
 * @param string $codigo Código.
 * @return bool
 */
function grivalmar_es_idioma( $codigo ) {
	return is_string( $codigo ) && isset( grivalmar_idiomas()[ $codigo ] );
}

/**
 * Locale de WordPress de un idioma (es_CR, en_US…).
 *
 * El principal usa el suyo o, si no tiene, el de Ajustes → Generales.
 *
 * @param string $codigo Código del idioma.
 * @return string
 */
function grivalmar_locale_de_idioma( $codigo ) {
	$idiomas = grivalmar_idiomas();
	$locale  = isset( $idiomas[ $codigo ] ) ? $idiomas[ $codigo ]['locale'] : '';

	if ( '' === $locale ) {
		$locale = grivalmar_locale_del_sitio();
	}

	return $locale;
}

/**
 * Locale de Ajustes → Generales, sin el cambio por idioma de este tema.
 *
 * @return string
 */
function grivalmar_locale_del_sitio() {
	$locale = get_option( 'WPLANG' );

	return $locale ? $locale : 'en_US';
}

/*
 * -------------------------------------------------------------------------
 * Idioma de la petición actual
 * -------------------------------------------------------------------------
 */

/**
 * Ruta de la instalación dentro del dominio ('' en la raíz, '/sitio' en una subcarpeta).
 *
 * @return string
 */
function grivalmar_ruta_base() {
	$ruta = wp_parse_url( get_option( 'home' ), PHP_URL_PATH );

	return is_string( $ruta ) ? untrailingslashit( $ruta ) : '';
}

/**
 * Código de idioma que indica una ruta (/en/…), o '' si es del principal.
 *
 * @param string $uri Ruta pedida (REQUEST_URI).
 * @return string
 */
function grivalmar_idioma_de_ruta( $uri ) {
	$ruta = (string) strtok( (string) $uri, '?#' );
	$base = grivalmar_ruta_base();

	if ( '' !== $base && str_starts_with( $ruta, $base ) ) {
		$ruta = substr( $ruta, strlen( $base ) );
	}

	$primero = explode( '/', trim( $ruta, '/' ) )[0];

	if ( grivalmar_es_idioma( $primero ) && grivalmar_idioma_predeterminado() !== $primero ) {
		return $primero;
	}

	return '';
}

/**
 * Indica si la petición es del frontend (no del escritorio, la API ni tareas).
 *
 * @return bool
 */
function grivalmar_es_frontend() {
	if ( is_admin() || wp_doing_ajax() || wp_doing_cron() || wp_installing() ) {
		return false;
	}

	if ( function_exists( 'wp_is_serving_rest_request' ) && wp_is_serving_rest_request() ) {
		return false;
	}

	return ! ( defined( 'XMLRPC_REQUEST' ) && XMLRPC_REQUEST );
}

/**
 * Idioma de la página que se está mostrando.
 *
 * En el frontend sale de la URL (/en/… → en). En el escritorio y en la API
 * es el principal.
 *
 * @return string Código, o '' si no hay idiomas configurados.
 */
function grivalmar_idioma_actual() {
	static $actual = null;

	if ( null !== $actual ) {
		return $actual;
	}

	$predeterminado = grivalmar_idioma_predeterminado();
	$uri            = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Solo se compara con los códigos de idioma.
	$de_ruta        = grivalmar_es_frontend() ? grivalmar_idioma_de_ruta( $uri ) : '';

	$actual = '' !== $de_ruta ? $de_ruta : $predeterminado;

	return $actual;
}

/*
 * -------------------------------------------------------------------------
 * Traducciones de WordPress en el idioma de la página
 * -------------------------------------------------------------------------
 */

/**
 * Cambia el locale del frontend al del idioma de la URL.
 *
 * WordPress carga sus traducciones antes que el tema, con el idioma de
 * Ajustes → Generales. Si la página es de otro idioma, se recargan acá: así
 * <html lang>, los textos de WordPress (botones, fechas, avisos) y los del
 * tema (archivos de /languages) salen en el idioma de la página.
 */
function grivalmar_aplicar_locale_del_idioma() {
	if ( ! grivalmar_es_frontend() || ! grivalmar_es_multilingue() ) {
		return;
	}

	$locale = grivalmar_locale_de_idioma( grivalmar_idioma_actual() );

	if ( $locale === get_locale() ) {
		return;
	}

	$GLOBALS['grivalmar_locale'] = $locale;

	// Prioridad 5: el cambio temporal de idioma de WordPress (switch_to_locale, prioridad 10) sigue mandando.
	add_filter( 'locale', 'grivalmar_filtrar_locale', 5 );

	load_default_textdomain( $locale );
	$GLOBALS['wp_locale'] = new WP_Locale();
}

/**
 * Locale del idioma de la página.
 *
 * @param string $locale Locale de WordPress.
 * @return string
 */
function grivalmar_filtrar_locale( $locale ) {
	return empty( $GLOBALS['grivalmar_locale'] ) ? $locale : $GLOBALS['grivalmar_locale'];
}

// Se ejecuta al cargar el tema: es lo antes que puede hacerlo un tema.
grivalmar_aplicar_locale_del_idioma();

/*
 * -------------------------------------------------------------------------
 * URLs por idioma
 * -------------------------------------------------------------------------
 */

/**
 * Pasa una URL del sitio a la versión de otro idioma: quita el prefijo de
 * idioma que tenga y pone el del idioma pedido (el principal no lleva).
 *
 * Solo cambia la ruta: http://sitio/quienes-somos/?a=1 → http://sitio/en/quienes-somos/?a=1.
 * Las URLs de otros sitios no se tocan.
 *
 * @param string $url    URL absoluta.
 * @param string $codigo Código del idioma.
 * @return string
 */
function grivalmar_url_para_idioma( $url, $codigo ) {
	$inicio = untrailingslashit( get_option( 'home' ) );
	$sin_esquema = static function ( $valor ) {
		return preg_replace( '#^https?:#i', '', $valor );
	};

	if ( ! str_starts_with( $sin_esquema( $url ), $sin_esquema( $inicio ) ) ) {
		return $url;
	}

	$prefijo = substr( $url, 0, strlen( $url ) - strlen( $sin_esquema( $url ) ) + strlen( $sin_esquema( $inicio ) ) );
	$resto   = substr( $url, strlen( $prefijo ) );

	// Evita confundir http://sitio con http://sitio-otro.
	if ( '' !== $resto && ! in_array( $resto[0], array( '/', '?', '#' ), true ) ) {
		return $url;
	}

	preg_match( '/^([^?#]*)(.*)$/s', $resto, $partes );
	$ruta = '/' . ltrim( $partes[1], '/' );
	$cola = $partes[2];

	$predeterminado = grivalmar_idioma_predeterminado();
	$tenia_prefijo  = false;

	foreach ( array_keys( grivalmar_idiomas() ) as $otro ) {
		if ( $otro === $predeterminado ) {
			continue;
		}

		if ( "/$otro" === $ruta || str_starts_with( $ruta, "/$otro/" ) ) {
			$ruta          = substr( $ruta, strlen( "/$otro" ) );
			$ruta          = '' === $ruta ? '/' : $ruta;
			$tenia_prefijo = true;
			break;
		}
	}

	if ( $codigo === $predeterminado || ! grivalmar_es_idioma( $codigo ) ) {
		return $tenia_prefijo ? $prefijo . $ruta . $cola : $url;
	}

	return $prefijo . '/' . $codigo . $ruta . $cola;
}

/**
 * URL de la portada de un idioma (http://sitio/ o http://sitio/en/).
 *
 * @param string $codigo Código del idioma.
 * @return string
 */
function grivalmar_url_inicio_idioma( $codigo ) {
	return grivalmar_url_para_idioma( trailingslashit( get_option( 'home' ) ), $codigo );
}
