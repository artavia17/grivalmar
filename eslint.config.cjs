/**
 * ESLint: la configuración de WordPress más dos ajustes del proyecto.
 */
const wordpress = require( '@wordpress/scripts/config/eslint.config.cjs' );

module.exports = [
	...wordpress,
	{
		// Los paquetes @wordpress/* los provee WordPress en tiempo de ejecución
		// (webpack los deja como externos), así que no se instalan con npm.
		rules: {
			'import/no-unresolved': [ 'error', { ignore: [ '^@wordpress/' ] } ],
			'import/no-extraneous-dependencies': 'off',
		},
	},
	{
		// Los scripts de /scripts son herramientas de consola: imprimir es su trabajo.
		files: [ 'scripts/**' ],
		rules: { 'no-console': 'off' },
	},
];
