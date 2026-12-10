<?php
/**
 * Title: Alianzas comerciales (perfiles y logos)
 * Slug: grivalmar/alianzas
 * Categories: grivalmar, featured
 * Keywords: alianzas, aliados, distribuidores, fabricantes, socios, logos
 * Viewport Width: 1440
 * Description: Franja oscura a todo el ancho con un encabezado centrado, tres perfiles de aliados con sus beneficios, un botón con una nota y una fila de logos de aliados.
 *
 * Contenido de ejemplo tomado del diseño. Al insertarlo, todo se edita en la
 * página: los logos se eligen en cada bloque Imagen (versiones para fondo
 * oscuro) y la parte resaltada del título se marca con el formato "Acento".
 * La franja lleva la clase `is-contexto-oscuro` (assets/css/theme.css): el
 * acento sale en amarillo y "Texto suave" en su versión sobre oscuro. Los
 * perfiles van en un Grupo con el estilo "Perfiles" (líneas entre filas) y
 * los logos en uno con el estilo "Logos en cuadros"; el botón y la nota, en uno
 * con el estilo "Llamado". Para sumar un perfil o
 * un logo, se duplica uno. Relleno `seccion-fondo` arriba y abajo, como toda
 * sección con fondo a todo el ancho (ver "Ritmo entre secciones").
 *
 * @package Grivalmar
 */

defined( 'ABSPATH' ) || exit;

/*
 * Perfiles de ejemplo: título, descripción y beneficios. Los textos pasan por
 * esc_html__() uno por uno, para que se puedan traducir.
 */
$grivalmar_perfiles = array(
	array(
		esc_html__( 'Empresas productoras', 'grivalmar' ),
		esc_html__( 'Camaroneras, plantas de proceso y productores de alimento', 'grivalmar' ),
		array(
			esc_html__( 'Suministro directo de Grillo MÁS', 'grivalmar' ),
			esc_html__( 'Asesoría técnica para tu proceso', 'grivalmar' ),
			esc_html__( 'Entregas programadas según tu producción', 'grivalmar' ),
		),
	),
	array(
		esc_html__( 'Distribuidores', 'grivalmar' ),
		esc_html__( 'Empresas con red comercial propia en su mercado', 'grivalmar' ),
		array(
			esc_html__( 'Incorporación de Grillo MÁS a tu portafolio', 'grivalmar' ),
			esc_html__( 'Respaldo técnico y comercial de Grivalmar', 'grivalmar' ),
			esc_html__( 'Abastecimiento coordinado desde el origen', 'grivalmar' ),
		),
	),
	array(
		esc_html__( 'Fabricantes y marcas', 'grivalmar' ),
		esc_html__( 'Productores que buscan entrar o crecer en nuevos mercados', 'grivalmar' ),
		array(
			esc_html__( 'Representación comercial en la región', 'grivalmar' ),
			esc_html__( 'Oficinas en Estados Unidos y Ecuador', 'grivalmar' ),
			esc_html__( 'Relación directa con la industria acuícola', 'grivalmar' ),
		),
	),
);
?>
<!-- wp:group {"tagName":"section","metadata":{"name":"<?php echo esc_attr__( 'Alianzas comerciales', 'grivalmar' ); ?>"},"align":"full","anchor":"alianzas","className":"is-contexto-oscuro","style":{"spacing":{"padding":{"top":"var:preset|spacing|seccion-fondo","bottom":"var:preset|spacing|seccion-fondo"},"blockGap":"var:preset|spacing|70"}},"backgroundColor":"contraste","textColor":"base","layout":{"type":"constrained"}} -->
<section id="alianzas" class="wp-block-group alignfull is-contexto-oscuro has-base-color has-contraste-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--seccion-fondo);padding-bottom:var(--wp--preset--spacing--seccion-fondo)"><!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Encabezado', 'grivalmar' ); ?>"},"className":"is-style-encabezado","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-encabezado"><!-- wp:paragraph {"className":"is-style-eyebrow","style":{"typography":{"textAlign":"center"}},"textColor":"texto-suave"} -->
<p class="has-text-align-center is-style-eyebrow has-texto-suave-color has-text-color"><?php echo esc_html__( 'Alianzas comerciales', 'grivalmar' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"style":{"typography":{"textAlign":"center"}}} -->
<h2 class="wp-block-heading has-text-align-center"><?php echo esc_html__( 'Suma a tu negocio el respaldo de', 'grivalmar' ); ?> <span class="grivalmar-acento">Grivalmar</span></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}},"textColor":"texto-suave"} -->
<p class="has-text-align-center has-texto-suave-color has-text-color"><?php echo esc_html__( 'Como distribuidor oficial de Grillo MÁS.', 'grivalmar' ); ?><br><?php echo esc_html__( 'Buscamos empresas que quieran incorporar el producto a su operación o a su portafolio, y fabricantes que necesiten representación comercial en la región.', 'grivalmar' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Perfiles', 'grivalmar' ); ?>"},"align":"wide","className":"is-style-perfiles","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide is-style-perfiles"><?php foreach ( $grivalmar_perfiles as $grivalmar_indice => $grivalmar_perfil ) : ?><?php echo 0 === $grivalmar_indice ? '' : "\n\n"; ?><!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Perfil', 'grivalmar' ); ?>"},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo $grivalmar_perfil[0]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapado arriba. ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo $grivalmar_perfil[1]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapado arriba. ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"metadata":{"name":"<?php echo esc_attr__( 'Beneficios', 'grivalmar' ); ?>"}} -->
<ul class="wp-block-list"><?php foreach ( $grivalmar_perfil[2] as $grivalmar_beneficio_indice => $grivalmar_beneficio ) : ?><?php echo 0 === $grivalmar_beneficio_indice ? '' : "\n\n"; ?><!-- wp:list-item -->
<li><?php echo $grivalmar_beneficio; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapado arriba. ?></li>
<!-- /wp:list-item --><?php endforeach; ?></ul>
<!-- /wp:list --></div>
<!-- /wp:group --><?php endforeach; ?></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Llamado', 'grivalmar' ); ?>"},"className":"is-style-llamado","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-llamado"><!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-claro"} -->
<div class="wp-block-button is-style-claro"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( grivalmar_url_contacto( array( 'tipo' => __( 'Alianza comercial', 'grivalmar' ) ) ) ); ?>"><?php echo esc_html__( 'Proponer una alianza', 'grivalmar' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}},"textColor":"texto-suave","fontSize":"small"} -->
<p class="has-text-align-center has-texto-suave-color has-text-color has-small-font-size"><?php echo esc_html__( 'Cuéntanos sobre tu empresa y coordinamos una primera conversación.', 'grivalmar' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Aliados', 'grivalmar' ); ?>"},"align":"wide","className":"is-style-logos-cuadros","style":{"spacing":{"margin":{"top":"var:preset|spacing|80"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"center"}} -->
<div class="wp-block-group alignwide is-style-logos-cuadros" style="margin-top:var(--wp--preset--spacing--80)"><?php for ( $grivalmar_logo = 0; $grivalmar_logo < 5; $grivalmar_logo++ ) : ?><?php echo 0 === $grivalmar_logo ? '' : "\n\n"; ?><!-- wp:image {"metadata":{"name":"<?php echo esc_attr__( 'Logo', 'grivalmar' ); ?>"},"className":"is-ampliable"} -->
<figure class="wp-block-image is-ampliable"><img alt=""/></figure>
<!-- /wp:image --><?php endfor; ?></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
