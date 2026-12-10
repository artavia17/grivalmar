<?php
/**
 * Title: Contacto (texto y formulario)
 * Slug: grivalmar/contacto
 * Categories: grivalmar, featured
 * Keywords: contacto, formulario, correo, teléfono, whatsapp, mensaje
 * Viewport Width: 1440
 * Description: Franja gris a todo el ancho con un título, un texto, un botón de WhatsApp y los datos de contacto, y al lado una tarjeta blanca con el formulario de contacto.
 *
 * Contenido de ejemplo tomado del diseño. Al insertarlo, todo se edita en la
 * página: los datos de contacto son párrafos con enlaces (mailto: y tel:), el
 * botón lleva a WhatsApp y el formulario (bloque "Formulario de contacto")
 * tiene un bloque "Campo de formulario" por campo (se agregan con el "+") y
 * el destino y el aviso de envío en la barra lateral. La tarjeta del formulario usa el
 * estilo "Panel", las Columnas el estilo "Texto y formulario" (apiladas con
 * el iPad parado) y los datos el estilo "Datos de contacto" (enlaces sin
 * subrayado). La sección se llama #contacto, para enlazarla desde el menú,
 * y la tarjeta del formulario #formulario (a donde llevan los botones que
 * precargan el formulario: ?tipo=alianza-comercial, por ejemplo; ver
 * grivalmar_url_contacto() en inc/contacto.php).
 * Relleno `seccion-fondo` arriba y abajo, como toda sección con fondo a todo
 * el ancho (ver "Ritmo entre secciones"), y sin margen arriba: va después de
 * la franja oscura de "Alianzas comerciales" y entre las dos no queda una
 * tira blanca.
 *
 * @package Grivalmar
 */

defined( 'ABSPATH' ) || exit;

/*
 * Formulario: el botón y el aviso, y un bloque "Campo de formulario" por
 * campo, con los textos escritos (así el editor los muestra en el idioma de la
 * página). Los nombres internos son fijos (nombreFijo): no cambian aunque se
 * cambie la etiqueta, así los mensajes de cualquier idioma se guardan con los
 * mismos nombres.
 */
$grivalmar_formulario = array(
	'textoBoton'     => __( 'Enviar mensaje', 'grivalmar' ),
	'mensajeEnviado' => __( '¡Gracias! Recibimos tu mensaje y te contactaremos pronto.', 'grivalmar' ),
);
$grivalmar_campos     = array(
	array(
		'tipo'          => 'texto',
		'etiqueta'      => __( 'Nombre y apellido', 'grivalmar' ),
		'nombre'        => 'nombre',
		'nombreFijo'    => true,
		'obligatorio'   => true,
		'autocompletar' => 'name',
	),
	array(
		'tipo'          => 'texto',
		'etiqueta'      => __( 'Empresa', 'grivalmar' ),
		'nombre'        => 'empresa',
		'nombreFijo'    => true,
		'autocompletar' => 'organization',
	),
	array(
		'tipo'        => 'correo',
		'etiqueta'    => __( 'Correo electrónico', 'grivalmar' ),
		'nombre'      => 'correo',
		'nombreFijo'  => true,
		'obligatorio' => true,
	),
	array(
		'tipo'       => 'telefono',
		'etiqueta'   => __( 'Teléfono', 'grivalmar' ),
		'nombre'     => 'telefono',
		'nombreFijo' => true,
	),
	array(
		'tipo'        => 'lista',
		'etiqueta'    => __( 'Tipo de consulta', 'grivalmar' ),
		'nombre'      => 'tipo',
		'nombreFijo'  => true,
		'obligatorio' => true,
		'opciones'    => implode(
			"\n",
			array(
				__( 'Requerimiento de producto', 'grivalmar' ),
				__( 'Asesoría técnica', 'grivalmar' ),
				__( 'Alianza comercial', 'grivalmar' ),
				__( 'Otra consulta', 'grivalmar' ),
			)
		),
	),
	array(
		'tipo'        => 'textoLargo',
		'etiqueta'    => __( 'Cuéntanos qué necesitas', 'grivalmar' ),
		'nombre'      => 'mensaje',
		'nombreFijo'  => true,
		'obligatorio' => true,
	),
);
?>
<!-- wp:group {"tagName":"section","metadata":{"name":"<?php echo esc_attr__( 'Contacto', 'grivalmar' ); ?>"},"anchor":"contacto","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|seccion-fondo","bottom":"var:preset|spacing|seccion-fondo"},"margin":{"top":"0"}}},"backgroundColor":"superficie","layout":{"type":"constrained"}} -->
<section id="contacto" class="wp-block-group alignfull has-superficie-background-color has-background" style="margin-top:0;padding-top:var(--wp--preset--spacing--seccion-fondo);padding-bottom:var(--wp--preset--spacing--seccion-fondo)"><!-- wp:columns {"align":"wide","className":"is-style-texto-formulario","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|70","left":"var:preset|spacing|70"}}}} -->
<div class="wp-block-columns alignwide is-style-texto-formulario"><!-- wp:column {"metadata":{"name":"<?php echo esc_attr__( 'Texto', 'grivalmar' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
<div class="wp-block-column"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo wp_kses_post( __( 'Cuéntanos qué necesitas. <span class="grivalmar-acento">Estamos para ayudarte.</span>', 'grivalmar' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"texto-secundario"} -->
<p class="has-texto-secundario-color has-text-color"><?php echo esc_html__( '¿Buscas un producto, necesitas asesoría o tienes algo urgente que resolver? Escríbenos cuando lo necesites. En Grivalmar hablas directamente con personas que conocen la industria y se movilizan para ayudarte a encontrar una solución.', 'grivalmar' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-primario has-icono-mensaje"} -->
<div class="wp-block-button is-style-primario has-icono-mensaje"><a class="wp-block-button__link wp-element-button" href="https://wa.me/593985808909" target="_blank" rel="noreferrer noopener"><?php echo esc_html__( '¿Lo conversamos?', 'grivalmar' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:separator {"className":"is-style-wide","backgroundColor":"borde"} -->
<hr class="wp-block-separator has-text-color has-borde-color has-alpha-channel-opacity has-borde-background-color has-background is-style-wide"/>
<!-- /wp:separator -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Datos de contacto', 'grivalmar' ); ?>"},"className":"is-style-datos-contacto","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-datos-contacto"><!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Correo', 'grivalmar' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"texto-suave"} -->
<p class="is-style-eyebrow has-texto-suave-color has-text-color"><?php echo esc_html__( 'Correo electrónico', 'grivalmar' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="mailto:info@grivalmar.com">info@grivalmar.com</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Teléfono', 'grivalmar' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"texto-suave"} -->
<p class="is-style-eyebrow has-texto-suave-color has-text-color"><?php echo esc_html__( 'Teléfono', 'grivalmar' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="tel:+18329654749">+1 832-965-4749</a><br><a href="tel:+593985808909">+593 98580-8909</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"metadata":{"name":"<?php echo esc_attr__( 'Formulario', 'grivalmar' ); ?>"}} -->
<div class="wp-block-column"><!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Panel', 'grivalmar' ); ?>"},"anchor":"formulario","className":"is-style-panel","layout":{"type":"default"}} -->
<div id="formulario" class="wp-block-group is-style-panel"><!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Encabezado', 'grivalmar' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html__( 'O déjanos tu mensaje', 'grivalmar' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"texto-suave","fontSize":"small"} -->
<p class="has-texto-suave-color has-text-color has-small-font-size"><?php echo esc_html__( 'Te contactamos para coordinar una solución contigo.', 'grivalmar' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:grivalmar/formulario-contacto <?php echo wp_json_encode( $grivalmar_formulario, JSON_UNESCAPED_SLASHES ); ?> -->
<?php foreach ( $grivalmar_campos as $grivalmar_campo ) : ?>
<!-- wp:grivalmar/campo-formulario <?php echo wp_json_encode( $grivalmar_campo, JSON_UNESCAPED_SLASHES ); ?> /-->
<?php endforeach; ?>
<!-- /wp:grivalmar/formulario-contacto --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
