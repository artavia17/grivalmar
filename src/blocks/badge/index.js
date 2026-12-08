/**
 * Bloque grivalmar/badge (Insignia).
 *
 * Bloque dinámico: render.php imprime el HTML y en la base de datos solo
 * quedan los atributos (texto e ícono).
 */
import { registerBlockType } from '@wordpress/blocks';

import metadata from './block.json';
import Edit from './edit';
import './style.scss';

registerBlockType( metadata.name, {
	edit: Edit,
	save: () => null,
} );
