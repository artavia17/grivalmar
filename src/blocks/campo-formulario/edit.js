/**
 * Editor del Campo de formulario.
 *
 * Muestra el campo como se ve en el sitio, con el control inactivo; la
 * etiqueta se escribe sobre él. En la barra lateral (panel "Campo") se
 * eligen el tipo, si es obligatorio, las opciones de una lista, el largo
 * máximo y si ocupa toda la fila; en "Avanzado", el nombre interno y el
 * autocompletado. El panel "Campo" también se ve en el modo "solo contenido".
 *
 * Nombre interno: identifica el campo en el envío y en Mensajes. Mientras no
 * se fije a mano (`nombreFijo`), sigue a la etiqueta ("Nombre y apellido" →
 * "nombre-y-apellido"). Nunca se repite dentro del formulario: si choca con
 * uno anterior (por ejemplo, al duplicar un campo), se le suma un número.
 */
import { __, sprintf } from '@wordpress/i18n';
import {
	InspectorAdvancedControls,
	InspectorControls,
	RichText,
	useBlockProps,
	store as blockEditorStore,
} from '@wordpress/block-editor';
import {
	PanelBody,
	SelectControl,
	TextControl,
	TextareaControl,
	ToggleControl,
} from '@wordpress/components';
import { useSelect } from '@wordpress/data';
import { useEffect } from '@wordpress/element';

import {
	autocompletados,
	nombreDesde,
	tipoDeCampo,
	tiposDeCampo,
} from './tipos';

const CLASE = 'wp-block-grivalmar-formulario-contacto';

/**
 * Un nombre que no usa ningún campo anterior (nombre, nombre-2…).
 *
 * @param {string}   nombre Nombre pedido.
 * @param {string[]} usados Nombres de los campos anteriores.
 * @return {string} Nombre libre.
 */
function nombreLibre( nombre, usados ) {
	let libre = nombre;
	let numero = 2;
	while ( usados.includes( libre ) ) {
		libre = `${ nombre }-${ numero }`;
		numero++;
	}
	return libre;
}

/**
 * Panel "Campo" de la barra lateral.
 *
 * @param {Object}   props               Propiedades.
 * @param {string}   props.group         Grupo de la barra lateral.
 * @param {Object}   props.attributes    Atributos.
 * @param {Function} props.setAttributes Cambia atributos.
 * @return {Element} Panel.
 */
function PanelCampo( { group, attributes, setAttributes } ) {
	const { tipo, obligatorio, maximo, opciones, anchoCompleto } = attributes;
	const datos = tipoDeCampo( tipo );

	return (
		<InspectorControls group={ group }>
			<PanelBody title={ __( 'Campo', 'grivalmar' ) }>
				<SelectControl
					__next40pxDefaultSize
					__nextHasNoMarginBottom
					label={ __( 'Tipo', 'grivalmar' ) }
					value={ tipo }
					options={ tiposDeCampo().map( ( { value, label } ) => ( {
						value,
						label,
					} ) ) }
					onChange={ ( nuevo ) =>
						setAttributes( { tipo: nuevo, maximo: 0 } )
					}
				/>
				<ToggleControl
					__nextHasNoMarginBottom
					label={ __( 'Obligatorio', 'grivalmar' ) }
					help={
						'casilla' === tipo
							? __(
									'Hay que marcar la casilla para poder enviar (por ejemplo, para aceptar una política).',
									'grivalmar'
								)
							: __(
									'Lleva un asterisco y no se puede enviar vacío.',
									'grivalmar'
								)
					}
					checked={ obligatorio }
					onChange={ ( valor ) =>
						setAttributes( { obligatorio: valor } )
					}
				/>
				{ 'lista' === tipo && (
					<TextareaControl
						__nextHasNoMarginBottom
						label={ __( 'Opciones', 'grivalmar' ) }
						help={ __(
							'Una por línea. La primera queda elegida; si el campo no es obligatorio, antes va una opción vacía.',
							'grivalmar'
						) }
						value={ opciones }
						onChange={ ( valor ) =>
							setAttributes( { opciones: valor } )
						}
					/>
				) }
				{ datos.tope > 0 && (
					<TextControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						type="number"
						min={ 1 }
						max={ datos.tope }
						label={ __( 'Largo máximo (caracteres)', 'grivalmar' ) }
						help={ sprintf(
							/* translators: 1: largo por defecto, 2: largo máximo permitido. */
							__( 'Vacío: %1$s. Como mucho %2$s.', 'grivalmar' ),
							datos.maximo,
							datos.tope
						) }
						value={ maximo > 0 ? String( maximo ) : '' }
						onChange={ ( valor ) => {
							const numero = parseInt( valor, 10 );
							setAttributes( {
								maximo:
									numero > 0
										? Math.min( numero, datos.tope )
										: 0,
							} );
						} }
					/>
				) }
				<ToggleControl
					__nextHasNoMarginBottom
					label={ __( 'Ocupa toda la fila', 'grivalmar' ) }
					help={ __(
						'Desde tablet los campos van de a dos por fila; los que ocupan toda la fila van solos.',
						'grivalmar'
					) }
					checked={ anchoCompleto ?? datos.completo }
					onChange={ ( valor ) =>
						setAttributes( { anchoCompleto: valor } )
					}
				/>
			</PanelBody>
		</InspectorControls>
	);
}

/**
 * Control inactivo, como se ve en el sitio.
 *
 * @param {Object} props          Propiedades.
 * @param {string} props.tipo     Tipo del campo.
 * @param {string} props.opciones Opciones (una por línea).
 * @return {Element} Control.
 */
function Control( { tipo, opciones } ) {
	const control = tipoDeCampo( tipo ).control;

	if ( 'textarea' === control ) {
		return <textarea rows="5" disabled tabIndex="-1" />;
	}

	if ( 'select' === control ) {
		const primera = ( opciones || '' )
			.split( '\n' )
			.find( ( linea ) => linea.trim() );
		return (
			<span className={ `${ CLASE }__selector` }>
				<select disabled tabIndex="-1">
					<option>
						{ primera ||
							__(
								'Escribe las opciones en la barra lateral',
								'grivalmar'
							) }
					</option>
				</select>
			</span>
		);
	}

	return <input type={ control } disabled tabIndex="-1" />;
}

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { tipo, etiqueta, nombre, nombreFijo, obligatorio, opciones } =
		attributes;
	const datos = tipoDeCampo( tipo );
	const completo = attributes.anchoCompleto ?? datos.completo;
	const esCasilla = 'casilla' === tipo;

	// Nombres de los campos anteriores del mismo formulario.
	const anteriores = useSelect(
		( select ) => {
			const editor = select( blockEditorStore );
			const padre = editor.getBlockRootClientId( clientId );
			const hermanos = editor.getBlocks( padre );
			const indice = hermanos.findIndex(
				( bloque ) => bloque.clientId === clientId
			);
			return hermanos
				.slice( 0, Math.max( indice, 0 ) )
				.map( ( bloque ) => bloque.attributes.nombre );
		},
		[ clientId ]
	);
	const claveAnteriores = anteriores.join( '|' );

	// Mantiene el nombre interno al día y sin repetirse.
	useEffect( () => {
		const base = nombreFijo ? nombre : nombreDesde( etiqueta ) || 'campo';
		const libre = nombreLibre( base || 'campo', anteriores );
		if ( libre !== nombre ) {
			setAttributes( { nombre: libre } );
		}
		// eslint-disable-next-line react-hooks/exhaustive-deps
	}, [ etiqueta, nombre, nombreFijo, claveAnteriores ] );

	const blockProps = useBlockProps( {
		className: [
			`${ CLASE }__campo`,
			completo && `${ CLASE }__campo--ancho`,
			esCasilla && `${ CLASE }__campo--casilla`,
		]
			.filter( Boolean )
			.join( ' ' ),
	} );

	const asterisco = obligatorio && (
		<span className={ `${ CLASE }__requerido` } aria-hidden="true">
			*
		</span>
	);

	const textoEtiqueta = (
		<RichText
			tagName="span"
			value={ etiqueta }
			onChange={ ( valor ) => setAttributes( { etiqueta: valor } ) }
			placeholder={ __( 'Etiqueta del campo', 'grivalmar' ) }
			allowedFormats={ [] }
			withoutInteractiveFormatting
			aria-label={ __( 'Etiqueta del campo', 'grivalmar' ) }
		/>
	);

	return (
		<>
			{ [ undefined, 'content' ].map( ( grupo ) => (
				<PanelCampo
					key={ grupo || 'default' }
					group={ grupo }
					attributes={ attributes }
					setAttributes={ setAttributes }
				/>
			) ) }
			<InspectorAdvancedControls>
				<TextControl
					__next40pxDefaultSize
					__nextHasNoMarginBottom
					label={ __( 'Nombre interno', 'grivalmar' ) }
					help={ __(
						'Identifica el campo en el envío y en Mensajes. Solo minúsculas, números y guiones. Si se deja vacío, sigue a la etiqueta.',
						'grivalmar'
					) }
					value={ nombre }
					onChange={ ( valor ) => {
						const limpio = nombreDesde( valor );
						setAttributes( {
							nombre: limpio,
							nombreFijo: '' !== limpio,
						} );
					} }
				/>
				<SelectControl
					__next40pxDefaultSize
					__nextHasNoMarginBottom
					label={ __( 'Autocompletar', 'grivalmar' ) }
					help={ __(
						'Qué dato puede completar solo el navegador.',
						'grivalmar'
					) }
					value={ attributes.autocompletar }
					options={ autocompletados() }
					onChange={ ( valor ) =>
						setAttributes( { autocompletar: valor } )
					}
				/>
			</InspectorAdvancedControls>
			<div { ...blockProps }>
				{ esCasilla ? (
					<span className={ `${ CLASE }__casilla` }>
						<input type="checkbox" disabled tabIndex="-1" />
						<span className={ `${ CLASE }__etiqueta` }>
							{ textoEtiqueta }
							{ asterisco }
						</span>
					</span>
				) : (
					<>
						<span className={ `${ CLASE }__etiqueta` }>
							{ textoEtiqueta }
							{ asterisco }
						</span>
						<Control tipo={ tipo } opciones={ opciones } />
					</>
				) }
			</div>
		</>
	);
}
