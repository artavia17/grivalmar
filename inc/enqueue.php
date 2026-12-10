<?php
/**
 * Carga de estilos y scripts.
 *
 * Los estilos de cada bloque propio se cargan solos desde su block.json,
 * y solo en las páginas que usan el bloque.
 *
 * @package Grivalmar
 */

defined( 'ABSPATH' ) || exit;

/**
 * Estilos complementarios del frontend (lo que theme.json no puede expresar).
 */
function grivalmar_estilos() {
	$ruta = '/assets/css/theme.css';

	wp_enqueue_style(
		'grivalmar-theme',
		GRIVALMAR_URI . $ruta,
		array(),
		(string) filemtime( GRIVALMAR_DIR . $ruta )
	);

	// Cabecera y menú móvil (src/cabecera/). Está en todas las páginas.
	$cabecera = '/build/cabecera/index';
	if ( file_exists( GRIVALMAR_DIR . $cabecera . '.asset.php' ) ) {
		$asset = require GRIVALMAR_DIR . $cabecera . '.asset.php';

		wp_enqueue_style(
			'grivalmar-cabecera',
			GRIVALMAR_URI . $cabecera . '.css',
			array( 'grivalmar-theme' ),
			$asset['version']
		);

		// Cierra el menú móvil al tocar fuera de la tarjeta. Diferido: no frena la carga.
		wp_enqueue_script(
			'grivalmar-cabecera',
			GRIVALMAR_URI . $cabecera . '.js',
			$asset['dependencies'],
			$asset['version'],
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
	}
}
add_action( 'wp_enqueue_scripts', 'grivalmar_estilos' );

/**
 * CSS de los estilos de sección (src/secciones/: Tarjeta, Frases, Filas,
 * Encabezado, Vitrina y Datos). Se carga con los bloques que llevan esos
 * estilos: Grupo, Columnas, Pestañas y Tabla.
 */
function grivalmar_estilos_secciones() {
	$secciones = '/build/secciones/index';
	if ( ! file_exists( GRIVALMAR_DIR . $secciones . '.asset.php' ) ) {
		return; // Todavía no se corrió `npm run build`.
	}
	$asset = require GRIVALMAR_DIR . $secciones . '.asset.php';

	foreach ( array( 'core/group', 'core/columns', 'core/tabs', 'core/table' ) as $bloque ) {
		wp_enqueue_block_style(
			$bloque,
			array(
				'handle' => 'grivalmar-secciones',
				'src'    => GRIVALMAR_URI . $secciones . '.css',
				'path'   => GRIVALMAR_DIR . $secciones . '.css',
				'ver'    => $asset['version'],
			)
		);
	}
}
add_action( 'init', 'grivalmar_estilos_secciones' );

/**
 * Script de las pestañas "Vitrina" (src/secciones/vitrina.js): píldora que se
 * estira y entrada del contenido. Se registra en init y se encola solo cuando
 * la página tiene un bloque Pestañas con ese estilo.
 */
function grivalmar_registrar_script_vitrina() {
	$vitrina = '/build/secciones/vitrina';
	if ( ! file_exists( GRIVALMAR_DIR . $vitrina . '.asset.php' ) ) {
		return; // Todavía no se corrió `npm run build`.
	}
	$asset = require GRIVALMAR_DIR . $vitrina . '.asset.php';

	wp_register_script(
		'grivalmar-vitrina',
		GRIVALMAR_URI . $vitrina . '.js',
		$asset['dependencies'],
		$asset['version'],
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'init', 'grivalmar_registrar_script_vitrina' );

/**
 * Encola el script de "Vitrina" al mostrar un bloque Pestañas con ese estilo.
 *
 * @param string $contenido HTML del bloque.
 * @param array  $bloque    Bloque.
 * @return string El mismo HTML.
 */
function grivalmar_encolar_script_vitrina( $contenido, $bloque ) {
	$clases = isset( $bloque['attrs']['className'] ) ? $bloque['attrs']['className'] : '';
	if ( false !== strpos( $clases, 'is-style-vitrina' ) ) {
		wp_enqueue_script( 'grivalmar-vitrina' );
	}
	return $contenido;
}
add_filter( 'render_block_core/tabs', 'grivalmar_encolar_script_vitrina', 10, 2 );

/**
 * Script del grupo "Deslizable" (src/secciones/deslizable.js): los puntos
 * debajo del slider de mobile. Se registra en init y se encola solo cuando la
 * página tiene un grupo con ese estilo.
 */
function grivalmar_registrar_script_deslizable() {
	$deslizable = '/build/secciones/deslizable';
	if ( ! file_exists( GRIVALMAR_DIR . $deslizable . '.asset.php' ) ) {
		return; // Todavía no se corrió `npm run build`.
	}
	$asset = require GRIVALMAR_DIR . $deslizable . '.asset.php';

	wp_register_script(
		'grivalmar-deslizable',
		GRIVALMAR_URI . $deslizable . '.js',
		$asset['dependencies'],
		$asset['version'],
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'init', 'grivalmar_registrar_script_deslizable' );

/**
 * Encola el script de "Deslizable" al mostrar un grupo con ese estilo.
 *
 * @param string $contenido HTML del bloque.
 * @param array  $bloque    Bloque.
 * @return string El mismo HTML.
 */
function grivalmar_encolar_script_deslizable( $contenido, $bloque ) {
	$clases = isset( $bloque['attrs']['className'] ) ? $bloque['attrs']['className'] : '';
	if ( false !== strpos( $clases, 'is-style-deslizable' ) ) {
		wp_enqueue_script( 'grivalmar-deslizable' );
	}
	return $contenido;
}
add_filter( 'render_block_core/group', 'grivalmar_encolar_script_deslizable', 10, 2 );

/**
 * Script y CSS de "Ampliar al hacer clic" (src/secciones/ampliar.js y
 * ampliar.scss): la imagen se agranda sobre la página y vuelve a su lugar
 * al cerrarla. Se registran en init y se encolan solo cuando la página
 * tiene una imagen con la clase is-ampliable (la opción de la barra lateral
 * del bloque Imagen y de Imagen responsive, src/editor/ampliar.js).
 */
function grivalmar_registrar_ampliar() {
	$ampliar = '/build/secciones/ampliar';
	if ( ! file_exists( GRIVALMAR_DIR . $ampliar . '.asset.php' ) ) {
		return; // Todavía no se corrió `npm run build`.
	}
	$asset = require GRIVALMAR_DIR . $ampliar . '.asset.php';

	wp_register_script(
		'grivalmar-ampliar',
		GRIVALMAR_URI . $ampliar . '.js',
		$asset['dependencies'],
		$asset['version'],
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
	wp_set_script_translations( 'grivalmar-ampliar', 'grivalmar', GRIVALMAR_DIR . '/languages' );
	wp_register_style( 'grivalmar-ampliar', GRIVALMAR_URI . $ampliar . '.css', array(), $asset['version'] );
}
add_action( 'init', 'grivalmar_registrar_ampliar' );

/**
 * Encola "Ampliar al hacer clic" al mostrar una imagen con esa opción.
 *
 * @param string $contenido HTML del bloque.
 * @param array  $bloque    Bloque.
 * @return string El mismo HTML.
 */
function grivalmar_encolar_ampliar( $contenido, $bloque ) {
	$clases = isset( $bloque['attrs']['className'] ) ? $bloque['attrs']['className'] : '';
	if ( preg_match( '/(^|\s)is-ampliable(\s|$)/', $clases ) ) {
		wp_enqueue_script( 'grivalmar-ampliar' );
		wp_enqueue_style( 'grivalmar-ampliar' );
	}
	return $contenido;
}
add_filter( 'render_block_core/image', 'grivalmar_encolar_ampliar', 10, 2 );
add_filter( 'render_block_grivalmar/imagen-responsive', 'grivalmar_encolar_ampliar', 10, 2 );

/**
 * Scripts del editor que no son bloques: paneles de SEO e Idioma, formato
 * Acento e ícono y estilos del bloque Botón (src/editor/index.js).
 *
 * Solo se cargan en el editor de entradas y páginas y en el editor del sitio.
 */
function grivalmar_assets_editor() {
	$pantalla = get_current_screen();
	if ( ! $pantalla || ! in_array( $pantalla->base, array( 'post', 'site-editor' ), true ) ) {
		return;
	}

	$asset = GRIVALMAR_DIR . '/build/editor/index.asset.php';
	if ( ! file_exists( $asset ) ) {
		return; // Todavía no se corrió `npm run build`.
	}
	$asset = require $asset;

	wp_enqueue_script(
		'grivalmar-editor',
		GRIVALMAR_URI . '/build/editor/index.js',
		$asset['dependencies'],
		$asset['version'],
		true
	);
	wp_set_script_translations( 'grivalmar-editor', 'grivalmar', GRIVALMAR_DIR . '/languages' );

	// Idiomas para el panel "Idioma" (inc/idiomas/traducciones.php).
	wp_add_inline_script(
		'grivalmar-editor',
		'window.grivalmarIdiomas = ' . wp_json_encode( grivalmar_datos_idiomas_editor() ) . ';',
		'before'
	);
}
add_action( 'enqueue_block_editor_assets', 'grivalmar_assets_editor' );
