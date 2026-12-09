/**
 * Grupo "Deslizable" (frontend): puntos debajo del slider de mobile (elegido
 * por el usuario el 08/12/2026, para las tarjetas de "Soluciones").
 *
 * El deslizamiento, el acomodo al centro y la profundidad son CSS
 * (deslizable.scss): este script solo agrega los puntos.
 *
 * 1. Debajo de cada grupo "Deslizable" pone una fila de puntos, uno por
 *    tarjeta (decorativos: aria-hidden y fuera del orden del
 *    teclado; los lectores de pantalla recorren las tarjetas y el teclado
 *    llega a cada enlace, que se desliza solo hasta quedar a la vista).
 * 2. Los puntos siguen al dedo (pedido del usuario el 09/12/2026: "que se
 *    vaya estirando cada círculo"): en cada cuadro del deslizamiento pone en
 *    --grivalmar-progreso cuánto se deslizó la fila, contado en tarjetas
 *    (0,5 = a mitad de camino entre la primera y la segunda). Con eso el CSS
 *    estira y pinta el punto de la tarjeta que llega y encoge el de la que
 *    se va, sin tiempo propio.
 * 3. Tocar un punto desliza la fila hasta su tarjeta (sin animarse con
 *    "reducir movimiento"); los puntos la acompañan.
 *
 * Desde tablet la fila no se desliza y el CSS oculta los puntos.
 */

const GRUPOS = '.wp-block-group.is-style-deslizable';

const reducirMovimiento = window.matchMedia(
	'(prefers-reduced-motion: reduce)'
);

/**
 * Cuánto hay que deslizar la fila para pasar de una tarjeta a la siguiente:
 * su ancho más la separación. Las tarjetas miden lo mismo, y la primera queda
 * en su lugar con la fila quieta.
 *
 * @param {HTMLElement[]} tarjetas Hijos del grupo.
 * @return {number} Paso en píxeles (0 si la fila no se desliza).
 */
function paso( tarjetas ) {
	return tarjetas[ 1 ].offsetLeft - tarjetas[ 0 ].offsetLeft;
}

/**
 * Agrega los puntos a un grupo y los mantiene al día.
 *
 * @param {HTMLElement} fila Grupo "Deslizable".
 */
function iniciar( fila ) {
	const tarjetas = Array.from( fila.children );
	if ( tarjetas.length < 2 ) {
		return;
	}

	const puntos = document.createElement( 'div' );
	puntos.className = 'grivalmar-deslizable__puntos';
	puntos.setAttribute( 'aria-hidden', 'true' );
	tarjetas.forEach( ( tarjeta, indice ) => {
		const boton = document.createElement( 'button' );
		boton.type = 'button';
		boton.tabIndex = -1;
		boton.className = 'grivalmar-deslizable__punto';
		boton.style.setProperty( '--grivalmar-posicion', String( indice ) );
		boton.addEventListener( 'click', () =>
			fila.scrollTo( {
				left: indice * paso( tarjetas ),
				behavior: reducirMovimiento.matches ? 'auto' : 'smooth',
			} )
		);
		puntos.append( boton );
	} );

	fila.after( puntos );

	const seguir = () => {
		const largo = paso( tarjetas );
		const progreso =
			largo > 0
				? Math.min(
						Math.max( fila.scrollLeft / largo, 0 ),
						tarjetas.length - 1
					)
				: 0;
		puntos.style.setProperty(
			'--grivalmar-progreso',
			progreso.toFixed( 3 )
		);
	};

	let pendiente = false;
	const alMover = () => {
		if ( pendiente ) {
			return;
		}
		pendiente = true;
		window.requestAnimationFrame( () => {
			pendiente = false;
			seguir();
		} );
	};

	seguir();
	fila.addEventListener( 'scroll', alMover, { passive: true } );
	window.addEventListener( 'resize', alMover );
}

document.querySelectorAll( GRUPOS ).forEach( iniciar );
