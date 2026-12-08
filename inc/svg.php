<?php
/**
 * Logos e íconos en SVG desde la Biblioteca de medios.
 *
 * WordPress no deja subir SVG porque un SVG es código: puede llevar scripts.
 * Acá se habilita con tres resguardos:
 *
 * 1. Solo para quien ya puede publicar HTML sin filtro (capacidad
 *    `unfiltered_html`: administradores en un sitio simple). Esa persona ya
 *    puede insertar scripts en el contenido, así que el SVG no le da ningún
 *    permiso nuevo.
 * 2. Se rechaza cualquier SVG con scripts, eventos (onload…), enlaces
 *    javascript:, contenido HTML incrustado, entidades XML o referencias a
 *    archivos externos. No se intenta "limpiarlo": si trae algo de eso, no
 *    entra y se pide exportarlo de nuevo.
 * 3. Se guardan su ancho y alto (de width/height o del viewBox), para que el
 *    <img> salga con width y height y la página no salte al cargar.
 *
 * Uso: el logo del sitio (Apariencia → Editor → Identidad del sitio, o el
 * bloque Logo del sitio) y los íconos que suba el cliente.
 *
 * @package Grivalmar
 */

defined( 'ABSPATH' ) || exit;

/**
 * Agrega SVG a los tipos de archivo permitidos, solo para usuarios de confianza.
 *
 * @param array $tipos Extensiones permitidas => tipo MIME.
 * @return array
 */
function grivalmar_svg_permitir( $tipos ) {
	if ( current_user_can( 'unfiltered_html' ) ) {
		$tipos['svg'] = 'image/svg+xml';
	}

	return $tipos;
}
add_filter( 'upload_mimes', 'grivalmar_svg_permitir' );

/**
 * Confirma el tipo de un SVG.
 *
 * Según el servidor, la detección de tipo puede no reconocer un SVG sin la
 * declaración XML. Si la extensión es .svg, el usuario puede subirlo y el
 * contenido es un SVG válido, se acepta como image/svg+xml.
 *
 * @param array  $datos    { ext, type, proper_filename } detectados.
 * @param string $archivo  Ruta temporal del archivo.
 * @param string $nombre   Nombre original del archivo.
 * @return array
 */
function grivalmar_svg_tipo( $datos, $archivo, $nombre ) {
	if ( 'svg' !== strtolower( pathinfo( $nombre, PATHINFO_EXTENSION ) ) || ! current_user_can( 'unfiltered_html' ) ) {
		return $datos;
	}

	if ( true === grivalmar_svg_validar( $archivo ) ) {
		$datos['ext']  = 'svg';
		$datos['type'] = 'image/svg+xml';
	}

	return $datos;
}
add_filter( 'wp_check_filetype_and_ext', 'grivalmar_svg_tipo', 10, 3 );

/**
 * Revisa que un archivo sea un SVG sin contenido peligroso.
 *
 * @param string $archivo Ruta del archivo.
 * @return true|string True si es seguro; si no, el motivo del rechazo.
 */
function grivalmar_svg_validar( $archivo ) {
	$contenido = is_readable( $archivo ) ? file_get_contents( $archivo ) : false; // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Archivo local recién subido.

	if ( false === $contenido || '' === trim( $contenido ) ) {
		return __( 'El archivo SVG está vacío o no se puede leer.', 'grivalmar' );
	}

	// Lo que nunca debe tener un logo o un ícono.
	$prohibido = array(
		'/<\s*script/i'                         => __( 'tiene scripts', 'grivalmar' ),
		'/\son[a-z]+\s*=/i'                     => __( 'tiene eventos (onload, onclick…)', 'grivalmar' ),
		'/javascript\s*:/i'                     => __( 'tiene enlaces javascript:', 'grivalmar' ),
		'/<\s*foreignObject/i'                  => __( 'tiene HTML incrustado (foreignObject)', 'grivalmar' ),
		'/<!ENTITY|<!DOCTYPE/i'                 => __( 'tiene entidades XML', 'grivalmar' ),
		'/<\s*(iframe|embed|object)/i'          => __( 'tiene contenido incrustado', 'grivalmar' ),
		'/(href|src)\s*=\s*["\']\s*(https?:|\/\/|data:(?!image\/(png|jpeg|webp|gif)))/i' => __( 'hace referencia a archivos externos', 'grivalmar' ),
	);

	foreach ( $prohibido as $patron => $motivo ) {
		if ( preg_match( $patron, $contenido ) ) {
			return $motivo;
		}
	}

	// Tiene que ser XML válido con <svg> como raíz.
	$anterior = libxml_use_internal_errors( true );
	$xml      = simplexml_load_string( $contenido, 'SimpleXMLElement', LIBXML_NONET );
	libxml_clear_errors();
	libxml_use_internal_errors( $anterior );

	if ( false === $xml || 'svg' !== strtolower( $xml->getName() ) ) {
		return __( 'no es un SVG válido', 'grivalmar' );
	}

	return true;
}

/**
 * Rechaza la subida de un SVG con contenido peligroso, con un mensaje claro.
 *
 * @param array $archivo Datos de $_FILES del archivo subido.
 * @return array
 */
function grivalmar_svg_revisar_subida( $archivo ) {
	if ( empty( $archivo['name'] ) || 'svg' !== strtolower( pathinfo( $archivo['name'], PATHINFO_EXTENSION ) ) ) {
		return $archivo;
	}

	if ( ! current_user_can( 'unfiltered_html' ) ) {
		$archivo['error'] = __( 'Solo un administrador puede subir archivos SVG.', 'grivalmar' );
		return $archivo;
	}

	$resultado = grivalmar_svg_validar( $archivo['tmp_name'] );
	if ( true !== $resultado ) {
		$archivo['error'] = sprintf(
			/* translators: %s: motivo del rechazo, por ejemplo "tiene scripts". */
			__( 'Este SVG no se puede subir porque %s. Exportalo de nuevo desde el programa de diseño, solo con formas y colores.', 'grivalmar' ),
			$resultado
		);
	}

	return $archivo;
}
add_filter( 'wp_handle_upload_prefilter', 'grivalmar_svg_revisar_subida' );

/**
 * Lee el ancho y el alto de un SVG: de width/height o, si faltan, del viewBox.
 *
 * @param string $archivo Ruta del archivo.
 * @return array{0:int,1:int}|null [ ancho, alto ] o null si no se pueden leer.
 */
function grivalmar_svg_dimensiones( $archivo ) {
	if ( ! is_readable( $archivo ) ) {
		return null;
	}

	$anterior = libxml_use_internal_errors( true );
	$xml      = simplexml_load_file( $archivo, 'SimpleXMLElement', LIBXML_NONET );
	libxml_clear_errors();
	libxml_use_internal_errors( $anterior );

	if ( false === $xml ) {
		return null;
	}

	$atributos = $xml->attributes();
	$ancho     = isset( $atributos['width'] ) ? (float) $atributos['width'] : 0;
	$alto      = isset( $atributos['height'] ) ? (float) $atributos['height'] : 0;

	// Sin width/height en unidades absolutas (o en %): se usa el viewBox.
	if ( ( ! $ancho || ! $alto || false !== strpos( (string) $atributos['width'], '%' ) ) && isset( $atributos['viewBox'] ) ) {
		$caja = preg_split( '/[\s,]+/', trim( (string) $atributos['viewBox'] ) );
		if ( 4 === count( $caja ) ) {
			$ancho = (float) $caja[2];
			$alto  = (float) $caja[3];
		}
	}

	return ( $ancho > 0 && $alto > 0 ) ? array( (int) round( $ancho ), (int) round( $alto ) ) : null;
}

/**
 * Guarda el ancho y el alto de los SVG en sus metadatos.
 *
 * WordPress no puede medir un SVG, así que sin esto el <img> saldría sin
 * width y height y la página saltaría al cargar.
 *
 * @param array $metadatos Metadatos generados.
 * @param int   $id        ID del adjunto.
 * @return array
 */
function grivalmar_svg_metadatos( $metadatos, $id ) {
	if ( 'image/svg+xml' !== get_post_mime_type( $id ) ) {
		return $metadatos;
	}

	$archivo     = get_attached_file( $id );
	$dimensiones = $archivo ? grivalmar_svg_dimensiones( $archivo ) : null;

	if ( $dimensiones ) {
		$metadatos           = is_array( $metadatos ) ? $metadatos : array();
		$metadatos['width']  = $dimensiones[0];
		$metadatos['height'] = $dimensiones[1];
		$metadatos['file']   = _wp_relative_upload_path( $archivo );
	}

	return $metadatos;
}
add_filter( 'wp_generate_attachment_metadata', 'grivalmar_svg_metadatos', 10, 2 );
