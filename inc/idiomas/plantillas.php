<?php
/**
 * Idiomas: menús, partes de plantilla, patterns y lema del sitio.
 *
 * - Menús: el bloque Navegación muestra la traducción del menú elegido. Si
 *   no tiene menú elegido (como la cabecera del tema), se usa el último menú
 *   publicado del idioma principal, igual que haría WordPress, y después su
 *   traducción. Si ese idioma no tiene traducción del menú, se muestra el del
 *   idioma principal: WordPress nunca llega a su respaldo, que crea un menú
 *   nuevo con la lista de páginas cada vez que no encuentra uno.
 * - Partes de plantilla y patterns: si existe una versión con el código del
 *   idioma al final (cabecera-acciones-en, grivalmar/404-en), se usa esa.
 *   Se crean en el Editor del sitio. Sin versión propia se usa la del
 *   idioma principal, con los textos del tema traducidos por los archivos
 *   de /languages.
 * - Lema: la "Descripción corta del sitio" de cada idioma (Ajustes → Idiomas).
 *
 * @package Grivalmar
 */

defined( 'ABSPATH' ) || exit;

/**
 * Indica si la página actual está en un idioma que no es el principal.
 *
 * @return bool
 */
function grivalmar_en_otro_idioma() {
	return grivalmar_es_frontend() && grivalmar_es_multilingue() && grivalmar_idioma_actual() !== grivalmar_idioma_predeterminado();
}

/**
 * Indica si existe una parte de plantilla con ese slug (archivo del tema o
 * creada en el Editor del sitio).
 *
 * @param string $slug Slug.
 * @return bool
 */
function grivalmar_existe_parte( $slug ) {
	static $cache = array();

	if ( ! isset( $cache[ $slug ] ) ) {
		$cache[ $slug ] = (bool) get_block_template( get_stylesheet() . '//' . $slug, 'wp_template_part' );
	}

	return $cache[ $slug ];
}

/**
 * Menú que usa un bloque Navegación sin menú elegido: el último publicado
 * del idioma principal (el mismo criterio de WordPress).
 *
 * @return int ID, o 0 si no hay ninguno.
 */
function grivalmar_menu_por_defecto() {
	static $id = null;

	if ( null === $id ) {
		$menus = get_posts(
			array(
				'post_type'            => 'wp_navigation',
				'post_status'          => 'publish',
				'numberposts'          => 1,
				'orderby'              => 'date',
				'order'                => 'DESC',
				'fields'               => 'ids',
				'grivalmar_sin_idioma' => true,
				'tax_query'            => array( grivalmar_condicion_idioma( grivalmar_idioma_predeterminado() ) ), // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- Una consulta por página, con caché.
			)
		);

		$id = $menus ? (int) $menus[0] : 0;
	}

	return $id;
}

/**
 * Menú del bloque Navegación en el idioma actual.
 *
 * @param array $bloque Bloque core/navigation.
 * @return array
 */
function grivalmar_menu_del_idioma( $bloque ) {
	$ref = empty( $bloque['attrs']['ref'] ) ? grivalmar_menu_por_defecto() : (int) $bloque['attrs']['ref'];

	if ( $ref ) {
		$traduccion             = grivalmar_traduccion( $ref, grivalmar_idioma_actual() );
		$bloque['attrs']['ref'] = $traduccion ? $traduccion : $ref;
	}

	return $bloque;
}

/**
 * Cambia menús, partes de plantilla y patterns por los del idioma actual.
 *
 * @param array $bloque Bloque.
 * @return array
 */
function grivalmar_bloques_del_idioma( $bloque ) {
	if ( empty( $bloque['blockName'] ) || ! grivalmar_es_frontend() || ! grivalmar_es_multilingue() ) {
		return $bloque;
	}

	// Los menús se resuelven en todos los idiomas, también en el principal.
	if ( 'core/navigation' === $bloque['blockName'] ) {
		return grivalmar_menu_del_idioma( $bloque );
	}

	if ( ! grivalmar_en_otro_idioma() ) {
		return $bloque;
	}

	$codigo = grivalmar_idioma_actual();

	switch ( $bloque['blockName'] ) {

		case 'core/template-part':
			if ( ! empty( $bloque['attrs']['slug'] ) ) {
				$propia = $bloque['attrs']['slug'] . '-' . $codigo;
				if ( grivalmar_existe_parte( $propia ) ) {
					$bloque['attrs']['slug'] = $propia;
				}
			}
			break;

		case 'core/pattern':
			if ( ! empty( $bloque['attrs']['slug'] ) ) {
				$propio = $bloque['attrs']['slug'] . '-' . $codigo;
				if ( WP_Block_Patterns_Registry::get_instance()->is_registered( $propio ) ) {
					$bloque['attrs']['slug'] = $propio;
				}
			}
			break;
	}

	return $bloque;
}
add_filter( 'render_block_data', 'grivalmar_bloques_del_idioma' );

/**
 * Lema del sitio en el idioma actual (el bloque "Descripción del sitio", el
 * título de la portada y la meta descripción de respaldo).
 *
 * @param string $lema Lema de Ajustes → Generales.
 * @return string
 */
function grivalmar_lema_del_idioma( $lema ) {
	if ( ! grivalmar_en_otro_idioma() ) {
		return $lema;
	}

	$idiomas = grivalmar_idiomas();
	$propio  = $idiomas[ grivalmar_idioma_actual() ]['lema'] ?? '';

	return '' !== $propio ? $propio : $lema;
}
add_filter( 'option_blogdescription', 'grivalmar_lema_del_idioma' );
