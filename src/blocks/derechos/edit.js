/**
 * Editor del bloque Derechos reservados.
 *
 * Muestra "© año NOMBRE." como se verá (el año de hoy y el nombre del sitio,
 * en mayúsculas) y la frase, que se escribe sobre el bloque. Si la frase
 * queda vacía, el sitio muestra "Todos los derechos reservados." en el
 * idioma de la página.
 */
import { __, sprintf } from '@wordpress/i18n';
import { RichText, useBlockProps } from '@wordpress/block-editor';
import { useSelect } from '@wordpress/data';
import { store as coreStore } from '@wordpress/core-data';

export default function Edit( { attributes, setAttributes } ) {
	const blockProps = useBlockProps();
	const nombre = useSelect(
		( select ) =>
			select( coreStore ).getEntityRecord( 'root', '__unstableBase' )
				?.name || '',
		[]
	);

	return (
		<p { ...blockProps }>
			{ sprintf(
				/* translators: 1: año, 2: nombre del sitio. */
				__( '© %1$s %2$s.', 'grivalmar' ),
				new Date().getFullYear(),
				nombre.toLocaleUpperCase()
			) }{ ' ' }
			<RichText
				tagName="span"
				value={ attributes.texto }
				onChange={ ( texto ) => setAttributes( { texto } ) }
				placeholder={ __(
					'Todos los derechos reservados.',
					'grivalmar'
				) }
				allowedFormats={ [] }
				withoutInteractiveFormatting
				aria-label={ __( 'Frase de los derechos', 'grivalmar' ) }
			/>
		</p>
	);
}
