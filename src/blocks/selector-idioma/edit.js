/**
 * Editor del Selector de idioma.
 *
 * La vista previa la arma el servidor (render.php), así se ve igual que en
 * el sitio. En la barra lateral se elige si se muestra el código o el nombre.
 */
import { __ } from '@wordpress/i18n';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import { PanelBody, Placeholder, RadioControl } from '@wordpress/components';
import ServerSideRender from '@wordpress/server-side-render';

/**
 * Aviso cuando el sitio tiene un solo idioma (el selector no se muestra).
 *
 * @return {Element} Aviso.
 */
function SinIdiomas() {
	return (
		<Placeholder
			icon="translation"
			label={ __( 'Selector de idioma', 'grivalmar' ) }
			instructions={ __(
				'Se muestra cuando el sitio tiene al menos dos idiomas con su portada publicada (Ajustes → Idiomas).',
				'grivalmar'
			) }
		/>
	);
}

export default function Edit( { attributes, setAttributes, name } ) {
	const blockProps = useBlockProps();

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Ajustes', 'grivalmar' ) }>
					<RadioControl
						label={ __( 'Mostrar', 'grivalmar' ) }
						selected={ attributes.mostrar }
						options={ [
							{
								value: 'codigo',
								label: __( 'Código (EN)', 'grivalmar' ),
							},
							{
								value: 'nombre',
								label: __( 'Nombre (English)', 'grivalmar' ),
							},
						] }
						onChange={ ( mostrar ) => setAttributes( { mostrar } ) }
					/>
				</PanelBody>
			</InspectorControls>
			<div { ...blockProps }>
				<ServerSideRender
					block={ name }
					attributes={ attributes }
					skipBlockSupportAttributes
					EmptyResponsePlaceholder={ SinIdiomas }
				/>
			</div>
		</>
	);
}
