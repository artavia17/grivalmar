/**
 * Bloque grivalmar/derechos: "© año NOMBRE. Todos los derechos reservados."
 *
 * Bloque dinámico (render.php): el año y el nombre se ponen al mostrar la
 * página, así cambian solos.
 */
import { registerBlockType } from '@wordpress/blocks';

import metadata from './block.json';
import Edit from './edit';

registerBlockType( metadata.name, {
	edit: Edit,
	save: () => null,
} );
