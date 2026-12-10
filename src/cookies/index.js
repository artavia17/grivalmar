/**
 * Aviso de cookies (inc/cookies.php imprime la tarjeta, oculta).
 *
 * - Si la persona todavía no eligió (no está la cookie grivalmar_cookies),
 *   muestra la tarjeta. No le quita el foco a la página: es un aviso, no una
 *   ventana que obligue a elegir.
 * - "Aceptar todas" y "Rechazar" guardan la elección y cierran. "Configurar"
 *   despliega las categorías (necesarias siempre activas; análisis y
 *   marketing con un interruptor) y cambia los botones por "Guardar mi
 *   elección" y "Aceptar todas".
 * - Al guardar: ejecuta los <script type="text/plain"
 *   data-grivalmar-cookies="categoría"> permitidos, avisa con el evento
 *   grivalmar:cookies (detail: la elección) y, si hay gtag(), actualiza el
 *   modo de consentimiento de Google.
 * - Cualquier enlace a #configurar-cookies vuelve a abrir la tarjeta con las
 *   categorías, con la elección guardada marcada y el foco en la tarjeta;
 *   Escape la cierra sin cambiar nada (solo si ya había una elección).
 * - window.grivalmarCookies: permitidas( categoría ), eleccion() y abrir().
 */
import './cookies.scss';

const tarjeta = document.getElementById( 'grivalmar-cookies' );

/**
 * Lee la elección guardada.
 *
 * @param {string} nombre Nombre de la cookie.
 * @return {Object|null} { analitica, marketing } o null si no eligió.
 */
function leer( nombre ) {
	const par = document.cookie
		.split( '; ' )
		.find( ( cookie ) => cookie.startsWith( `${ nombre }=` ) );

	if ( ! par ) {
		return null;
	}

	try {
		const valor = JSON.parse(
			decodeURIComponent( par.slice( nombre.length + 1 ) )
		);
		return valor && 'object' === typeof valor ? valor : null;
	} catch {
		return null;
	}
}

/**
 * Ejecuta los scripts en espera de las categorías permitidas.
 *
 * @param {Object} eleccion Elección.
 */
function activarScripts( eleccion ) {
	document
		.querySelectorAll( 'script[type="text/plain"][data-grivalmar-cookies]' )
		.forEach( ( espera ) => {
			const categorias = espera.dataset.grivalmarCookies
				.split( /[\s,]+/ )
				.filter( Boolean );

			if (
				! categorias.every( ( categoria ) => eleccion[ categoria ] )
			) {
				return;
			}

			const script = document.createElement( 'script' );
			[ ...espera.attributes ].forEach( ( atributo ) => {
				if (
					! [ 'type', 'data-grivalmar-cookies' ].includes(
						atributo.name
					)
				) {
					script.setAttribute( atributo.name, atributo.value );
				}
			} );
			script.text = espera.text;
			espera.replaceWith( script );
		} );
}

/**
 * Aplica una elección: scripts, evento y modo de consentimiento de Google.
 *
 * @param {Object} eleccion Elección.
 */
function aplicar( eleccion ) {
	activarScripts( eleccion );

	if ( 'function' === typeof window.gtag ) {
		window.gtag( 'consent', 'update', {
			analytics_storage: eleccion.analitica ? 'granted' : 'denied',
			ad_storage: eleccion.marketing ? 'granted' : 'denied',
			ad_user_data: eleccion.marketing ? 'granted' : 'denied',
			ad_personalization: eleccion.marketing ? 'granted' : 'denied',
		} );
	}

	document.dispatchEvent(
		new window.CustomEvent( 'grivalmar:cookies', { detail: eleccion } )
	);
}

if ( tarjeta ) {
	const { nombre, duracion } = tarjeta.dataset;
	const formulario = tarjeta.querySelector( 'form' );
	const configurar = tarjeta.querySelector( '[data-accion="configurar"]' );
	const guardar = tarjeta.querySelector( '[data-accion="guardar"]' );
	const rechazar = tarjeta.querySelector( '[data-accion="rechazar"]' );
	const reducirMovimiento = window.matchMedia(
		'(prefers-reduced-motion: reduce)'
	);
	let volverA = null;

	const mostrar = () => {
		tarjeta.hidden = false;
		// Un cuadro después, para que entre con la transición.
		window.requestAnimationFrame( () =>
			tarjeta.classList.add( 'is-visible' )
		);
	};

	const ocultar = () => {
		tarjeta.classList.remove( 'is-visible' );
		const fin = () => {
			tarjeta.hidden = true;
		};
		if ( reducirMovimiento.matches ) {
			fin();
		} else {
			tarjeta.addEventListener( 'transitionend', fin, { once: true } );
		}
		if ( volverA ) {
			volverA.focus( { preventScroll: true } );
			volverA = null;
		}
	};

	const desplegar = ( abierta ) => {
		formulario.hidden = ! abierta;
		guardar.hidden = ! abierta;
		rechazar.hidden = abierta;
		configurar.hidden = abierta;
		configurar.setAttribute( 'aria-expanded', abierta ? 'true' : 'false' );
		tarjeta.classList.toggle( 'is-configurando', abierta );
	};

	const marcar = ( eleccion ) => {
		formulario.querySelectorAll( 'input[name]' ).forEach( ( casilla ) => {
			casilla.checked = Boolean( eleccion && eleccion[ casilla.name ] );
		} );
	};

	const guardarEleccion = ( eleccion ) => {
		const seguro = 'https:' === window.location.protocol ? '; secure' : '';
		document.cookie = `${ nombre }=${ encodeURIComponent(
			JSON.stringify( { ...eleccion, fecha: Date.now() } )
		) }; path=/; max-age=${ duracion }; samesite=lax${ seguro }`;
		aplicar( eleccion );
		ocultar();
	};

	tarjeta.addEventListener( 'click', ( evento ) => {
		const accion = evento.target.closest( '[data-accion]' )?.dataset.accion;

		if ( 'aceptar' === accion ) {
			guardarEleccion( { analitica: true, marketing: true } );
		} else if ( 'rechazar' === accion ) {
			guardarEleccion( { analitica: false, marketing: false } );
		} else if ( 'configurar' === accion ) {
			marcar( leer( nombre ) );
			desplegar( true );
			formulario.querySelector( 'input[name]' )?.focus();
		} else if ( 'guardar' === accion ) {
			const eleccion = {};
			formulario
				.querySelectorAll( 'input[name]' )
				.forEach( ( casilla ) => {
					eleccion[ casilla.name ] = casilla.checked;
				} );
			guardarEleccion( eleccion );
		}
	} );

	formulario.addEventListener( 'submit', ( evento ) =>
		evento.preventDefault()
	);

	// Escape cierra la tarjeta reabierta (si ya había una elección).
	tarjeta.addEventListener( 'keydown', ( evento ) => {
		if ( 'Escape' === evento.key && leer( nombre ) ) {
			evento.preventDefault();
			ocultar();
		}
	} );

	// Enlaces a #configurar-cookies: vuelven a abrir las preferencias.
	document.addEventListener( 'click', ( evento ) => {
		const enlace = evento.target.closest(
			'a[href$="#configurar-cookies"]'
		);

		if ( ! enlace ) {
			return;
		}

		evento.preventDefault();
		volverA = enlace;
		marcar( leer( nombre ) );
		desplegar( true );
		mostrar();
		window.requestAnimationFrame( () =>
			formulario.querySelector( 'input[name]' )?.focus()
		);
	} );

	window.grivalmarCookies = {
		eleccion: () => leer( nombre ),
		permitidas: ( categoria ) =>
			'necesarias' === categoria ||
			Boolean( leer( nombre )?.[ categoria ] ),
		abrir: () => {
			marcar( leer( nombre ) );
			desplegar( true );
			mostrar();
		},
	};

	const guardada = leer( nombre );

	if ( guardada ) {
		aplicar( guardada );
	} else {
		mostrar();
	}
}
