/**
 * Tipos de campo del Formulario de contacto, para el editor.
 *
 * Los mismos de grivalmar_contacto_tipos_de_campo() (inc/contacto.php), con
 * los mismos largos: si se cambia uno, cambiar el otro.
 */
import { __ } from '@wordpress/i18n';

/**
 * Tipos, en el orden del selector.
 *
 * - maximo: largo máximo por defecto; tope: lo más que se puede elegir
 *   (0: el tipo no tiene largo).
 * - completo: si por defecto ocupa toda la fila cuando hay dos columnas.
 * - control: tipo del <input> en la vista previa.
 *
 * @return {Array} Tipos.
 */
export function tiposDeCampo() {
	return [
		{
			value: 'texto',
			label: __( 'Texto corto', 'grivalmar' ),
			maximo: 120,
			tope: 500,
			completo: false,
			control: 'text',
		},
		{
			value: 'correo',
			label: __( 'Correo electrónico', 'grivalmar' ),
			maximo: 254,
			tope: 254,
			completo: false,
			control: 'email',
		},
		{
			value: 'telefono',
			label: __( 'Teléfono', 'grivalmar' ),
			maximo: 30,
			tope: 40,
			completo: false,
			control: 'tel',
		},
		{
			value: 'numero',
			label: __( 'Número', 'grivalmar' ),
			maximo: 10,
			tope: 20,
			completo: false,
			control: 'text',
		},
		{
			value: 'lista',
			label: __( 'Lista de opciones', 'grivalmar' ),
			maximo: 0,
			tope: 0,
			completo: true,
			control: 'select',
		},
		{
			value: 'casilla',
			label: __( 'Casilla (sí / no)', 'grivalmar' ),
			maximo: 0,
			tope: 0,
			completo: true,
			control: 'checkbox',
		},
		{
			value: 'textoLargo',
			label: __( 'Texto largo', 'grivalmar' ),
			maximo: 5000,
			tope: 10000,
			completo: true,
			control: 'textarea',
		},
	];
}

/**
 * Datos de un tipo.
 *
 * @param {string} tipo Tipo.
 * @return {Object} Datos (el de "texto" si no existe).
 */
export function tipoDeCampo( tipo ) {
	const tipos = tiposDeCampo();
	return tipos.find( ( t ) => t.value === tipo ) || tipos[ 0 ];
}

/**
 * Valores de `autocomplete` que se pueden elegir (los mismos de
 * grivalmar_contacto_autocompletados()).
 *
 * @return {Array} Opciones para un SelectControl.
 */
export function autocompletados() {
	return [
		{ value: '', label: __( 'Según el tipo', 'grivalmar' ) },
		{ value: 'off', label: __( 'Desactivado', 'grivalmar' ) },
		{ value: 'name', label: __( 'Nombre completo', 'grivalmar' ) },
		{ value: 'given-name', label: __( 'Nombre', 'grivalmar' ) },
		{ value: 'family-name', label: __( 'Apellido', 'grivalmar' ) },
		{ value: 'organization', label: __( 'Empresa', 'grivalmar' ) },
		{ value: 'organization-title', label: __( 'Cargo', 'grivalmar' ) },
		{ value: 'email', label: __( 'Correo electrónico', 'grivalmar' ) },
		{ value: 'tel', label: __( 'Teléfono', 'grivalmar' ) },
		{ value: 'country-name', label: __( 'País', 'grivalmar' ) },
		{
			value: 'address-level1',
			label: __( 'Provincia o estado', 'grivalmar' ),
		},
		{ value: 'address-level2', label: __( 'Ciudad', 'grivalmar' ) },
		{ value: 'street-address', label: __( 'Dirección', 'grivalmar' ) },
		{ value: 'postal-code', label: __( 'Código postal', 'grivalmar' ) },
		{ value: 'url', label: __( 'Sitio web', 'grivalmar' ) },
	];
}

/**
 * Nombre interno a partir de una etiqueta: minúsculas, sin acentos y con
 * guiones ("Nombre y apellido" → "nombre-y-apellido"), como sanitize_title().
 *
 * @param {string} texto Etiqueta.
 * @return {string} Nombre.
 */
export function nombreDesde( texto ) {
	return String( texto || '' )
		.replace( /<[^>]*>/g, '' )
		.normalize( 'NFD' )
		.replace( /[̀-ͯ]/g, '' )
		.toLowerCase()
		.replace( /[^a-z0-9]+/g, '-' )
		.replace( /^-+|-+$/g, '' )
		.slice( 0, 40 );
}
