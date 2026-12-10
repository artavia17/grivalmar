/**
 * Bloque grivalmar/hero.
 *
 * Bloque dinámico con contenido interno: render.php arma el fondo, la capa
 * y la grilla; el contenido (logo, insignia, título, textos y botones) son
 * bloques nativos guardados como InnerBlocks.
 *
 * Tres diseños (atributo `diseno`), cada uno con sus zonas (ver edit.js):
 * "Portada" (el de Inicio), "Producto" (09/12/2026, página Grillo MÁS) y
 * "Página" (09/12/2026, página Quiénes somos). En el insertador son tres
 * variaciones: "Hero", "Hero de producto" y "Hero de página". El diseño se
 * elige al insertar: cambiarlo después no reemplaza las zonas.
 */
import { __ } from '@wordpress/i18n';
import { registerBlockType } from '@wordpress/blocks';
import { InnerBlocks } from '@wordpress/block-editor';

import metadata from './block.json';
import Edit from './edit';
import './style.scss';
import './editor.scss';

registerBlockType( metadata.name, {
	edit: Edit,
	save: () => <InnerBlocks.Content />,
	variations: [
		{
			name: 'portada',
			title: __( 'Hero', 'grivalmar' ),
			description: __(
				'Portada con foto de fondo: marca, título, texto y botones.',
				'grivalmar'
			),
			attributes: { diseno: 'portada' },
			isDefault: true,
			isActive: [ 'diseno' ],
			scope: [ 'inserter' ],
		},
		{
			name: 'producto',
			title: __( 'Hero de producto', 'grivalmar' ),
			description: __(
				'Portada de un producto: logo e ilustración, insignias, título, texto, botón y una ficha con datos.',
				'grivalmar'
			),
			icon: 'products',
			attributes: {
				diseno: 'producto',
				capaColor: 'contraste',
				capaOpacidad: 100,
			},
			isActive: [ 'diseno' ],
			scope: [ 'inserter' ],
		},
		{
			name: 'pagina',
			title: __( 'Hero de página', 'grivalmar' ),
			description: __(
				'Portada de una página interna con foto de fondo: antetítulo, título, texto y botones en una columna a la izquierda.',
				'grivalmar'
			),
			icon: 'align-left',
			attributes: { diseno: 'pagina' },
			isActive: [ 'diseno' ],
			scope: [ 'inserter' ],
		},
	],
} );
