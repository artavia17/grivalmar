<?php
/**
 * Aviso de cookies (09/12/2026, pedido del usuario; elegido: "tarjeta
 * flotante abajo", "aceptar, rechazar y configurar" y una página "Política
 * de cookies" con un texto base).
 *
 * - La tarjeta se imprime al abrir el <body> (wp_body_open), oculta: la
 *   muestra src/cookies/index.js si la persona todavía no eligió. Sin
 *   JavaScript no aparece (y tampoco corre ningún script opcional).
 * - La elección se guarda en la cookie grivalmar_cookies (necesaria),
 *   GRIVALMAR_COOKIES_DURACION segundos (6 meses).
 * - Categorías: necesarias (siempre activas), análisis y marketing. Hoy el
 *   sitio no usa cookies de análisis ni de marketing; quedan listas para
 *   cuando se agreguen:
 *   - en el HTML, un <script type="text/plain" data-grivalmar-cookies="analitica">
 *     solo se ejecuta si la persona aceptó esa categoría;
 *   - en PHP, grivalmar_cookies_permitidas( 'analitica' ) dice si se puede
 *     imprimir un script;
 *   - en JavaScript, el evento grivalmar:cookies y
 *     window.grivalmarCookies.permitidas( 'analitica' ); si hay gtag(), se
 *     actualiza el modo de consentimiento de Google.
 * - Cualquier enlace a #configurar-cookies vuelve a abrir la tarjeta con las
 *   preferencias (lo usan el pie y la página Política de cookies).
 *
 * @package Grivalmar
 */

defined( 'ABSPATH' ) || exit;

/**
 * Nombre de la cookie con la elección.
 */
const GRIVALMAR_COOKIES_NOMBRE = 'grivalmar_cookies';

/**
 * Cuánto dura la elección: 6 meses.
 */
const GRIVALMAR_COOKIES_DURACION = 182 * DAY_IN_SECONDS;

/**
 * Categorías que se pueden aceptar o rechazar.
 */
const GRIVALMAR_COOKIES_CATEGORIAS = array( 'analitica', 'marketing' );

/**
 * Si la persona aceptó una categoría (para imprimir scripts desde PHP).
 *
 * @param string $categoria analitica o marketing (necesarias: siempre).
 * @return bool
 */
function grivalmar_cookies_permitidas( $categoria ) {
	if ( 'necesarias' === $categoria ) {
		return true;
	}

	if ( empty( $_COOKIE[ GRIVALMAR_COOKIES_NOMBRE ] ) ) {
		return false;
	}

	$eleccion = json_decode( sanitize_text_field( wp_unslash( $_COOKIE[ GRIVALMAR_COOKIES_NOMBRE ] ) ), true );

	return is_array( $eleccion ) && ! empty( $eleccion[ $categoria ] );
}

/**
 * Dirección de la página Política de cookies, en el idioma actual.
 *
 * @return string
 */
function grivalmar_url_politica_cookies() {
	return _x( '/politica-de-cookies/', 'Dirección de la página Política de cookies', 'grivalmar' );
}

/**
 * Registra el script y el CSS del aviso (build/cookies/).
 */
function grivalmar_cookies_registrar() {
	$cookies = '/build/cookies/index';
	if ( ! file_exists( GRIVALMAR_DIR . $cookies . '.asset.php' ) ) {
		return; // Todavía no se corrió `npm run build`.
	}
	$asset = require GRIVALMAR_DIR . $cookies . '.asset.php';

	wp_register_script(
		'grivalmar-cookies',
		GRIVALMAR_URI . $cookies . '.js',
		$asset['dependencies'],
		$asset['version'],
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
	wp_register_style( 'grivalmar-cookies', GRIVALMAR_URI . $cookies . '.css', array(), $asset['version'] );
}
add_action( 'init', 'grivalmar_cookies_registrar' );

/**
 * Encola el script y el CSS del aviso en todas las páginas del sitio (el
 * CSS va en el <head>, así la tarjeta nunca aparece sin estilo).
 */
function grivalmar_cookies_encolar() {
	wp_enqueue_script( 'grivalmar-cookies' );
	wp_enqueue_style( 'grivalmar-cookies' );
}
add_action( 'wp_enqueue_scripts', 'grivalmar_cookies_encolar' );

/**
 * Imprime la tarjeta (oculta) al abrir el <body>, primero en el orden del
 * teclado.
 */
function grivalmar_cookies_aviso() {
	if ( is_admin() || ! wp_script_is( 'grivalmar-cookies', 'registered' ) ) {
		return;
	}

	$categorias = array(
		'necesarias' => array(
			__( 'Necesarias', 'grivalmar' ),
			__( 'Guardan el idioma que elegiste y tu elección sobre las cookies. Sin ellas el sitio no funciona bien.', 'grivalmar' ),
		),
		'analitica'  => array(
			__( 'Análisis', 'grivalmar' ),
			__( 'Nos dicen, de forma anónima, cuántas personas visitan el sitio y qué páginas usan, para mejorarlo.', 'grivalmar' ),
		),
		'marketing'  => array(
			__( 'Marketing', 'grivalmar' ),
			__( 'Permiten mostrarte contenido y anuncios relacionados con Grivalmar en otros sitios.', 'grivalmar' ),
		),
	);
	?>
	<div class="grivalmar-cookies" id="grivalmar-cookies" role="dialog" aria-modal="false" aria-labelledby="grivalmar-cookies-titulo" aria-describedby="grivalmar-cookies-texto" data-nombre="<?php echo esc_attr( GRIVALMAR_COOKIES_NOMBRE ); ?>" data-duracion="<?php echo esc_attr( (string) GRIVALMAR_COOKIES_DURACION ); ?>" hidden>
		<p class="grivalmar-cookies__titulo" id="grivalmar-cookies-titulo"><?php esc_html_e( 'Usamos cookies', 'grivalmar' ); ?></p>
		<p class="grivalmar-cookies__texto" id="grivalmar-cookies-texto">
			<?php esc_html_e( 'Usamos cookies necesarias para que el sitio funcione y, si nos das permiso, cookies de análisis y marketing para mejorarlo. Puedes cambiar tu elección cuando quieras.', 'grivalmar' ); ?>
			<a href="<?php echo esc_url( grivalmar_url_politica_cookies() ); ?>"><?php esc_html_e( 'Política de cookies', 'grivalmar' ); ?></a>
		</p>

		<form class="grivalmar-cookies__preferencias" id="grivalmar-cookies-preferencias" hidden>
			<fieldset>
				<legend class="screen-reader-text"><?php esc_html_e( 'Tipos de cookies', 'grivalmar' ); ?></legend>
				<?php foreach ( $categorias as $clave => $categoria ) : ?>
					<div class="grivalmar-cookies__categoria">
						<label class="grivalmar-cookies__interruptor">
							<span class="grivalmar-cookies__categoria-nombre"><?php echo esc_html( $categoria[0] ); ?></span>
							<?php if ( 'necesarias' === $clave ) : ?>
								<span class="grivalmar-cookies__siempre"><?php esc_html_e( 'Siempre activas', 'grivalmar' ); ?></span>
								<input type="checkbox" checked disabled>
							<?php else : ?>
								<input type="checkbox" name="<?php echo esc_attr( $clave ); ?>" value="1">
							<?php endif; ?>
						</label>
						<p class="grivalmar-cookies__descripcion"><?php echo esc_html( $categoria[1] ); ?></p>
					</div>
				<?php endforeach; ?>
			</fieldset>
		</form>

		<div class="grivalmar-cookies__botones">
			<button type="button" class="wp-element-button grivalmar-cookies__boton grivalmar-cookies__boton--contorno" data-accion="rechazar"><?php esc_html_e( 'Rechazar', 'grivalmar' ); ?></button>
			<button type="button" class="wp-element-button grivalmar-cookies__boton" data-accion="aceptar"><?php esc_html_e( 'Aceptar todas', 'grivalmar' ); ?></button>
			<button type="button" class="wp-element-button grivalmar-cookies__boton grivalmar-cookies__boton--contorno" data-accion="guardar" hidden><?php esc_html_e( 'Guardar mi elección', 'grivalmar' ); ?></button>
		</div>
		<button type="button" class="grivalmar-cookies__configurar" data-accion="configurar" aria-expanded="false" aria-controls="grivalmar-cookies-preferencias"><?php esc_html_e( 'Configurar', 'grivalmar' ); ?></button>
	</div>
	<?php
}
add_action( 'wp_body_open', 'grivalmar_cookies_aviso', 5 );
