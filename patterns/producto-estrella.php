<?php
/**
 * Title: Producto estrella (pestañas con foto)
 * Slug: grivalmar/producto-estrella
 * Categories: grivalmar, featured
 * Keywords: producto, pestañas, grillo más, distribuidor, ficha técnica
 * Viewport Width: 1440
 * Description: Tarjeta oscura con pestañas: en cada una, foto, logo, título, texto, tabla de datos y dos botones. Se agregan pestañas con el bloque Pestañas de WordPress.
 *
 * Contenido de ejemplo tomado del diseño. Al insertarlo, todo se edita en la
 * página: textos, datos de la tabla, enlaces de los botones, logo y foto (la
 * foto no viene incluida: se elige en la barra lateral del bloque Imagen
 * responsive, con su texto alternativo). La segunda pestaña presenta a
 * Grivalmar como distribuidor oficial (texto elegido por el usuario el
 * 07/12/2026 entre borradores armados con lo que ya dice el sitio).
 * Para agregar una pestaña: seleccionar el bloque Pestañas y usar "Añadir
 * pestaña" (o duplicar una existente).
 * El aspecto es el estilo "Vitrina" de Pestañas
 * (styles/blocks/pestanas-vitrina.json y src/secciones/vitrina.scss).
 *
 * @package Grivalmar
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:tabs {"metadata":{"name":"<?php echo esc_attr__( 'Producto estrella', 'grivalmar' ); ?>"},"align":"wide","className":"is-style-vitrina","style":{"spacing":{"padding":{"top":"var:preset|spacing|seccion","bottom":"var:preset|spacing|seccion"}}}} -->
<div class="wp-block-tabs alignwide is-style-vitrina" style="padding-top:var(--wp--preset--spacing--seccion);padding-bottom:var(--wp--preset--spacing--seccion)"><!-- wp:tab-list {"ariaLabel":"<?php echo esc_attr__( 'Grillo MÁS', 'grivalmar' ); ?>"} -->
<div role="tablist" aria-label="<?php echo esc_attr__( 'Grillo MÁS', 'grivalmar' ); ?>" class="wp-block-tab-list"><button type="button" role="tab"><?php echo esc_html__( 'Producto estrella', 'grivalmar' ); ?></button><button type="button" role="tab"><?php echo esc_html__( 'Distribuidor oficial', 'grivalmar' ); ?></button></div>
<!-- /wp:tab-list -->

<!-- wp:tab-panels -->
<div class="wp-block-tab-panels"><!-- wp:tab-panel {"label":"<?php echo esc_attr__( 'Producto estrella', 'grivalmar' ); ?>"} -->
<section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:grivalmar/imagen-responsive {"align":"wide","className":"is-ampliable"} /-->

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Contenido', 'grivalmar' ); ?>"},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:image {"metadata":{"name":"<?php echo esc_attr__( 'Logo del producto', 'grivalmar' ); ?>"},"className":"is-ampliable"} -->
<figure class="wp-block-image is-ampliable"><img alt=""/></figure>
<!-- /wp:image -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Metabisulfito de sodio para el tratamiento del camarón', 'grivalmar' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Grillo MÁS está diseñado para la industria camaronera: optimiza el tratamiento del camarón y ayuda a prevenir la melanosis. Lo respaldamos con asesoría técnica y abastecimiento coordinado para que llegue a tu operación a tiempo.', 'grivalmar' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:table {"hasFixedLayout":false,"className":"is-style-datos"} -->
<figure class="wp-block-table is-style-datos"><table><tbody><tr><th scope="row"><?php echo esc_html__( 'Origen', 'grivalmar' ); ?></th><td><?php echo esc_html__( 'Fabricado 100% en Alemania', 'grivalmar' ); ?></td></tr><tr><th scope="row"><?php echo esc_html__( 'Composición', 'grivalmar' ); ?></th><td><?php echo esc_html__( 'Alto contenido de SMB', 'grivalmar' ); ?></td></tr><tr><th scope="row"><?php echo esc_html__( 'Envasado', 'grivalmar' ); ?></th><td><?php echo esc_html__( 'Tecnología avanzada de llenado', 'grivalmar' ); ?></td></tr></tbody></table></figure>
<!-- /wp:table -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-claro"} -->
<div class="wp-block-button is-style-claro"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( grivalmar_url_contacto( array( 'tipo' => __( 'Requerimiento de producto', 'grivalmar' ), 'mensaje' => __( 'Hola, quisiera recibir la ficha técnica de Grillo MÁS.', 'grivalmar' ) ) ) ); ?>"><?php echo esc_html__( 'Solicitar ficha técnica', 'grivalmar' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-secundario"} -->
<div class="wp-block-button is-style-secundario"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( grivalmar_url_contacto( array( 'tipo' => __( 'Alianza comercial', 'grivalmar' ), 'mensaje' => __( 'Hola, me interesa distribuir Grillo MÁS.', 'grivalmar' ) ) ) ); ?>"><?php echo esc_html__( 'Distribuir Grillo MÁS', 'grivalmar' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></section>
<!-- /wp:tab-panel -->

<!-- wp:tab-panel {"label":"<?php echo esc_attr__( 'Distribuidor oficial', 'grivalmar' ); ?>"} -->
<section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:grivalmar/imagen-responsive {"align":"wide","className":"is-ampliable"} /-->

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Contenido', 'grivalmar' ); ?>"},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:image {"metadata":{"name":"<?php echo esc_attr__( 'Logo del producto', 'grivalmar' ); ?>"},"className":"is-ampliable"} -->
<figure class="wp-block-image is-ampliable"><img alt=""/></figure>
<!-- /wp:image -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Distribuidor oficial de Grillo MÁS', 'grivalmar' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Como distribuidores oficiales, te entregamos Grillo MÁS original, con la documentación técnica del fabricante y el acompañamiento de nuestro equipo para aplicarlo en tu proceso.', 'grivalmar' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:table {"hasFixedLayout":false,"className":"is-style-datos"} -->
<figure class="wp-block-table is-style-datos"><table><tbody><tr><th scope="row"><?php echo esc_html__( 'Producto', 'grivalmar' ); ?></th><td><?php echo esc_html__( 'Original, de fábrica', 'grivalmar' ); ?></td></tr><tr><th scope="row"><?php echo esc_html__( 'Documentación', 'grivalmar' ); ?></th><td><?php echo esc_html__( 'Ficha técnica y certificados', 'grivalmar' ); ?></td></tr><tr><th scope="row"><?php echo esc_html__( 'Suministro', 'grivalmar' ); ?></th><td><?php echo esc_html__( 'Abastecimiento programado', 'grivalmar' ); ?></td></tr></tbody></table></figure>
<!-- /wp:table -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-claro"} -->
<div class="wp-block-button is-style-claro"><a class="wp-block-button__link wp-element-button"><?php echo esc_html__( 'Hablemos hoy mismo', 'grivalmar' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-secundario"} -->
<div class="wp-block-button is-style-secundario"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( grivalmar_url_contacto( array( 'tipo' => __( 'Alianza comercial', 'grivalmar' ) ) ) ); ?>"><?php echo esc_html__( 'Ser aliado comercial', 'grivalmar' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></section>
<!-- /wp:tab-panel --></div>
<!-- /wp:tab-panels --></div>
<!-- /wp:tabs -->
