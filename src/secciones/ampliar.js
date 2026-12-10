/**
 * Ampliar al hacer clic (09/12/2026, pedido del usuario: "al darle clic a
 * una imagen, que se arrastre y se haga grande como tipo modal, y cuando le
 * doy cerrar vuelve al inicio").
 *
 * Vale para el bloque Imagen y para Imagen responsive con la opción
 * "Ampliar al hacer clic" de la barra lateral (src/editor/ampliar.js), que
 * les pone la clase .is-ampliable. inc/enqueue.php carga este script solo
 * cuando la página tiene alguna.
 *
 * - Al tocar la imagen (o Enter / Espacio con el teclado), una copia sale
 *   del lugar de la imagen y se agranda hasta ocupar la pantalla, sin
 *   recortes, sobre un velo oscuro. Al cerrar (botón, clic en cualquier
 *   lado, Escape, rueda del mouse o deslizar el dedo) vuelve a su lugar.
 * - La copia arranca exactamente donde está la imagen, con el mismo recorte
 *   (object-fit: cover, o contain si la original se ajusta entera en su
 *   caja, como los logos de Alianzas) y, si la imagen tiene un degradado encima (la foto
 *   de las pestañas "Vitrina"), con una copia de ese degradado que se
 *   desvanece mientras se agranda. La original se oculta mientras tanto: al
 *   cerrar, la copia vuelve entera hasta su lugar y recién ahí reaparece la
 *   original, así nunca se ven dos (pedido del usuario el 09/12/2026: al
 *   cerrar se desvanecía y parecía duplicada).
 * - Se agranda hasta el ancho de la pantalla menos `ampliar.margen`, sin
 *   pasar de `ampliar.aumentoMaximo` veces el ancho del archivo más grande
 *   (los logos son chicos: más grandes se verían borrosos). Mientras se
 *   agranda, carga la versión más grande del archivo.
 * - Es un diálogo (role="dialog", aria-modal): el foco va al botón Cerrar y
 *   vuelve a la imagen al cerrar. Con "reducir movimiento" no se anima.
 * Tiempos, velo, márgenes y botón: theme.json → settings.custom.ampliar y
 * ampliar.scss.
 */
import { __, sprintf } from '@wordpress/i18n';

import './ampliar.scss';

const AMPLIABLE = '.is-ampliable';
const reducirMovimiento = window.matchMedia(
	'(prefers-reduced-motion: reduce)'
);

/**
 * Lee un token de theme.json (settings.custom.ampliar) como número.
 *
 * @param {string} nombre Nombre del token, con guiones.
 * @return {number} Valor (milisegundos si era un tiempo).
 */
function token( nombre ) {
	const valor = window
		.getComputedStyle( document.documentElement )
		.getPropertyValue( `--wp--custom--ampliar--${ nombre }` )
		.trim();
	const numero = parseFloat( valor ) || 0;

	return valor.endsWith( 's' ) && ! valor.endsWith( 'ms' )
		? numero * 1000
		: numero;
}

/**
 * Lee un token de theme.json como texto (ya resuelto).
 *
 * @param {string} variable Propiedad CSS, con los dos guiones.
 * @return {string} Valor.
 */
function tokenTexto( variable ) {
	return window
		.getComputedStyle( document.documentElement )
		.getPropertyValue( variable )
		.trim();
}

/**
 * Opciones de las animaciones: `ampliar.duracion` y `interaccion.curva`
 * (sin animación con "reducir movimiento").
 *
 * @return {Object} Opciones para Element.animate().
 */
function opcionesAnimacion() {
	return {
		duration: reducirMovimiento.matches ? 0 : token( 'duracion' ),
		easing: tokenTexto( '--wp--custom--interaccion--curva' ) || 'ease',
		fill: 'forwards',
	};
}

/**
 * La versión más grande del archivo que se está mostrando: el candidato
 * más ancho del srcset de la fuente activa (<source> de <picture>, o la
 * imagen).
 *
 * @param {HTMLImageElement} img Imagen.
 * @return {{url: string, ancho: number}} URL y ancho en píxeles (0 si no se
 *                                        sabe, como en los SVG).
 */
function versionMayor( img ) {
	let srcset = img.getAttribute( 'srcset' ) || '';
	const fuente = [
		...( img.closest( 'picture' )?.querySelectorAll( 'source' ) || [] ),
	].find(
		( source ) =>
			! source.media || window.matchMedia( source.media ).matches
	);

	if ( fuente ) {
		srcset = fuente.getAttribute( 'srcset' ) || srcset;
	}

	let mayor = { url: img.currentSrc || img.src, ancho: img.naturalWidth };

	srcset.split( ',' ).forEach( ( candidato ) => {
		const [ url, descriptor = '' ] = candidato.trim().split( /\s+/ );
		const ancho = descriptor.endsWith( 'w' ) ? parseInt( descriptor ) : 0;

		if ( url && ancho > mayor.ancho ) {
			mayor = { url, ancho };
		}
	} );

	if ( /\.svg(\?|$)/i.test( mayor.url ) ) {
		mayor.ancho = 0;
	}

	return mayor;
}

/**
 * Caja de un elemento como propiedades para animar.
 *
 * @param {DOMRect} caja Caja.
 * @return {Object} left, top, width y height en píxeles.
 */
function enPixeles( caja ) {
	return {
		left: `${ caja.left }px`,
		top: `${ caja.top }px`,
		width: `${ caja.width }px`,
		height: `${ caja.height }px`,
	};
}

let abierta = null;

/**
 * Cierra la imagen ampliada: la copia vuelve al lugar de la original.
 */
function cerrar() {
	if ( ! abierta || abierta.cerrando ) {
		return;
	}

	const {
		capa,
		velo,
		marco,
		fundido,
		boton,
		img,
		figura,
		radio,
		quitarEventos,
	} = abierta;
	const opciones = opcionesAnimacion();

	abierta.cerrando = true;
	quitarEventos();

	const vuelta = marco.animate(
		[
			{
				...enPixeles( marco.getBoundingClientRect() ),
				borderRadius:
					window.getComputedStyle( marco ).borderTopLeftRadius,
			},
			{
				...enPixeles( img.getBoundingClientRect() ),
				borderRadius: radio,
			},
		],
		opciones
	);
	fundido?.animate( [ { opacity: 0 }, { opacity: 1 } ], opciones );
	boton.animate( [ { opacity: 1 }, { opacity: 0 } ], opciones );
	velo.animate( [ { opacity: 1 }, { opacity: 0 } ], opciones );

	// Cuando la copia llega a su lugar, la original reaparece y la copia se
	// va en el mismo cuadro.
	vuelta.finished.then( () => {
		figura.classList.remove( 'is-ampliada' );
		capa.remove();
		figura.setAttribute( 'aria-expanded', 'false' );
		figura.focus( { preventScroll: true } );
		abierta = null;
	} );
}

/**
 * Agranda la imagen de una figura.
 *
 * @param {HTMLElement} figura Figura con la clase .is-ampliable.
 */
function abrir( figura ) {
	const img = figura.querySelector( 'img' );

	if ( abierta || ! img ) {
		return;
	}

	// Si todavía no cargó (carga diferida), se abre cuando cargue.
	if ( ! img.naturalWidth ) {
		img.addEventListener( 'load', () => abrir( figura ), { once: true } );
		return;
	}

	const desde = img.getBoundingClientRect();
	const estilo = window.getComputedStyle( img );
	const radio =
		parseFloat( estilo.borderTopLeftRadius ) > 0
			? estilo.borderTopLeftRadius
			: window.getComputedStyle( figura ).borderTopLeftRadius;

	const capa = document.createElement( 'div' );
	capa.className = 'grivalmar-ampliar';
	capa.setAttribute( 'role', 'dialog' );
	capa.setAttribute( 'aria-modal', 'true' );
	capa.setAttribute(
		'aria-label',
		img.alt || __( 'Imagen ampliada', 'grivalmar' )
	);

	const velo = document.createElement( 'div' );
	velo.className = 'grivalmar-ampliar__velo';

	// La copia: un marco que recorta (con el radio de la imagen) y adentro
	// la foto y, si la imagen tiene un degradado encima (un ::after de la
	// figura, como en las pestañas "Vitrina"), una copia de ese degradado.
	const marco = document.createElement( 'div' );
	marco.className = 'grivalmar-ampliar__marco';

	const foto = document.createElement( 'img' );
	foto.className = 'grivalmar-ampliar__foto';
	foto.alt = img.alt;
	foto.src = img.currentSrc || img.src;
	foto.style.objectPosition = estilo.objectPosition;
	// Si la original se ajusta entera dentro de su caja (los logos de
	// Alianzas, en cuadros con object-fit: contain), la copia también: con
	// "cover" se recortaba (pedido del usuario el 09/12/2026). Al final la
	// caja tiene la proporción de la imagen, así que da lo mismo.
	foto.style.objectFit = [ 'contain', 'scale-down' ].includes(
		estilo.objectFit
	)
		? 'contain'
		: 'cover';
	marco.append( foto );

	const encima = window.getComputedStyle( figura, '::after' );
	let fundido = null;

	if ( 'none' !== encima.content && 'none' !== encima.backgroundImage ) {
		fundido = document.createElement( 'div' );
		fundido.className = 'grivalmar-ampliar__fundido';
		fundido.style.backgroundImage = encima.backgroundImage;
		marco.append( fundido );
	}

	const boton = document.createElement( 'button' );
	boton.type = 'button';
	boton.className = 'grivalmar-ampliar__cerrar';
	boton.setAttribute( 'aria-label', __( 'Cerrar', 'grivalmar' ) );

	capa.append( velo, marco, boton );
	document.body.append( capa );

	// Lugar final: centrada, entera, dentro del relleno de la capa (el
	// margen, y arriba y abajo también el lugar del botón).
	const relleno = window.getComputedStyle( capa );
	const margenX = parseFloat( relleno.paddingLeft );
	const margenY = parseFloat( relleno.paddingTop );
	const proporcion = img.naturalWidth / img.naturalHeight;
	const mayor = versionMayor( img );
	const tope = mayor.ancho
		? mayor.ancho * token( 'aumento-maximo' )
		: Infinity;
	const ancho = Math.min(
		window.innerWidth - 2 * margenX,
		( window.innerHeight - 2 * margenY ) * proporcion,
		tope
	);
	const alto = ancho / proporcion;
	const hasta = {
		left: `${ ( window.innerWidth - ancho ) / 2 }px`,
		top: `${ ( window.innerHeight - alto ) / 2 }px`,
		width: `${ ancho }px`,
		height: `${ alto }px`,
	};
	const radioFinal = tokenTexto( '--wp--custom--ampliar--radio' );
	const opciones = opcionesAnimacion();

	// La copia tapa la original en el mismo cuadro en que esta se oculta.
	Object.assign( marco.style, enPixeles( desde ), { borderRadius: radio } );
	figura.classList.add( 'is-ampliada' );

	marco.animate(
		[
			{ ...enPixeles( desde ), borderRadius: radio },
			{ ...hasta, borderRadius: radioFinal },
		],
		opciones
	);
	fundido?.animate( [ { opacity: 1 }, { opacity: 0 } ], opciones );
	velo.animate( [ { opacity: 0 }, { opacity: 1 } ], opciones );
	boton.animate( [ { opacity: 0 }, { opacity: 1 } ], opciones );

	// La versión más grande, cuando termina de cargar.
	if ( mayor.url && mayor.url !== foto.src ) {
		const grande = new window.Image();
		grande.src = mayor.url;
		grande
			.decode()
			.then( () => {
				if ( abierta?.capa === capa ) {
					foto.src = mayor.url;
				}
			} )
			.catch( () => {} );
	}

	// Cerrar: botón, clic en cualquier lado, Escape, rueda, dedo o cambio
	// de tamaño. El foco no sale del diálogo (solo tiene el botón).
	const alTeclado = ( evento ) => {
		if ( 'Escape' === evento.key ) {
			evento.preventDefault();
			cerrar();
		} else if ( 'Tab' === evento.key ) {
			evento.preventDefault();
			boton.focus();
		}
	};
	const alDesplazar = ( evento ) => {
		evento.preventDefault();
		cerrar();
	};
	const eventos = [
		[ document, 'keydown', alTeclado, false ],
		[ window, 'wheel', alDesplazar, { passive: false } ],
		[ window, 'touchmove', alDesplazar, { passive: false } ],
		[ window, 'resize', cerrar, false ],
	];

	eventos.forEach( ( [ objeto, tipo, funcion, opcion ] ) =>
		objeto.addEventListener( tipo, funcion, opcion )
	);
	capa.addEventListener( 'click', cerrar );

	abierta = {
		capa,
		velo,
		marco,
		fundido,
		boton,
		img,
		figura,
		radio,
		cerrando: false,
		quitarEventos: () =>
			eventos.forEach( ( [ objeto, tipo, funcion, opcion ] ) =>
				objeto.removeEventListener( tipo, funcion, opcion )
			),
	};

	figura.setAttribute( 'aria-expanded', 'true' );
	boton.focus( { preventScroll: true } );
}

document.querySelectorAll( AMPLIABLE ).forEach( ( figura ) => {
	const img = figura.querySelector( 'img' );

	// Si la imagen es un enlace, manda el enlace.
	if ( ! img || img.closest( 'a' ) ) {
		return;
	}

	figura.setAttribute( 'role', 'button' );
	figura.setAttribute( 'tabindex', '0' );
	figura.setAttribute( 'aria-haspopup', 'dialog' );
	figura.setAttribute( 'aria-expanded', 'false' );
	figura.setAttribute(
		'aria-label',
		img.alt
			? /* translators: %s: texto alternativo de la imagen. */
				sprintf( __( 'Ampliar imagen: %s', 'grivalmar' ), img.alt )
			: __( 'Ampliar imagen', 'grivalmar' )
	);

	figura.addEventListener( 'click', () => abrir( figura ) );
	figura.addEventListener( 'keydown', ( evento ) => {
		if ( 'Enter' === evento.key || ' ' === evento.key ) {
			evento.preventDefault();
			abrir( figura );
		}
	} );
} );
