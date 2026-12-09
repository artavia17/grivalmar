/**
 * Bloque grivalmar/campo-formulario: un campo del Formulario de contacto.
 *
 * Bloque dinámico (render.php). Solo se puede poner dentro de un Formulario
 * de contacto.
 */
import { registerBlockType } from '@wordpress/blocks';

import metadata from './block.json';
import Edit from './edit';

registerBlockType( metadata.name, {
	edit: Edit,
	save: () => null,
} );
