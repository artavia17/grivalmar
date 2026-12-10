<?php
/**
 * Dirección de ingreso propia (09/12/2026, pedido del usuario: "remueve el
 * wp-admin para login y agrega otra URL").
 *
 * La dirección se guarda en la opción grivalmar_acceso (Ajustes → Generales
 * → "Dirección de ingreso al panel"), no en el código: los archivos del tema
 * se pueden leer en el servidor. Vacía, el ingreso vuelve a ser
 * /wp-login.php (para recuperarlo sin entrar: `wp option delete
 * grivalmar_acceso` con WP-CLI, o cambiar de tema).
 *
 * Con una dirección elegida, para quien no inició sesión:
 * - /<dirección>/ muestra el formulario de ingreso de WordPress (wp-login.php
 *   se carga ahí mismo, sin redirigir: la barra del navegador muestra la
 *   dirección propia);
 * - /wp-login.php y /wp-admin/ (salvo admin-ajax.php y admin-post.php, que
 *   usan el formulario de contacto y los plugins) llevan a la página 404;
 * - /login, /admin y /dashboard ya no redirigen al ingreso;
 * - todos los enlaces que WordPress arma hacia wp-login.php (cerrar sesión,
 *   recuperar la contraseña, los correos de restablecimiento, la sesión
 *   vencida del editor) usan la dirección propia.
 * Con la sesión iniciada, wp-admin funciona como siempre.
 *
 * @package Grivalmar
 */

defined( 'ABSPATH' ) || exit;

/**
 * Direcciones que no se pueden usar como ingreso.
 */
const GRIVALMAR_ACCESO_RESERVADAS = array( 'wp-admin', 'wp-login', 'wp-login-php', 'login', 'admin', 'dashboard', 'wp-content', 'wp-includes', 'wp-json', 'en' );

/**
 * La dirección de ingreso elegida (slug), o cadena vacía si no hay.
 *
 * @return string
 */
function grivalmar_acceso_slug() {
	$slug = sanitize_title( (string) get_option( 'grivalmar_acceso', '' ) );

	return in_array( $slug, GRIVALMAR_ACCESO_RESERVADAS, true ) ? '' : $slug;
}

/**
 * URL de ingreso, con la consulta que se le pase.
 *
 * Usa la dirección del sitio sin el prefijo de idioma (get_option, no
 * home_url, que en inglés agrega /en/).
 *
 * @param string $consulta Consulta (sin ?), opcional.
 * @return string
 */
function grivalmar_acceso_url( $consulta = '' ) {
	$url = trailingslashit( (string) get_option( 'home' ) ) . grivalmar_acceso_slug() . '/';

	return '' !== $consulta ? $url . '?' . $consulta : $url;
}

/**
 * Ruta pedida, relativa a la raíz del sitio y sin barras a los costados.
 *
 * @return string
 */
function grivalmar_acceso_ruta_pedida() {
	$uri  = isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '';
	$ruta = (string) wp_parse_url( $uri, PHP_URL_PATH );
	$base = (string) wp_parse_url( (string) get_option( 'home' ), PHP_URL_PATH );

	if ( '' !== $base && 0 === strpos( $ruta, $base ) ) {
		$ruta = substr( $ruta, strlen( $base ) );
	}

	return trim( rawurldecode( $ruta ), '/' );
}

/**
 * Lleva a la página 404 del sitio y termina.
 */
function grivalmar_acceso_no_encontrado() {
	nocache_headers();
	wp_safe_redirect( trailingslashit( (string) get_option( 'home' ) ) . '404/' );
	exit;
}

/**
 * Atiende la dirección de ingreso y cierra wp-login.php y wp-admin a quien
 * no inició sesión. Corre en wp_loaded: antes de que wp-login.php y
 * wp-admin hagan nada (los dos cargan WordPress primero).
 */
function grivalmar_acceso_controlar() {
	global $pagenow, $error, $interim_login, $action, $user_login;

	$slug = grivalmar_acceso_slug();

	if ( '' === $slug || wp_doing_cron() || ( defined( 'WP_CLI' ) && WP_CLI ) ) {
		return;
	}

	// La dirección propia: el formulario de ingreso, ahí mismo.
	if ( grivalmar_acceso_ruta_pedida() === $slug ) {
		$pagenow = 'wp-login.php'; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- wp-login.php lo espera así.
		require_once ABSPATH . 'wp-login.php';
		exit;
	}

	if ( is_user_logged_in() ) {
		return;
	}

	// wp-login.php directo.
	if ( 'wp-login.php' === $pagenow ) {
		grivalmar_acceso_no_encontrado();
	}

	// wp-admin sin sesión (salvo lo que usan los visitantes).
	if ( is_admin() && ! wp_doing_ajax() && ! in_array( $pagenow, array( 'admin-post.php', 'admin-ajax.php' ), true ) ) {
		grivalmar_acceso_no_encontrado();
	}
}
add_action( 'wp_loaded', 'grivalmar_acceso_controlar', 1 );

/**
 * Cambia wp-login.php por la dirección propia en una URL (conserva la
 * consulta).
 *
 * @param string $url URL.
 * @return string
 */
function grivalmar_acceso_reemplazar( $url ) {
	if ( '' === grivalmar_acceso_slug() || false === strpos( (string) $url, 'wp-login.php' ) ) {
		return $url;
	}

	$consulta = (string) wp_parse_url( $url, PHP_URL_QUERY );

	return grivalmar_acceso_url( $consulta );
}

/**
 * site_url() y network_site_url(): formularios y enlaces de wp-login.php.
 *
 * @param string $url  URL.
 * @param string $ruta Ruta pedida.
 * @return string
 */
function grivalmar_acceso_filtrar_url_sitio( $url, $ruta ) {
	return false !== strpos( (string) $ruta, 'wp-login.php' ) ? grivalmar_acceso_reemplazar( $url ) : $url;
}
add_filter( 'site_url', 'grivalmar_acceso_filtrar_url_sitio', 10, 2 );
add_filter( 'network_site_url', 'grivalmar_acceso_filtrar_url_sitio', 10, 2 );

/**
 * Redirecciones hacia wp-login.php (también las relativas, como
 * "wp-login.php?checkemail=confirm").
 *
 * @param string $url URL de destino.
 * @return string
 */
function grivalmar_acceso_filtrar_redireccion( $url ) {
	return grivalmar_acceso_reemplazar( $url );
}
add_filter( 'wp_redirect', 'grivalmar_acceso_filtrar_redireccion' );

/**
 * /login, /admin y /dashboard ya no llevan al ingreso ni a wp-admin.
 */
function grivalmar_acceso_sin_atajos() {
	if ( '' !== grivalmar_acceso_slug() ) {
		remove_action( 'template_redirect', 'wp_redirect_admin_locations', 1000 );
	}
}
add_action( 'init', 'grivalmar_acceso_sin_atajos' );

/**
 * Campo "Dirección de ingreso al panel" en Ajustes → Generales.
 */
function grivalmar_acceso_ajuste() {
	register_setting(
		'general',
		'grivalmar_acceso',
		array(
			'type'              => 'string',
			'sanitize_callback' => 'grivalmar_acceso_sanitizar',
			'default'           => '',
			'show_in_rest'      => false,
		)
	);

	add_settings_field(
		'grivalmar_acceso',
		__( 'Dirección de ingreso al panel', 'grivalmar' ),
		'grivalmar_acceso_campo',
		'general',
		'default',
		array( 'label_for' => 'grivalmar_acceso' )
	);
}
add_action( 'admin_init', 'grivalmar_acceso_ajuste' );

/**
 * Limpia la dirección: solo letras, números y guiones, y nunca una
 * reservada (si lo es, queda la anterior).
 *
 * @param string $valor Valor enviado.
 * @return string
 */
function grivalmar_acceso_sanitizar( $valor ) {
	$slug = sanitize_title( (string) $valor );

	if ( in_array( $slug, GRIVALMAR_ACCESO_RESERVADAS, true ) ) {
		add_settings_error( 'grivalmar_acceso', 'grivalmar_acceso_reservada', __( 'Esa dirección de ingreso está reservada; se dejó la anterior.', 'grivalmar' ) );
		return (string) get_option( 'grivalmar_acceso', '' );
	}

	return $slug;
}

/**
 * Muestra el campo.
 */
function grivalmar_acceso_campo() {
	$base = trailingslashit( (string) get_option( 'home' ) );
	?>
	<code><?php echo esc_html( $base ); ?></code><input name="grivalmar_acceso" id="grivalmar_acceso" type="text" class="regular-text code" value="<?php echo esc_attr( (string) get_option( 'grivalmar_acceso', '' ) ); ?>" autocomplete="off"><code>/</code>
	<p class="description"><?php esc_html_e( 'Dirección para entrar al panel. Con una dirección, /wp-admin y /wp-login.php muestran la página 404 a quien no inició sesión: anótala antes de guardar. Vacía, se vuelve a entrar por /wp-login.php.', 'grivalmar' ); ?></p>
	<?php
}
