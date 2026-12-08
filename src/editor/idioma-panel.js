/**
 * Panel "Idioma" en la barra lateral del editor (pestaña Página/Entrada).
 *
 * - Muestra y cambia el idioma del contenido (taxonomía grivalmar_idioma).
 * - Lista sus traducciones: abre la que existe o crea la que falta. Crear
 *   una traducción hace una copia en borrador con los mismos bloques, para
 *   traducirlos uno por uno en el editor (inc/idiomas/traducciones.php).
 *
 * Los idiomas vienen de Ajustes → Idiomas (window.grivalmarIdiomas, que
 * imprime inc/enqueue.php). Reemplaza el panel genérico de la taxonomía.
 */
import { __, sprintf } from '@wordpress/i18n';
import { registerPlugin } from '@wordpress/plugins';
import {
	PluginDocumentSettingPanel,
	store as editorStore,
} from '@wordpress/editor';
import {
	Button,
	ExternalLink,
	Flex,
	FlexBlock,
	FlexItem,
	Notice,
	SelectControl,
} from '@wordpress/components';
import { dispatch, useDispatch, useSelect } from '@wordpress/data';
import { useEntityProp } from '@wordpress/core-data';
import { useState } from '@wordpress/element';
import apiFetch from '@wordpress/api-fetch';
import domReady from '@wordpress/dom-ready';

const DATOS = window.grivalmarIdiomas || { idiomas: [], tipos: [] };
const CAMPO_IDIOMAS = DATOS.restBase || 'idiomas';

const ESTADOS = {
	publish: __( 'Publicada', 'grivalmar' ),
	draft: __( 'Borrador', 'grivalmar' ),
	pending: __( 'Pendiente', 'grivalmar' ),
	private: __( 'Privada', 'grivalmar' ),
	future: __( 'Programada', 'grivalmar' ),
};

function PanelIdioma() {
	const { tipo, id, esNueva, hayCambios } = useSelect( ( select ) => {
		const editor = select( editorStore );

		return {
			tipo: editor.getCurrentPostType(),
			id: editor.getCurrentPostId(),
			esNueva: editor.isEditedPostNew(),
			hayCambios: editor.isEditedPostDirty(),
		};
	}, [] );

	// Con el ID explícito: en el Editor del sitio (menús) el panel no recibe
	// el contenido por contexto, como sí pasa en el editor de páginas.
	const [ terminos, setTerminos ] = useEntityProp(
		'postType',
		tipo,
		CAMPO_IDIOMAS,
		id
	);
	const [ traducciones ] = useEntityProp(
		'postType',
		tipo,
		'grivalmar_traducciones',
		id
	);
	const { savePost } = useDispatch( editorStore );

	const [ creando, setCreando ] = useState( '' );
	const [ error, setError ] = useState( '' );

	if ( ! DATOS.idiomas.length || ! DATOS.tipos.includes( tipo ) ) {
		return null;
	}

	const principal = DATOS.idiomas.find( ( idioma ) => idioma.principal );
	const actual =
		DATOS.idiomas.find( ( idioma ) =>
			( terminos || [] ).includes( idioma.id )
		) || principal;
	const grupo = traducciones || {};

	// Un idioma que ya tiene otra traducción no se puede elegir para esta.
	const ocupado = ( idioma ) =>
		grupo[ idioma.codigo ] && grupo[ idioma.codigo ].id !== id;

	const crear = async ( idioma ) => {
		setCreando( idioma.codigo );
		setError( '' );

		try {
			const respuesta = await apiFetch( {
				path: '/grivalmar/v1/traducciones',
				method: 'POST',
				data: { id, idioma: idioma.codigo },
			} );
			window.location.assign( respuesta.editar );
		} catch ( fallo ) {
			setError( fallo.message );
			setCreando( '' );
		}
	};

	return (
		<PluginDocumentSettingPanel
			name="grivalmar-idioma"
			title={ __( 'Idioma', 'grivalmar' ) }
		>
			<Flex direction="column" gap={ 4 } align="stretch">
				<SelectControl
					__next40pxDefaultSize
					__nextHasNoMarginBottom
					label={ __( 'Idioma de este contenido', 'grivalmar' ) }
					value={ actual ? String( actual.id ) : '' }
					options={ DATOS.idiomas.map( ( idioma ) => ( {
						value: String( idioma.id ),
						label: ocupado( idioma )
							? sprintf(
									/* translators: %s: nombre del idioma. */
									__( '%s (ya traducido)', 'grivalmar' ),
									idioma.nombre
								)
							: idioma.nombre,
						disabled: ocupado( idioma ),
					} ) ) }
					onChange={ ( valor ) => setTerminos( [ Number( valor ) ] ) }
				/>

				{ DATOS.idiomas.length > 1 && (
					<Flex direction="column" gap={ 2 } align="stretch">
						<strong>{ __( 'Traducciones', 'grivalmar' ) }</strong>

						{ DATOS.idiomas
							.filter(
								( idioma ) => idioma.codigo !== actual?.codigo
							)
							.map( ( idioma ) => {
								const traduccion = grupo[ idioma.codigo ];

								return (
									<Flex key={ idioma.codigo } gap={ 2 }>
										<FlexBlock>{ idioma.nombre }</FlexBlock>
										<FlexItem>
											{ traduccion &&
												traduccion.editar && (
													<Button
														variant="link"
														href={
															traduccion.editar
														}
													>
														{ sprintf(
															/* translators: %s: estado (Publicada, Borrador…). */
															__(
																'Editar (%s)',
																'grivalmar'
															),
															ESTADOS[
																traduccion
																	.estado
															] ||
																traduccion.estado
														) }
													</Button>
												) }
											{ ! traduccion && (
												<Button
													variant="secondary"
													size="compact"
													isBusy={
														creando ===
														idioma.codigo
													}
													disabled={
														!! creando ||
														esNueva ||
														hayCambios
													}
													onClick={ () =>
														crear( idioma )
													}
												>
													{ __(
														'Crear traducción',
														'grivalmar'
													) }
												</Button>
											) }
										</FlexItem>
									</Flex>
								);
							} ) }

						{ ( esNueva || hayCambios ) && (
							<p className="description" style={ { margin: 0 } }>
								{ __(
									'Para crear una traducción primero hay que guardar: se copia lo que está guardado.',
									'grivalmar'
								) }{ ' ' }
								<Button
									variant="link"
									onClick={ () => savePost() }
								>
									{ __( 'Guardar ahora', 'grivalmar' ) }
								</Button>
							</p>
						) }
					</Flex>
				) }

				{ error && (
					<Notice status="error" isDismissible={ false }>
						{ error }
					</Notice>
				) }

				{ DATOS.ajustes && (
					<ExternalLink href={ DATOS.ajustes }>
						{ __( 'Administrar idiomas', 'grivalmar' ) }
					</ExternalLink>
				) }
			</Flex>
		</PluginDocumentSettingPanel>
	);
}

registerPlugin( 'grivalmar-idioma', { render: PanelIdioma } );

// El panel genérico de la taxonomía se reemplaza por este.
domReady( () => {
	dispatch( editorStore ).removeEditorPanel(
		'taxonomy-panel-grivalmar_idioma'
	);
} );
