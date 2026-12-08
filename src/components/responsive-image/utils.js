/**
 * Datos y utilidades compartidas de las imágenes por dispositivo.
 */
import { __, sprintf } from '@wordpress/i18n';
import { useSelect } from '@wordpress/data';
import { store as coreStore } from '@wordpress/core-data';

// Los breakpoints se definen una sola vez, en theme.json. PHP los lee de ahí con grivalmar_breakpoints().
import themeJson from '../../../theme.json';

const { tablet: TABLET, desktop: DESKTOP } =
	themeJson.settings.custom.breakpoints;

/** Valor por defecto del atributo de imagen de los bloques. */
export const IMAGEN_VACIA = { desktop: 0, tablet: 0, mobile: 0, alt: '' };

/** Las tres versiones, en el orden de las pestañas. */
export const DISPOSITIVOS = [
	{
		name: 'desktop',
		title: __( 'Desktop', 'grivalmar' ),
		rango: sprintf(
			/* translators: %d: ancho mínimo en píxeles. */
			__( '%d px o más', 'grivalmar' ),
			DESKTOP
		),
		obligatoria: true,
	},
	{
		name: 'tablet',
		title: __( 'Tablet', 'grivalmar' ),
		rango: sprintf(
			/* translators: 1: ancho mínimo, 2: ancho máximo, en píxeles. */
			__( '%1$d a %2$d px', 'grivalmar' ),
			TABLET,
			DESKTOP - 1
		),
		obligatoria: false,
	},
	{
		name: 'mobile',
		title: __( 'Mobile', 'grivalmar' ),
		rango: sprintf(
			/* translators: %d: ancho máximo en píxeles. */
			__( 'Menos de %d px', 'grivalmar' ),
			TABLET
		),
		obligatoria: false,
	},
];

/**
 * Completa un valor de imagen con los campos que falten.
 *
 * @param {Object} valor Atributo de imagen del bloque.
 * @return {Object} Valor completo.
 */
export function normalizarImagen( valor ) {
	return { ...IMAGEN_VACIA, ...( valor || {} ) };
}

/**
 * Adjunto de la Biblioteca de medios (o null mientras carga o si no hay ID).
 *
 * @param {number} id ID del adjunto.
 * @return {Object|null} Adjunto.
 */
export function useAdjunto( id ) {
	return useSelect(
		( select ) =>
			id ? select( coreStore ).getMedia( id, { context: 'view' } ) : null,
		[ id ]
	);
}

/**
 * Texto alternativo efectivo: el del bloque o, si está vacío, el de la Biblioteca de medios.
 *
 * Es la misma regla que usa grivalmar_responsive_picture() en PHP.
 *
 * @param {Object}      imagen         Valor normalizado.
 * @param {Object|null} adjuntoDesktop Adjunto de la imagen de desktop.
 * @return {string} Texto alternativo.
 */
export function altEfectivo( imagen, adjuntoDesktop ) {
	return ( imagen.alt || '' ).trim() || adjuntoDesktop?.alt_text || '';
}
