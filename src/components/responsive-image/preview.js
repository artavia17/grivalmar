/**
 * Vista previa en el lienzo de la versión elegida en el panel.
 *
 * Si la versión de tablet o mobile está vacía muestra la de desktop (igual
 * que el frontend) y lo indica con una etiqueta. También avisa si falta el
 * texto alternativo, para que se vea aunque el panel esté cerrado.
 */
import { __, sprintf } from '@wordpress/i18n';
import { Spinner } from '@wordpress/components';

import {
	DISPOSITIVOS,
	normalizarImagen,
	useAdjunto,
	altEfectivo,
} from './utils';

/**
 * @param {Object}  props
 * @param {Object}  props.value          Atributo { desktop, tablet, mobile, alt }.
 * @param {string}  props.dispositivo    Versión a mostrar.
 * @param {boolean} [props.fondo]        Si es el fondo de un bloque: cubre el contenedor.
 * @param {boolean} [props.decorativa]   Imagen decorativa: no avisa si falta el texto alternativo.
 * @param {boolean} [props.mostrarVista] Muestra la etiqueta "Vista: …". Conviene pasarle
 *                                       isSelected, para que solo aparezca al editar el bloque.
 */
export default function ResponsiveImagePreview( {
	value,
	dispositivo,
	fondo = false,
	decorativa = false,
	mostrarVista = true,
} ) {
	const imagen = normalizarImagen( value );
	const propia = imagen[ dispositivo ];
	const adjunto = useAdjunto( propia || imagen.desktop );
	const adjuntoDesktop = useAdjunto( imagen.desktop );

	if ( ! imagen.desktop ) {
		return null;
	}

	const alt = altEfectivo( imagen, adjuntoDesktop );
	const datos = DISPOSITIVOS.find( ( d ) => d.name === dispositivo );
	const avisarAlt = ! alt && ! decorativa;

	return (
		<div
			className={
				fondo
					? 'grivalmar-imagen-preview grivalmar-imagen-preview--fondo'
					: 'grivalmar-imagen-preview'
			}
		>
			{ adjunto ? (
				<img
					src={ adjunto.source_url }
					alt={ decorativa ? '' : alt }
					width={ adjunto.media_details?.width }
					height={ adjunto.media_details?.height }
				/>
			) : (
				<Spinner />
			) }
			{ ( mostrarVista || avisarAlt ) && (
				<div className="grivalmar-imagen-preview__etiquetas">
					{ mostrarVista && (
						<span>
							{ sprintf(
								/* translators: %s: Desktop, Tablet o Mobile. */
								__( 'Vista: %s', 'grivalmar' ),
								datos?.title
							) }
							{ ! propia &&
								dispositivo !== 'desktop' &&
								` · ${ __( 'usa la de desktop', 'grivalmar' ) }` }
						</span>
					) }
					{ avisarAlt && (
						<span className="is-aviso">
							{ __( 'Sin texto alternativo', 'grivalmar' ) }
						</span>
					) }
				</div>
			) }
		</div>
	);
}
