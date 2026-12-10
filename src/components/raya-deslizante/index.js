/**
 * Raya deslizante: una raya corta centrada bajo un grupo de enlaces, que se
 * desliza de uno a otro siguiendo al cursor (y al foco del teclado) y toma
 * el color del enlace. Es la del menú de la cabecera, la de EN | ES y la de
 * los grupos con el estilo "Enlaces con raya" (las redes del pie). Pedido
 * del usuario el 09/12/2026.
 *
 * Agrega al contenedor un <span class="grivalmar-raya" aria-hidden="true">
 * y la clase .tiene-raya (con ella, el CSS de cada lugar deja de dibujar la
 * raya propia de cada enlace, que queda solo para cuando no hay script). El
 * script pone solo el centro y el borde inferior del texto y su color
 * (--grivalmar-raya-x, -y, -color); el tamaño, la separación y los tiempos
 * están en raya-deslizante.scss y en theme.json (settings.custom.rayaCorta).
 *
 * - Con `reposo` (una función que devuelve un enlace o null), la raya vuelve
 *   a ese enlace al salir del grupo, y está ahí desde el principio, también
 *   en pantallas táctiles: así marca el idioma actual.
 * - `salidas`: elementos que, al pasar el cursor por ellos, la mandan al
 *   reposo (o la ocultan), como el logo o Contacto en la barra.
 * - Seguir al cursor es solo con mouse o trackpad (hover: hover).
 * - Si estaba oculta, aparece en su lugar sin deslizarse desde el enlace
 *   anterior; si cambia el tamaño (ventana, fuentes), se recoloca sin
 *   animarse. Con "reducir movimiento" no se desliza (raya-deslizante.scss).
 */
// No se llama style.scss: @wordpress/scripts manda esos a un
// style-index.css aparte, que no se carga.
import './raya-deslizante.scss';

const conMouse = window.matchMedia( '(hover: hover)' );

/**
 * Duración del fundido, en milisegundos, leída del token de theme.json
 * (settings.custom.interaccion.duracion).
 *
 * @param {Element} elemento Elemento dentro de la página.
 * @return {number} Milisegundos.
 */
function duracionFundido( elemento ) {
	const valor = window
		.getComputedStyle( elemento )
		.getPropertyValue( '--wp--custom--interaccion--duracion' )
		.trim();
	const numero = parseFloat( valor ) || 0;

	return valor.endsWith( 'ms' ) ? numero : numero * 1000;
}

/**
 * Pone una raya deslizante en un grupo de enlaces.
 *
 * @param {Element}   contenedor       Elemento que contiene la raya.
 * @param {Element[]} destinos         Enlaces.
 * @param {Object}    opciones         Opciones.
 * @param {Function}  opciones.reposo  Enlace donde descansa, o null.
 * @param {Element[]} opciones.salidas Elementos que la mandan al reposo.
 */
export default function rayaDeslizante(
	contenedor,
	destinos,
	{ reposo = () => null, salidas = [] } = {}
) {
	if ( ! contenedor || ! destinos.length ) {
		return;
	}

	const raya = document.createElement( 'span' );
	raya.className = 'grivalmar-raya';
	raya.setAttribute( 'aria-hidden', 'true' );
	contenedor.append( raya );
	contenedor.classList.add( 'tiene-raya' );

	const duracion = duracionFundido( contenedor );
	let ocultaDesde = 0;

	/**
	 * Mueve la raya bajo el enlace, o la oculta si no hay enlace (o no se
	 * ve).
	 *
	 * @param {Element|null} enlace   Enlace.
	 * @param {boolean}      deslizar Si se anima el cambio de lugar.
	 */
	function mover( enlace, deslizar = true ) {
		const base = raya.offsetParent;
		const texto = enlace?.getBoundingClientRect();

		if ( ! base || ! texto || ! texto.width ) {
			raya.classList.remove( 'is-visible' );
			ocultaDesde = Date.now();
			return;
		}

		const caja = base.getBoundingClientRect();
		const visible = raya.classList.contains( 'is-visible' );
		const desvanecida = Date.now() - ocultaDesde > duracion;
		const saltar = ! deslizar || ( ! visible && desvanecida );

		if ( saltar ) {
			raya.classList.remove( 'is-deslizando' );
		}

		raya.style.setProperty(
			'--grivalmar-raya-x',
			`${ texto.left + texto.width / 2 - caja.left - base.clientLeft }px`
		);
		raya.style.setProperty(
			'--grivalmar-raya-y',
			`${ texto.bottom - caja.top - base.clientTop }px`
		);
		raya.style.setProperty(
			'--grivalmar-raya-color',
			window.getComputedStyle( enlace ).color
		);

		if ( saltar ) {
			// Se fija el lugar antes de volver a activar el deslizamiento.
			raya.getBoundingClientRect();
		}

		raya.classList.add( 'is-visible', 'is-deslizando' );
	}

	const volver = () => mover( reposo() );

	destinos.forEach( ( destino ) => {
		destino.addEventListener( 'pointerenter', () => {
			if ( conMouse.matches ) {
				mover( destino );
			}
		} );
		destino.addEventListener( 'focus', () => {
			if ( destino.matches( ':focus-visible' ) ) {
				mover( destino );
			}
		} );
		destino.addEventListener( 'blur', ( evento ) => {
			if ( ! destinos.includes( evento.relatedTarget ) ) {
				volver();
			}
		} );
	} );

	contenedor.addEventListener( 'pointerleave', volver );
	salidas.forEach( ( elemento ) =>
		elemento?.addEventListener( 'pointerenter', volver )
	);

	// Si cambia el tamaño (ventana, fuentes, el menú que se abre), se
	// recoloca en el reposo sin animarse. También la coloca al principio.
	const recolocar = () => mover( reposo(), false );
	new window.ResizeObserver( recolocar ).observe( contenedor );
	document.fonts?.ready.then( recolocar );
}
