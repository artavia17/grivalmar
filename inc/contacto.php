<?php
/**
 * Formulario de contacto: campos, envío por correo y copia en el escritorio.
 *
 * El formulario es el bloque grivalmar/formulario-contacto y cada campo, un
 * bloque grivalmar/campo-formulario adentro (pedido del usuario el
 * 09/12/2026: "lo mejor es hacerlo dinámico"). Este módulo:
 *
 * - Define los tipos de campo (texto, correo, teléfono, número, lista,
 *   casilla y texto largo) y normaliza cada campo (grivalmar_contacto_campo_normalizado()):
 *   lo usan el render de los bloques y la recepción, así lo que se muestra y
 *   lo que se valida salen de lo mismo.
 * - Registra el tipo de contenido privado "Mensajes": una copia de cada envío
 *   que solo ven los administradores. La copia se guarda antes de mandar el
 *   correo, con cada campo en su propio dato: si el correo falla, el mensaje
 *   igual queda.
 * - Recibe los envíos en admin-post.php, con JavaScript (responde JSON y la
 *   página no se recarga) y sin él (vuelve a la página con un aviso).
 * - Valida cada campo en el servidor según su tipo, aunque el navegador ya lo
 *   haya hecho. Los campos, sus tipos, sus opciones y el destino se leen del
 *   bloque guardado en la página, nunca de lo que manda el navegador: nadie
 *   puede agregar campos, cambiar opciones ni mandar correos a otra dirección.
 * - Limpia todo lo que llega: sin etiquetas HTML, sin caracteres de control
 *   ni saltos de línea donde no van (así nadie puede agregar cabeceras al
 *   correo). Lo guardado se escapa al mostrarse; el correo es texto plano.
 * - Filtra el spam sin servicios externos: una operación de suma o resta
 *   firmada en el servidor, que vence y se usa una sola vez; un campo trampa;
 *   un tiempo mínimo, y un límite de intentos por conexión. No usa nonce: un
 *   nonce vence y rompería el formulario si la página se guarda en caché. Si
 *   la operación de la página es vieja, el script pide una nueva (REST,
 *   grivalmar/v1/contacto/desafio).
 *
 * @package Grivalmar
 */

defined( 'ABSPATH' ) || exit;

define( 'GRIVALMAR_CONTACTO_ACCION', 'grivalmar_contacto' );
define( 'GRIVALMAR_TIPO_MENSAJE', 'grivalmar_mensaje' );

/**
 * Formato del correo: algo, una arroba, un dominio con punto y una
 * terminación de al menos dos letras. Se usa además de is_email(), que
 * acepta dominios sin terminación. view.js usa la misma regla.
 */
define( 'GRIVALMAR_CONTACTO_CORREO', '/^[^@\s]+@[^@\s]+\.[a-z]{2,}$/i' );

/**
 * Caracteres permitidos en el teléfono: dígitos, espacios, + - ( ) y punto.
 */
define( 'GRIVALMAR_CONTACTO_TELEFONO', '/^[0-9+().\s-]*$/' );

/**
 * Límites generales del formulario.
 *
 * @return array
 */
function grivalmar_contacto_limites() {
	/**
	 * Permite ajustar los límites del formulario de contacto.
	 *
	 * @param array $limites Segundos mínimos antes de enviar, minutos que dura
	 *                       una operación, intentos por conexión y su ventana,
	 *                       dígitos mínimos de un teléfono, largo de la
	 *                       respuesta de la verificación y campos por formulario.
	 */
	return apply_filters(
		'grivalmar_contacto_limites',
		array(
			'segundos_minimos' => 3,
			'desafio_minutos'  => 120,
			'envios'           => 6,
			'minutos'          => 15,
			'telefono_digitos' => 6,
			'verificacion'     => 3,
			'campos'           => 30,
			'opciones'         => 50,
		)
	);
}

/*
 * -------------------------------------------------------------------------
 * Tipos de campo
 * -------------------------------------------------------------------------
 */

/**
 * Tipos de campo y sus valores por defecto.
 *
 * - maximo: largo máximo si el campo no elige otro; tope: lo más que se
 *   permite elegir (0: el tipo no tiene largo).
 * - completo: si por defecto ocupa toda la fila cuando hay dos columnas.
 * - autocompletar: valor por defecto de `autocomplete`.
 *
 * src/blocks/campo-formulario/tipos.js repite los nombres y los largos para
 * el editor.
 *
 * @return array
 */
function grivalmar_contacto_tipos_de_campo() {
	return array(
		'texto'      => array(
			'maximo'        => 120,
			'tope'          => 500,
			'completo'      => false,
			'autocompletar' => '',
		),
		'correo'     => array(
			'maximo'        => 254,
			'tope'          => 254,
			'completo'      => false,
			'autocompletar' => 'email',
		),
		'telefono'   => array(
			'maximo'        => 30,
			'tope'          => 40,
			'completo'      => false,
			'autocompletar' => 'tel',
		),
		'numero'     => array(
			'maximo'        => 10,
			'tope'          => 20,
			'completo'      => false,
			'autocompletar' => '',
		),
		'lista'      => array(
			'maximo'        => 0,
			'tope'          => 0,
			'completo'      => true,
			'autocompletar' => '',
		),
		'casilla'    => array(
			'maximo'        => 0,
			'tope'          => 0,
			'completo'      => true,
			'autocompletar' => '',
		),
		'textoLargo' => array(
			'maximo'        => 5000,
			'tope'          => 10000,
			'completo'      => true,
			'autocompletar' => '',
		),
	);
}

/**
 * Valores de `autocomplete` que se pueden elegir (los mismos del editor).
 *
 * @return string[]
 */
function grivalmar_contacto_autocompletados() {
	return array( '', 'off', 'name', 'given-name', 'family-name', 'organization', 'organization-title', 'email', 'tel', 'country-name', 'address-level1', 'address-level2', 'street-address', 'postal-code', 'url' );
}

/**
 * Normaliza un campo a partir de los atributos de su bloque.
 *
 * @param array $atributos Atributos del bloque grivalmar/campo-formulario.
 * @return array|null Campo ('tipo', 'etiqueta', 'nombre', 'obligatorio',
 *                    'maximo', 'opciones', 'completo', 'autocompletar'), o
 *                    null si no se puede usar (una lista sin opciones).
 */
function grivalmar_contacto_campo_normalizado( $atributos ) {
	$tipos   = grivalmar_contacto_tipos_de_campo();
	$limites = grivalmar_contacto_limites();

	$tipo     = isset( $atributos['tipo'] ) && isset( $tipos[ $atributos['tipo'] ] ) ? $atributos['tipo'] : 'texto';
	$defecto  = $tipos[ $tipo ];
	$etiqueta = isset( $atributos['etiqueta'] ) ? trim( html_entity_decode( wp_strip_all_tags( (string) $atributos['etiqueta'] ), ENT_QUOTES, 'UTF-8' ) ) : '';

	$nombre = isset( $atributos['nombre'] ) ? sanitize_key( (string) $atributos['nombre'] ) : '';
	if ( '' === $nombre ) {
		$nombre = sanitize_key( sanitize_title( $etiqueta ) );
	}
	$nombre = substr( '' !== $nombre ? $nombre : 'campo', 0, 40 );

	$maximo = $defecto['maximo'];
	if ( $defecto['tope'] && ! empty( $atributos['maximo'] ) ) {
		$maximo = min( max( 1, (int) $atributos['maximo'] ), $defecto['tope'] );
	}

	$opciones = array();
	if ( 'lista' === $tipo ) {
		$texto = isset( $atributos['opciones'] ) ? (string) $atributos['opciones'] : '';

		foreach ( preg_split( '/\r\n|\r|\n/', $texto ) as $linea ) {
			$linea = sanitize_text_field( $linea );

			if ( '' !== $linea && ! in_array( $linea, $opciones, true ) ) {
				$opciones[] = $linea;
			}
		}

		$opciones = array_slice( $opciones, 0, $limites['opciones'] );

		if ( empty( $opciones ) ) {
			return null;
		}
	}

	$autocompletar = isset( $atributos['autocompletar'] ) ? (string) $atributos['autocompletar'] : '';
	if ( ! in_array( $autocompletar, grivalmar_contacto_autocompletados(), true ) || '' === $autocompletar ) {
		$autocompletar = $defecto['autocompletar'];
	}

	return array(
		'tipo'          => $tipo,
		'etiqueta'      => $etiqueta,
		'nombre'        => $nombre,
		'obligatorio'   => ! empty( $atributos['obligatorio'] ),
		'maximo'        => $maximo,
		'opciones'      => $opciones,
		'completo'      => isset( $atributos['anchoCompleto'] ) ? (bool) $atributos['anchoCompleto'] : $defecto['completo'],
		'autocompletar' => $autocompletar,
	);
}

/**
 * Valor inicial de un campo tomado de la dirección de la página (09/12/2026):
 * ?<nombre del campo>=<valor>, por ejemplo /contacto/?tipo=alianza-comercial.
 * Así un botón puede llevar al formulario con algo ya elegido o escrito
 * (grivalmar_url_contacto()).
 *
 * - Lista: el valor se compara con cada opción por su versión "slug"
 *   (sanitize_title: alianza-comercial = Alianza comercial); si no coincide
 *   con ninguna, queda sin elegir.
 * - Casilla: 1, si, sí, yes o true la marcan.
 * - Texto: se limpia como lo que llega por el formulario y se corta al
 *   largo máximo del campo.
 * Solo rellena: el envío se valida igual que siempre.
 *
 * @param array $campo Campo normalizado (grivalmar_contacto_campo_normalizado).
 * @return string Valor inicial, o cadena vacía.
 */
function grivalmar_contacto_valor_inicial( $campo ) {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Solo rellena el formulario; no guarda nada.
	if ( empty( $campo['nombre'] ) || ! isset( $_GET[ $campo['nombre'] ] ) || ! is_string( $_GET[ $campo['nombre'] ] ) ) {
		return '';
	}

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Se limpia abajo, según el tipo.
	$valor = wp_unslash( $_GET[ $campo['nombre'] ] );
	$valor = 'textoLargo' === $campo['tipo'] ? sanitize_textarea_field( $valor ) : sanitize_text_field( $valor );

	if ( 'lista' === $campo['tipo'] ) {
		foreach ( $campo['opciones'] as $opcion ) {
			if ( sanitize_title( $opcion ) === sanitize_title( $valor ) ) {
				return $opcion;
			}
		}
		return '';
	}

	if ( 'casilla' === $campo['tipo'] ) {
		return in_array( strtolower( $valor ), array( '1', 'si', 'sí', 'yes', 'true' ), true ) ? '1' : '';
	}

	return $campo['maximo'] ? mb_substr( $valor, 0, $campo['maximo'] ) : $valor;
}

/**
 * Dirección de la página Contacto (09/12/2026), en el idioma actual, con
 * campos del formulario ya elegidos o escritos.
 *
 * La dirección es relativa a la raíz y sale de una cadena traducible
 * ("Dirección de la página Contacto": /contacto/, en inglés /en/contact/).
 * Con campos, agrega ?campo=valor y #formulario (el panel del formulario),
 * así en el teléfono la página baja hasta él. Para una opción de lista se
 * pasa su texto: se convierte en slug (sanitize_title), el mismo que compara
 * grivalmar_contacto_valor_inicial().
 *
 * @param array $campos Nombre del campo => valor. Vacío: solo la página.
 * @param array $listas Nombres de los campos que son listas.
 * @return string Dirección (sin escapar).
 */
function grivalmar_url_contacto( $campos = array(), $listas = array( 'tipo' ) ) {
	$url = _x( '/contacto/', 'Dirección de la página Contacto', 'grivalmar' );

	if ( ! $campos ) {
		return $url;
	}

	foreach ( $campos as $nombre => $valor ) {
		$campos[ $nombre ] = rawurlencode( in_array( $nombre, $listas, true ) ? sanitize_title( $valor ) : $valor );
	}

	return add_query_arg( $campos, $url ) . '#formulario';
}

/**
 * Campos de un formulario, en orden, a partir de su bloque ya leído
 * (parse_blocks). Si dos campos tienen el mismo nombre, el segundo se
 * renombra (nombre-2), igual que en el render.
 *
 * @param array $bloque Bloque grivalmar/formulario-contacto.
 * @return array[] Campos normalizados.
 */
function grivalmar_contacto_campos_del_bloque( $bloque ) {
	$campos  = array();
	$usados  = array();
	$limites = grivalmar_contacto_limites();

	foreach ( isset( $bloque['innerBlocks'] ) ? $bloque['innerBlocks'] : array() as $interno ) {
		if ( 'grivalmar/campo-formulario' !== $interno['blockName'] ) {
			continue;
		}

		$campo = grivalmar_contacto_campo_normalizado( (array) $interno['attrs'] );
		if ( null === $campo ) {
			continue;
		}

		$campo['nombre']            = grivalmar_contacto_nombre_libre( $campo['nombre'], $usados );
		$usados[ $campo['nombre'] ] = true;
		$campos[]                   = $campo;

		if ( count( $campos ) >= $limites['campos'] ) {
			break;
		}
	}

	return $campos;
}

/**
 * Un nombre que todavía no se usó en el formulario (nombre, nombre-2…).
 *
 * @param string $nombre Nombre pedido.
 * @param array  $usados Nombres ya usados (como claves).
 * @return string
 */
function grivalmar_contacto_nombre_libre( $nombre, $usados ) {
	$libre  = $nombre;
	$numero = 2;

	while ( isset( $usados[ $libre ] ) ) {
		$libre = $nombre . '-' . $numero;
		++$numero;
	}

	return $libre;
}

/*
 * -------------------------------------------------------------------------
 * Textos y opciones del formulario
 * -------------------------------------------------------------------------
 */

/**
 * Textos del formulario: los del bloque o, si están vacíos, los del tema.
 *
 * @param array $atributos Atributos del bloque grivalmar/formulario-contacto.
 * @return array Textos sin HTML.
 */
function grivalmar_contacto_textos( $atributos ) {
	$textos = array(
		'textoBoton'     => __( 'Enviar mensaje', 'grivalmar' ),
		'mensajeEnviado' => __( '¡Gracias! Recibimos tu mensaje y te contactaremos pronto.', 'grivalmar' ),
	);

	foreach ( $textos as $clave => $defecto ) {
		$propio = isset( $atributos[ $clave ] ) ? trim( wp_strip_all_tags( (string) $atributos[ $clave ] ) ) : '';

		if ( '' !== $propio ) {
			$textos[ $clave ] = html_entity_decode( $propio, ENT_QUOTES, 'UTF-8' );
		}
	}

	return $textos;
}

/**
 * Avisos de validación, en el idioma actual. Los usa el servidor y, por
 * data-mensajes, el script del formulario.
 *
 * @return array
 */
function grivalmar_contacto_avisos() {
	return array(
		'requerido'    => __( 'Completa este campo.', 'grivalmar' ),
		'opcion'       => __( 'Elige una opción.', 'grivalmar' ),
		'casilla'      => __( 'Marca esta casilla para continuar.', 'grivalmar' ),
		'correo'       => __( 'Escribe un correo válido, por ejemplo nombre@empresa.com.', 'grivalmar' ),
		'telefono'     => __( 'Escribe un teléfono válido: solo números, espacios y los signos + - ( ).', 'grivalmar' ),
		'numero'       => __( 'Escribe solo números, sin puntos ni espacios.', 'grivalmar' ),
		/* translators: %s: cantidad máxima de caracteres. */
		'largo'        => __( 'Puedes escribir hasta %s caracteres.', 'grivalmar' ),
		'verificacion' => __( 'Escribe el resultado de la operación, en números.', 'grivalmar' ),
		'incorrecto'   => __( 'El resultado no es correcto. Resuelve la nueva operación.', 'grivalmar' ),
		'vencido'      => __( 'La operación venció. Resuelve la nueva.', 'grivalmar' ),
		'revisar'      => __( 'Revisa los campos marcados.', 'grivalmar' ),
		'enviando'     => __( 'Enviando…', 'grivalmar' ),
		'error'        => __( 'No pudimos enviar tu mensaje. Inténtalo de nuevo en unos minutos.', 'grivalmar' ),
		'limite'       => __( 'Recibimos varios intentos seguidos desde tu conexión. Inténtalo de nuevo en unos minutos.', 'grivalmar' ),
	);
}

/**
 * Correo que recibe los mensajes: el del bloque o el de administración.
 *
 * @param array $atributos Atributos del bloque.
 * @return string
 */
function grivalmar_contacto_destino( $atributos ) {
	$propio = isset( $atributos['destinatario'] ) ? sanitize_email( (string) $atributos['destinatario'] ) : '';

	return is_email( $propio ) ? $propio : get_option( 'admin_email' );
}

/**
 * Huella de un formulario: identifica el bloque dentro de la página.
 *
 * Se calcula con sus atributos y los de sus campos, así el servidor
 * encuentra el mismo formulario aunque la página tenga más de uno.
 *
 * @param array $bloque Bloque leído (parse_blocks o $block->parsed_block).
 * @return string
 */
function grivalmar_contacto_huella( $bloque ) {
	$datos = array(
		'formulario' => isset( $bloque['attrs'] ) ? (array) $bloque['attrs'] : array(),
		'campos'     => array(),
	);

	foreach ( isset( $bloque['innerBlocks'] ) ? $bloque['innerBlocks'] : array() as $interno ) {
		$datos['campos'][] = isset( $interno['attrs'] ) ? (array) $interno['attrs'] : array();
	}

	return substr( md5( (string) wp_json_encode( $datos ) ), 0, 12 );
}

/**
 * Busca los formularios de un contenido, en orden.
 *
 * Entra en los grupos, columnas y demás, y en los patterns sincronizados
 * (core/block).
 *
 * @param array $bloques     Bloques de parse_blocks().
 * @param array $encontrados Cada formulario encontrado (el bloque leído).
 * @param int   $profundidad Patterns sincronizados abiertos (para no entrar en un ciclo).
 */
function grivalmar_contacto_recorrer( $bloques, &$encontrados, $profundidad = 0 ) {
	foreach ( $bloques as $bloque ) {
		if ( 'grivalmar/formulario-contacto' === $bloque['blockName'] ) {
			$encontrados[] = $bloque;
			continue;
		}

		if ( 'core/block' === $bloque['blockName'] && ! empty( $bloque['attrs']['ref'] ) && $profundidad < 5 ) {
			$sincronizado = get_post( (int) $bloque['attrs']['ref'] );

			if ( $sincronizado && 'wp_block' === $sincronizado->post_type ) {
				grivalmar_contacto_recorrer( parse_blocks( $sincronizado->post_content ), $encontrados, $profundidad + 1 );
			}
		}

		if ( ! empty( $bloque['innerBlocks'] ) ) {
			grivalmar_contacto_recorrer( $bloque['innerBlocks'], $encontrados, $profundidad );
		}
	}
}

/**
 * Formulario de una página, por su huella.
 *
 * @param WP_Post $post   Página donde está el formulario.
 * @param string  $huella Huella recibida.
 * @return array|null El bloque leído, o null si la página no tiene formulario.
 */
function grivalmar_contacto_bloque( $post, $huella ) {
	$encontrados = array();
	grivalmar_contacto_recorrer( parse_blocks( $post->post_content ), $encontrados );

	if ( empty( $encontrados ) ) {
		return null;
	}

	foreach ( $encontrados as $bloque ) {
		if ( grivalmar_contacto_huella( $bloque ) === $huella ) {
			return $bloque;
		}
	}

	// Si el formulario cambió desde que se cargó la página, se usa el primero.
	return $encontrados[0];
}

/*
 * -------------------------------------------------------------------------
 * Verificación: suma o resta
 * -------------------------------------------------------------------------
 */

/**
 * Firma de una operación: une el resultado, la hora y un valor al azar con la
 * clave secreta del sitio. Sin la clave no se puede fabricar una firma que
 * valga, ni cambiarle la hora.
 *
 * @param string $resultado Resultado de la operación.
 * @param string $hora      Hora en que se creó (segundos).
 * @param string $azar      Valor al azar.
 * @return string
 */
function grivalmar_contacto_firma( $resultado, $hora, $azar ) {
	return substr( wp_hash( $resultado . '|' . $hora . '|' . $azar . '|' . GRIVALMAR_CONTACTO_ACCION, 'nonce' ), 0, 32 );
}

/**
 * Crea una operación nueva: dos números del 1 al 9, sumados o restados (sin
 * resultados negativos).
 *
 * @return array 'operacion' (texto para mostrar) y 'token' ("hora.azar.firma").
 */
function grivalmar_contacto_nuevo_desafio() {
	$a = random_int( 1, 9 );
	$b = random_int( 1, 9 );

	if ( random_int( 0, 1 ) ) {
		$resultado = $a + $b;
		$operacion = $a . ' + ' . $b;
	} else {
		if ( $a < $b ) {
			list( $a, $b ) = array( $b, $a );
		}
		$resultado = $a - $b;
		$operacion = $a . ' − ' . $b;
	}

	$hora = (string) time();
	$azar = wp_generate_password( 10, false );

	return array(
		'operacion' => $operacion,
		'token'     => $hora . '.' . $azar . '.' . grivalmar_contacto_firma( (string) $resultado, $hora, $azar ),
	);
}

/**
 * Comprueba la respuesta a una operación.
 *
 * Cada operación sirve una sola vez (se marca como usada al comprobarla, salga
 * bien o mal) y vence a los `desafio_minutos`.
 *
 * @param string $token     Token recibido.
 * @param string $respuesta Respuesta escrita.
 * @return array 'estado' ('ok', 'incorrecto' o 'vencido') y 'segundos' desde
 *               que se creó la operación (solo si es 'ok').
 */
function grivalmar_contacto_verificar_desafio( $token, $respuesta ) {
	$partes  = explode( '.', (string) $token );
	$limites = grivalmar_contacto_limites();

	if ( 3 !== count( $partes ) || ! ctype_digit( $partes[0] ) || ! preg_match( '/^[A-Za-z0-9]{10}$/', $partes[1] ) ) {
		return array( 'estado' => 'vencido' );
	}

	$segundos = time() - (int) $partes[0];
	if ( $segundos < 0 || $segundos > $limites['desafio_minutos'] * MINUTE_IN_SECONDS ) {
		return array( 'estado' => 'vencido' );
	}

	$usado = 'grivalmar_desafio_' . substr( md5( $token ), 0, 24 );
	if ( get_transient( $usado ) ) {
		return array( 'estado' => 'vencido' );
	}
	set_transient( $usado, 1, $limites['desafio_minutos'] * MINUTE_IN_SECONDS );

	if ( ! preg_match( '/^\d{1,3}$/', $respuesta ) ) {
		return array( 'estado' => 'incorrecto' );
	}

	$esperada = grivalmar_contacto_firma( (string) (int) $respuesta, $partes[0], $partes[1] );
	if ( ! hash_equals( $esperada, $partes[2] ) ) {
		return array( 'estado' => 'incorrecto' );
	}

	return array(
		'estado'   => 'ok',
		'segundos' => $segundos,
	);
}

/**
 * Ruta REST para pedir una operación nueva. La usa view.js cuando la de la
 * página es vieja (por ejemplo, si la página estaba guardada en caché) y
 * después de cada envío.
 */
function grivalmar_contacto_registrar_ruta() {
	register_rest_route(
		'grivalmar/v1',
		'/contacto/desafio',
		array(
			'methods'             => WP_REST_Server::READABLE,
			'permission_callback' => '__return_true',
			'callback'            => static function () {
				$respuesta = new WP_REST_Response( grivalmar_contacto_nuevo_desafio() );
				$respuesta->header( 'Cache-Control', 'no-store, max-age=0' );

				return $respuesta;
			},
		)
	);
}
add_action( 'rest_api_init', 'grivalmar_contacto_registrar_ruta' );

/*
 * -------------------------------------------------------------------------
 * Recepción del envío
 * -------------------------------------------------------------------------
 */

/**
 * Responde al navegador y termina.
 *
 * Con JavaScript, JSON. Sin él, vuelve a la página con ?contacto=<código> y
 * el formulario a la vista.
 *
 * @param bool         $ok      Si salió bien.
 * @param string       $codigo  Código del aviso (enviado, revisar, verificacion, limite, error).
 * @param string       $mensaje Texto para la persona.
 * @param bool         $ajax    Si el envío vino de JavaScript.
 * @param WP_Post|null $post    Página del formulario.
 * @param string       $huella  Huella del formulario.
 * @param array        $extra   Datos para el script: 'errores' por campo y 'desafio' nuevo.
 */
function grivalmar_contacto_responder( $ok, $codigo, $mensaje, $ajax, $post, $huella, $extra = array() ) {
	if ( $ajax ) {
		$datos = array_merge( array( 'mensaje' => $mensaje ), $extra );

		if ( $ok ) {
			wp_send_json_success( $datos );
		}

		wp_send_json_error( $datos, 400 );
	}

	$url = $post ? get_permalink( $post ) : home_url( '/' );
	$url = add_query_arg( 'contacto', $codigo, $url );

	wp_safe_redirect( $url . '#formulario-' . $huella, 303 );
	exit;
}

/**
 * Limpia un texto recibido: sin etiquetas HTML, sin caracteres de control ni
 * invisibles y, salvo en los textos largos, sin saltos de línea.
 *
 * @param mixed $valor      Valor recibido (ya sin barras).
 * @param bool  $multilinea Si conserva los saltos de línea.
 * @return string
 */
function grivalmar_contacto_limpiar( $valor, $multilinea = false ) {
	if ( ! is_string( $valor ) ) {
		return '';
	}

	$valor = $multilinea ? sanitize_textarea_field( $valor ) : sanitize_text_field( $valor );

	// Caracteres de control e invisibles que sanitize_* deja pasar.
	$permitidos = $multilinea ? '\x{0009}\x{000A}' : '';
	$valor      = preg_replace( '/[^\P{C}' . $permitidos . ']/u', '', $valor );

	return trim( (string) $valor );
}

/**
 * Valor de un campo suelto del envío (los ocultos y la verificación).
 *
 * @param string $nombre Nombre del campo.
 * @return string
 */
function grivalmar_contacto_recibido( $nombre ) {
	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- Formulario público: se protege con la operación firmada, el campo trampa y el límite por conexión (ver el encabezado).
	return isset( $_POST[ $nombre ] ) ? grivalmar_contacto_limpiar( wp_unslash( $_POST[ $nombre ] ) ) : '';
}

/**
 * Valores de los campos del formulario, limpios según su tipo. Solo se leen
 * los campos que tiene el bloque: lo demás que llegue se ignora.
 *
 * @param array[] $campos Campos normalizados.
 * @return array Valor por nombre de campo.
 */
function grivalmar_contacto_valores( $campos ) {
	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- Ver grivalmar_contacto_recibido().
	$recibidos = isset( $_POST['campos'] ) && is_array( $_POST['campos'] ) ? wp_unslash( $_POST['campos'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Se limpia campo por campo abajo.
	$valores   = array();

	foreach ( $campos as $campo ) {
		$crudo = isset( $recibidos[ $campo['nombre'] ] ) ? $recibidos[ $campo['nombre'] ] : '';

		if ( 'casilla' === $campo['tipo'] ) {
			$valores[ $campo['nombre'] ] = '1' === $crudo ? '1' : '';
		} else {
			$valores[ $campo['nombre'] ] = grivalmar_contacto_limpiar( $crudo, 'textoLargo' === $campo['tipo'] );
		}
	}

	return $valores;
}

/**
 * Aviso de un campo según su tipo, o '' si está bien.
 *
 * @param array  $campo  Campo normalizado.
 * @param string $valor  Valor limpio.
 * @param array  $avisos Avisos traducidos.
 * @return string
 */
function grivalmar_contacto_validar_campo( $campo, $valor, $avisos ) {
	if ( 'casilla' === $campo['tipo'] ) {
		return $campo['obligatorio'] && '1' !== $valor ? $avisos['casilla'] : '';
	}

	if ( '' === $valor ) {
		if ( ! $campo['obligatorio'] ) {
			return '';
		}

		return 'lista' === $campo['tipo'] ? $avisos['opcion'] : $avisos['requerido'];
	}

	if ( $campo['maximo'] && mb_strlen( $valor ) > $campo['maximo'] ) {
		return sprintf( $avisos['largo'], number_format_i18n( $campo['maximo'] ) );
	}

	switch ( $campo['tipo'] ) {
		case 'correo':
			return is_email( $valor ) && preg_match( GRIVALMAR_CONTACTO_CORREO, $valor ) ? '' : $avisos['correo'];

		case 'telefono':
			$limites = grivalmar_contacto_limites();
			$digitos = preg_replace( '/\D/', '', $valor );

			return preg_match( GRIVALMAR_CONTACTO_TELEFONO, $valor ) && strlen( $digitos ) >= $limites['telefono_digitos'] ? '' : $avisos['telefono'];

		case 'numero':
			return ctype_digit( $valor ) ? '' : $avisos['numero'];

		case 'lista':
			return in_array( $valor, $campo['opciones'], true ) ? '' : $avisos['opcion'];
	}

	return '';
}

/**
 * Recibe un envío del formulario de contacto.
 */
function grivalmar_contacto_recibir() {
	$ajax   = '' !== grivalmar_contacto_recibido( 'ajax' );
	$huella = sanitize_key( grivalmar_contacto_recibido( 'formulario' ) );
	$post   = get_post( absint( grivalmar_contacto_recibido( 'pagina' ) ) );

	if ( ! $post || 'publish' !== get_post_status( $post ) || ! is_post_type_viewable( $post->post_type ) ) {
		$post = null;
	}

	$bloque = $post ? grivalmar_contacto_bloque( $post, $huella ) : null;

	// Los avisos salen en el idioma de la página del formulario.
	if ( $post && function_exists( 'grivalmar_locale_de_idioma' ) ) {
		switch_to_locale( grivalmar_locale_de_idioma( grivalmar_idioma_de_post( $post ) ) );
	}

	$avisos = grivalmar_contacto_avisos();

	if ( null === $bloque ) {
		grivalmar_contacto_responder( false, 'error', $avisos['error'], $ajax, $post, $huella );
	}

	$atributos = (array) $bloque['attrs'];
	$textos    = grivalmar_contacto_textos( $atributos );
	$limites   = grivalmar_contacto_limites();

	// Campo trampa lleno: es un robot. Se le responde como si hubiera salido
	// bien, y no se hace nada.
	if ( '' !== grivalmar_contacto_recibido( 'sitio_web' ) ) {
		grivalmar_contacto_responder( true, 'enviado', $textos['mensajeEnviado'], $ajax, $post, $huella );
	}

	// Límite de intentos por conexión (la IP se guarda solo como huella).
	// Cuentan los envíos y las operaciones mal resueltas.
	$ip       = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$clave    = 'grivalmar_contacto_' . substr( wp_hash( $ip ), 0, 20 );
	$intentos = (int) get_transient( $clave );
	$sumar    = static function () use ( $clave, $intentos, $limites ) {
		set_transient( $clave, $intentos + 1, $limites['minutos'] * MINUTE_IN_SECONDS );
	};

	if ( $intentos >= $limites['envios'] ) {
		grivalmar_contacto_responder( false, 'limite', $avisos['limite'], $ajax, $post, $huella );
	}

	$campos  = grivalmar_contacto_campos_del_bloque( $bloque );
	$valores = grivalmar_contacto_valores( $campos );
	$errores = array();

	foreach ( $campos as $campo ) {
		$aviso = grivalmar_contacto_validar_campo( $campo, $valores[ $campo['nombre'] ], $avisos );

		if ( '' !== $aviso ) {
			$errores[ $campo['nombre'] ] = $aviso;
		}
	}

	// La operación se comprueba aunque haya otros errores: así se marca como
	// usada y la persona recibe una nueva junto con los avisos.
	$respuesta = grivalmar_contacto_recibido( 'verificacion' );

	if ( '' === $respuesta ) {
		$errores['verificacion'] = $avisos['verificacion'];
		$desafio                 = array( 'estado' => 'sin respuesta' );
	} else {
		$desafio = grivalmar_contacto_verificar_desafio( grivalmar_contacto_recibido( 'desafio' ), $respuesta );

		if ( 'ok' !== $desafio['estado'] ) {
			$errores['verificacion'] = 'vencido' === $desafio['estado'] ? $avisos['vencido'] : $avisos['incorrecto'];

			if ( 'incorrecto' === $desafio['estado'] ) {
				$sumar();
			}
		}
	}

	if ( ! empty( $errores ) ) {
		$nuevo  = 'sin respuesta' === $desafio['estado'] ? array() : array( 'desafio' => grivalmar_contacto_nuevo_desafio() );
		$codigo = isset( $errores['verificacion'] ) && 1 === count( $errores ) ? 'verificacion' : 'revisar';

		grivalmar_contacto_responder( false, $codigo, $avisos['revisar'], $ajax, $post, $huella, array_merge( array( 'errores' => $errores ), $nuevo ) );
	}

	// Demasiado rápido para una persona (operación resuelta y formulario
	// completo en menos de unos segundos): se responde como si hubiera salido
	// bien, y no se hace nada.
	if ( $desafio['segundos'] < $limites['segundos_minimos'] ) {
		grivalmar_contacto_responder( true, 'enviado', $textos['mensajeEnviado'], $ajax, $post, $huella, array( 'desafio' => grivalmar_contacto_nuevo_desafio() ) );
	}

	$sumar();

	$envio = array(
		'campos'  => $campos,
		'valores' => $valores,
		'idioma'  => grivalmar_idioma_de_post( $post ),
		'destino' => grivalmar_contacto_destino( $atributos ),
		'post'    => $post,
	);

	// Primero la copia: si el correo falla, el mensaje queda guardado.
	$id      = grivalmar_contacto_guardar( $envio );
	$enviado = grivalmar_contacto_enviar_correo( $envio );

	if ( $id ) {
		update_post_meta( $id, '_grivalmar_enviado', $enviado ? 1 : 0 );
	}

	$nuevo = array( 'desafio' => grivalmar_contacto_nuevo_desafio() );

	if ( $enviado || $id ) {
		grivalmar_contacto_responder( true, 'enviado', $textos['mensajeEnviado'], $ajax, $post, $huella, $nuevo );
	}

	grivalmar_contacto_responder( false, 'error', $avisos['error'], $ajax, $post, $huella, $nuevo );
}
add_action( 'admin_post_nopriv_' . GRIVALMAR_CONTACTO_ACCION, 'grivalmar_contacto_recibir' );
add_action( 'admin_post_' . GRIVALMAR_CONTACTO_ACCION, 'grivalmar_contacto_recibir' );

/**
 * Aviso que muestra el formulario al volver de un envío sin JavaScript.
 *
 * @param string $codigo Código de ?contacto=.
 * @param array  $textos Textos del formulario.
 * @return array 'texto' y 'tipo' ('exito' o 'error'); vacío si no hay aviso.
 */
function grivalmar_contacto_aviso_de_codigo( $codigo, $textos ) {
	$avisos = grivalmar_contacto_avisos();
	$mapa   = array(
		'enviado'      => array( $textos['mensajeEnviado'], 'exito' ),
		'revisar'      => array( $avisos['revisar'], 'error' ),
		'verificacion' => array( $avisos['incorrecto'], 'error' ),
		'limite'       => array( $avisos['limite'], 'error' ),
		'error'        => array( $avisos['error'], 'error' ),
	);

	if ( ! isset( $mapa[ $codigo ] ) ) {
		return array();
	}

	return array(
		'texto' => $mapa[ $codigo ][0],
		'tipo'  => $mapa[ $codigo ][1],
	);
}

/*
 * -------------------------------------------------------------------------
 * Correo y copia
 * -------------------------------------------------------------------------
 */

/**
 * Valor de un campo para leer: "Sí"/"No" en las casillas y "(sin completar)"
 * si quedó vacío.
 *
 * @param array  $campo Campo normalizado.
 * @param string $valor Valor limpio.
 * @return string
 */
function grivalmar_contacto_valor_legible( $campo, $valor ) {
	if ( 'casilla' === $campo['tipo'] ) {
		return '1' === $valor ? __( 'Sí', 'grivalmar' ) : __( 'No', 'grivalmar' );
	}

	return '' !== $valor ? $valor : __( '(sin completar)', 'grivalmar' );
}

/**
 * Datos que sirven de resumen de un envío: el primer correo (para responder),
 * el primer texto corto (suele ser el nombre), la primera lista (suele ser el
 * tipo de consulta) y el primer texto largo (el mensaje).
 *
 * @param array $envio Envío ('campos' y 'valores').
 * @return array 'correo', 'nombre', 'tipo' y 'mensaje' (pueden quedar vacíos).
 */
function grivalmar_contacto_resumen( $envio ) {
	$resumen = array(
		'correo'  => '',
		'nombre'  => '',
		'tipo'    => '',
		'mensaje' => '',
	);
	$claves  = array(
		'correo'     => 'correo',
		'texto'      => 'nombre',
		'lista'      => 'tipo',
		'textoLargo' => 'mensaje',
	);

	foreach ( $envio['campos'] as $campo ) {
		$valor = $envio['valores'][ $campo['nombre'] ];

		if ( isset( $claves[ $campo['tipo'] ] ) && '' === $resumen[ $claves[ $campo['tipo'] ] ] && '' !== $valor ) {
			$resumen[ $claves[ $campo['tipo'] ] ] = $valor;
		}
	}

	return $resumen;
}

/**
 * Envía el mensaje por correo, con las etiquetas del formulario.
 *
 * Responder al correo le contesta a la persona (Reply-To: el primer campo de
 * correo). Los textos propios del correo salen en el idioma principal del
 * sitio; las etiquetas, como están en el formulario.
 *
 * @param array $envio Envío ('campos', 'valores', 'idioma', 'destino' y 'post').
 * @return bool Si WordPress pudo enviarlo.
 */
function grivalmar_contacto_enviar_correo( $envio ) {
	$cambio = function_exists( 'grivalmar_locale_del_sitio' ) && switch_to_locale( grivalmar_locale_del_sitio() );

	$resumen = grivalmar_contacto_resumen( $envio );
	$sitio   = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
	$asunto  = sprintf(
		/* translators: 1: nombre del sitio, 2: tipo de consulta, 3: nombre de la persona. */
		__( '[%1$s] %2$s: %3$s', 'grivalmar' ),
		$sitio,
		'' !== $resumen['tipo'] ? $resumen['tipo'] : __( 'Nuevo mensaje', 'grivalmar' ),
		'' !== $resumen['nombre'] ? $resumen['nombre'] : __( 'formulario de contacto', 'grivalmar' )
	);

	$lineas = array( __( 'Nuevo mensaje desde el formulario de contacto.', 'grivalmar' ), '' );
	$largos = array();

	foreach ( $envio['campos'] as $campo ) {
		$etiqueta = '' !== $campo['etiqueta'] ? $campo['etiqueta'] : $campo['nombre'];
		$valor    = grivalmar_contacto_valor_legible( $campo, $envio['valores'][ $campo['nombre'] ] );

		// Los textos largos van al final, cada uno con su título.
		if ( 'textoLargo' === $campo['tipo'] ) {
			$largos[] = '';
			$largos[] = $etiqueta . ':';
			$largos[] = $valor;
		} else {
			$lineas[] = $etiqueta . ': ' . $valor;
		}
	}

	$lineas[] = '';
	/* translators: %s: código del idioma de la página (ES, EN…). */
	$lineas[] = sprintf( __( 'Idioma de la página: %s', 'grivalmar' ), strtoupper( $envio['idioma'] ) );
	/* translators: %s: dirección de la página. */
	$lineas[] = sprintf( __( 'Página: %s', 'grivalmar' ), get_permalink( $envio['post'] ) );
	$lineas   = array_merge( $lineas, $largos );

	$cabeceras = array( 'Content-Type: text/plain; charset=UTF-8' );

	if ( '' !== $resumen['correo'] ) {
		// Sin comillas, comas, ángulos ni dos puntos, para no romper la cabecera.
		$nombre      = trim( str_replace( array( '"', '<', '>', ',', ';', ':' ), '', $resumen['nombre'] ) );
		$cabeceras[] = 'Reply-To: ' . ( '' !== $nombre ? $nombre . ' ' : '' ) . '<' . $resumen['correo'] . '>';
	}

	$enviado = wp_mail( $envio['destino'], $asunto, implode( "\n", $lineas ) . "\n", $cabeceras );

	if ( $cambio ) {
		restore_previous_locale();
	}

	return (bool) $enviado;
}

/**
 * Guarda una copia privada del mensaje en "Mensajes".
 *
 * Cada campo queda en su propio dato (`_grivalmar_campo_<nombre>`) y, además,
 * todos juntos con su etiqueta y su tipo en `_grivalmar_campos`, para
 * mostrarlos en orden aunque el formulario cambie después.
 *
 * @param array $envio Envío ('campos', 'valores', 'idioma', 'destino' y 'post').
 * @return int ID del mensaje guardado (0 si no se pudo).
 */
function grivalmar_contacto_guardar( $envio ) {
	$resumen = grivalmar_contacto_resumen( $envio );
	$titulo  = implode( ' · ', array_filter( array( $resumen['nombre'], $resumen['tipo'] ) ) );
	$meta    = array(
		'_grivalmar_campos'  => array(),
		'_grivalmar_correo'  => $resumen['correo'],
		'_grivalmar_idioma'  => $envio['idioma'],
		'_grivalmar_pagina'  => $envio['post']->ID,
		'_grivalmar_destino' => $envio['destino'],
		'_grivalmar_enviado' => 0,
	);

	foreach ( $envio['campos'] as $campo ) {
		$valor = $envio['valores'][ $campo['nombre'] ];

		$meta['_grivalmar_campos'][] = array(
			'nombre'   => $campo['nombre'],
			'etiqueta' => $campo['etiqueta'],
			'tipo'     => $campo['tipo'],
			'valor'    => $valor,
		);

		$meta[ '_grivalmar_campo_' . $campo['nombre'] ] = $valor;
	}

	$id = wp_insert_post(
		array(
			'post_type'    => GRIVALMAR_TIPO_MENSAJE,
			'post_status'  => 'private',
			'post_author'  => 0,
			'post_title'   => '' !== $titulo ? $titulo : __( 'Mensaje', 'grivalmar' ),
			'post_content' => $resumen['mensaje'],
			'meta_input'   => $meta,
		),
		true
	);

	return is_wp_error( $id ) ? 0 : (int) $id;
}

/*
 * -------------------------------------------------------------------------
 * "Mensajes" en el escritorio
 * -------------------------------------------------------------------------
 */

/**
 * Registra "Mensajes": privado, sin página pública, solo para administradores.
 */
function grivalmar_contacto_registrar_mensajes() {
	$administrar = 'manage_options';

	register_post_type(
		GRIVALMAR_TIPO_MENSAJE,
		array(
			'labels'              => array(
				'name'               => __( 'Mensajes', 'grivalmar' ),
				'singular_name'      => __( 'Mensaje', 'grivalmar' ),
				'menu_name'          => __( 'Mensajes', 'grivalmar' ),
				'all_items'          => __( 'Todos los mensajes', 'grivalmar' ),
				'edit_item'          => __( 'Mensaje', 'grivalmar' ),
				'search_items'       => __( 'Buscar mensajes', 'grivalmar' ),
				'not_found'          => __( 'Todavía no llegó ningún mensaje.', 'grivalmar' ),
				'not_found_in_trash' => __( 'No hay mensajes en la papelera.', 'grivalmar' ),
			),
			'description'         => __( 'Copia de los mensajes del formulario de contacto.', 'grivalmar' ),
			'public'              => false,
			'publicly_queryable'  => false,
			'exclude_from_search' => true,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_nav_menus'   => false,
			'show_in_admin_bar'   => false,
			'show_in_rest'        => false,
			'rewrite'             => false,
			'query_var'           => false,
			'menu_position'       => 26,
			'menu_icon'           => 'dashicons-email-alt',
			'supports'            => array( 'title' ),
			'map_meta_cap'        => false,
			'capabilities'        => array(
				'edit_post'              => $administrar,
				'read_post'              => $administrar,
				'delete_post'            => $administrar,
				'edit_posts'             => $administrar,
				'edit_others_posts'      => $administrar,
				'edit_private_posts'     => $administrar,
				'edit_published_posts'   => $administrar,
				'delete_posts'           => $administrar,
				'delete_others_posts'    => $administrar,
				'delete_private_posts'   => $administrar,
				'delete_published_posts' => $administrar,
				'read_private_posts'     => $administrar,
				'publish_posts'          => 'do_not_allow',
				'create_posts'           => 'do_not_allow',
			),
		)
	);
}
add_action( 'init', 'grivalmar_contacto_registrar_mensajes' );

/**
 * Columnas de la lista de mensajes.
 *
 * @param array $columnas Columnas de WordPress.
 * @return array
 */
function grivalmar_contacto_columnas( $columnas ) {
	return array(
		'cb'                => $columnas['cb'],
		'title'             => __( 'Nombre y tipo de consulta', 'grivalmar' ),
		'grivalmar_correo'  => __( 'Correo', 'grivalmar' ),
		'grivalmar_enviado' => __( 'Correo enviado', 'grivalmar' ),
		'date'              => $columnas['date'],
	);
}
add_filter( 'manage_' . GRIVALMAR_TIPO_MENSAJE . '_posts_columns', 'grivalmar_contacto_columnas' );

/**
 * Contenido de las columnas propias.
 *
 * @param string $columna Columna.
 * @param int    $post_id Mensaje.
 */
function grivalmar_contacto_columna( $columna, $post_id ) {
	if ( 'grivalmar_correo' === $columna ) {
		$correo = (string) get_post_meta( $post_id, '_grivalmar_correo', true );
		printf( '<a href="%1$s">%2$s</a>', esc_url( 'mailto:' . $correo ), esc_html( $correo ) );
	} elseif ( 'grivalmar_enviado' === $columna ) {
		echo get_post_meta( $post_id, '_grivalmar_enviado', true ) ? esc_html__( 'Sí', 'grivalmar' ) : esc_html__( 'No (solo guardado aquí)', 'grivalmar' );
	}
}
add_action( 'manage_' . GRIVALMAR_TIPO_MENSAJE . '_posts_custom_column', 'grivalmar_contacto_columna', 10, 2 );

/**
 * Caja con los datos del mensaje en su pantalla.
 */
function grivalmar_contacto_caja() {
	add_meta_box( 'grivalmar-mensaje', __( 'Datos del mensaje', 'grivalmar' ), 'grivalmar_contacto_imprimir_caja', GRIVALMAR_TIPO_MENSAJE, 'normal', 'high' );
}
add_action( 'add_meta_boxes_' . GRIVALMAR_TIPO_MENSAJE, 'grivalmar_contacto_caja' );

/**
 * Imprime los datos del mensaje (solo lectura): cada campo con la etiqueta
 * que tenía al enviarse, y después la página, el idioma y el envío.
 *
 * @param WP_Post $post Mensaje.
 */
function grivalmar_contacto_imprimir_caja( $post ) {
	$dato   = static function ( $clave ) use ( $post ) {
		return get_post_meta( $post->ID, '_grivalmar_' . $clave, true );
	};
	$pagina = (int) $dato( 'pagina' );
	$filas  = array();
	$campos = $dato( 'campos' );

	if ( is_array( $campos ) ) {
		foreach ( $campos as $campo ) {
			$valor = grivalmar_contacto_valor_legible( $campo, (string) $campo['valor'] );

			if ( 'correo' === $campo['tipo'] && '' !== $campo['valor'] ) {
				$html = sprintf( '<a href="%1$s">%2$s</a>', esc_url( 'mailto:' . $campo['valor'] ), esc_html( $valor ) );
			} else {
				$html = nl2br( esc_html( $valor ) );
			}

			$filas[] = array( '' !== $campo['etiqueta'] ? $campo['etiqueta'] : $campo['nombre'], $html );
		}
	} else {
		// Mensajes de la primera versión del formulario (campos fijos).
		foreach ( array(
			'nombre'   => __( 'Nombre y apellido', 'grivalmar' ),
			'empresa'  => __( 'Empresa', 'grivalmar' ),
			'correo'   => __( 'Correo electrónico', 'grivalmar' ),
			'telefono' => __( 'Teléfono', 'grivalmar' ),
			'tipo'     => __( 'Tipo de consulta', 'grivalmar' ),
		) as $clave => $etiqueta ) {
			$filas[] = array( $etiqueta, esc_html( (string) $dato( $clave ) ) );
		}
		$filas[] = array( __( 'Mensaje', 'grivalmar' ), nl2br( esc_html( $post->post_content ) ) );
	}

	$filas[] = array( __( 'Idioma de la página', 'grivalmar' ), esc_html( strtoupper( (string) $dato( 'idioma' ) ) ) );
	$filas[] = array( __( 'Página', 'grivalmar' ), $pagina ? sprintf( '<a href="%1$s">%2$s</a>', esc_url( get_permalink( $pagina ) ), esc_html( get_the_title( $pagina ) ) ) : '' );
	$filas[] = array( __( 'Enviado a', 'grivalmar' ), esc_html( (string) $dato( 'destino' ) ) );
	$filas[] = array( __( 'Correo enviado', 'grivalmar' ), $dato( 'enviado' ) ? esc_html__( 'Sí', 'grivalmar' ) : esc_html__( 'No (solo guardado aquí)', 'grivalmar' ) );
	?>
	<table class="form-table" role="presentation">
		<?php foreach ( $filas as $fila ) : ?>
			<tr>
				<th scope="row"><?php echo esc_html( $fila[0] ); ?></th>
				<td><?php echo $fila[1]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escapado al armar $filas. ?></td>
			</tr>
		<?php endforeach; ?>
	</table>
	<?php
}
