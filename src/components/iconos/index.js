/**
 * Íconos del tema para el editor.
 *
 * Cada ícono es un SVG de assets/icons/ y su clase está en assets/css/theme.css
 * (.grivalmar-icono--<nombre>). El editor y el frontend lo dibujan igual:
 * con una máscara CSS que toma el color del texto.
 *
 * Para agregar un ícono: el SVG en assets/icons/, la clase en theme.css y
 * una entrada en esta lista.
 */
import { __ } from '@wordpress/i18n';

/** Opciones para los selectores de ícono. El valor vacío es "sin ícono". */
export const ICONOS = [
	{ value: '', label: __( 'Sin ícono', 'grivalmar' ) },
	{ value: 'escudo-check', label: __( 'Escudo con check', 'grivalmar' ) },
	{
		value: 'mensaje',
		label: __( 'Mensaje (chat o WhatsApp)', 'grivalmar' ),
	},
];

/** Nombres válidos, sin el vacío. */
export const NOMBRES_ICONOS = ICONOS.map( ( { value } ) => value ).filter(
	Boolean
);

/**
 * Ícono decorativo (los lectores de pantalla lo ignoran).
 *
 * @param {Object} props
 * @param {string} props.nombre Nombre del ícono.
 * @return {Element|null} El ícono, o null si no hay nombre.
 */
export function Icono( { nombre } ) {
	if ( ! nombre ) {
		return null;
	}

	return (
		<span
			className={ `grivalmar-icono grivalmar-icono--${ nombre }` }
			aria-hidden="true"
		/>
	);
}
