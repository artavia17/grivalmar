/**
 * Cabecera (frontend): estilos, cierre del menú móvil al tocar el velo y
 * animación de cierre.
 *
 * El menú móvil es una tarjeta sobre un velo oscuro (cabecera.scss).
 *
 * 1. Tocar el velo cierra el menú. WordPress lo cierra con su botón, con
 *    Escape y, a veces, cuando el foco sale del menú; pero tocar el velo no
 *    siempre lo cierra (depende de dónde se toque y del navegador). Acá,
 *    tocar cualquier parte fuera de la tarjeta usa el mismo botón de cerrar
 *    de WordPress, así que el foco vuelve al botón de menú como siempre.
 *
 * 2. Animación de cierre. Al cerrar, WordPress oculta el panel en el acto.
 *    Cuando eso pasa (por cualquier vía: botón, Escape, velo), este script le
 *    pone a la cabecera la clase .is-menu-cerrando hasta que la tarjeta
 *    termina de plegarse; el CSS mantiene el panel visible mientras tanto.
 *    No toca el estado del menú de WordPress: solo agrega y quita esa clase.
 *    Con "reducir movimiento" no se anima.
 *
 * 3. Píldora que se arrastra en la barra. Una sola píldora (un <span> que se
 *    agrega a la barra) se desliza al enlace que está bajo el cursor o tiene
 *    el foco. Al salir de la barra, o al pasar por el logo, el idioma o
 *    Contacto, se desvanece; si un enlace es la página actual, vuelve a él.
 *    El idioma no tiene píldora (pedido del usuario). Solo con mouse o trackpad (hover: hover). El script pone la
 *    posición y el tamaño del texto; la forma, el color y los tiempos están
 *    en cabecera.scss y theme.json. Sin el script, cada enlace tiene su
 *    propia píldora fija.
 */
import './cabecera.scss';

const CABECERA = '.grivalmar-cabecera';
const PANEL = '.wp-block-navigation__responsive-container';
const TARJETA = '.grivalmar-menu-movil';
const BOTON_CERRAR =
	'.wp-block-navigation-overlay-close, .wp-block-navigation__responsive-container-close';
const CLASE_ABIERTO = 'is-menu-open';
const CLASE_CERRANDO = 'is-menu-cerrando';
const ANIMACION_SALIDA = 'grivalmar-plegar';

const reducirMovimiento = window.matchMedia(
	'(prefers-reduced-motion: reduce)'
);

// 1. Tocar fuera de la tarjeta cierra el menú.
document.addEventListener( 'click', ( evento ) => {
	const panel = evento.target.closest(
		`${ CABECERA } ${ PANEL }.${ CLASE_ABIERTO }`
	);

	if ( ! panel || evento.target.closest( TARJETA ) ) {
		return;
	}

	panel.querySelector( BOTON_CERRAR )?.click();
} );

/**
 * Duración de la animación de salida, en milisegundos, leída del token de
 * theme.json (settings.custom.cabecera.despliegue). Se usa solo como
 * respaldo, por si el navegador no avisa que la animación terminó.
 *
 * @param {Element} cabecera La cabecera.
 * @return {number} Duración en milisegundos.
 */
function duracionSalida( cabecera ) {
	const valor = window
		.getComputedStyle( cabecera )
		.getPropertyValue( '--wp--custom--cabecera--despliegue' )
		.trim();
	const numero = parseFloat( valor ) || 0;

	return valor.endsWith( 'ms' ) ? numero : numero * 1000;
}

// 2. Animación de cierre.
document.querySelectorAll( CABECERA ).forEach( ( cabecera ) => {
	const panel = cabecera.querySelector( PANEL );
	if ( ! panel ) {
		return;
	}

	let estabaAbierto = panel.classList.contains( CLASE_ABIERTO );
	let respaldo;

	const terminar = () => {
		clearTimeout( respaldo );
		cabecera.classList.remove( CLASE_CERRANDO );
	};

	new window.MutationObserver( () => {
		const abierto = panel.classList.contains( CLASE_ABIERTO );

		if ( abierto ) {
			// Si se vuelve a abrir en medio del cierre, se corta el cierre.
			terminar();
		} else if ( estabaAbierto && ! reducirMovimiento.matches ) {
			cabecera.classList.add( CLASE_CERRANDO );
			respaldo = setTimeout(
				terminar,
				duracionSalida( cabecera ) * 2 + 100
			);
		}

		estabaAbierto = abierto;
	} ).observe( panel, { attributes: true, attributeFilter: [ 'class' ] } );

	panel.addEventListener( 'animationend', ( evento ) => {
		if ( evento.animationName === ANIMACION_SALIDA ) {
			terminar();
		}
	} );
} );

// 3. Píldora que se arrastra en la barra.
const BARRA = '.grivalmar-cabecera > .is-style-barra';
const conMouse = window.matchMedia( '(hover: hover)' );

/**
 * Mueve la píldora al elemento, o la oculta si no hay elemento.
 *
 * @param {Object}       estado   Estado de la barra.
 * @param {Element|null} elemento Enlace.
 */
function moverPildora( estado, elemento ) {
	const { barra, pildora, enlaces } = estado;

	if ( ! elemento ) {
		const actual = enlaces.find(
			( enlace ) =>
				enlace.getAttribute( 'aria-current' ) === 'page' &&
				enlace.getClientRects().length
		);

		if ( actual ) {
			moverPildora( estado, actual );
			return;
		}

		pildora.classList.remove( 'is-visible' );
		estado.ocultaDesde = Date.now();
		return;
	}

	const caja = barra.getBoundingClientRect();
	const texto = elemento.getBoundingClientRect();

	// Si estaba oculta (y ya terminó de desvanecerse), aparece en su lugar
	// sin deslizarse desde donde quedó la vez anterior.
	const visible = pildora.classList.contains( 'is-visible' );
	const desvanecida = Date.now() - estado.ocultaDesde > estado.duracion;

	if ( ! visible && desvanecida ) {
		pildora.classList.remove( 'is-deslizando' );
	}

	pildora.style.setProperty(
		'--grivalmar-pildora-x',
		`${ texto.left - caja.left - barra.clientLeft }px`
	);
	pildora.style.setProperty(
		'--grivalmar-pildora-y',
		`${ texto.top - caja.top - barra.clientTop }px`
	);
	pildora.style.setProperty(
		'--grivalmar-pildora-ancho',
		`${ texto.width }px`
	);
	pildora.style.setProperty(
		'--grivalmar-pildora-alto',
		`${ texto.height }px`
	);

	if ( ! visible && desvanecida ) {
		// Se fija la posición antes de volver a activar el deslizamiento.
		pildora.getBoundingClientRect();
	}

	pildora.classList.add( 'is-visible', 'is-deslizando' );
}

document.querySelectorAll( BARRA ).forEach( ( barra ) => {
	const enlaces = [
		...barra.querySelectorAll(
			':scope > .grivalmar-cabecera__menu .wp-block-navigation-item__content'
		),
	].filter( ( enlace ) => ! enlace.closest( TARJETA ) );
	const destinos = enlaces;

	if ( ! destinos.length ) {
		return;
	}

	const pildora = document.createElement( 'span' );
	pildora.className = 'grivalmar-cabecera__pildora';
	pildora.setAttribute( 'aria-hidden', 'true' );
	barra.append( pildora );
	barra.classList.add( 'tiene-pildora' );

	const estado = {
		barra,
		pildora,
		enlaces,
		ocultaDesde: 0,
		duracion: duracionSalida( barra ),
	};

	destinos.forEach( ( destino ) => {
		destino.addEventListener( 'pointerenter', () => {
			if ( conMouse.matches ) {
				moverPildora( estado, destino );
			}
		} );
		destino.addEventListener( 'focus', () => {
			if ( destino.matches( ':focus-visible' ) ) {
				moverPildora( estado, destino );
			}
		} );
		destino.addEventListener( 'blur', ( evento ) => {
			if ( ! destinos.includes( evento.relatedTarget ) ) {
				moverPildora( estado, null );
			}
		} );
	} );

	// Fuera de los enlaces: al salir de la barra o al pasar por el logo, el
	// idioma o Contacto.
	barra.addEventListener( 'pointerleave', () =>
		moverPildora( estado, null )
	);
	barra
		.querySelectorAll(
			':scope > .grivalmar-cabecera__logo, :scope > .grivalmar-cabecera__acciones'
		)
		.forEach( ( elemento ) =>
			elemento.addEventListener( 'pointerenter', () =>
				moverPildora( estado, null )
			)
		);

	// Si cambia el tamaño de la ventana, la píldora se recoloca (o se va).
	window.addEventListener( 'resize', () => {
		pildora.classList.remove( 'is-deslizando', 'is-visible' );
		estado.ocultaDesde = 0;
		moverPildora( estado, null );
	} );

	moverPildora( estado, null );
} );
