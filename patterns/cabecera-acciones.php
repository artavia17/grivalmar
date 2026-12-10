<?php
/**
 * Title: Acciones de la cabecera
 * Slug: grivalmar/cabecera-acciones
 * Inserter: no
 * Description: Selector de idioma y botón Contacto. Es una sola parte de plantilla que se muestra en la barra (desktop) y en el menú móvil: se edita una vez en Editor del sitio → Patrones → Partes de plantilla → Acciones de la cabecera.
 *
 * El selector de idioma es el bloque grivalmar/selector-idioma: toma los
 * idiomas de Ajustes → Idiomas y lleva a la página actual en cada idioma.
 * El texto del botón sale del tema traducido (languages/): en las páginas
 * en inglés dice "Contact". Si esta parte se edita en el Editor del sitio,
 * el texto queda fijo: para otro idioma se crea la parte
 * "cabecera-acciones-{código}" (inc/idiomas/plantillas.php).
 *
 * Contacto lleva a la página Contacto del idioma actual
 * (grivalmar_url_contacto(), en inc/contacto.php).
 *
 * @package Grivalmar
 */

?>
<!-- wp:group {"metadata":{"name":"Idioma y Contacto"},"className":"grivalmar-acciones","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group grivalmar-acciones">
	<!-- wp:grivalmar/selector-idioma {"style":{"typography":{"fontWeight":"600"}},"fontSize":"x-small"} /-->

	<!-- wp:buttons -->
	<div class="wp-block-buttons">
		<!-- wp:button {"className":"is-style-contraste"} -->
		<div class="wp-block-button is-style-contraste"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( grivalmar_url_contacto() ); ?>"><?php echo esc_html__( 'Contacto', 'grivalmar' ); ?></a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
