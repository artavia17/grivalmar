<?php
/**
 * Registro de bloques propios.
 *
 * `npm run build` compila cada carpeta de src/blocks/ en build/blocks/ y
 * genera build/blocks-manifest.php con los metadatos de todos los bloques.
 * Con ese manifiesto WordPress registra todos los bloques de una vez, sin
 * leer cada block.json: agregar un bloque nuevo no requiere tocar este archivo.
 *
 * @package Grivalmar
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registra todos los bloques compilados.
 */
function grivalmar_registrar_bloques() {
	$manifiesto = GRIVALMAR_DIR . '/build/blocks-manifest.php';

	if ( ! file_exists( $manifiesto ) ) {
		return; // Todavía no se corrió `npm run build`.
	}

	wp_register_block_types_from_metadata_collection( GRIVALMAR_DIR . '/build/blocks', $manifiesto );
}
add_action( 'init', 'grivalmar_registrar_bloques' );

/**
 * Agrega la categoría "Grivalmar" al inicio del insertador de bloques.
 *
 * @param array $categorias Categorías registradas.
 * @return array
 */
function grivalmar_categoria_bloques( $categorias ) {
	array_unshift(
		$categorias,
		array(
			'slug'  => 'grivalmar',
			'title' => __( 'Grivalmar', 'grivalmar' ),
			'icon'  => null,
		)
	);

	return $categorias;
}
add_filter( 'block_categories_all', 'grivalmar_categoria_bloques' );

/**
 * Categoría "Grivalmar" para los patterns del tema (patterns/*.php).
 *
 * Los patterns se registran solos desde la carpeta patterns/; acá solo se
 * crea la categoría para encontrarlos juntos en el insertador.
 */
function grivalmar_categoria_patterns() {
	register_block_pattern_category(
		'grivalmar',
		array(
			'label'       => __( 'Grivalmar', 'grivalmar' ),
			'description' => __( 'Secciones del sitio de Grivalmar.', 'grivalmar' ),
		)
	);
}
add_action( 'init', 'grivalmar_categoria_patterns' );
