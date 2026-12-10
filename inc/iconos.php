<?php
/**
 * Íconos del tema en el bloque Ícono de WordPress (core/icon, WordPress 7.1).
 *
 * Se registra la colección "Grivalmar" con los SVG de assets/icons/. En el
 * editor aparecen junto a los de WordPress al elegir el ícono de un bloque
 * Ícono, así que el cliente puede cambiarlo sin tocar código.
 *
 * Son íconos de línea. WordPress limpia los SVG registrados y les quita los
 * atributos de trazo (solo deja forma y relleno), así que el trazo lo pone
 * assets/css/iconos.css por la clase grivalmar-icono-trazo, que sí se
 * conserva. Los mismos archivos sirven de máscara para insignias y botones
 * (assets/css/theme.css), que los usan como imagen, con sus atributos.
 *
 * Para agregar un ícono: el SVG en assets/icons/ (solo <path>, viewBox de
 * 24, con la clase grivalmar-icono-trazo) y una entrada en grivalmar_iconos().
 *
 * @package Grivalmar
 */

defined( 'ABSPATH' ) || exit;

/**
 * Íconos del tema: nombre del archivo (sin .svg) => nombre en el editor.
 *
 * @return array<string, string>
 */
function grivalmar_iconos() {
	return array(
		'calendario-check' => __( 'Calendario con check', 'grivalmar' ),
		'camion'           => __( 'Camión', 'grivalmar' ),
		'check'            => __( 'Check', 'grivalmar' ),
		'chevron-abajo'    => __( 'Flecha hacia abajo', 'grivalmar' ),
		'corazon'          => __( 'Corazón', 'grivalmar' ),
		'cubiertos'        => __( 'Cubiertos', 'grivalmar' ),
		'documento'        => __( 'Documento', 'grivalmar' ),
		'escudo-check'     => __( 'Escudo con check', 'grivalmar' ),
		'flecha-derecha'   => __( 'Flecha a la derecha', 'grivalmar' ),
		'matraz'           => __( 'Matraz', 'grivalmar' ),
		'mensaje'          => __( 'Mensaje', 'grivalmar' ),
		'regalo'           => __( 'Regalo', 'grivalmar' ),
		'ubicacion'        => __( 'Ubicación', 'grivalmar' ),
	);
}

/**
 * Registra la colección "Grivalmar" y sus íconos.
 */
function grivalmar_registrar_iconos() {
	if ( ! function_exists( 'wp_register_icon_collection' ) ) {
		return; // WordPress anterior a 7.1: no hay bloque Ícono.
	}

	wp_register_icon_collection(
		'grivalmar',
		array(
			'label'       => __( 'Grivalmar', 'grivalmar' ),
			'description' => __( 'Íconos de línea del tema.', 'grivalmar' ),
		)
	);

	foreach ( grivalmar_iconos() as $nombre => $etiqueta ) {
		wp_register_icon(
			'grivalmar/' . $nombre,
			array(
				'label'     => $etiqueta,
				'file_path' => GRIVALMAR_DIR . '/assets/icons/' . $nombre . '.svg',
			)
		);
	}
}
add_action( 'init', 'grivalmar_registrar_iconos' );

/**
 * Trazo de los íconos: en el frontend y el lienzo del editor, solo donde hay
 * un bloque Ícono.
 */
function grivalmar_estilos_iconos() {
	$ruta = '/assets/css/iconos.css';

	wp_enqueue_block_style(
		'core/icon',
		array(
			'handle' => 'grivalmar-iconos',
			'src'    => GRIVALMAR_URI . $ruta,
			'path'   => GRIVALMAR_DIR . $ruta,
			'ver'    => (string) filemtime( GRIVALMAR_DIR . $ruta ),
		)
	);
}
add_action( 'init', 'grivalmar_estilos_iconos' );

/**
 * Trazo de los íconos en la interfaz del editor (el selector de íconos está
 * fuera del lienzo).
 */
function grivalmar_estilos_iconos_editor() {
	$ruta = '/assets/css/iconos.css';

	wp_enqueue_style(
		'grivalmar-iconos-editor',
		GRIVALMAR_URI . $ruta,
		array(),
		(string) filemtime( GRIVALMAR_DIR . $ruta )
	);
}
add_action( 'enqueue_block_editor_assets', 'grivalmar_estilos_iconos_editor' );
