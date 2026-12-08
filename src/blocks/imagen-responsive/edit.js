/**
 * Editor del bloque Imagen responsive.
 *
 * Sin imagen muestra el selector de medios. Con imagen muestra la versión
 * de la pestaña activa del panel (Desktop / Tablet / Mobile).
 */
import { __ } from '@wordpress/i18n';
import { useState } from '@wordpress/element';
import { useBlockProps, MediaPlaceholder } from '@wordpress/block-editor';
import { ToggleControl } from '@wordpress/components';

import {
	ResponsiveImagePanel,
	ResponsiveImagePreview,
	normalizarImagen,
} from '../../components/responsive-image';

export default function Edit( { attributes, setAttributes, isSelected } ) {
	const { prioridad } = attributes;
	const imagen = normalizarImagen( attributes.imagen );
	const [ dispositivo, setDispositivo ] = useState( 'desktop' );
	const blockProps = useBlockProps();

	const cambiarImagen = ( nueva ) => setAttributes( { imagen: nueva } );

	return (
		<>
			<ResponsiveImagePanel
				value={ imagen }
				onChange={ cambiarImagen }
				dispositivo={ dispositivo }
				onDispositivoChange={ setDispositivo }
			>
				<ToggleControl
					__nextHasNoMarginBottom
					label={ __( 'Imagen prioritaria', 'grivalmar' ) }
					help={ __(
						'Activar solo si es la imagen principal visible al cargar la página: se carga de inmediato y con prioridad alta.',
						'grivalmar'
					) }
					checked={ prioridad }
					onChange={ ( valor ) =>
						setAttributes( { prioridad: valor } )
					}
				/>
			</ResponsiveImagePanel>

			<figure { ...blockProps }>
				{ imagen.desktop ? (
					<ResponsiveImagePreview
						value={ imagen }
						dispositivo={ dispositivo }
						mostrarVista={ isSelected }
					/>
				) : (
					<MediaPlaceholder
						icon="format-image"
						labels={ {
							title: __( 'Imagen responsive', 'grivalmar' ),
							instructions: __(
								'Elegir la imagen de desktop. Las versiones de tablet y mobile se agregan en la barra lateral.',
								'grivalmar'
							),
						} }
						accept="image/*"
						allowedTypes={ [ 'image' ] }
						onSelect={ ( media ) =>
							cambiarImagen( {
								...imagen,
								desktop: media.id,
								alt: imagen.alt || media.alt || '',
							} )
						}
					/>
				) }
			</figure>
		</>
	);
}
