/**
 * Configuración de webpack: la de @wordpress/scripts más los scripts del
 * editor que no son bloques.
 *
 * - Los bloques se detectan solos: cada block.json dentro de src/blocks/ es
 *   una entrada y se compila en build/blocks/<nombre>/.
 * - Acá solo se agregan las entradas extra: los scripts del editor que no
 *   son bloques (panel de SEO, formato Acento, ícono y estilos del botón),
 *   que se compilan juntos en build/editor/index.js, y la cabecera
 *   (src/cabecera/ → build/cabecera/index.js e index.css), y el CSS de los
 *   estilos de sección, como la Tarjeta (src/secciones/ →
 *   build/secciones/index.css), con el script de las pestañas "Vitrina"
 *   (build/secciones/vitrina.js) y el de los puntos del grupo "Deslizable"
 *   (build/secciones/deslizable.js). Están en src/ porque necesitan los
 *   breakpoints de postcss.config.js.
 */
const defaultConfig = require( '@wordpress/scripts/config/webpack.config' );
const path = require( 'path' );

const entradasExtra = {
	'editor/index': path.resolve( __dirname, 'src/editor/index.js' ),
	'cabecera/index': path.resolve( __dirname, 'src/cabecera/index.js' ),
	'secciones/index': path.resolve( __dirname, 'src/secciones/index.js' ),
	'secciones/vitrina': path.resolve( __dirname, 'src/secciones/vitrina.js' ),
	'secciones/deslizable': path.resolve(
		__dirname,
		'src/secciones/deslizable.js'
	),
};

module.exports = {
	...defaultConfig,
	// Función (no objeto) para que `npm run start` detecte bloques nuevos sin reiniciar.
	entry: () => ( {
		...defaultConfig.entry(),
		...entradasExtra,
	} ),
};
