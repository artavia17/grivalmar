/**
 * Selector de idioma (frontend): recuerda el idioma elegido.
 *
 * Al tocar un idioma se guarda en una cookie. Con ella, la próxima visita a
 * la raíz del sitio va directo a la portada de ese idioma en lugar de usar
 * el idioma del navegador (inc/idiomas/rutas.php). El nombre de la cookie,
 * su ruta y su duración los pone render.php.
 */
document.addEventListener( 'click', ( evento ) => {
	const enlace = evento.target.closest( '[data-grivalmar-idioma]' );
	const selector = enlace?.closest( '[data-grivalmar-cookie]' );

	if ( ! selector ) {
		return;
	}

	const { grivalmarCookie, grivalmarRuta, grivalmarDuracion } =
		selector.dataset;
	const seguro = window.location.protocol === 'https:' ? '; secure' : '';

	document.cookie = `${ grivalmarCookie }=${ encodeURIComponent(
		enlace.dataset.grivalmarIdioma
	) }; path=${ grivalmarRuta }; max-age=${ grivalmarDuracion }; samesite=lax${ seguro }`;
} );
