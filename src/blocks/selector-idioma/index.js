/**
 * Bloque grivalmar/selector-idioma (Selector de idioma).
 *
 * Bloque dinámico: render.php arma los enlaces con los idiomas de Ajustes →
 * Idiomas y las traducciones de la página actual. En la base de datos solo
 * queda si se muestra el código (EN) o el nombre (English).
 */
import { registerBlockType } from '@wordpress/blocks';

import metadata from './block.json';
import Edit from './edit';

registerBlockType( metadata.name, {
	edit: Edit,
	save: () => null,
} );
