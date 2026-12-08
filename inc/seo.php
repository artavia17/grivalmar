<?php
/**
 * SEO técnico sin plugins.
 *
 * - Campos "Título SEO" y "Meta descripción" por entrada/página (panel en el
 *   editor: src/editor/seo-panel.js). Si están vacíos se usan el título y el extracto.
 * - <title>, meta description, canonical, hreflang, Open Graph y Twitter Card.
 *   Cada idioma tiene su canonical y su og:locale (inc/idiomas/).
 * - JSON-LD Organization en la portada (datos en inc/config.php).
 * - Sitemap nativo de WordPress sin usuarios ni taxonomías vacías.
 *
 * @package Grivalmar
 */

defined( 'ABSPATH' ) || exit;

const GRIVALMAR_META_TITULO      = '_grivalmar_seo_titulo';
const GRIVALMAR_META_DESCRIPCION = '_grivalmar_seo_descripcion';

/*
 * -------------------------------------------------------------------------
 * Campos SEO por contenido
 * -------------------------------------------------------------------------
 */

/**
 * Registra los campos SEO en todos los tipos de contenido públicos.
 *
 * Empiezan con "_" para que no aparezcan en "Campos personalizados"; se
 * editan solo desde el panel SEO del editor (show_in_rest).
 */
function grivalmar_registrar_meta_seo() {
	$tipos = get_post_types( array( 'public' => true ) );
	unset( $tipos['attachment'] );

	$campos = array(
		GRIVALMAR_META_TITULO      => 'sanitize_text_field',
		GRIVALMAR_META_DESCRIPCION => 'sanitize_textarea_field',
	);

	foreach ( $tipos as $tipo ) {
		foreach ( $campos as $clave => $sanitizar ) {
			register_post_meta(
				$tipo,
				$clave,
				array(
					'type'              => 'string',
					'single'            => true,
					'default'           => '',
					'show_in_rest'      => true,
					'sanitize_callback' => $sanitizar,
					'auth_callback'     => 'grivalmar_puede_editar_meta_seo',
				)
			);
		}
	}
}
add_action( 'init', 'grivalmar_registrar_meta_seo', 20 ); // Después de que se registren los tipos de contenido.

/**
 * Solo quien puede editar el contenido puede editar su SEO.
 *
 * @param bool   $permitido Valor por defecto.
 * @param string $clave     Clave del campo.
 * @param int    $post_id   ID del contenido.
 * @return bool
 */
function grivalmar_puede_editar_meta_seo( $permitido, $clave, $post_id ) {
	return current_user_can( 'edit_post', $post_id );
}

/*
 * -------------------------------------------------------------------------
 * Datos SEO de la página actual
 * -------------------------------------------------------------------------
 */

/**
 * Recorta un texto a un largo máximo sin cortar palabras.
 *
 * @param string $texto Texto plano o con HTML.
 * @param int    $largo Máximo de caracteres.
 * @return string
 */
function grivalmar_recortar_texto( $texto, $largo = 160 ) {
	$texto = trim( preg_replace( '/\s+/u', ' ', wp_strip_all_tags( (string) $texto ) ) );

	if ( mb_strlen( $texto ) <= $largo ) {
		return $texto;
	}

	$texto = mb_substr( $texto, 0, $largo - 1 );
	$corte = mb_strrpos( $texto, ' ' );

	return rtrim( false !== $corte ? mb_substr( $texto, 0, $corte ) : $texto, " ,.;:" ) . '…';
}

/**
 * Título SEO propio del contenido actual, si lo tiene.
 *
 * @return string
 */
function grivalmar_titulo_seo_propio() {
	if ( ! is_singular() ) {
		return '';
	}

	return trim( (string) get_post_meta( get_queried_object_id(), GRIVALMAR_META_TITULO, true ) );
}

/**
 * <title> del documento: usa el Título SEO si existe.
 *
 * Si está vacío devuelve '' y WordPress arma su título normal ("Página – Grivalmar").
 *
 * @param string $titulo Título calculado por otros filtros.
 * @return string
 */
function grivalmar_filtrar_titulo_documento( $titulo ) {
	$propio = grivalmar_titulo_seo_propio();

	return '' !== $propio ? $propio : $titulo;
}
add_filter( 'pre_get_document_title', 'grivalmar_filtrar_titulo_documento' );

/**
 * Meta descripción de la página actual.
 *
 * Orden: Meta descripción del editor → extracto → descripción corta del
 * sitio (portada) o descripción del término (archivos).
 *
 * @return string
 */
function grivalmar_descripcion_seo() {
	$descripcion = '';

	if ( is_singular() ) {
		$post        = get_queried_object();
		$descripcion = (string) get_post_meta( $post->ID, GRIVALMAR_META_DESCRIPCION, true );

		if ( '' === trim( $descripcion ) && ! post_password_required( $post ) ) {
			$descripcion = get_the_excerpt( $post );
		}
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$descripcion = term_description();
	}

	if ( '' === trim( wp_strip_all_tags( $descripcion ) ) && is_front_page() ) {
		$descripcion = get_bloginfo( 'description' );
	}

	return grivalmar_recortar_texto( $descripcion, 160 );
}

/**
 * Título para redes sociales (sin el nombre del sitio, que va en og:site_name).
 *
 * @return string
 */
function grivalmar_titulo_social() {
	$propio = grivalmar_titulo_seo_propio();
	if ( '' !== $propio ) {
		return $propio;
	}

	if ( is_front_page() ) {
		return get_bloginfo( 'name' );
	}

	if ( is_singular() ) {
		return single_post_title( '', false );
	}

	if ( is_category() || is_tag() || is_tax() ) {
		return single_term_title( '', false );
	}

	if ( is_post_type_archive() ) {
		return post_type_archive_title( '', false );
	}

	return wp_get_document_title();
}

/**
 * Agrega /page/N/ a una URL de archivo cuando hay paginación.
 *
 * @param string $url URL base.
 * @return string
 */
function grivalmar_url_con_pagina( $url ) {
	global $wp_rewrite;

	$pagina = (int) get_query_var( 'paged' );
	if ( $pagina < 2 || ! $url ) {
		return $url;
	}

	if ( ! $wp_rewrite->using_permalinks() ) {
		return add_query_arg( 'paged', $pagina, $url );
	}

	return trailingslashit( $url ) . user_trailingslashit( $wp_rewrite->pagination_base . '/' . $pagina, 'paged' );
}

/**
 * URL canónica de la página actual.
 *
 * WordPress solo la imprime en contenidos individuales; esta versión cubre
 * también portada, blog y archivos. En búsquedas y 404 no hay canonical.
 *
 * @return string
 */
function grivalmar_url_canonica() {
	if ( is_404() || is_search() ) {
		return '';
	}

	if ( is_singular() ) {
		$url = wp_get_canonical_url();
		return $url ? $url : '';
	}

	if ( is_front_page() ) {
		return grivalmar_url_con_pagina( home_url( '/' ) );
	}

	if ( is_home() ) {
		return grivalmar_url_con_pagina( get_permalink( (int) get_option( 'page_for_posts' ) ) );
	}

	if ( is_category() || is_tag() || is_tax() ) {
		$enlace = get_term_link( get_queried_object() );
		return is_wp_error( $enlace ) ? '' : grivalmar_url_con_pagina( $enlace );
	}

	if ( is_post_type_archive() ) {
		$tipo = get_query_var( 'post_type' );
		$tipo = is_array( $tipo ) ? reset( $tipo ) : $tipo;
		return grivalmar_url_con_pagina( (string) get_post_type_archive_link( $tipo ) );
	}

	if ( is_author() ) {
		return grivalmar_url_con_pagina( get_author_posts_url( get_queried_object_id() ) );
	}

	return '';
}

/**
 * Imagen para compartir: la destacada o, si no hay, la por defecto del tema.
 *
 * @return array|null { url, ancho, alto, alt } o null si no hay ninguna.
 */
function grivalmar_imagen_social() {
	if ( is_singular() && has_post_thumbnail() ) {
		$id  = get_post_thumbnail_id();
		$src = wp_get_attachment_image_src( $id, 'grivalmar-ancho' );

		if ( $src ) {
			return array(
				'url'   => $src[0],
				'ancho' => (int) $src[1],
				'alto'  => (int) $src[2],
				'alt'   => (string) get_post_meta( $id, '_wp_attachment_image_alt', true ),
			);
		}
	}

	$ruta = grivalmar_config( 'seo' )['imagen_por_defecto'];
	if ( $ruta && file_exists( GRIVALMAR_DIR . '/' . $ruta ) ) {
		$medidas = wp_getimagesize( GRIVALMAR_DIR . '/' . $ruta );

		return array(
			'url'   => GRIVALMAR_URI . '/' . $ruta,
			'ancho' => $medidas ? (int) $medidas[0] : 0,
			'alto'  => $medidas ? (int) $medidas[1] : 0,
			'alt'   => get_bloginfo( 'name' ),
		);
	}

	return null;
}

/*
 * -------------------------------------------------------------------------
 * Salida en el <head>
 * -------------------------------------------------------------------------
 */

// La canonical de WordPress solo cubre contenidos individuales: se reemplaza por la nuestra.
remove_action( 'wp_head', 'rel_canonical' );

/**
 * Imprime meta description, canonical, Open Graph y Twitter Card.
 */
function grivalmar_head_seo() {
	$descripcion = grivalmar_descripcion_seo();
	$canonica    = grivalmar_url_canonica();
	$imagen      = grivalmar_imagen_social();

	$etiquetas = array();

	if ( '' !== $descripcion ) {
		$etiquetas[] = sprintf( '<meta name="description" content="%s">', esc_attr( $descripcion ) );
	}

	if ( '' !== $canonica ) {
		$etiquetas[] = sprintf( '<link rel="canonical" href="%s">', esc_url( $canonica ) );
	}

	// Versiones en otros idiomas (inc/idiomas/seo.php): hreflang y x-default.
	$etiquetas = array_merge( $etiquetas, grivalmar_etiquetas_hreflang() );

	// Open Graph.
	$og = array(
		'og:locale'      => get_locale(),
		'og:type'        => is_singular( 'post' ) ? 'article' : 'website',
		'og:site_name'   => get_bloginfo( 'name' ),
		'og:title'       => grivalmar_titulo_social(),
		'og:description' => $descripcion,
		'og:url'         => $canonica,
	);
	if ( $imagen ) {
		$og['og:image']        = $imagen['url'];
		$og['og:image:width']  = $imagen['ancho'] ? (string) $imagen['ancho'] : '';
		$og['og:image:height'] = $imagen['alto'] ? (string) $imagen['alto'] : '';
		$og['og:image:alt']    = $imagen['alt'];
	}

	// Twitter Card (X): reutiliza los mismos datos.
	$twitter = array(
		'twitter:card'        => $imagen ? 'summary_large_image' : 'summary',
		'twitter:title'       => $og['og:title'],
		'twitter:description' => $descripcion,
		'twitter:image'       => $imagen ? $imagen['url'] : '',
	);

	foreach ( $og as $propiedad => $valor ) {
		if ( '' !== (string) $valor ) {
			$es_url      = in_array( $propiedad, array( 'og:url', 'og:image' ), true );
			$etiquetas[] = sprintf( '<meta property="%s" content="%s">', esc_attr( $propiedad ), $es_url ? esc_url( $valor ) : esc_attr( $valor ) );
		}
	}

	// Idiomas de las otras versiones de la página.
	foreach ( grivalmar_locales_alternativos() as $locale ) {
		$etiquetas[] = sprintf( '<meta property="og:locale:alternate" content="%s">', esc_attr( $locale ) );
	}

	foreach ( $twitter as $nombre => $valor ) {
		if ( '' !== (string) $valor ) {
			$es_url      = 'twitter:image' === $nombre;
			$etiquetas[] = sprintf( '<meta name="%s" content="%s">', esc_attr( $nombre ), $es_url ? esc_url( $valor ) : esc_attr( $valor ) );
		}
	}

	echo "\n<!-- SEO: tema Grivalmar -->\n" . implode( "\n", $etiquetas ) . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Cada valor se escapó arriba.
}
add_action( 'wp_head', 'grivalmar_head_seo', 2 );

/**
 * JSON-LD Organization en la portada, con los datos de inc/config.php.
 */
function grivalmar_jsonld_organizacion() {
	if ( ! is_front_page() ) {
		return;
	}

	$org       = grivalmar_config( 'organizacion' );
	$direccion = isset( $org['direccion'] ) ? array_filter( $org['direccion'] ) : array();

	$datos = array(
		'@context' => 'https://schema.org',
		'@type'    => 'Organization',
		'@id'      => home_url( '/#organizacion' ),
		'name'     => $org['nombre'] ? $org['nombre'] : get_bloginfo( 'name' ),
		'url'      => home_url( '/' ),
	);

	// Logo: el del bloque "Logo del sitio" o, si no hay, el icono del sitio.
	$logo_id  = (int) get_option( 'site_logo' );
	$logo_url = $logo_id ? wp_get_attachment_image_url( $logo_id, 'full' ) : '';
	if ( ! $logo_url ) {
		$logo_url = get_site_icon_url( 512 );
	}

	$opcionales = array(
		'logo'        => $logo_url,
		'legalName'   => $org['nombre_legal'],
		'description' => $org['descripcion'] ? $org['descripcion'] : get_bloginfo( 'description' ),
		'telephone'   => $org['telefono'],
		'email'       => $org['email'],
		'sameAs'      => array_values( array_filter( (array) $org['redes'] ) ),
	);

	if ( $direccion ) {
		$opcionales['address'] = array_filter(
			array(
				'@type'           => 'PostalAddress',
				'streetAddress'   => isset( $direccion['calle'] ) ? $direccion['calle'] : '',
				'addressLocality' => isset( $direccion['ciudad'] ) ? $direccion['ciudad'] : '',
				'addressRegion'   => isset( $direccion['provincia'] ) ? $direccion['provincia'] : '',
				'postalCode'      => isset( $direccion['codigo_postal'] ) ? $direccion['codigo_postal'] : '',
				'addressCountry'  => isset( $direccion['pais'] ) ? $direccion['pais'] : '',
			)
		);
	}

	$datos = array_merge( $datos, array_filter( $opcionales ) );

	// JSON_HEX_TAG convierte < y > para que ningún dato pueda cerrar el <script>.
	printf(
		"<script type=\"application/ld+json\">%s</script>\n",
		wp_json_encode( $datos, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG )
	);
}
add_action( 'wp_head', 'grivalmar_jsonld_organizacion', 3 );

/*
 * -------------------------------------------------------------------------
 * Sitemap nativo (/wp-sitemap.xml)
 * -------------------------------------------------------------------------
 */

/**
 * Quita el sitemap de usuarios (expone los nombres de usuario y no aporta).
 *
 * @param WP_Sitemaps_Provider $proveedor Proveedor.
 * @param string               $nombre    Nombre del proveedor.
 * @return WP_Sitemaps_Provider|false
 */
function grivalmar_sitemap_sin_usuarios( $proveedor, $nombre ) {
	return 'users' === $nombre ? false : $proveedor;
}
add_filter( 'wp_sitemaps_add_provider', 'grivalmar_sitemap_sin_usuarios', 10, 2 );

/**
 * Quita del sitemap las taxonomías sin ningún término con contenido.
 *
 * @param WP_Taxonomy[] $taxonomias Taxonomías incluidas.
 * @return WP_Taxonomy[]
 */
function grivalmar_sitemap_sin_taxonomias_vacias( $taxonomias ) {
	foreach ( array_keys( $taxonomias ) as $slug ) {
		$con_contenido = wp_count_terms(
			array(
				'taxonomy'   => $slug,
				'hide_empty' => true,
			)
		);

		if ( is_wp_error( $con_contenido ) || 0 === (int) $con_contenido ) {
			unset( $taxonomias[ $slug ] );
		}
	}

	return $taxonomias;
}
add_filter( 'wp_sitemaps_taxonomies', 'grivalmar_sitemap_sin_taxonomias_vacias' );

/**
 * Mantiene el sitemap visible en el entorno local.
 *
 * WordPress lo apaga cuando está marcado "Disuadir a los motores de
 * búsqueda". En local y development se fuerza para poder revisarlo; en
 * producción sigue la regla normal de WordPress.
 *
 * @param bool $activo Si el sitemap está activo.
 * @return bool
 */
function grivalmar_sitemap_en_desarrollo( $activo ) {
	return $activo || in_array( wp_get_environment_type(), array( 'local', 'development' ), true );
}
add_filter( 'wp_sitemaps_enabled', 'grivalmar_sitemap_en_desarrollo' );
