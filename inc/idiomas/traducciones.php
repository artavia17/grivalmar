<?php
/**
 * Idiomas: traducciones de cada contenido.
 *
 * - Cada contenido tiene un idioma (término de grivalmar_idioma). Sin idioma
 *   cuenta como del idioma principal, y al guardarse se le asigna.
 * - Las traducciones de un mismo contenido comparten el meta
 *   _grivalmar_grupo (el ID del contenido original). Un grupo tiene a lo
 *   sumo un contenido por idioma.
 * - La API REST expone las traducciones (campo grivalmar_traducciones) y
 *   crea una nueva (POST grivalmar/v1/traducciones): un borrador con los
 *   mismos bloques, listo para traducir bloque por bloque en el editor.
 * - Dos traducciones pueden usar el mismo slug (/grillo-mas/ y
 *   /en/grillo-mas/): WordPress solo exige que sea único dentro de un idioma.
 *
 * @package Grivalmar
 */

defined( 'ABSPATH' ) || exit;

/*
 * -------------------------------------------------------------------------
 * Idioma y grupo de un contenido
 * -------------------------------------------------------------------------
 */

/**
 * Código del idioma de un contenido (el principal si no tiene).
 *
 * @param int|WP_Post $post Contenido.
 * @return string
 */
function grivalmar_idioma_de_post( $post ) {
	$post = get_post( $post );

	if ( ! $post ) {
		return grivalmar_idioma_predeterminado();
	}

	$terminos = get_the_terms( $post, GRIVALMAR_TAX_IDIOMA );

	if ( is_array( $terminos ) ) {
		foreach ( $terminos as $termino ) {
			if ( grivalmar_es_idioma( $termino->slug ) ) {
				return $termino->slug;
			}
		}
	}

	return grivalmar_idioma_predeterminado();
}

/**
 * Grupo de traducciones de un contenido (su propio ID si no tiene grupo).
 *
 * @param int $post_id ID del contenido.
 * @return int
 */
function grivalmar_grupo_de_post( $post_id ) {
	$grupo = (int) get_post_meta( $post_id, GRIVALMAR_META_GRUPO, true );

	return $grupo ? $grupo : (int) $post_id;
}

/**
 * Traducciones de un contenido, incluido él mismo.
 *
 * @param int  $post_id      ID del contenido.
 * @param bool $solo_publico Solo las publicadas (para el frontend).
 * @return array<string, int> Código de idioma → ID.
 */
function grivalmar_traducciones( $post_id, $solo_publico = false ) {
	static $cache = array();

	$post = get_post( $post_id );
	if ( ! $post ) {
		return array();
	}

	$clave = $post->ID . ( $solo_publico ? ':p' : ':t' );
	if ( isset( $cache[ $clave ] ) ) {
		return $cache[ $clave ];
	}

	$grupo = (int) get_post_meta( $post->ID, GRIVALMAR_META_GRUPO, true );
	$ids   = array( $post->ID );

	if ( $grupo ) {
		$ids = get_posts(
			array(
				'post_type'              => $post->post_type,
				'post_status'            => $solo_publico ? array( 'publish' ) : array( 'publish', 'future', 'draft', 'pending', 'private' ),
				'meta_key'               => GRIVALMAR_META_GRUPO, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- Grupo de traducciones: pocas filas.
				'meta_value'             => $grupo, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
				'numberposts'            => -1,
				'fields'                 => 'ids',
				'orderby'                => 'ID',
				'order'                  => 'ASC',
				'grivalmar_sin_idioma'   => true,
				'update_post_meta_cache' => false,
			)
		);

		if ( $solo_publico && 'publish' !== $post->post_status ) {
			$ids = array_values( array_diff( $ids, array( $post->ID ) ) );
		}
	} elseif ( $solo_publico && 'publish' !== $post->post_status ) {
		$ids = array();
	}

	$traducciones = array();
	foreach ( $ids as $id ) {
		$codigo = grivalmar_idioma_de_post( $id );
		if ( ! isset( $traducciones[ $codigo ] ) ) {
			$traducciones[ $codigo ] = (int) $id;
		}
	}

	// En el orden de los idiomas.
	$ordenadas = array();
	foreach ( array_keys( grivalmar_idiomas() ) as $codigo ) {
		if ( isset( $traducciones[ $codigo ] ) ) {
			$ordenadas[ $codigo ] = $traducciones[ $codigo ];
		}
	}

	$cache[ $clave ] = $ordenadas;

	return $ordenadas;
}

/**
 * Traducción publicada de un contenido en un idioma.
 *
 * @param int    $post_id ID del contenido.
 * @param string $codigo  Código del idioma.
 * @return int ID, o 0 si no hay.
 */
function grivalmar_traduccion( $post_id, $codigo ) {
	$traducciones = grivalmar_traducciones( $post_id, true );

	return isset( $traducciones[ $codigo ] ) ? $traducciones[ $codigo ] : 0;
}

/*
 * -------------------------------------------------------------------------
 * Idioma al guardar
 * -------------------------------------------------------------------------
 */

/**
 * Asigna el idioma principal al contenido que se guarda sin idioma.
 *
 * @param int     $post_id ID.
 * @param WP_Post $post    Contenido.
 */
function grivalmar_asignar_idioma_al_guardar( $post_id, $post ) {
	if ( ! grivalmar_es_traducible( $post->post_type ) || in_array( $post->post_status, array( 'auto-draft', 'trash', 'inherit' ), true ) ) {
		return;
	}

	$predeterminado = grivalmar_idioma_predeterminado();
	if ( '' === $predeterminado || ! taxonomy_exists( GRIVALMAR_TAX_IDIOMA ) ) {
		return;
	}

	$terminos = wp_get_object_terms( $post_id, GRIVALMAR_TAX_IDIOMA, array( 'fields' => 'ids' ) );

	if ( ! is_wp_error( $terminos ) && empty( $terminos ) ) {
		wp_set_object_terms( $post_id, $predeterminado, GRIVALMAR_TAX_IDIOMA );
	}
}
add_action( 'wp_after_insert_post', 'grivalmar_asignar_idioma_al_guardar', 10, 2 );

/**
 * Mantiene un solo idioma por contenido y un contenido por idioma en cada grupo.
 *
 * Si se le pone un segundo idioma, queda el último. Si otro contenido del
 * mismo grupo ya está en ese idioma, este sale del grupo (queda suelto, sin
 * traducciones) para no tener dos versiones del mismo idioma.
 *
 * @param int    $objeto_id ID del contenido.
 * @param array  $terminos  Términos pedidos.
 * @param array  $tt_ids    IDs de término-taxonomía.
 * @param string $taxonomia Taxonomía.
 */
function grivalmar_un_idioma_por_contenido( $objeto_id, $terminos, $tt_ids, $taxonomia ) {
	if ( GRIVALMAR_TAX_IDIOMA !== $taxonomia || count( $tt_ids ) < 1 ) {
		return;
	}

	if ( count( $tt_ids ) > 1 ) {
		remove_action( 'set_object_terms', 'grivalmar_un_idioma_por_contenido', 10 );
		wp_set_object_terms( $objeto_id, array( (int) get_term_by( 'term_taxonomy_id', (int) end( $tt_ids ) )->term_id ), GRIVALMAR_TAX_IDIOMA );
		add_action( 'set_object_terms', 'grivalmar_un_idioma_por_contenido', 10, 4 );
	}

	$grupo = (int) get_post_meta( $objeto_id, GRIVALMAR_META_GRUPO, true );
	if ( ! $grupo ) {
		return;
	}

	$codigo = grivalmar_idioma_de_post( $objeto_id );

	foreach ( grivalmar_traducciones_sin_cache( $objeto_id ) as $otro_id => $otro_codigo ) {
		if ( $otro_id !== (int) $objeto_id && $otro_codigo === $codigo ) {
			delete_post_meta( $objeto_id, GRIVALMAR_META_GRUPO );
			return;
		}
	}
}
add_action( 'set_object_terms', 'grivalmar_un_idioma_por_contenido', 10, 4 );

/**
 * Miembros del grupo de un contenido con su idioma, sin caché (para validar al guardar).
 *
 * @param int $post_id ID.
 * @return array<int, string> ID → código.
 */
function grivalmar_traducciones_sin_cache( $post_id ) {
	$grupo = grivalmar_grupo_de_post( $post_id );
	$ids   = get_posts(
		array(
			'post_type'            => get_post_type( $post_id ),
			'post_status'          => array( 'publish', 'future', 'draft', 'pending', 'private' ),
			'meta_key'             => GRIVALMAR_META_GRUPO, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'meta_value'           => $grupo, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
			'numberposts'          => -1,
			'fields'               => 'ids',
			'grivalmar_sin_idioma' => true,
		)
	);
	$ids[] = (int) $post_id;

	$miembros = array();
	foreach ( array_unique( array_map( 'intval', $ids ) ) as $id ) {
		if ( get_post( $id ) ) {
			$miembros[ $id ] = grivalmar_idioma_de_post( $id );
		}
	}

	return $miembros;
}

/**
 * Permite el mismo slug en idiomas distintos (/grillo-mas/ y /en/grillo-mas/).
 *
 * WordPress agrega "-2" cuando el slug ya existe. Si todos los contenidos
 * con ese slug son de otros idiomas, se devuelve el slug original.
 *
 * @param string $slug          Slug que propone WordPress.
 * @param int    $post_id       ID del contenido.
 * @param string $estado        Estado.
 * @param string $tipo          Tipo de contenido.
 * @param int    $padre         Padre.
 * @param string $slug_original Slug pedido.
 * @return string
 */
function grivalmar_slug_por_idioma( $slug, $post_id, $estado, $tipo, $padre, $slug_original ) {
	if ( $slug === $slug_original || ! $post_id || 'wp_navigation' === $tipo || ! grivalmar_es_traducible( $tipo ) || ! grivalmar_es_multilingue() ) {
		return $slug;
	}

	$args = array(
		'post_type'            => $tipo,
		'name'                 => $slug_original,
		'post_status'          => 'any',
		'numberposts'          => -1,
		'fields'               => 'ids',
		'post__not_in'         => array( (int) $post_id ),
		'grivalmar_sin_idioma' => true,
	);

	if ( is_post_type_hierarchical( $tipo ) ) {
		$args['post_parent'] = (int) $padre;
	}

	$codigo = grivalmar_idioma_de_post( $post_id );

	foreach ( get_posts( $args ) as $otro ) {
		if ( grivalmar_idioma_de_post( $otro ) === $codigo ) {
			return $slug; // Choca en el mismo idioma: queda el "-2" de WordPress.
		}
	}

	return $slug_original;
}
add_filter( 'wp_unique_post_slug', 'grivalmar_slug_por_idioma', 10, 6 );

/*
 * -------------------------------------------------------------------------
 * API REST: traducciones de un contenido y crear una nueva
 * -------------------------------------------------------------------------
 */

/**
 * Campo grivalmar_traducciones en la API de cada tipo traducible.
 */
function grivalmar_registrar_campo_traducciones() {
	register_rest_field(
		grivalmar_tipos_traducibles(),
		'grivalmar_traducciones',
		array(
			'get_callback' => 'grivalmar_rest_traducciones',
			'schema'       => array(
				'description' => __( 'Traducciones del contenido por código de idioma.', 'grivalmar' ),
				'type'        => 'object',
				'context'     => array( 'edit' ),
				'readonly'    => true,
			),
		)
	);

	register_rest_route(
		'grivalmar/v1',
		'/traducciones',
		array(
			'methods'             => WP_REST_Server::CREATABLE,
			'callback'            => 'grivalmar_rest_crear_traduccion',
			'permission_callback' => 'grivalmar_rest_puede_traducir',
			'args'                => array(
				'id'     => array(
					'type'     => 'integer',
					'required' => true,
				),
				'idioma' => array(
					'type'              => 'string',
					'required'          => true,
					'validate_callback' => static function ( $valor ) {
						return grivalmar_es_idioma( $valor );
					},
				),
			),
		)
	);
}
add_action( 'rest_api_init', 'grivalmar_registrar_campo_traducciones' );

/**
 * Traducciones de un contenido para el panel "Idioma" del editor.
 *
 * @param array $datos Datos del contenido en la API.
 * @return array<string, array>
 */
function grivalmar_rest_traducciones( $datos ) {
	$salida = array();

	foreach ( grivalmar_traducciones( (int) $datos['id'] ) as $codigo => $id ) {
		$salida[ $codigo ] = array(
			'id'     => $id,
			'titulo' => get_the_title( $id ),
			'estado' => get_post_status( $id ),
			'editar' => current_user_can( 'edit_post', $id ) ? get_edit_post_link( $id, 'raw' ) : '',
			'ver'    => get_permalink( $id ),
		);
	}

	return $salida;
}

/**
 * Solo quien puede editar el original y crear contenido de ese tipo traduce.
 *
 * @param WP_REST_Request $peticion Petición.
 * @return bool
 */
function grivalmar_rest_puede_traducir( $peticion ) {
	$post = get_post( (int) $peticion['id'] );

	if ( ! $post || ! grivalmar_es_traducible( $post->post_type ) ) {
		return false;
	}

	$tipo = get_post_type_object( $post->post_type );

	return current_user_can( 'edit_post', $post->ID ) && current_user_can( $tipo->cap->create_posts );
}

/**
 * Crea la traducción de un contenido.
 *
 * Copia los bloques, el extracto, la plantilla y la imagen destacada para
 * traducirlos en el editor. Las páginas quedan en borrador. Los menús se
 * publican: un menú en borrador no se mostraría, y hasta traducirlo es una
 * copia del original.
 *
 * @param WP_REST_Request $peticion Petición.
 * @return WP_REST_Response|WP_Error
 */
function grivalmar_rest_crear_traduccion( $peticion ) {
	$original = get_post( (int) $peticion['id'] );
	$codigo   = (string) $peticion['idioma'];

	if ( grivalmar_idioma_de_post( $original ) === $codigo ) {
		return new WP_Error( 'grivalmar_mismo_idioma', __( 'El contenido ya está en ese idioma.', 'grivalmar' ), array( 'status' => 400 ) );
	}

	$existentes = grivalmar_traducciones_sin_cache( $original->ID );
	if ( in_array( $codigo, $existentes, true ) ) {
		return new WP_Error( 'grivalmar_traduccion_existe', __( 'Ya hay una traducción en ese idioma.', 'grivalmar' ), array( 'status' => 409 ) );
	}

	$grupo  = grivalmar_grupo_de_post( $original->ID );
	$idioma = grivalmar_idiomas()[ $codigo ];
	$es_menu = 'wp_navigation' === $original->post_type;

	// Padre: la traducción del padre en ese idioma, si existe.
	$padre = 0;
	if ( $original->post_parent ) {
		$traducciones_padre = grivalmar_traducciones( $original->post_parent );
		$padre              = isset( $traducciones_padre[ $codigo ] ) ? $traducciones_padre[ $codigo ] : 0;
	}

	$nuevo = wp_insert_post(
		wp_slash(
			array(
				'post_type'    => $original->post_type,
				'post_status'  => $es_menu ? 'publish' : 'draft',
				/* translators: 1: título original, 2: nombre del idioma. */
				'post_title'   => $es_menu ? sprintf( __( '%1$s (%2$s)', 'grivalmar' ), $original->post_title, $idioma['nombre'] ) : $original->post_title,
				'post_content' => $original->post_content,
				'post_excerpt' => $original->post_excerpt,
				'post_parent'  => $padre,
				'menu_order'   => $original->menu_order,
				'post_author'  => get_current_user_id(),
			)
		),
		true
	);

	if ( is_wp_error( $nuevo ) ) {
		return $nuevo;
	}

	wp_set_object_terms( $nuevo, $codigo, GRIVALMAR_TAX_IDIOMA );

	// El original sin idioma cuenta como del idioma principal. Se le asigna
	// explícito, así no cambia de idioma si después se cambia el principal.
	if ( ! has_term( '', GRIVALMAR_TAX_IDIOMA, $original ) ) {
		wp_set_object_terms( $original->ID, grivalmar_idioma_de_post( $original ), GRIVALMAR_TAX_IDIOMA );
	}

	update_post_meta( $original->ID, GRIVALMAR_META_GRUPO, $grupo );
	update_post_meta( $nuevo, GRIVALMAR_META_GRUPO, $grupo );

	foreach ( array( '_wp_page_template', '_thumbnail_id' ) as $clave ) {
		$valor = get_post_meta( $original->ID, $clave, true );
		if ( '' !== $valor ) {
			update_post_meta( $nuevo, $clave, $valor );
		}
	}

	return rest_ensure_response(
		array(
			'id'     => $nuevo,
			'editar' => get_edit_post_link( $nuevo, 'raw' ),
		)
	);
}

/**
 * Datos de los idiomas para el panel "Idioma" del editor.
 *
 * @return array
 */
function grivalmar_datos_idiomas_editor() {
	$idiomas = array();

	foreach ( grivalmar_idiomas() as $codigo => $idioma ) {
		$idiomas[] = array(
			'id'        => $idioma['id'],
			'codigo'    => $codigo,
			'nombre'    => $idioma['nombre'],
			'principal' => grivalmar_idioma_predeterminado() === $codigo,
		);
	}

	return array(
		'idiomas'  => $idiomas,
		'ajustes'  => current_user_can( 'manage_options' ) ? admin_url( 'edit-tags.php?taxonomy=' . GRIVALMAR_TAX_IDIOMA ) : '',
		'tipos'    => grivalmar_tipos_traducibles(),
		'restBase' => 'idiomas',
	);
}
