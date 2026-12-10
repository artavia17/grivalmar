/**
 * Opción "Ampliar al hacer clic" para el bloque Imagen (core/image) y para
 * Imagen responsive (grivalmar/imagen-responsive), 09/12/2026.
 *
 * Agrega a la barra lateral un interruptor que pone o quita la clase
 * .is-ampliable. Con ella, al tocar la imagen se agranda sobre la página y
 * al cerrarla vuelve a su lugar (src/secciones/ampliar.js, que
 * inc/enqueue.php carga solo si la página tiene alguna). La opción propia
 * de WordPress ("Ampliar al hacer clic" del enlace de la imagen) está
 * apagada en theme.json para no tener dos.
 */
import { __ } from '@wordpress/i18n';
import { addFilter } from '@wordpress/hooks';
import { createHigherOrderComponent } from '@wordpress/compose';
import { InspectorControls } from '@wordpress/block-editor';
import { PanelBody, ToggleControl } from '@wordpress/components';

const CLASE = 'is-ampliable';
const BLOQUES = [ 'core/image', 'grivalmar/imagen-responsive' ];

/**
 * Las clases del bloque con la de ampliar puesta o quitada.
 *
 * @param {string}  clases  Atributo className actual.
 * @param {boolean} ampliar Si se agrega.
 * @return {string|undefined} Clases nuevas, o undefined si no queda ninguna.
 */
function conAmpliar( clases = '', ampliar ) {
	const otras = clases.split( /\s+/ ).filter( ( c ) => c && c !== CLASE );

	if ( ampliar ) {
		otras.push( CLASE );
	}

	return otras.length ? otras.join( ' ' ) : undefined;
}

const conPanelAmpliar = createHigherOrderComponent(
	( BlockEdit ) => ( props ) => {
		if ( ! BLOQUES.includes( props.name ) ) {
			return <BlockEdit { ...props } />;
		}

		const { attributes, setAttributes } = props;
		const activa = ( attributes.className || '' )
			.split( /\s+/ )
			.includes( CLASE );

		return (
			<>
				<BlockEdit { ...props } />
				<InspectorControls>
					<PanelBody title={ __( 'Al hacer clic', 'grivalmar' ) }>
						<ToggleControl
							__nextHasNoMarginBottom
							label={ __( 'Ampliar al hacer clic', 'grivalmar' ) }
							help={ __(
								'Al tocar la imagen se agranda sobre la página; al cerrarla vuelve a su lugar. No usar si la imagen es un enlace.',
								'grivalmar'
							) }
							checked={ activa }
							onChange={ ( valor ) =>
								setAttributes( {
									className: conAmpliar(
										attributes.className,
										valor
									),
								} )
							}
						/>
					</PanelBody>
				</InspectorControls>
			</>
		);
	},
	'conPanelAmpliar'
);

addFilter( 'editor.BlockEdit', 'grivalmar/ampliar', conPanelAmpliar );
