<?php
/**
 * Imágenes: lo que sube el cliente y el render por dispositivo.
 *
 * 1. Biblioteca de medios: JPEG/PNG → WebP (o AVIF si se configura y el
 *    servidor lo soporta), calidad 80, umbral de 2560 px, sin metadatos
 *    EXIF/IPTC/XMP (tampoco en el original de respaldo) y solo los tamaños
 *    que usa el diseño.
 * 2. grivalmar_responsive_picture(): <picture> con versiones desktop, tablet y
 *    mobile. Lo usan todos los bloques propios con imagen, para que el
 *    frontend sea igual en todos lados.
 *
 * El srcset, sizes, width/height, loading="lazy" y decoding="async" los pone
 * WordPress core en todas las imágenes de adjuntos. La única excepción es la
 * imagen principal above the fold: los bloques la marcan como "prioritaria"
 * y sale con loading="eager" y fetchpriority="high".
 *
 * @package Grivalmar
 */

defined( 'ABSPATH' ) || exit;

/*
 * -------------------------------------------------------------------------
 * 1. Biblioteca de medios
 * -------------------------------------------------------------------------
 */

/**
 * Formato al que se convierten las imágenes subidas.
 *
 * Usa el de inc/config.php si el editor de imágenes del servidor (Imagick o
 * GD) lo soporta; si no, WebP; si tampoco, no convierte.
 *
 * @return string MIME de destino, o cadena vacía si no hay conversión posible.
 */
function grivalmar_formato_destino() {
	static $destino = null;

	if ( null === $destino ) {
		$destino    = '';
		$config     = grivalmar_config( 'imagenes' );
		$candidatos = array_unique( array( $config['formato'], 'image/webp' ) );

		foreach ( $candidatos as $mime ) {
			if ( wp_image_editor_supports( array( 'mime_type' => $mime ) ) ) {
				$destino = $mime;
				break;
			}
		}
	}

	return $destino;
}

/**
 * Indica si la imagen que se está procesando es el icono del sitio.
 *
 * El icono se deja en PNG porque iOS no acepta WebP como apple-touch-icon.
 * Cubre las dos formas de subirlo: desde Ajustes → Generales (la subida llega
 * con esa página como referer) y el recorte posterior (contexto "site-icon").
 *
 * @return bool
 */
function grivalmar_es_icono_del_sitio() {
	if ( ! wp_doing_ajax() ) {
		return false;
	}

	// phpcs:disable WordPress.Security.NonceVerification.Missing -- Solo se lee el contexto; WordPress ya verificó el nonce de la petición.
	$accion   = isset( $_POST['action'] ) ? sanitize_key( wp_unslash( $_POST['action'] ) ) : '';
	$contexto = isset( $_POST['context'] ) ? sanitize_key( wp_unslash( $_POST['context'] ) ) : '';
	// phpcs:enable

	if ( 'crop-image' === $accion && 'site-icon' === $contexto ) {
		return true;
	}

	$referer = (string) wp_get_raw_referer();

	return 'upload-attachment' === $accion && false !== strpos( $referer, 'options-general.php' );
}

/**
 * Convierte JPEG y PNG al formato configurado (WebP por defecto).
 *
 * WordPress guarda el archivo original como respaldo y usa el convertido
 * para el tamaño completo y todos los tamaños intermedios.
 *
 * @param array  $formatos Mapa MIME de origen → MIME de salida.
 * @return array
 */
function grivalmar_formato_salida( $formatos ) {
	$destino = grivalmar_formato_destino();

	if ( '' === $destino || grivalmar_es_icono_del_sitio() ) {
		return $formatos;
	}

	$formatos['image/jpeg'] = $destino;
	$formatos['image/png']  = $destino;

	return $formatos;
}
add_filter( 'image_editor_output_format', 'grivalmar_formato_salida' );

/**
 * Calidad de compresión de todas las imágenes generadas.
 *
 * @return int
 */
function grivalmar_calidad_imagenes() {
	return (int) grivalmar_config( 'imagenes' )['calidad'];
}
add_filter( 'wp_editor_set_quality', 'grivalmar_calidad_imagenes' );

/**
 * Lado máximo de una imagen subida. Más grande se reduce a este valor.
 *
 * @return int
 */
function grivalmar_umbral_imagen_grande() {
	return (int) grivalmar_config( 'imagenes' )['umbral_grande'];
}
add_filter( 'big_image_size_threshold', 'grivalmar_umbral_imagen_grande' );

/**
 * Usa un editor Imagick que quita EXIF, IPTC y XMP (ubicación GPS, cámara…).
 *
 * Si el servidor no tiene Imagick, WordPress usa GD, que no guarda metadatos.
 *
 * @param string[] $editores Clases de editor, en orden de preferencia.
 * @return string[]
 */
function grivalmar_editores_imagen( $editores ) {
	if ( class_exists( 'WP_Image_Editor_Imagick' ) ) {
		require_once GRIVALMAR_DIR . '/inc/image-editor-imagick.php';
		array_unshift( $editores, 'Grivalmar_Image_Editor_Imagick' );
	}

	return $editores;
}
add_filter( 'wp_image_editors', 'grivalmar_editores_imagen' );

/**
 * Quita los metadatos del archivo original apenas se sube.
 *
 * WordPress guarda el original como respaldo (no se muestra en las páginas,
 * pero se puede abrir por URL). Acá se limpia antes de que WordPress lo
 * procese, así ningún archivo del sitio conserva EXIF (ubicación GPS,
 * modelo del teléfono…), IPTC ni XMP:
 * - Primero se aplica la orientación EXIF a los píxeles, para que la foto
 *   no quede girada al perder ese dato.
 * - Se conserva solo el perfil de color (ICC).
 * - Solo se reescribe si había algo que quitar. Los JPEG se recomprimen con
 *   calidad alta (imagenes.calidad_original en inc/config.php).
 *
 * Requiere Imagick. Con GD no se limpia el original (las versiones
 * generadas igual salen sin metadatos).
 *
 * @param array $subida { file, url, type } del archivo subido.
 * @return array
 */
function grivalmar_limpiar_metadatos_original( $subida ) {
	$tipos = array( 'image/jpeg', 'image/png', 'image/webp' );

	if ( ! empty( $subida['error'] ) || empty( $subida['file'] ) || ! in_array( $subida['type'], $tipos, true ) || ! class_exists( 'Imagick' ) ) {
		return $subida;
	}

	try {
		$imagen      = new Imagick( $subida['file'] );
		$perfiles    = $imagen->getImageProfiles( '*', true );
		$orientacion = $imagen->getImageOrientation();
		$sobrantes   = array_diff( array_keys( $perfiles ), array( 'icc', 'icm' ) );
		$girada      = ! in_array( $orientacion, array( Imagick::ORIENTATION_UNDEFINED, Imagick::ORIENTATION_TOPLEFT ), true );

		// Sin metadatos ni orientación que aplicar: no se toca (no se recomprime).
		if ( ! $sobrantes && ! $girada ) {
			$imagen->clear();
			return $subida;
		}

		grivalmar_aplicar_orientacion( $imagen, $orientacion );

		// stripImage() borra todo, incluido el perfil de color: se guarda y se vuelve a poner.
		$icc = isset( $perfiles['icc'] ) ? $perfiles['icc'] : null;
		$imagen->stripImage();
		if ( null !== $icc ) {
			$imagen->profileImage( 'icc', $icc );
		}

		if ( 'image/jpeg' === $subida['type'] ) {
			$imagen->setImageCompressionQuality( (int) grivalmar_config( 'imagenes' )['calidad_original'] );
		}

		$imagen->writeImage( $subida['file'] );
		$imagen->clear();
	} catch ( Exception $e ) {
		// Si Imagick falla, la subida sigue igual: las versiones generadas salen limpias de todos modos.
		return $subida;
	}

	return $subida;
}
add_filter( 'wp_handle_upload', 'grivalmar_limpiar_metadatos_original' );

/**
 * Gira o espeja los píxeles según la orientación EXIF y la deja en "normal".
 *
 * @param Imagick $imagen      Imagen abierta.
 * @param int     $orientacion Constante Imagick::ORIENTATION_*.
 */
function grivalmar_aplicar_orientacion( $imagen, $orientacion ) {
	$fondo = new ImagickPixel( 'transparent' );

	switch ( $orientacion ) {
		case Imagick::ORIENTATION_TOPRIGHT:
			$imagen->flopImage();
			break;
		case Imagick::ORIENTATION_BOTTOMRIGHT:
			$imagen->rotateImage( $fondo, 180 );
			break;
		case Imagick::ORIENTATION_BOTTOMLEFT:
			$imagen->flipImage();
			break;
		case Imagick::ORIENTATION_LEFTTOP:
			$imagen->transposeImage();
			break;
		case Imagick::ORIENTATION_RIGHTTOP:
			$imagen->rotateImage( $fondo, 90 );
			break;
		case Imagick::ORIENTATION_RIGHTBOTTOM:
			$imagen->transverseImage();
			break;
		case Imagick::ORIENTATION_LEFTBOTTOM:
			$imagen->rotateImage( $fondo, -90 );
			break;
	}

	$imagen->setImageOrientation( Imagick::ORIENTATION_TOPLEFT );
}

/**
 * Permite que el srcset llegue hasta el umbral (por defecto WordPress corta en 2048 px).
 *
 * @return int
 */
function grivalmar_ancho_maximo_srcset() {
	return grivalmar_umbral_imagen_grande();
}
add_filter( 'max_srcset_image_width', 'grivalmar_ancho_maximo_srcset' );

/**
 * Tamaños propios del diseño.
 *
 * Escalera de anchos sin recorte para que el srcset tenga un paso por
 * dispositivo:
 *   150 (thumbnail, recortado) · 300 (medium) · 768 (medium_large)
 *   · 1024 (large) · 1440 · 1920 · completo (máximo 2560).
 * Los tamaños recortados (por ejemplo, el de las tarjetas) se agregan
 * cuando se definan sus proporciones en el diseño.
 */
function grivalmar_tamanos_imagen() {
	add_image_size( 'grivalmar-ancho', 1440, 0, false );
	add_image_size( 'grivalmar-hero', 1920, 0, false );
}
add_action( 'after_setup_theme', 'grivalmar_tamanos_imagen' );

/**
 * Quita los tamaños por defecto que el diseño no usa, para no llenar el servidor.
 *
 * Se conservan thumbnail y medium (los usa el panel de WordPress) y
 * medium_large y large (pasos del srcset).
 *
 * @param array $tamanos Tamaños que se van a generar.
 * @return array
 */
function grivalmar_quitar_tamanos( $tamanos ) {
	unset( $tamanos['1536x1536'], $tamanos['2048x2048'] );

	return $tamanos;
}
add_filter( 'intermediate_image_sizes_advanced', 'grivalmar_quitar_tamanos' );

/**
 * Nombres legibles de los tamaños propios en el selector del editor.
 *
 * @param array $nombres Tamaños disponibles en el editor.
 * @return array
 */
function grivalmar_nombres_tamanos( $nombres ) {
	$nombres['grivalmar-ancho'] = __( 'Ancho (1440 px)', 'grivalmar' );
	$nombres['grivalmar-hero']  = __( 'Hero (1920 px)', 'grivalmar' );

	return $nombres;
}
add_filter( 'image_size_names_choose', 'grivalmar_nombres_tamanos' );

/*
 * -------------------------------------------------------------------------
 * 2. Imágenes por dispositivo (art direction)
 * -------------------------------------------------------------------------
 */

/**
 * Breakpoints del sitio, leídos de theme.json (settings.custom.breakpoints).
 *
 * Es la única fuente: el editor los importa del mismo theme.json.
 *
 * @return array { tablet: int, desktop: int } Ancho mínimo en px de cada rango.
 */
function grivalmar_breakpoints() {
	$breakpoints = wp_get_global_settings( array( 'custom', 'breakpoints' ) );

	return array(
		'tablet'  => isset( $breakpoints['tablet'] ) ? absint( $breakpoints['tablet'] ) : 0,
		'desktop' => isset( $breakpoints['desktop'] ) ? absint( $breakpoints['desktop'] ) : 0,
	);
}

/**
 * Atributo sizes según la alineación del bloque y los anchos de theme.json.
 *
 * @param string $alineacion '', 'wide' o 'full'.
 * @return string
 */
function grivalmar_sizes_por_alineacion( $alineacion ) {
	if ( 'full' === $alineacion ) {
		return '100vw';
	}

	$layout = wp_get_global_settings( array( 'layout' ) );
	$ancho  = 'wide' === $alineacion ? $layout['wideSize'] : $layout['contentSize'];

	return sprintf( '(max-width: %1$s) 100vw, %1$s', $ancho );
}

/**
 * Etiquetas y atributos permitidos en el HTML de grivalmar_responsive_picture().
 *
 * @return array
 */
function grivalmar_kses_picture() {
	return array(
		'picture' => array( 'class' => true ),
		'source'  => array(
			'media'  => true,
			'srcset' => true,
			'sizes'  => true,
			'width'  => true,
			'height' => true,
		),
		'img'     => array(
			'src'           => true,
			'srcset'        => true,
			'sizes'         => true,
			'alt'           => true,
			'width'         => true,
			'height'        => true,
			'class'         => true,
			'loading'       => true,
			'decoding'      => true,
			'fetchpriority' => true,
		),
	);
}

/**
 * Un <source> de <picture> para una versión por dispositivo.
 *
 * @param int    $id     ID del adjunto.
 * @param string $media  Media query del rango.
 * @param string $tamano Tamaño de referencia para el srcset.
 * @param string $sizes  Atributo sizes.
 * @return string
 */
function grivalmar_picture_source( $id, $media, $tamano, $sizes ) {
	$src = wp_get_attachment_image_src( $id, $tamano );
	if ( ! $src ) {
		return '';
	}

	$srcset = wp_get_attachment_image_srcset( $id, $tamano );

	return sprintf(
		'<source media="%1$s" srcset="%2$s" sizes="%3$s" width="%4$d" height="%5$d">',
		esc_attr( $media ),
		esc_attr( $srcset ? $srcset : $src[0] ),
		esc_attr( $sizes ),
		(int) $src[1],
		(int) $src[2]
	);
}

/**
 * Imagen con versiones por dispositivo, como <picture>.
 *
 * - Desktop es obligatoria: es el <img> y el respaldo de tablet y mobile.
 * - Tablet y mobile son opcionales: si faltan, ese rango usa la de desktop
 *   (con su srcset normal).
 * - Cada versión lleva su propio srcset, sizes, width y height (evita saltos
 *   de layout aunque las proporciones cambien entre dispositivos).
 *
 * @param array $imagen {
 *     Versiones de la imagen (el atributo "imagen" de los bloques).
 *
 *     @type int    $desktop ID del adjunto para desktop. Obligatorio.
 *     @type int    $tablet  ID para tablet. Opcional.
 *     @type int    $mobile  ID para mobile. Opcional.
 *     @type string $alt     Texto alternativo. Vacío: se usa el de la Biblioteca de medios.
 * }
 * @param array $args {
 *     Opcional.
 *
 *     @type string $sizes     Atributo sizes. Por defecto '100vw'.
 *     @type string $tamano    Tamaño del src de respaldo. Por defecto 'large'.
 *     @type bool   $prioridad true para la imagen principal above the fold:
 *                             loading="eager" y fetchpriority="high". Por defecto false (lazy).
 *     @type bool   $fondo     true para usarla de fondo de sección (cubre el contenedor). Por defecto false.
 *     @type bool   $decorativa true si no aporta información (por ejemplo, un fondo): alt vacío.
 *                              Por defecto, igual que $fondo.
 *     @type string $clase     Clases extra para <picture>.
 * }
 * @return string HTML filtrado con wp_kses, o cadena vacía si no hay imagen de desktop.
 */
function grivalmar_responsive_picture( $imagen, $args = array() ) {
	$imagen = wp_parse_args(
		is_array( $imagen ) ? $imagen : array(),
		array(
			'desktop' => 0,
			'tablet'  => 0,
			'mobile'  => 0,
			'alt'     => '',
		)
	);
	$args   = wp_parse_args(
		$args,
		array(
			'sizes'      => '100vw',
			'tamano'     => 'large',
			'prioridad'  => false,
			'fondo'      => false,
			'decorativa' => null,
			'clase'      => '',
		)
	);
	if ( null === $args['decorativa'] ) {
		$args['decorativa'] = $args['fondo'];
	}

	$desktop = absint( $imagen['desktop'] );
	if ( ! $desktop || ! wp_attachment_is_image( $desktop ) ) {
		return '';
	}

	// Rangos de cada versión. Los límites salen de theme.json.
	$breakpoints = grivalmar_breakpoints();
	$medias      = array();
	if ( $breakpoints['tablet'] && $breakpoints['desktop'] ) {
		$medias['mobile'] = sprintf( '(max-width: %dpx)', $breakpoints['tablet'] - 1 );
		$medias['tablet'] = sprintf( '(min-width: %1$dpx) and (max-width: %2$dpx)', $breakpoints['tablet'], $breakpoints['desktop'] - 1 );
	}

	// Mobile va primero: el navegador usa el primer <source> que coincide.
	$sources = '';
	foreach ( $medias as $dispositivo => $media ) {
		$id = absint( $imagen[ $dispositivo ] );
		if ( $id && $id !== $desktop && wp_attachment_is_image( $id ) ) {
			$sources .= grivalmar_picture_source( $id, $media, $args['tamano'], $args['sizes'] );
		}
	}

	$alt = $args['decorativa'] ? '' : trim( (string) $imagen['alt'] );
	if ( '' === $alt && ! $args['decorativa'] ) {
		$alt = (string) get_post_meta( $desktop, '_wp_attachment_image_alt', true );
	}

	$atributos = array(
		'alt'      => $alt,
		'sizes'    => $args['sizes'],
		'class'    => 'grivalmar-picture__img',
		'decoding' => 'async',
		'loading'  => 'lazy',
	);
	if ( $args['prioridad'] ) {
		// Imagen principal above the fold: nunca lazy.
		$atributos['loading']       = 'eager';
		$atributos['fetchpriority'] = 'high';
	}

	$clases = array( 'grivalmar-picture' );
	if ( $args['fondo'] ) {
		$clases[] = 'grivalmar-picture--fondo';
	}
	if ( '' !== $args['clase'] ) {
		$clases[] = $args['clase'];
	}

	$html = sprintf(
		'<picture class="%1$s">%2$s%3$s</picture>',
		esc_attr( implode( ' ', $clases ) ),
		$sources,
		wp_get_attachment_image( $desktop, $args['tamano'], false, $atributos )
	);

	return wp_kses( $html, grivalmar_kses_picture() );
}
