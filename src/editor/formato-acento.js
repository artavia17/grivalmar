/**
 * Formato de texto "Acento" (grivalmar/acento).
 *
 * Se selecciona una parte de un título y se marca desde la barra de
 * herramientas del bloque. Guarda <span class="grivalmar-acento">.
 *
 * El color no se elige acá: lo pone assets/css/theme.css con la variable
 * --wp--custom--color--acento, que vale acento-claro en secciones claras y
 * acento-oscuro dentro de las oscuras (.is-contexto-oscuro).
 */
import { __ } from '@wordpress/i18n';
import { registerFormatType, toggleFormat } from '@wordpress/rich-text';
import {
	RichTextToolbarButton,
	store as blockEditorStore,
} from '@wordpress/block-editor';
import { useSelect } from '@wordpress/data';

const NOMBRE = 'grivalmar/acento';

// Bloques donde aparece el botón. Para usarlo en otros, agregarlos acá.
const BLOQUES = [ 'core/heading' ];

function BotonAcento( { isActive, value, onChange } ) {
	const enBloquePermitido = useSelect(
		( select ) =>
			BLOQUES.includes(
				select( blockEditorStore ).getSelectedBlock()?.name
			),
		[]
	);

	// Si el texto ya tiene acento se muestra igual, para poder quitarlo.
	if ( ! enBloquePermitido && ! isActive ) {
		return null;
	}

	return (
		<RichTextToolbarButton
			icon="editor-textcolor"
			title={ __( 'Acento', 'grivalmar' ) }
			onClick={ () =>
				onChange( toggleFormat( value, { type: NOMBRE } ) )
			}
			isActive={ isActive }
		/>
	);
}

registerFormatType( NOMBRE, {
	title: __( 'Acento', 'grivalmar' ),
	tagName: 'span',
	className: 'grivalmar-acento',
	edit: BotonAcento,
} );
