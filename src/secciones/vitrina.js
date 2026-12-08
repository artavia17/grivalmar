/**
 * Pestañas "Vitrina" (frontend): píldora que se traslada, zoom con fundido
 * de la foto, escalonado del texto y alto de la tarjeta (elegidos por el
 * usuario el 07/12/2026).
 *
 * Las pestañas son el bloque Pestañas de WordPress: el cambio, el teclado y
 * los atributos ARIA los resuelve core. Este script solo acompaña el cambio:
 *
 * 1. Agrega a cada lista de pestañas una píldora (un <span> decorativo) y la
 *    pone debajo de la pestaña seleccionada, con dos propiedades CSS: su
 *    posición y su ancho. Cuando core cambia aria-selected, la píldora se
 *    desliza entera hasta la nueva, como la de la cabecera (vitrina.scss).
 *    Si cambia el tamaño (fuentes, giro de pantalla), se reacomoda sin
 *    animarse.
 * 2. Prepara la animación del contenido nuevo (vitrina.scss): pone
 *    .has-cambio en el bloque (recién en el primer cambio: al cargar la
 *    página no se anima) y el orden de cada bloque del contenido para la
 *    cascada (.is-escalonado y --grivalmar-orden). Las animaciones, los
 *    tiempos y las distancias están en el CSS y en theme.json.
 * 3. Si la pestaña elegida quedaba cortada en el borde (cuando no entran
 *    todas y la lista se desliza), desliza la lista hasta mostrarla entera.
 * 4. Lleva la tarjeta de su alto anterior al nuevo, en vez de que salte:
 *    core muestra el panel nuevo y oculta el anterior a la vez, y el aviso
 *    llega antes de que se pinte. El alto anterior se guarda (y se actualiza
 *    si cambia el tamaño, por ejemplo cuando carga una foto).
 * 5. Funde la foto anterior en la nueva: core oculta el panel anterior de
 *    golpe, así que el script pone una copia de su foto debajo de la nueva
 *    (.wp-block-tab-panel__foto-anterior, decorativa) mientras la nueva
 *    aparece, y la saca cuando termina. Sin eso, la foto nueva aparecía
 *    desde el fondo oscuro de la tarjeta.
 *
 * Sin el script, cada pestaña seleccionada tiene su propio fondo azul y el
 * contenido cambia sin animarse. Las formas, los colores y los tiempos están
 * en vitrina.scss y en theme.json (settings.custom.vitrina).
 */

const LISTAS = '.wp-block-tabs.is-style-vitrina > .wp-block-tab-list';
const PESTANA_SELECCIONADA = '[role="tab"][aria-selected="true"]';

const reducirMovimiento = window.matchMedia(
	'(prefers-reduced-motion: reduce)'
);

/**
 * Desliza la lista lo justo para que la pestaña se vea entera, con el mismo
 * aire que deja el relleno de la lista. Si la pestaña es tan ancha que no
 * entra con todo ese aire (un nombre largo en un teléfono chico), reparte lo
 * que sobra entre los dos lados. Solo de costado: la página no se mueve.
 *
 * @param {Element} lista  Lista de pestañas.
 * @param {number}  inicio Borde de la pestaña, desde el borde de la lista.
 * @param {number}  fin    Otro borde de la pestaña.
 */
function mostrarEntera( lista, inicio, fin ) {
	const relleno =
		parseFloat( window.getComputedStyle( lista ).paddingLeft ) || 0;
	const aire = Math.max(
		0,
		Math.min( relleno, ( lista.clientWidth - ( fin - inicio ) ) / 2 )
	);
	const desde = lista.scrollLeft;
	const hasta = desde + lista.clientWidth;
	let destino = null;

	if ( fin + aire > hasta ) {
		destino = fin + aire - lista.clientWidth;
	} else if ( inicio - aire < desde ) {
		destino = inicio - aire;
	}

	if ( destino !== null ) {
		lista.scrollTo( {
			left: destino,
			behavior: reducirMovimiento.matches ? 'auto' : 'smooth',
		} );
	}
}

/**
 * Marca el orden de cada parte del contenido de un panel, para la cascada:
 * cada bloque del contenido, salvo la tabla (cada fila) y los botones (cada
 * botón). Una sola vez por panel.
 *
 * @param {Element} panel Panel de la pestaña (.wp-block-tab-panel).
 */
function ordenar( panel ) {
	const contenido = panel.querySelector( ':scope > .wp-block-group' );
	if ( ! contenido || contenido.dataset.grivalmarOrdenado ) {
		return;
	}
	contenido.dataset.grivalmarOrdenado = 'true';

	let orden = 0;
	Array.from( contenido.children ).forEach( ( bloque ) => {
		let partes = [ bloque ];
		if ( bloque.matches( '.wp-block-table' ) ) {
			partes = bloque.querySelectorAll( 'tr' );
		} else if ( bloque.matches( '.wp-block-buttons' ) ) {
			partes = bloque.querySelectorAll( ':scope > .wp-block-button' );
		}

		partes.forEach( ( parte ) => {
			parte.classList.add( 'is-escalonado' );
			parte.style.setProperty( '--grivalmar-orden', String( orden ) );
			orden++;
		} );
	} );
}

const FOTO = ':scope > .wp-block-grivalmar-imagen-responsive';

/**
 * Pone una copia de la foto del panel anterior debajo de la del panel nuevo,
 * mientras esta aparece con su animación (vitrina.scss). La saca al terminar.
 *
 * @param {Element|null} anterior Panel que se acaba de ocultar.
 * @param {Element}      nuevo    Panel que se acaba de mostrar.
 * @return {Element|null} La copia, o null si no hace falta.
 */
function fundirFotos( anterior, nuevo ) {
	const fotoAnterior = anterior ? anterior.querySelector( FOTO ) : null;
	const fotoNueva = nuevo.querySelector( FOTO );

	if ( reducirMovimiento.matches || ! fotoAnterior || ! fotoNueva ) {
		return null;
	}

	const debajo = document.createElement( 'div' );
	debajo.className = 'wp-block-tab-panel__foto-anterior';
	debajo.setAttribute( 'aria-hidden', 'true' );
	debajo.inert = true;
	// Lugar y tamaño los pone vitrina.scss: el mismo que el de la foto
	// nueva (arriba en mobile y tablet vertical; a la derecha, del alto de
	// la tarjeta, en tablet horizontal y desktop).
	debajo.append( fotoAnterior.cloneNode( true ) );
	nuevo.prepend( debajo );

	const quitar = ( evento ) => {
		if ( evento.target === fotoNueva ) {
			debajo.remove();
			fotoNueva.removeEventListener( 'animationend', quitar );
		}
	};
	fotoNueva.addEventListener( 'animationend', quitar );

	return debajo;
}

/**
 * Prepara una lista de pestañas.
 *
 * @param {Element} lista Lista de pestañas (.wp-block-tab-list).
 */
function iniciar( lista ) {
	const bloque = lista.closest( '.wp-block-tabs' );
	const pildora = document.createElement( 'span' );
	pildora.className = 'wp-block-tab-list__pildora';
	pildora.setAttribute( 'aria-hidden', 'true' );
	lista.prepend( pildora );
	lista.classList.add( 'has-pildora' );

	let inicioAnterior = null;

	/**
	 * Pone la píldora debajo de la pestaña seleccionada.
	 *
	 * @param {boolean} cambio true si alguien cambió de pestaña (se anima).
	 */
	const colocar = ( cambio ) => {
		const pestana = lista.querySelector( PESTANA_SELECCIONADA );
		if ( ! pestana ) {
			return;
		}

		// offsetLeft: desde el borde de la lista, sin importar cuánto se
		// deslizó (la píldora también se mide desde ahí).
		const inicio = pestana.offsetLeft;
		const fin = inicio + pestana.offsetWidth;

		if ( cambio && inicioAnterior !== null && inicio !== inicioAnterior ) {
			pildora.classList.add( 'is-animada' );
			mostrarEntera( lista, inicio, fin );
		} else {
			pildora.classList.remove( 'is-animada' );
		}

		pildora.style.setProperty( '--grivalmar-pildora-x', `${ inicio }px` );
		pildora.style.setProperty(
			'--grivalmar-pildora-ancho',
			`${ pestana.offsetWidth }px`
		);
		inicioAnterior = inicio;
	};

	const paneles = bloque.querySelector( ':scope > .wp-block-tab-panels' );
	let altoPaneles = paneles ? paneles.offsetHeight : 0;

	const panelVisible = () =>
		paneles
			? paneles.querySelector(
					':scope > .wp-block-tab-panel:not([hidden])'
				)
			: null;

	/**
	 * Lleva la tarjeta del alto que tenía al del panel nuevo.
	 */
	const ajustarAlto = () => {
		if ( ! paneles ) {
			return;
		}

		// Si todavía se estaba ajustando (dos cambios seguidos), parte del
		// alto que tiene en este momento.
		const desde = paneles.classList.contains( 'is-ajustando' )
			? paneles.getBoundingClientRect().height
			: altoPaneles;

		paneles.classList.remove( 'is-ajustando' );
		paneles.style.height = '';
		const hasta = paneles.offsetHeight;
		altoPaneles = hasta;

		if ( reducirMovimiento.matches || Math.round( desde ) === hasta ) {
			return;
		}

		paneles.style.height = `${ desde }px`;
		// Fuerza el cálculo con el alto anterior antes de pasar al nuevo: si
		// no, el navegador salta directo al final.
		paneles.getBoundingClientRect();
		paneles.classList.add( 'is-ajustando' );
		paneles.style.height = `${ hasta }px`;
	};

	if ( paneles ) {
		paneles.addEventListener( 'transitionend', ( evento ) => {
			if (
				evento.target === paneles &&
				evento.propertyName === 'height'
			) {
				paneles.classList.remove( 'is-ajustando' );
				paneles.style.height = '';
			}
		} );

		if ( 'ResizeObserver' in window ) {
			new window.ResizeObserver( () => {
				if ( ! paneles.classList.contains( 'is-ajustando' ) ) {
					altoPaneles = paneles.offsetHeight;
				}
			} ).observe( paneles );
		}
	}

	colocar( false );

	// Solo cuenta como cambio si la seleccionada es otra. El HTML del
	// servidor no marca ninguna: core la marca al activarse, y esa primera
	// marca no es un cambio (solo se coloca la píldora). Además, core puede
	// volver a escribir aria-selected con el mismo valor.
	let seleccionada = lista.querySelector( PESTANA_SELECCIONADA );
	let fotoDebajo = null;

	new window.MutationObserver( () => {
		const nueva = lista.querySelector( PESTANA_SELECCIONADA );
		if ( ! nueva || nueva === seleccionada ) {
			return;
		}

		const anterior = seleccionada;
		seleccionada = nueva;

		if ( ! anterior ) {
			colocar( false );
			if ( paneles ) {
				altoPaneles = paneles.offsetHeight;
			}
			return;
		}

		const panel = panelVisible();
		if ( panel ) {
			ordenar( panel );

			// Una sola copia a la vez (dos cambios seguidos).
			if ( fotoDebajo ) {
				fotoDebajo.remove();
			}
			fotoDebajo = fundirFotos(
				document.getElementById(
					anterior.getAttribute( 'aria-controls' )
				),
				panel
			);
		}

		bloque.classList.add( 'has-cambio' );
		colocar( true );
		ajustarAlto();
	} ).observe( lista, {
		subtree: true,
		attributes: true,
		attributeFilter: [ 'aria-selected' ],
	} );

	if ( 'ResizeObserver' in window ) {
		const observador = new window.ResizeObserver( () => colocar( false ) );
		observador.observe( lista );
		lista
			.querySelectorAll( '[role="tab"]' )
			.forEach( ( pestana ) => observador.observe( pestana ) );
	}
}

document.querySelectorAll( LISTAS ).forEach( iniciar );
