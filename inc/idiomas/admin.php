<?php
/**
 * Idiomas: pantalla Ajustes → Idiomas.
 *
 * Es la pantalla nativa de la taxonomía (como Categorías), movida a Ajustes,
 * con estos campos:
 *
 * - Nombre: como se muestra ("Español", "English").
 * - Código (el slug): va en la URL (/en/) y en hreflang. En minúsculas.
 * - Idioma de WordPress: el locale (es_CR, en_US). Si no está instalado, se
 *   descarga el paquete de traducciones de WordPress al guardar.
 * - Orden en el selector.
 * - Descripción corta del sitio en ese idioma (el lema del pie y de Google).
 * - Idioma principal: sus páginas no llevan prefijo. Solo uno.
 *
 * @package Grivalmar
 */

defined( 'ABSPATH' ) || exit;

/**
 * Agrega Ajustes → Idiomas.
 */
function grivalmar_menu_idiomas() {
	add_submenu_page(
		'options-general.php',
		__( 'Idiomas', 'grivalmar' ),
		__( 'Idiomas', 'grivalmar' ),
		'manage_options',
		'edit-tags.php?taxonomy=' . GRIVALMAR_TAX_IDIOMA
	);
}
add_action( 'admin_menu', 'grivalmar_menu_idiomas' );

/**
 * Marca Ajustes → Idiomas como activo en el menú.
 *
 * @param string $padre Menú padre.
 * @return string
 */
function grivalmar_menu_idiomas_activo( $padre ) {
	global $submenu_file;

	$pantalla = get_current_screen();

	if ( $pantalla && GRIVALMAR_TAX_IDIOMA === $pantalla->taxonomy ) {
		$submenu_file = 'edit-tags.php?taxonomy=' . GRIVALMAR_TAX_IDIOMA; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- Así WordPress marca el submenú activo.
		return 'options-general.php';
	}

	return $padre;
}
add_filter( 'parent_file', 'grivalmar_menu_idiomas_activo' );

/**
 * Selector de idioma de WordPress (el mismo de Ajustes → Generales).
 *
 * @param string $seleccionado Locale elegido.
 */
function grivalmar_campo_locale( $seleccionado ) {
	require_once ABSPATH . 'wp-admin/includes/translation-install.php';

	$puede_instalar = current_user_can( 'install_languages' ) && wp_can_install_language_pack();

	wp_dropdown_languages(
		array(
			'name'                        => GRIVALMAR_META_LOCALE,
			'id'                          => GRIVALMAR_META_LOCALE,
			'selected'                    => 'en_US' === $seleccionado ? '' : $seleccionado,
			'languages'                   => get_available_languages(),
			'translations'                => $puede_instalar ? wp_get_available_translations() : array(),
			'show_available_translations' => $puede_instalar,
		)
	);
}

/**
 * Campos al crear un idioma.
 */
function grivalmar_campos_idioma_nuevo() {
	wp_nonce_field( 'grivalmar_idioma', 'grivalmar_idioma_nonce' );
	?>
	<div class="form-field">
		<label for="<?php echo esc_attr( GRIVALMAR_META_LOCALE ); ?>"><?php esc_html_e( 'Idioma de WordPress', 'grivalmar' ); ?></label>
		<?php grivalmar_campo_locale( '' ); ?>
		<p><?php esc_html_e( 'Traduce los textos de WordPress (fechas, botones, avisos) y define el idioma del documento. Si no está instalado, se descarga al guardar.', 'grivalmar' ); ?></p>
	</div>
	<div class="form-field">
		<label for="<?php echo esc_attr( GRIVALMAR_META_ORDEN ); ?>"><?php esc_html_e( 'Orden en el selector', 'grivalmar' ); ?></label>
		<input type="number" name="<?php echo esc_attr( GRIVALMAR_META_ORDEN ); ?>" id="<?php echo esc_attr( GRIVALMAR_META_ORDEN ); ?>" value="0" step="1">
		<p><?php esc_html_e( 'Los números más bajos van primero.', 'grivalmar' ); ?></p>
	</div>
	<div class="form-field">
		<label for="<?php echo esc_attr( GRIVALMAR_META_LEMA ); ?>"><?php esc_html_e( 'Descripción corta del sitio', 'grivalmar' ); ?></label>
		<input type="text" name="<?php echo esc_attr( GRIVALMAR_META_LEMA ); ?>" id="<?php echo esc_attr( GRIVALMAR_META_LEMA ); ?>" value="">
		<p><?php esc_html_e( 'El lema del sitio en este idioma. Vacío: se usa el de Ajustes → Generales.', 'grivalmar' ); ?></p>
	</div>
	<div class="form-field">
		<label><input type="checkbox" name="grivalmar_principal" value="1"<?php checked( '' === grivalmar_idioma_predeterminado() ); ?>> <?php esc_html_e( 'Idioma principal del sitio', 'grivalmar' ); ?></label>
		<p><?php esc_html_e( 'Sus páginas no llevan el código en la dirección. Las demás sí: /en/…', 'grivalmar' ); ?></p>
	</div>
	<?php
}
add_action( GRIVALMAR_TAX_IDIOMA . '_add_form_fields', 'grivalmar_campos_idioma_nuevo' );

/**
 * Campos al editar un idioma.
 *
 * @param WP_Term $termino Idioma.
 */
function grivalmar_campos_idioma_editar( $termino ) {
	$principal = (int) get_option( GRIVALMAR_OPCION_PREDETERMINADO ) === (int) $termino->term_id;
	wp_nonce_field( 'grivalmar_idioma', 'grivalmar_idioma_nonce' );
	?>
	<tr class="form-field">
		<th scope="row"><label for="<?php echo esc_attr( GRIVALMAR_META_LOCALE ); ?>"><?php esc_html_e( 'Idioma de WordPress', 'grivalmar' ); ?></label></th>
		<td>
			<?php grivalmar_campo_locale( (string) get_term_meta( $termino->term_id, GRIVALMAR_META_LOCALE, true ) ); ?>
			<p class="description"><?php esc_html_e( 'Traduce los textos de WordPress (fechas, botones, avisos) y define el idioma del documento. Si no está instalado, se descarga al guardar.', 'grivalmar' ); ?></p>
		</td>
	</tr>
	<tr class="form-field">
		<th scope="row"><label for="<?php echo esc_attr( GRIVALMAR_META_ORDEN ); ?>"><?php esc_html_e( 'Orden en el selector', 'grivalmar' ); ?></label></th>
		<td>
			<input type="number" name="<?php echo esc_attr( GRIVALMAR_META_ORDEN ); ?>" id="<?php echo esc_attr( GRIVALMAR_META_ORDEN ); ?>" value="<?php echo esc_attr( (string) (int) get_term_meta( $termino->term_id, GRIVALMAR_META_ORDEN, true ) ); ?>" step="1">
			<p class="description"><?php esc_html_e( 'Los números más bajos van primero.', 'grivalmar' ); ?></p>
		</td>
	</tr>
	<tr class="form-field">
		<th scope="row"><label for="<?php echo esc_attr( GRIVALMAR_META_LEMA ); ?>"><?php esc_html_e( 'Descripción corta del sitio', 'grivalmar' ); ?></label></th>
		<td>
			<input type="text" name="<?php echo esc_attr( GRIVALMAR_META_LEMA ); ?>" id="<?php echo esc_attr( GRIVALMAR_META_LEMA ); ?>" value="<?php echo esc_attr( (string) get_term_meta( $termino->term_id, GRIVALMAR_META_LEMA, true ) ); ?>">
			<p class="description"><?php esc_html_e( 'El lema del sitio en este idioma. Vacío: se usa el de Ajustes → Generales.', 'grivalmar' ); ?></p>
		</td>
	</tr>
	<tr class="form-field">
		<th scope="row"><?php esc_html_e( 'Idioma principal', 'grivalmar' ); ?></th>
		<td>
			<label><input type="checkbox" name="grivalmar_principal" value="1"<?php checked( $principal ); ?>> <?php esc_html_e( 'Idioma principal del sitio', 'grivalmar' ); ?></label>
			<p class="description"><?php esc_html_e( 'Sus páginas no llevan el código en la dirección. Las demás sí: /en/…', 'grivalmar' ); ?></p>
		</td>
	</tr>
	<?php
}
add_action( GRIVALMAR_TAX_IDIOMA . '_edit_form_fields', 'grivalmar_campos_idioma_editar' );

/**
 * Guarda los campos de un idioma.
 *
 * @param int $termino_id ID del idioma.
 */
function grivalmar_guardar_campos_idioma( $termino_id ) {
	if ( ! isset( $_POST['grivalmar_idioma_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['grivalmar_idioma_nonce'] ) ), 'grivalmar_idioma' ) ) {
		return;
	}

	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$locale = grivalmar_sanitizar_locale( isset( $_POST[ GRIVALMAR_META_LOCALE ] ) ? sanitize_text_field( wp_unslash( $_POST[ GRIVALMAR_META_LOCALE ] ) ) : '' );
	update_term_meta( $termino_id, GRIVALMAR_META_LOCALE, $locale );
	update_term_meta( $termino_id, GRIVALMAR_META_ORDEN, isset( $_POST[ GRIVALMAR_META_ORDEN ] ) ? (int) $_POST[ GRIVALMAR_META_ORDEN ] : 0 );
	update_term_meta( $termino_id, GRIVALMAR_META_LEMA, isset( $_POST[ GRIVALMAR_META_LEMA ] ) ? sanitize_text_field( wp_unslash( $_POST[ GRIVALMAR_META_LEMA ] ) ) : '' );

	$era_principal = (int) get_option( GRIVALMAR_OPCION_PREDETERMINADO ) === (int) $termino_id;

	if ( ! empty( $_POST['grivalmar_principal'] ) ) {
		update_option( GRIVALMAR_OPCION_PREDETERMINADO, (int) $termino_id );
	} elseif ( $era_principal ) {
		// Se desmarcó: queda el primero de la lista (grivalmar_idioma_predeterminado).
		delete_option( GRIVALMAR_OPCION_PREDETERMINADO );
	}

	grivalmar_instalar_paquete_wordpress( $locale );
	grivalmar_actualizar_cache_idiomas();
}
add_action( 'created_' . GRIVALMAR_TAX_IDIOMA, 'grivalmar_guardar_campos_idioma' );
add_action( 'edited_' . GRIVALMAR_TAX_IDIOMA, 'grivalmar_guardar_campos_idioma' );

/**
 * Descarga las traducciones de WordPress para un locale si faltan.
 *
 * Es lo mismo que hace WordPress al elegir un idioma en Ajustes → Generales.
 *
 * @param string $locale Locale.
 */
function grivalmar_instalar_paquete_wordpress( $locale ) {
	if ( 'en_US' === $locale || in_array( $locale, get_available_languages(), true ) ) {
		return;
	}

	if ( ! current_user_can( 'install_languages' ) ) {
		return;
	}

	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/translation-install.php';

	if ( wp_can_install_language_pack() ) {
		wp_download_language_pack( $locale );
	}
}

/**
 * Si se borra el idioma principal, se olvida la elección.
 *
 * @param int $termino_id ID del idioma borrado.
 */
function grivalmar_idioma_borrado( $termino_id ) {
	if ( (int) get_option( GRIVALMAR_OPCION_PREDETERMINADO ) === (int) $termino_id ) {
		delete_option( GRIVALMAR_OPCION_PREDETERMINADO );
	}
}
add_action( 'delete_' . GRIVALMAR_TAX_IDIOMA, 'grivalmar_idioma_borrado' );

/**
 * Columnas de la lista de idiomas: código, idioma de WordPress y principal.
 *
 * @param array $columnas Columnas.
 * @return array
 */
function grivalmar_columnas_idiomas( $columnas ) {
	unset( $columnas['description'] );

	$nuevas = array();
	foreach ( $columnas as $clave => $titulo ) {
		if ( 'slug' === $clave ) {
			$titulo = __( 'Código', 'grivalmar' );
		}
		$nuevas[ $clave ] = $titulo;

		if ( 'slug' === $clave ) {
			$nuevas['grivalmar_locale']    = __( 'Idioma de WordPress', 'grivalmar' );
			$nuevas['grivalmar_orden']     = __( 'Orden', 'grivalmar' );
			$nuevas['grivalmar_principal'] = __( 'Principal', 'grivalmar' );
		}
	}

	return $nuevas;
}
add_filter( 'manage_edit-' . GRIVALMAR_TAX_IDIOMA . '_columns', 'grivalmar_columnas_idiomas' );

/**
 * Contenido de las columnas propias.
 *
 * @param string $contenido Contenido.
 * @param string $columna   Columna.
 * @param int    $termino   ID del idioma.
 * @return string
 */
function grivalmar_columna_idioma( $contenido, $columna, $termino ) {
	switch ( $columna ) {
		case 'grivalmar_locale':
			return esc_html( (string) get_term_meta( $termino, GRIVALMAR_META_LOCALE, true ) );
		case 'grivalmar_orden':
			return esc_html( (string) (int) get_term_meta( $termino, GRIVALMAR_META_ORDEN, true ) );
		case 'grivalmar_principal':
			$termino = get_term( $termino );
			return $termino && grivalmar_idioma_predeterminado() === $termino->slug ? esc_html__( 'Sí', 'grivalmar' ) : '';
	}

	return $contenido;
}
add_filter( 'manage_' . GRIVALMAR_TAX_IDIOMA . '_custom_column', 'grivalmar_columna_idioma', 10, 3 );
