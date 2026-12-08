/**
 * Estilos del bloque Botón: solo los del tema.
 *
 * El tema define "Primario" y "Secundario" en styles/blocks/*.json. Se
 * quitan "Relleno" y "Contorno" de WordPress para que no haya dos
 * opciones que se vean casi iguales. Sin estilo elegido, el botón usa
 * los estilos globales de botón (Estilos → Bloques → Botón), que son los
 * mismos que Primario.
 */
import { addFilter } from '@wordpress/hooks';

const QUITAR = [ 'fill', 'outline' ];

addFilter(
	'blocks.registerBlockType',
	'grivalmar/estilos-boton',
	( ajustes, nombre ) => {
		if ( nombre !== 'core/button' || ! Array.isArray( ajustes.styles ) ) {
			return ajustes;
		}

		return {
			...ajustes,
			styles: ajustes.styles.filter(
				( estilo ) => ! QUITAR.includes( estilo.name )
			),
		};
	}
);
