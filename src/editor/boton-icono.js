/**
 * Ícono opcional para el bloque Botón (core/button).
 *
 * Agrega a la barra lateral del botón un selector "Ícono". El ícono se
 * guarda como una clase del bloque (has-icono-<nombre>) y lo dibuja
 * assets/css/theme.css antes del texto. El enlace sigue siendo el del botón:
 * no hay ninguna URL fija.
 */
import { __ } from '@wordpress/i18n';
import { addFilter } from '@wordpress/hooks';
import { createHigherOrderComponent } from '@wordpress/compose';
import { InspectorControls } from '@wordpress/block-editor';
import { PanelBody, SelectControl } from '@wordpress/components';

import { ICONOS } from '../components/iconos';

const PREFIJO = 'has-icono-';

/**
 * Nombre del ícono que tiene el botón, según sus clases.
 *
 * @param {string} clases Atributo className del bloque.
 * @return {string} Nombre del ícono o cadena vacía.
 */
function iconoActual( clases = '' ) {
	const clase = clases
		.split( /\s+/ )
		.find( ( c ) => c.startsWith( PREFIJO ) );

	return clase ? clase.slice( PREFIJO.length ) : '';
}

/**
 * Devuelve las clases con el ícono nuevo (o sin ícono).
 *
 * @param {string} clases Atributo className actual.
 * @param {string} nombre Ícono elegido; vacío para quitarlo.
 * @return {string|undefined} Clases nuevas, o undefined si no queda ninguna.
 */
function conIcono( clases = '', nombre ) {
	const otras = clases
		.split( /\s+/ )
		.filter( ( c ) => c && ! c.startsWith( PREFIJO ) );

	if ( nombre ) {
		otras.push( PREFIJO + nombre );
	}

	return otras.length ? otras.join( ' ' ) : undefined;
}

const conPanelIcono = createHigherOrderComponent(
	( BlockEdit ) => ( props ) => {
		if ( props.name !== 'core/button' ) {
			return <BlockEdit { ...props } />;
		}

		const { attributes, setAttributes } = props;

		return (
			<>
				<BlockEdit { ...props } />
				<InspectorControls>
					<PanelBody title={ __( 'Ícono', 'grivalmar' ) }>
						<SelectControl
							__next40pxDefaultSize
							__nextHasNoMarginBottom
							label={ __( 'Ícono antes del texto', 'grivalmar' ) }
							value={ iconoActual( attributes.className ) }
							options={ ICONOS }
							onChange={ ( nombre ) =>
								setAttributes( {
									className: conIcono(
										attributes.className,
										nombre
									),
								} )
							}
						/>
					</PanelBody>
				</InspectorControls>
			</>
		);
	},
	'conPanelIcono'
);

addFilter( 'editor.BlockEdit', 'grivalmar/boton-icono', conPanelIcono );
