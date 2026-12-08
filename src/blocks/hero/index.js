/**
 * Bloque grivalmar/hero.
 *
 * Bloque dinámico con contenido interno: render.php arma el fondo, la capa
 * y la grilla; el contenido (logo, insignia, título, textos y botones) son
 * bloques nativos guardados como InnerBlocks.
 */
import { registerBlockType } from '@wordpress/blocks';
import { InnerBlocks } from '@wordpress/block-editor';

import metadata from './block.json';
import Edit from './edit';
import './style.scss';
import './editor.scss';

registerBlockType( metadata.name, {
	edit: Edit,
	save: () => <InnerBlocks.Content />,
} );
