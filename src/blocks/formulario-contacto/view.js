/**
 * Formulario de contacto (frontend): validación y envío sin recargar.
 *
 * Sin este script el formulario funciona igual: valida el navegador
 * (required, maxlength, pattern), se envía y vuelve a la página con el aviso.
 * Con él:
 *
 * Los campos son bloques (Campo de formulario): cada control lleva su tipo en
 * data-tipo y su valor viaja como campos[<nombre>].
 *
 * 1. Valida cada campo al enviar, según su tipo y con las mismas reglas que el
 *    servidor (inc/contacto.php), y muestra el aviso debajo del campo, en el idioma de
 *    la página (data-mensajes). El campo queda marcado (aria-invalid) y
 *    enlazado a su aviso (aria-describedby), y el foco va al primero con
 *    error. Al corregirlo, el aviso se va.
 * 2. Manda los datos en segundo plano y muestra el resultado debajo del botón
 *    (región "status", que leen los lectores de pantalla). Si el servidor
 *    marca errores por campo, los muestra igual que los propios.
 * 3. Mantiene la operación de verificación al día: si la de la página es vieja
 *    (por ejemplo, la página estaba guardada en caché), pide una nueva; el
 *    servidor manda otra después de cada intento.
 *
 * Los textos se ponen con textContent: nada de lo que llega se interpreta
 * como HTML.
 */
const CLASE = 'wp-block-grivalmar-formulario-contacto';

// Las mismas reglas que GRIVALMAR_CONTACTO_CORREO y GRIVALMAR_CONTACTO_TELEFONO.
const CORREO = /^[^@\s]+@[^@\s]+\.[a-z]{2,}$/i;
const TELEFONO = /^[0-9+().\s-]*$/;
const NUMERO = /^\d+$/;
const RESPUESTA = /^\d{1,3}$/;
const DIGITOS_TELEFONO = 6;

// Si la operación de la página tiene más de esto, se pide una nueva.
const SEGUNDOS_OPERACION = 10 * 60;

/**
 * Controles que se validan (no los ocultos ni el campo trampa).
 *
 * @param {HTMLFormElement} formulario Formulario.
 * @return {HTMLElement[]} Controles.
 */
function controles( formulario ) {
	return Array.from(
		formulario.querySelectorAll(
			`.${ CLASE }__campos input, .${ CLASE }__campos select, .${ CLASE }__campos textarea`
		)
	);
}

/**
 * Aviso de un control según las reglas, o '' si está bien.
 *
 * @param {HTMLElement} control  Control.
 * @param {Object}      mensajes Avisos traducidos.
 * @return {string} Aviso.
 */
function revisar( control, mensajes ) {
	const tipo = control.dataset.tipo;

	if ( 'casilla' === tipo ) {
		return control.required && ! control.checked ? mensajes.casilla : '';
	}

	const valor = control.value.trim();

	if ( '' === valor ) {
		if ( ! control.required ) {
			return '';
		}
		if ( 'verificacion' === tipo ) {
			return mensajes.verificacion;
		}
		return 'lista' === tipo ? mensajes.opcion : mensajes.requerido;
	}
	if ( control.maxLength > 0 && valor.length > control.maxLength ) {
		return mensajes.largo.replace( '%s', String( control.maxLength ) );
	}

	switch ( tipo ) {
		case 'correo':
			return CORREO.test( valor ) ? '' : mensajes.correo;
		case 'telefono':
			return TELEFONO.test( valor ) &&
				valor.replace( /\D/g, '' ).length >= DIGITOS_TELEFONO
				? ''
				: mensajes.telefono;
		case 'numero':
			return NUMERO.test( valor ) ? '' : mensajes.numero;
		case 'verificacion':
			return RESPUESTA.test( valor ) ? '' : mensajes.verificacion;
		default:
			return '';
	}
}

/**
 * Control de un campo por el nombre que usa el servidor en `errores`.
 *
 * @param {HTMLFormElement} formulario Formulario.
 * @param {string}          nombre     'verificacion' o el nombre del campo.
 * @return {HTMLElement|null} Control.
 */
function controlPorNombre( formulario, nombre ) {
	const control = formulario.elements.namedItem(
		'verificacion' === nombre ? nombre : `campos[${ nombre }]`
	);
	return control instanceof window.HTMLElement ? control : null;
}

/**
 * Muestra el aviso de un control debajo de él, o lo quita si está vacío.
 *
 * @param {HTMLElement} control Control.
 * @param {string}      texto   Aviso.
 */
function marcar( control, texto ) {
	const campo = control.closest( `.${ CLASE }__campo` );
	if ( ! campo ) {
		return;
	}

	let aviso = campo.querySelector( `.${ CLASE }__error` );

	if ( ! texto ) {
		aviso?.remove();
		control.removeAttribute( 'aria-invalid' );
		control.removeAttribute( 'aria-describedby' );
		return;
	}

	if ( ! aviso ) {
		aviso = document.createElement( 'p' );
		aviso.className = `${ CLASE }__error`;
		aviso.id = `${ control.id }-error`;
		campo.append( aviso );
	}

	aviso.textContent = texto;
	control.setAttribute( 'aria-invalid', 'true' );
	control.setAttribute( 'aria-describedby', aviso.id );
}

/**
 * Pone una operación nueva en el formulario y vacía la respuesta.
 *
 * @param {HTMLFormElement} formulario Formulario.
 * @param {Object}          desafio    'operacion' y 'token'.
 */
function ponerDesafio( formulario, desafio ) {
	if ( ! desafio || ! desafio.operacion || ! desafio.token ) {
		return;
	}

	const operacion = formulario.querySelector( `.${ CLASE }__operacion` );
	const token = formulario.querySelector( 'input[name="desafio"]' );
	const respuesta = formulario.querySelector( 'input[name="verificacion"]' );

	if ( operacion ) {
		operacion.textContent = desafio.operacion;
	}
	if ( token ) {
		token.value = desafio.token;
	}
	if ( respuesta ) {
		respuesta.value = '';
	}
}

/**
 * Pide una operación nueva al servidor.
 *
 * @param {HTMLFormElement} formulario Formulario.
 */
async function renovarDesafio( formulario ) {
	if ( ! formulario.dataset.desafio ) {
		return;
	}

	try {
		const respuesta = await window.fetch( formulario.dataset.desafio, {
			credentials: 'same-origin',
			cache: 'no-store',
		} );
		if ( respuesta.ok ) {
			ponerDesafio( formulario, await respuesta.json() );
		}
	} catch {
		// Sin conexión: queda la de la página; el servidor avisará si venció.
	}
}

/**
 * Prepara un formulario.
 *
 * @param {HTMLFormElement} formulario Formulario.
 */
function preparar( formulario ) {
	const estado = formulario.querySelector( `.${ CLASE }__estado` );
	const boton = formulario.querySelector( 'button[type="submit"]' );
	// Con getAttribute: el campo oculto name="action" (el que pide
	// admin-post.php) tapa la propiedad formulario.action.
	const destino = formulario.getAttribute( 'action' );

	let mensajes = {};
	try {
		mensajes = JSON.parse( formulario.dataset.mensajes || '{}' );
	} catch {
		mensajes = {};
	}

	if (
		! estado ||
		! boton ||
		! destino ||
		! mensajes.requerido ||
		! window.fetch ||
		! window.FormData
	) {
		return;
	}

	// Desde acá valida el script, con avisos propios.
	formulario.noValidate = true;

	// Operación vieja (página en caché): se pide una nueva.
	const token = formulario.querySelector( 'input[name="desafio"]' );
	const creada = token ? parseInt( token.value.split( '.' )[ 0 ], 10 ) : 0;
	if ( ! creada || Date.now() / 1000 - creada > SEGUNDOS_OPERACION ) {
		renovarDesafio( formulario );
	}

	// Al corregir un campo marcado, el aviso se va (o cambia).
	const alCorregir = ( evento ) => {
		const control = evento.target;
		if ( control.getAttribute( 'aria-invalid' ) === 'true' ) {
			marcar( control, revisar( control, mensajes ) );
		}
	};
	formulario.addEventListener( 'input', alCorregir );
	formulario.addEventListener( 'change', alCorregir );

	formulario.addEventListener( 'submit', async ( evento ) => {
		evento.preventDefault();

		if ( formulario.classList.contains( 'is-enviando' ) ) {
			return;
		}

		// 1. Validación propia.
		let primero = null;
		controles( formulario ).forEach( ( control ) => {
			const aviso = revisar( control, mensajes );
			marcar( control, aviso );
			if ( aviso && ! primero ) {
				primero = control;
			}
		} );

		if ( primero ) {
			estado.dataset.tipo = 'error';
			estado.textContent = mensajes.revisar;
			primero.focus();
			return;
		}

		// 2. Envío.
		const datos = new window.FormData( formulario );
		datos.append( 'ajax', '1' );

		formulario.classList.add( 'is-enviando' );
		boton.disabled = true;
		estado.dataset.tipo = '';
		estado.textContent = mensajes.enviando || '';

		let json = null;
		try {
			const respuesta = await window.fetch( destino, {
				method: 'POST',
				body: datos,
				credentials: 'same-origin',
			} );
			json = await respuesta.json();
		} catch {
			json = null;
		}

		const datosRespuesta = ( json && json.data ) || {};
		const ok = Boolean( json && json.success );

		ponerDesafio( formulario, datosRespuesta.desafio );

		if ( datosRespuesta.errores ) {
			let marcado = null;
			Object.entries( datosRespuesta.errores ).forEach(
				( [ nombre, aviso ] ) => {
					const control = controlPorNombre( formulario, nombre );
					if ( control ) {
						marcar( control, String( aviso ) );
						marcado = marcado || control;
					}
				}
			);
			marcado?.focus();
		}

		estado.dataset.tipo = ok ? 'exito' : 'error';
		estado.textContent = datosRespuesta.mensaje || mensajes.error;

		if ( ok ) {
			formulario.reset();
			controles( formulario ).forEach( ( control ) =>
				marcar( control, '' )
			);
			// reset() vuelve a la operación con la que se cargó la página.
			ponerDesafio( formulario, datosRespuesta.desafio );
		}

		formulario.classList.remove( 'is-enviando' );
		boton.disabled = false;
	} );
}

document
	.querySelectorAll( `form.${ CLASE }` )
	.forEach( ( formulario ) => preparar( formulario ) );
