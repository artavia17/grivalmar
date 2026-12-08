/**
 * Procesa imágenes con sharp. Dos usos:
 *
 *   npm run images
 *     Imágenes del tema: assets/img/src → assets/img/dist.
 *
 *   npm run images -- --src <carpeta> --dist <carpeta>
 *     Fotos de contenido para subir a la Biblioteca de medios (por ejemplo,
 *     el fondo de un hero). Sale una sola versión por foto y por recorte, al
 *     ancho máximo útil: WordPress genera después los tamaños del srcset.
 *     No se guardan en el tema: son contenido.
 *
 * - SVG (logos, íconos): se copian tal cual.
 * - Fotos (JPG, PNG, WebP, TIFF): se redimensionan al máximo real en que se
 *   muestran (2× para retina), se generan versiones por ancho y se guardan
 *   en WebP calidad 80 sin metadatos EXIF. También en AVIF si pesa menos.
 * - Recortes (art direction): versiones de tablet y mobile con otra
 *   proporción, según `recortes` de cada foto en images.config.mjs.
 * - Derivados (icono del sitio, imagen para redes): según images.config.mjs.
 *   Solo con las imágenes del tema.
 *
 * La carpeta de destino se borra y se regenera completa en cada corrida, así
 * que nunca se edita a mano. Al final imprime el peso antes y después.
 */
import { readdir, rm, mkdir, stat, copyFile } from 'node:fs/promises';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { parseArgs } from 'node:util';
import sharp from 'sharp';

import config from './images.config.mjs';

const RAIZ = path.resolve(
	path.dirname( fileURLToPath( import.meta.url ) ),
	'..'
);
const { values: argumentos } = parseArgs( {
	options: { src: { type: 'string' }, dist: { type: 'string' } },
} );
// Con --src y --dist: fotos para la Biblioteca de medios.
const PARA_MEDIOS = Boolean( argumentos.src );
if ( PARA_MEDIOS && ! argumentos.dist ) {
	throw new Error( 'Con --src también hay que indicar --dist.' );
}
const SRC = PARA_MEDIOS
	? path.resolve( argumentos.src )
	: path.join( RAIZ, 'assets/img/src' );
const DIST = PARA_MEDIOS
	? path.resolve( argumentos.dist )
	: path.join( RAIZ, 'assets/img/dist' );
const FOTOS = new Set( [ '.jpg', '.jpeg', '.png', '.webp', '.tif', '.tiff' ] );
const NOMBRE_VALIDO = /^[a-z0-9]+(-[a-z0-9]+)*\.[a-z0-9]+$/;

const reporte = [];

/**
 * Peso de un archivo en KB, con un decimal.
 *
 * @param {string} archivo Ruta del archivo.
 * @return {Promise<number>} Peso en KB.
 */
async function kb( archivo ) {
	return Math.round( ( await stat( archivo ) ).size / 102.4 ) / 10;
}

/**
 * Agrega una fila al reporte final.
 *
 * @param {string} origen  Archivo de origen.
 * @param {string} destino Archivo generado.
 */
async function anotar( origen, destino ) {
	reporte.push( {
		origen: path.basename( origen ),
		destino: path.basename( destino ),
		antesKB: await kb( origen ),
		despuesKB: await kb( destino ),
	} );
}

/**
 * Indica si una foto es opaca en la práctica.
 *
 * Algunas exportaciones dejan un borde de píxeles semitransparentes en una
 * foto. Si menos del 0,1 % de los píxeles tiene transparencia, se considera
 * opaca y se guarda sin canal alfa (pesa menos y no deja bordes claros).
 *
 * @param {string} archivo Ruta de la foto.
 * @return {Promise<boolean>} true si se puede quitar el canal alfa.
 */
async function esOpaca( archivo ) {
	const imagen = sharp( archivo );
	const { isOpaque } = await imagen.stats();
	const { hasAlpha } = await imagen.metadata();

	if ( isOpaque || ! hasAlpha ) {
		return true;
	}

	const { data } = await imagen
		.clone()
		.extractChannel( 'alpha' )
		.raw()
		.toBuffer( { resolveWithObject: true } );
	const transparentes = data.filter( ( alfa ) => alfa < 255 ).length;

	return transparentes / data.length < 0.001;
}

/**
 * Zona a extraer de la foto para un recorte con otra proporción.
 *
 * @param {number} ancho   Ancho de la foto original.
 * @param {number} alto    Alto de la foto original.
 * @param {Object} recorte { proporcion: ancho/alto, centroX: 0–1 }.
 * @return {Object} { left, top, width, height } para sharp.extract().
 */
function zonaDeRecorte( ancho, alto, recorte ) {
	const centroX = recorte.centroX ?? 0.5;
	let width = ancho;
	let height = Math.round( ancho / recorte.proporcion );

	if ( height > alto ) {
		height = alto;
		width = Math.round( alto * recorte.proporcion );
	}

	const left = Math.min(
		ancho - width,
		Math.max( 0, Math.round( ancho * centroX - width / 2 ) )
	);
	const top = Math.round( ( alto - height ) / 2 );

	return { left, top, width, height };
}

/**
 * Foto → versiones WebP (y AVIF si aporta).
 *
 * Con las imágenes del tema sale una versión por ancho de `anchos`. Para la
 * Biblioteca de medios sale solo la más grande (WordPress hace el resto).
 * Cada recorte de `recortes` se procesa igual, con su propio nombre.
 *
 * @param {string} archivo Ruta de la foto original.
 */
async function procesarFoto( archivo ) {
	const nombre = path.parse( archivo ).name;
	const ajustes = config.fotos[ path.basename( archivo ) ];
	const opaca = await esOpaca( archivo );
	const original = await sharp( archivo ).rotate().toBuffer( {
		resolveWithObject: true,
	} );
	const { width: anchoOriginal, height: altoOriginal } = original.info;

	if ( ! ajustes ) {
		console.warn(
			`⚠ ${ path.basename( archivo ) } no está en images.config.mjs: se asume que se muestra a ${ config.anchoMostradoPorDefecto } px.`
		);
	}

	const versiones = [
		{
			sufijo: '',
			anchoMostrado:
				ajustes?.anchoMostrado ?? config.anchoMostradoPorDefecto,
			zona: null,
		},
		...Object.entries( ajustes?.recortes ?? {} ).map(
			( [ sufijo, recorte ] ) => ( {
				sufijo: `-${ sufijo }`,
				anchoMostrado: recorte.anchoMostrado,
				zona: zonaDeRecorte( anchoOriginal, altoOriginal, recorte ),
			} )
		),
	];

	for ( const version of versiones ) {
		const anchoFuente = version.zona?.width ?? anchoOriginal;
		const maximo = Math.min( anchoFuente, version.anchoMostrado * 2 );
		const anchos = PARA_MEDIOS
			? [ maximo ]
			: [
					...new Set( [
						...config.anchos.filter( ( a ) => a < maximo ),
						maximo,
					] ),
				];

		for ( const ancho of anchos ) {
			// El buffer ya tiene la orientación EXIF aplicada; sharp no copia metadatos al guardar.
			let base = sharp( original.data );
			if ( version.zona ) {
				base = base.extract( version.zona );
			}
			if ( opaca ) {
				base = base.removeAlpha(); // Sin canal alfa inútil: pesa menos.
			}
			base = base.resize( { width: ancho, withoutEnlargement: true } );

			const sufijoAncho = PARA_MEDIOS ? '' : `-${ ancho }`;
			const destino = `${ nombre }${ version.sufijo }${ sufijoAncho }`;

			const webp = path.join( DIST, `${ destino }.webp` );
			await base
				.clone()
				.webp( { quality: config.calidad } )
				.toFile( webp );
			await anotar( archivo, webp );

			// La Biblioteca de medios trabaja en WebP: el AVIF solo se prueba para el tema.
			if ( PARA_MEDIOS ) {
				continue;
			}

			const avif = path.join( DIST, `${ destino }.avif` );
			await base
				.clone()
				.avif( { quality: config.calidad - 30 } )
				.toFile( avif );
			if ( ( await kb( avif ) ) < ( await kb( webp ) ) ) {
				await anotar( archivo, avif );
			} else {
				await rm( avif ); // AVIF no aporta: pesa igual o más que WebP.
			}
		}
	}
}

/**
 * Derivado: el origen centrado en un lienzo del tamaño pedido.
 *
 * @param {Object} derivado Entrada de `derivados` en images.config.mjs.
 */
async function procesarDerivado( derivado ) {
	const origen = path.join( SRC, derivado.origen );
	const destino = path.join( DIST, derivado.destino );
	const interiorAncho = Math.round(
		derivado.ancho * ( 1 - 2 * derivado.margen )
	);
	const interiorAlto = Math.round(
		derivado.alto * ( 1 - 2 * derivado.margen )
	);

	// Los SVG se rasterizan con densidad alta para que el resultado salga nítido.
	const { width = 1, height = 1 } = await sharp( origen ).metadata();
	const densidad = Math.min(
		2400,
		Math.ceil(
			72 * Math.max( interiorAncho / width, interiorAlto / height ) * 2
		)
	);
	const contenido = await sharp( origen, { density: densidad } )
		.resize( interiorAncho, interiorAlto, {
			fit: 'contain',
			background: { r: 0, g: 0, b: 0, alpha: 0 },
		} )
		.png()
		.toBuffer();

	let lienzo = sharp( {
		create: {
			width: derivado.ancho,
			height: derivado.alto,
			channels: 4,
			background: derivado.fondo,
		},
	} ).composite( [ { input: contenido, gravity: 'center' } ] );

	const extension = path.extname( destino ).toLowerCase();
	if ( extension === '.jpg' || extension === '.jpeg' ) {
		lienzo = lienzo
			.flatten( { background: derivado.fondo } )
			.jpeg( { quality: config.calidad, mozjpeg: true } );
	} else if ( extension === '.webp' ) {
		lienzo = lienzo.webp( { quality: config.calidad } );
	} else {
		lienzo = lienzo.png( { compressionLevel: 9 } );
	}

	await lienzo.toFile( destino );
	await anotar( origen, destino );
}

async function main() {
	await rm( DIST, { recursive: true, force: true } );
	await mkdir( DIST, { recursive: true } );

	const archivos = ( await readdir( SRC ) ).filter(
		( a ) => ! a.startsWith( '.' )
	);

	for ( const archivo of archivos ) {
		const ruta = path.join( SRC, archivo );
		const extension = path.extname( archivo ).toLowerCase();

		if ( ! NOMBRE_VALIDO.test( archivo ) ) {
			console.warn(
				`⚠ ${ archivo }: el nombre debe ir en minúscula, con guiones y ser descriptivo.`
			);
		}

		if ( extension === '.svg' ) {
			const destino = path.join( DIST, archivo );
			await copyFile( ruta, destino );
			await anotar( ruta, destino );
		} else if ( FOTOS.has( extension ) ) {
			await procesarFoto( ruta );
		}
	}

	if ( ! PARA_MEDIOS ) {
		for ( const derivado of config.derivados ) {
			await procesarDerivado( derivado );
		}
	}

	console.table( reporte );
}

main().catch( ( error ) => {
	console.error( error );
	process.exitCode = 1;
} );
