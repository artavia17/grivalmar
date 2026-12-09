/**
 * Editor del Formulario de contacto.
 *
 * Los campos son bloques "Campo de formulario" adentro (InnerBlocks): se
 * agregan con el "+", se quitan, se duplican y se ordenan como cualquier
 * bloque. Un formulario nuevo trae los seis campos del diseño. Después de los
 * campos se ven, inactivos, la verificación antibots (fija, no se puede
 * quitar) y el botón, cuyo texto se escribe sobre él.
 *
 * En la barra lateral, panel "Envío": a qué correo llegan los mensajes y el
 * aviso al enviar (también en el modo "solo contenido").
 */
import { __, sprintf } from '@wordpress/i18n';
import {
	InnerBlocks,
	InspectorControls,
	RichText,
	useBlockProps,
	useInnerBlocksProps,
} from '@wordpress/block-editor';
import { PanelBody, TextControl, TextareaControl } from '@wordpress/components';

const CLASE = 'wp-block-grivalmar-formulario-contacto';

/**
 * Textos del tema, los mismos de grivalmar_contacto_textos().
 *
 * @return {Object} Texto por atributo.
 */
function textosDelTema() {
	return {
		textoBoton: __( 'Enviar mensaje', 'grivalmar' ),
		mensajeEnviado: __(
			'¡Gracias! Recibimos tu mensaje y te contactaremos pronto.',
			'grivalmar'
		),
	};
}

/**
 * Campos de un formulario nuevo: los del diseño.
 *
 * @return {Array} Plantilla de InnerBlocks.
 */
function plantilla() {
	const campo = ( atributos ) => [
		'grivalmar/campo-formulario',
		{ nombreFijo: true, ...atributos },
	];

	return [
		campo( {
			tipo: 'texto',
			nombre: 'nombre',
			etiqueta: __( 'Nombre y apellido', 'grivalmar' ),
			obligatorio: true,
			autocompletar: 'name',
		} ),
		campo( {
			tipo: 'texto',
			nombre: 'empresa',
			etiqueta: __( 'Empresa', 'grivalmar' ),
			autocompletar: 'organization',
		} ),
		campo( {
			tipo: 'correo',
			nombre: 'correo',
			etiqueta: __( 'Correo electrónico', 'grivalmar' ),
			obligatorio: true,
		} ),
		campo( {
			tipo: 'telefono',
			nombre: 'telefono',
			etiqueta: __( 'Teléfono', 'grivalmar' ),
		} ),
		campo( {
			tipo: 'lista',
			nombre: 'tipo',
			etiqueta: __( 'Tipo de consulta', 'grivalmar' ),
			obligatorio: true,
			opciones: [
				__( 'Requerimiento de producto', 'grivalmar' ),
				__( 'Asesoría técnica', 'grivalmar' ),
				__( 'Alianza comercial', 'grivalmar' ),
				__( 'Otra consulta', 'grivalmar' ),
			].join( '\n' ),
		} ),
		campo( {
			tipo: 'textoLargo',
			nombre: 'mensaje',
			etiqueta: __( 'Cuéntanos qué necesitas', 'grivalmar' ),
			obligatorio: true,
		} ),
	];
}

/**
 * Panel de envío de la barra lateral.
 *
 * @param {Object}   props               Propiedades.
 * @param {string}   props.group         Grupo de la barra lateral.
 * @param {Object}   props.attributes    Atributos del bloque.
 * @param {Function} props.setAttributes Cambia atributos.
 * @param {Object}   props.tema          Textos del tema.
 * @return {Element} Panel.
 */
function PanelEnvio( { group, attributes, setAttributes, tema } ) {
	return (
		<InspectorControls group={ group }>
			<PanelBody title={ __( 'Envío', 'grivalmar' ) }>
				<TextControl
					__next40pxDefaultSize
					__nextHasNoMarginBottom
					type="email"
					label={ __( 'Enviar a', 'grivalmar' ) }
					help={ __(
						'Si queda vacío, los mensajes llegan al correo de administración del sitio (Ajustes → Generales). Siempre queda una copia en Mensajes.',
						'grivalmar'
					) }
					value={ attributes.destinatario }
					onChange={ ( destinatario ) =>
						setAttributes( { destinatario: destinatario.trim() } )
					}
				/>
				<TextareaControl
					__nextHasNoMarginBottom
					label={ __( 'Aviso al enviar', 'grivalmar' ) }
					help={ __(
						'Se muestra debajo del botón cuando el mensaje sale bien.',
						'grivalmar'
					) }
					value={ attributes.mensajeEnviado || tema.mensajeEnviado }
					onChange={ ( mensajeEnviado ) =>
						setAttributes( { mensajeEnviado } )
					}
				/>
			</PanelBody>
		</InspectorControls>
	);
}

export default function Edit( { attributes, setAttributes } ) {
	const blockProps = useBlockProps();
	const tema = textosDelTema();

	const innerBlocksProps = useInnerBlocksProps(
		{ className: `${ CLASE }__campos` },
		{
			allowedBlocks: [ 'grivalmar/campo-formulario' ],
			template: plantilla(),
			templateLock: false,
			renderAppender: InnerBlocks.ButtonBlockAppender,
		}
	);

	return (
		<>
			{ [ undefined, 'content' ].map( ( grupo ) => (
				<PanelEnvio
					key={ grupo || 'default' }
					group={ grupo }
					attributes={ attributes }
					setAttributes={ setAttributes }
					tema={ tema }
				/>
			) ) }
			<div { ...blockProps }>
				<div { ...innerBlocksProps } />
				<div
					className={ `${ CLASE }__campos ${ CLASE }__campos--fijos` }
				>
					<div
						className={ `${ CLASE }__campo ${ CLASE }__campo--ancho ${ CLASE }__verificacion` }
					>
						<span className={ `${ CLASE }__etiqueta` }>
							{ sprintf(
								/* translators: %s: operación, por ejemplo "7 + 5". */
								__(
									'Para saber que no eres un robot: ¿cuánto es %s?',
									'grivalmar'
								),
								'3 + 4'
							) }
							<span
								className={ `${ CLASE }__requerido` }
								aria-hidden="true"
							>
								*
							</span>
						</span>
						<input type="text" disabled tabIndex="-1" />
					</div>
				</div>
				<div className={ `${ CLASE }__enviar wp-element-button` }>
					<RichText
						tagName="span"
						value={ attributes.textoBoton || tema.textoBoton }
						onChange={ ( textoBoton ) =>
							setAttributes( { textoBoton } )
						}
						allowedFormats={ [] }
						withoutInteractiveFormatting
						aria-label={ __( 'Texto del botón', 'grivalmar' ) }
					/>
				</div>
			</div>
		</>
	);
}
