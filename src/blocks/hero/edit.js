/**
 * Editor del bloque Hero.
 *
 * Barra lateral:
 * - Imagen de fondo desktop / tablet / mobile (componente compartido).
 * - Capa de color: solo colores de la paleta, y su opacidad.
 * - Animación de entrada: se puede apagar. No se ve en el editor.
 * - Altura mínima, márgenes y color de texto: controles nativos (supports).
 *
 * Contenido: cuatro zonas fijas (Marca, Título, Texto y Acciones) que la
 * grilla de style.scss ubica según el dispositivo. Ver PLANTILLA.
 */
import { __ } from '@wordpress/i18n';
import { useState } from '@wordpress/element';
import {
	useBlockProps,
	useInnerBlocksProps,
	InspectorControls,
	PanelColorSettings,
	useSettings,
	getColorObjectByColorValue,
	getColorObjectByAttributeValues,
} from '@wordpress/block-editor';
import { PanelBody, RangeControl, ToggleControl } from '@wordpress/components';

import {
	ResponsiveImagePanel,
	ResponsiveImagePreview,
	normalizarImagen,
} from '../../components/responsive-image';

/**
 * Plantilla del contenido. El orden es el de mobile; en desktop la grilla
 * las ubica en dos columnas.
 *
 * - templateLock "all" en el hero: las cuatro zonas no se pueden mover,
 *   borrar ni agregar (la grilla depende de su orden).
 * - templateLock false en cada zona: adentro se agrega, borra y ordena libre.
 *
 * Sin textos de contenido: solo indicaciones (placeholder). El pattern
 * "Hero principal" trae el texto de ejemplo.
 */
const PLANTILLA = [
	[
		'core/group',
		{
			metadata: { name: __( 'Marca', 'grivalmar' ) },
			templateLock: false,
			layout: { type: 'flex', orientation: 'vertical' },
		},
		[
			// El logo del sitio es el de color; sobre la foto oscura se usa
			// el estilo "Blanco" (styles/blocks/logo-blanco.json). En mobile
			// y tablet se oculta (visibilidad nativa, editable): ahí ya está
			// en la barra fija de la cabecera.
			[
				'core/site-logo',
				{
					width: 320,
					isLink: false,
					className: 'is-style-blanco',
					metadata: {
						blockVisibility: {
							viewport: { mobile: false, tablet: false },
						},
					},
				},
			],
			[ 'grivalmar/badge' ],
		],
	],
	[
		'core/group',
		{
			metadata: { name: __( 'Título', 'grivalmar' ) },
			templateLock: false,
			layout: { type: 'default' },
		},
		[
			[
				'core/heading',
				{
					level: 1,
					placeholder: __(
						'Título principal de la página (único H1)',
						'grivalmar'
					),
				},
			],
		],
	],
	[
		'core/group',
		{
			metadata: { name: __( 'Texto', 'grivalmar' ) },
			templateLock: false,
			layout: { type: 'default' },
		},
		[
			[
				'core/paragraph',
				{
					className: 'is-style-eyebrow',
					placeholder: __( 'Antetítulo', 'grivalmar' ),
				},
			],
			[
				'core/paragraph',
				{
					placeholder: __( 'Párrafo principal', 'grivalmar' ),
				},
			],
			[
				'core/paragraph',
				{
					textColor: 'texto-suave',
					// En mobile no se muestra, para que el hero respire
					// (visibilidad nativa; se puede cambiar en el editor).
					metadata: {
						blockVisibility: { viewport: { mobile: false } },
					},
					fontSize: 'small',
					placeholder: __( 'Párrafo secundario', 'grivalmar' ),
				},
			],
		],
	],
	[
		'core/group',
		{
			metadata: { name: __( 'Acciones', 'grivalmar' ) },
			templateLock: false,
			layout: { type: 'default' },
		},
		[
			[
				'core/buttons',
				{},
				[
					[ 'core/button', { className: 'is-style-primario' } ],
					[ 'core/button', { className: 'is-style-secundario' } ],
				],
			],
		],
	],
];

export default function Edit( { attributes, setAttributes, isSelected } ) {
	const { capaColor, capaOpacidad, animacion } = attributes;
	const imagen = normalizarImagen( attributes.imagen );
	const [ dispositivo, setDispositivo ] = useState( 'desktop' );
	const [ paleta = [] ] = useSettings( 'color.palette' );

	const blockProps = useBlockProps( {
		className: 'is-contexto-oscuro',
	} );
	const innerBlocksProps = useInnerBlocksProps(
		{ className: 'wp-block-grivalmar-hero__contenido' },
		{ template: PLANTILLA, templateLock: 'all' }
	);

	const colorCapa = getColorObjectByAttributeValues( paleta, capaColor );

	return (
		<>
			{ /*
			 * El panel de imágenes va dos veces: en la barra lateral normal y
			 * en el grupo "content", que es lo único que WordPress 7 muestra
			 * cuando el hero viene de un pattern en modo "solo contenido".
			 * Nunca se ven los dos a la vez.
			 */ }
			{ [ undefined, 'content' ].map( ( grupo ) => (
				<ResponsiveImagePanel
					key={ grupo || 'default' }
					group={ grupo }
					title={ __( 'Imagen de fondo', 'grivalmar' ) }
					value={ imagen }
					onChange={ ( nueva ) => setAttributes( { imagen: nueva } ) }
					dispositivo={ dispositivo }
					onDispositivoChange={ setDispositivo }
					decorativa
				/>
			) ) }

			<InspectorControls>
				<PanelColorSettings
					title={ __( 'Capa sobre la imagen', 'grivalmar' ) }
					disableCustomColors
					colorSettings={ [
						{
							label: __( 'Color de la capa', 'grivalmar' ),
							value: colorCapa?.color,
							onChange: ( valor ) =>
								setAttributes( {
									capaColor:
										getColorObjectByColorValue(
											paleta,
											valor
										)?.slug || undefined,
								} ),
						},
					] }
				/>
				<PanelBody>
					<RangeControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Opacidad de la capa (%)', 'grivalmar' ) }
						help={ __(
							'Oscurece la foto para que el texto se lea bien.',
							'grivalmar'
						) }
						value={ capaOpacidad }
						onChange={ ( valor ) =>
							setAttributes( { capaOpacidad: valor ?? 70 } )
						}
						min={ 0 }
						max={ 100 }
						step={ 5 }
					/>
				</PanelBody>
				<PanelBody title={ __( 'Animación', 'grivalmar' ) }>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __( 'Animación de entrada', 'grivalmar' ) }
						help={ __(
							'Al cargar la página, el contenido aparece con un fundido corto. En el editor no se reproduce.',
							'grivalmar'
						) }
						checked={ animacion }
						onChange={ ( valor ) =>
							setAttributes( { animacion: valor } )
						}
					/>
				</PanelBody>
			</InspectorControls>

			<section { ...blockProps }>
				<ResponsiveImagePreview
					value={ imagen }
					dispositivo={ dispositivo }
					fondo
					decorativa
					mostrarVista={ isSelected }
				/>
				{ capaColor && (
					<span
						className={ `wp-block-grivalmar-hero__capa has-${ capaColor }-background-color has-background` }
						style={ { opacity: capaOpacidad / 100 } }
						aria-hidden="true"
					/>
				) }
				<div { ...innerBlocksProps } />
			</section>
		</>
	);
}
