/**
 * Panel de la barra lateral para elegir las versiones de una imagen.
 *
 * Pestañas Desktop / Tablet / Mobile: al cambiar de pestaña, el bloque
 * muestra esa versión en el lienzo (ver preview.js).
 */
import { __ } from '@wordpress/i18n';
import {
	InspectorControls,
	MediaUpload,
	MediaUploadCheck,
} from '@wordpress/block-editor';
import {
	PanelBody,
	TabPanel,
	Button,
	Notice,
	Spinner,
	TextareaControl,
} from '@wordpress/components';

import {
	DISPOSITIVOS,
	normalizarImagen,
	useAdjunto,
	altEfectivo,
} from './utils';

/**
 * Selector de una versión: miniatura, Reemplazar y Quitar.
 *
 * @param {Object}   props
 * @param {number}   props.id       ID del adjunto (0 si no hay).
 * @param {Function} props.onSelect Recibe el adjunto elegido.
 * @param {Function} props.onRemove Quita la imagen.
 */
function SelectorImagen( { id, onSelect, onRemove } ) {
	const adjunto = useAdjunto( id );
	const miniatura =
		adjunto?.media_details?.sizes?.medium?.source_url ||
		adjunto?.source_url;

	return (
		<MediaUploadCheck
			fallback={
				<p>{ __( 'Sin permiso para subir imágenes.', 'grivalmar' ) }</p>
			}
		>
			<MediaUpload
				allowedTypes={ [ 'image' ] }
				value={ id }
				onSelect={ onSelect }
				render={ ( { open } ) =>
					id ? (
						<div className="grivalmar-imagen-panel__selector">
							<button
								type="button"
								className="grivalmar-imagen-panel__miniatura"
								onClick={ open }
								aria-label={ __(
									'Reemplazar imagen',
									'grivalmar'
								) }
							>
								{ miniatura ? (
									<img src={ miniatura } alt="" />
								) : (
									<Spinner />
								) }
							</button>
							<div className="grivalmar-imagen-panel__acciones">
								<Button variant="secondary" onClick={ open }>
									{ __( 'Reemplazar', 'grivalmar' ) }
								</Button>
								<Button
									variant="tertiary"
									isDestructive
									onClick={ onRemove }
								>
									{ __( 'Quitar', 'grivalmar' ) }
								</Button>
							</div>
						</div>
					) : (
						<Button
							variant="secondary"
							onClick={ open }
							__next40pxDefaultSize
						>
							{ __( 'Elegir imagen', 'grivalmar' ) }
						</Button>
					)
				}
			/>
		</MediaUploadCheck>
	);
}

/**
 * Panel completo de imagen por dispositivo.
 *
 * @param {Object}   props
 * @param {string}   [props.title]             Título del panel.
 * @param {Object}   props.value               Atributo { desktop, tablet, mobile, alt }.
 * @param {Function} props.onChange            Recibe el valor nuevo completo.
 * @param {string}   props.dispositivo         Pestaña activa.
 * @param {Function} props.onDispositivoChange Recibe el nombre de la pestaña elegida.
 * @param {string}   [props.group]             Grupo de la barra lateral (InspectorControls group).
 *                                             "content" lo muestra cuando el bloque está en un
 *                                             pattern en modo "solo contenido" (WordPress 7).
 * @param {boolean}  [props.decorativa]        Imagen decorativa (por ejemplo, un fondo): no lleva
 *                                             texto alternativo y no se pide.
 * @param {Element}  [props.children]          Controles extra al final del panel.
 */
export default function ResponsiveImagePanel( {
	title,
	value,
	onChange,
	dispositivo,
	onDispositivoChange,
	group,
	decorativa = false,
	children,
} ) {
	const imagen = normalizarImagen( value );
	const adjuntoDesktop = useAdjunto( imagen.desktop );
	const alt = altEfectivo( imagen, adjuntoDesktop );

	const elegir = ( nombre ) => ( media ) => {
		const nuevo = { ...imagen, [ nombre ]: media.id };
		// Si todavía no hay texto alternativo, se toma el de la Biblioteca de medios.
		if ( nombre === 'desktop' && ! imagen.alt && media.alt ) {
			nuevo.alt = media.alt;
		}
		onChange( nuevo );
	};
	const quitar = ( nombre ) => () => onChange( { ...imagen, [ nombre ]: 0 } );

	return (
		<InspectorControls group={ group }>
			<PanelBody title={ title || __( 'Imagen', 'grivalmar' ) }>
				<TabPanel
					className="grivalmar-imagen-panel__pestanas"
					tabs={ DISPOSITIVOS.map( ( { name, title: nombre } ) => ( {
						name,
						title: nombre,
					} ) ) }
					initialTabName={ dispositivo }
					onSelect={ onDispositivoChange }
				>
					{ ( pestana ) => {
						const datos = DISPOSITIVOS.find(
							( d ) => d.name === pestana.name
						);
						return (
							<div className="grivalmar-imagen-panel__pestana">
								<p className="grivalmar-imagen-panel__ayuda">
									{ datos.rango }
									{ ' · ' }
									{ datos.obligatoria
										? __( 'Obligatoria.', 'grivalmar' )
										: __(
												'Opcional: si queda vacía se usa la de desktop.',
												'grivalmar'
											) }
								</p>
								<SelectorImagen
									id={ imagen[ datos.name ] }
									onSelect={ elegir( datos.name ) }
									onRemove={ quitar( datos.name ) }
								/>
							</div>
						);
					} }
				</TabPanel>

				{ ! imagen.desktop && (
					<Notice status="warning" isDismissible={ false }>
						{ __(
							'Falta la imagen de desktop: es obligatoria y se usa como respaldo en tablet y mobile.',
							'grivalmar'
						) }
					</Notice>
				) }

				{ decorativa ? (
					<p className="grivalmar-imagen-panel__ayuda">
						{ __(
							'Imagen de fondo decorativa: no lleva texto alternativo. Lo importante va en el texto del bloque.',
							'grivalmar'
						) }
					</p>
				) : (
					<>
						<TextareaControl
							__nextHasNoMarginBottom
							label={ __( 'Texto alternativo', 'grivalmar' ) }
							value={ imagen.alt }
							placeholder={ adjuntoDesktop?.alt_text || '' }
							onChange={ ( texto ) =>
								onChange( { ...imagen, alt: texto } )
							}
							help={ __(
								'Describe la imagen para lectores de pantalla y buscadores. Vale para las tres versiones.',
								'grivalmar'
							) }
						/>

						{ !! imagen.desktop && ! alt && (
							<Notice status="warning" isDismissible={ false }>
								{ __(
									'Esta imagen no tiene texto alternativo.',
									'grivalmar'
								) }
							</Notice>
						) }
					</>
				) }

				{ children }
			</PanelBody>
		</InspectorControls>
	);
}
