/**
 * Panel "SEO" en la barra lateral del editor (pestaña Página/Entrada).
 *
 * Edita dos campos registrados en inc/seo.php:
 * - Título SEO: reemplaza el <title>. Vacío: título de la página + nombre del sitio.
 * - Meta descripción. Vacía: se usa el extracto.
 *
 * Los textos de ayuda muestran el largo recomendado para que se vea completo
 * en los resultados de Google.
 */
import { __, sprintf } from '@wordpress/i18n';
import { registerPlugin } from '@wordpress/plugins';
import {
	PluginDocumentSettingPanel,
	store as editorStore,
} from '@wordpress/editor';
import { TextControl, TextareaControl, Flex } from '@wordpress/components';
import { useSelect } from '@wordpress/data';
import { useEntityProp } from '@wordpress/core-data';

const META_TITULO = '_grivalmar_seo_titulo';
const META_DESCRIPCION = '_grivalmar_seo_descripcion';
const LARGO_TITULO = 60;
const LARGO_DESCRIPCION = 160;

/**
 * Texto de ayuda con el contador de caracteres.
 *
 * @param {string} valor  Texto actual.
 * @param {number} maximo Largo recomendado.
 * @param {string} vacio  Qué se usa si el campo queda vacío.
 * @return {string} Ayuda para el campo.
 */
function ayuda( valor, maximo, vacio ) {
	const largo = ( valor || '' ).length;

	if ( ! largo ) {
		return vacio;
	}

	return sprintf(
		/* translators: 1: caracteres escritos, 2: máximo recomendado. */
		__( '%1$d de %2$d caracteres recomendados.', 'grivalmar' ),
		largo,
		maximo
	);
}

function PanelSeo() {
	const postType = useSelect(
		( select ) => select( editorStore ).getCurrentPostType(),
		[]
	);
	const [ meta, setMeta ] = useEntityProp( 'postType', postType, 'meta' );
	const [ titulo ] = useEntityProp( 'postType', postType, 'title' );

	// Plantillas y tipos sin los campos registrados: no se muestra el panel.
	if ( ! meta || ! ( META_TITULO in meta ) ) {
		return null;
	}

	const actualizar = ( clave ) => ( valor ) =>
		setMeta( { ...meta, [ clave ]: valor } );

	return (
		<PluginDocumentSettingPanel
			name="grivalmar-seo"
			title={ __( 'SEO', 'grivalmar' ) }
		>
			{ /* gap en unidades de la grilla de WordPress (4 px cada una). */ }
			<Flex direction="column" align="stretch" gap={ 4 }>
				<TextControl
					__next40pxDefaultSize
					__nextHasNoMarginBottom
					label={ __( 'Título SEO', 'grivalmar' ) }
					value={ meta[ META_TITULO ] }
					placeholder={ titulo }
					onChange={ actualizar( META_TITULO ) }
					help={ ayuda(
						meta[ META_TITULO ],
						LARGO_TITULO,
						__(
							'Vacío: se usa el título de la página y el nombre del sitio.',
							'grivalmar'
						)
					) }
				/>
				<TextareaControl
					__nextHasNoMarginBottom
					label={ __( 'Meta descripción', 'grivalmar' ) }
					value={ meta[ META_DESCRIPCION ] }
					onChange={ actualizar( META_DESCRIPCION ) }
					rows={ 4 }
					help={ ayuda(
						meta[ META_DESCRIPCION ],
						LARGO_DESCRIPCION,
						__( 'Vacía: se usa el extracto.', 'grivalmar' )
					) }
				/>
			</Flex>
		</PluginDocumentSettingPanel>
	);
}

registerPlugin( 'grivalmar-seo', { render: PanelSeo } );
