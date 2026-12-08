/**
 * Editor del bloque Insignia: texto editable en el lienzo e ícono en la
 * barra lateral. Bordes, colores, espaciado y tamaño de letra usan los
 * controles nativos; los valores por defecto están en theme.json
 * (styles.blocks["grivalmar/badge"]).
 */
import { __ } from '@wordpress/i18n';
import {
	useBlockProps,
	RichText,
	InspectorControls,
} from '@wordpress/block-editor';
import { PanelBody, SelectControl } from '@wordpress/components';

import { ICONOS, Icono } from '../../components/iconos';

export default function Edit( { attributes, setAttributes } ) {
	const { texto, icono } = attributes;
	const blockProps = useBlockProps();

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Ícono', 'grivalmar' ) }>
					<SelectControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Ícono antes del texto', 'grivalmar' ) }
						value={ icono }
						options={ ICONOS }
						onChange={ ( valor ) =>
							setAttributes( { icono: valor } )
						}
					/>
				</PanelBody>
			</InspectorControls>

			<p { ...blockProps }>
				<Icono nombre={ icono } />
				<RichText
					tagName="span"
					className="wp-block-grivalmar-badge__texto"
					value={ texto }
					onChange={ ( valor ) => setAttributes( { texto: valor } ) }
					allowedFormats={ [ 'core/bold', 'core/italic' ] }
					placeholder={ __( 'Texto de la insignia', 'grivalmar' ) }
				/>
			</p>
		</>
	);
}
