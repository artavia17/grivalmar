/**
 * Copia los archivos de Inter al tema: node_modules → assets/fonts/inter.
 *
 *   npm run fonts
 *
 * Solo se copia el subconjunto latino (normal e itálica), en formato variable
 * (todos los pesos en un archivo). Se declaran en theme.json → fontFace, y
 * inc/performance.php precarga los de estilo normal.
 *
 * Origen: paquete @fontsource-variable/inter (licencia SIL Open Font License 1.1).
 */
import { copyFile, mkdir, stat } from 'node:fs/promises';
import path from 'node:path';
import { createRequire } from 'node:module';
import { fileURLToPath } from 'node:url';

const RAIZ = path.resolve(
	path.dirname( fileURLToPath( import.meta.url ) ),
	'..'
);
const DESTINO = path.join( RAIZ, 'assets/fonts/inter' );
const PAQUETE = path.dirname(
	createRequire( import.meta.url ).resolve(
		'@fontsource-variable/inter/package.json'
	)
);

const ARCHIVOS = [
	[ 'files/inter-latin-wght-normal.woff2', 'inter-latin-wght-normal.woff2' ],
	[ 'files/inter-latin-wght-italic.woff2', 'inter-latin-wght-italic.woff2' ],
	[ 'LICENSE', 'OFL.txt' ],
];

await mkdir( DESTINO, { recursive: true } );

for ( const [ origen, destino ] of ARCHIVOS ) {
	const ruta = path.join( DESTINO, destino );
	await copyFile( path.join( PAQUETE, origen ), ruta );
	const kb = Math.round( ( await stat( ruta ) ).size / 102.4 ) / 10;
	console.log( `${ destino }: ${ kb } KB` );
}
