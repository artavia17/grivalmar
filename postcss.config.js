/**
 * PostCSS: la configuración de @wordpress/scripts más los breakpoints del tema.
 *
 * Las media queries no aceptan variables CSS, así que en el SCSS se escriben
 * con un nombre y este plugin pone el valor de theme.json
 * (settings.custom.breakpoints) al compilar:
 *
 *   @media (--tablet)  { … }  →  @media (min-width: 768px)  { … }
 *   @media (--desktop) { … }  →  @media (min-width: 1200px) { … }
 *
 * Así los breakpoints se definen una sola vez (theme.json) y los usan igual
 * PHP, JS y CSS. Trabajo mobile first: solo hay rangos "desde".
 *
 * Como existe este archivo, wp-scripts no aplica su configuración de PostCSS
 * por defecto: se repite acá (plugins de WordPress + cssnano en producción).
 */
const pluginsWordPress = require( '@wordpress/postcss-plugins-preset' );
const themeJson = require( './theme.json' );

const BREAKPOINTS = themeJson.settings.custom.breakpoints;

/**
 * Reemplaza (--nombre) por (min-width: Npx) en las media queries.
 *
 * @return {Object} Plugin de PostCSS.
 */
const breakpoints = () => ( {
	postcssPlugin: 'grivalmar-breakpoints',
	AtRule: {
		media( regla ) {
			regla.params = regla.params.replace(
				/\(\s*--([a-z]+)\s*\)/g,
				( coincidencia, nombre ) => {
					if ( ! ( nombre in BREAKPOINTS ) ) {
						throw regla.error(
							`Breakpoint desconocido: --${ nombre }. Los válidos están en theme.json → settings.custom.breakpoints.`
						);
					}
					return `(min-width: ${ BREAKPOINTS[ nombre ] }px)`;
				}
			);
		},
	},
} );
breakpoints.postcss = true;

module.exports = ( { env } ) => ( {
	plugins: [
		breakpoints,
		...pluginsWordPress,
		...( env === 'production'
			? [
					require( 'cssnano' )( {
						preset: [
							'default',
							{ discardComments: { removeAll: true } },
						],
					} ),
				]
			: [] ),
	],
} );
