/**
 * Bloque grivalmar/imagen-responsive.
 *
 * Bloque dinámico: el HTML lo genera render.php, así que save() devuelve null
 * y en la base de datos solo se guardan los atributos.
 */
import { registerBlockType } from '@wordpress/blocks';

import metadata from './block.json';
import Edit from './edit';
import './style.scss';

registerBlockType( metadata.name, {
	edit: Edit,
	save: () => null,
} );
