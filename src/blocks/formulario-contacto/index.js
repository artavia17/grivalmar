/**
 * Bloque grivalmar/formulario-contacto.
 *
 * Bloque dinámico: render.php imprime el formulario (con los campos, que son
 * bloques grivalmar/campo-formulario adentro) e inc/contacto.php recibe los
 * envíos. En la base de datos quedan los atributos y los campos.
 */
import { registerBlockType } from '@wordpress/blocks';
import { InnerBlocks } from '@wordpress/block-editor';

import metadata from './block.json';
import Edit from './edit';
import './style.scss';

registerBlockType( metadata.name, {
	edit: Edit,
	save: () => <InnerBlocks.Content />,
} );
