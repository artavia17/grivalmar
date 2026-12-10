<?php
/**
 * Title: Calificación y etiqueta (Grillo MÁS)
 * Slug: grivalmar/calificacion-etiqueta
 * Categories: grivalmar
 * Keywords: calificación, ministerio, etiqueta, lote, intralote, nomenclatura, trazabilidad
 * Viewport Width: 1440
 * Description: Dos columnas: el logo de Grivalmar Ecuador, un título sobre la calificación del producto y una foto; y un botón al documento de nomenclatura, un texto, el diagrama de la etiqueta, un ejemplo de lote e intralote y una lista.
 *
 * Contenido de ejemplo tomado del diseño de la página Grillo MÁS. El logo es
 * el del sitio; "ECUADOR S.A.S." es un párrafo. El título, una frase larga,
 * lleva el estilo de Título "Largo" (más chico en el teléfono). Las Columnas
 * llevan el estilo "Foto y texto" (en el iPad parado, todo apilado, con la
 * foto apaisada y el texto en dos columnas, cortado antes del ejemplo; desde
 * laptop, el logo grande y los textos en la escala del sitio). Los textos no
 * tienen tamaño elegido: lo pone ese estilo. La foto es una Imagen
 * responsive con el estilo "Redondeada" y el diagrama "Así se lee la
 * etiqueta", una Imagen (exportada del Figma, con un texto alternativo que lo
 * explica); los dos se eligen en la Biblioteca de medios. El ejemplo de lote
 * e intralote es un Grupo con el estilo "Ejemplo" (su primer Grupo es la caja
 * del código). El botón "Nomenclatura de empaques" (estilo "Azul", a todo el
 * ancho) abre el documento en otra pestaña: hasta tenerlo, apunta a "#".
 *
 * @package Grivalmar
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","metadata":{"name":"<?php echo esc_attr__( 'Calificación y etiqueta', 'grivalmar' ); ?>"},"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|seccion","bottom":"var:preset|spacing|seccion"}}},"layout":{"type":"default"}} -->
<section class="wp-block-group alignwide" style="padding-top:var(--wp--preset--spacing--seccion);padding-bottom:var(--wp--preset--spacing--seccion)"><!-- wp:columns {"className":"is-style-foto-texto","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60","left":"var:preset|spacing|70"}}}} -->
<div class="wp-block-columns is-style-foto-texto"><!-- wp:column {"metadata":{"name":"<?php echo esc_attr__( 'Calificación', 'grivalmar' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
<div class="wp-block-column"><!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Marca', 'grivalmar' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:site-logo {"width":152,"isLink":false} /-->

<!-- wp:paragraph {"textColor":"texto-suave"} -->
<p class="has-texto-suave-color has-text-color">ECUADOR S.A.S.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:heading {"className":"is-style-largo"} -->
<h2 class="wp-block-heading is-style-largo"><?php echo esc_html__( 'Estamos calificados por el Ministerio del Interior para comercializar este producto, cumpliendo las normativas y requisitos de la entidad gubernamental correspondiente.', 'grivalmar' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:grivalmar/imagen-responsive {"className":"is-style-redondeada is-ampliable","metadata":{"name":"<?php echo esc_attr__( 'Foto', 'grivalmar' ); ?>"}} /--></div>
<!-- /wp:column -->

<!-- wp:column {"metadata":{"name":"<?php echo esc_attr__( 'Etiqueta', 'grivalmar' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
<div class="wp-block-column"><!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"width":100,"className":"is-style-azul"} -->
<div class="wp-block-button has-custom-width wp-block-button__width-100 is-style-azul"><a class="wp-block-button__link wp-element-button" href="#" target="_blank" rel="noreferrer noopener"><?php echo esc_html__( 'Nomenclatura de empaques', 'grivalmar' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:paragraph {"textColor":"texto-secundario"} -->
<p class="has-texto-secundario-color has-text-color"><?php echo esc_html__( 'Esta calificación respalda que el producto cumple los requisitos para comercializarse en Ecuador. Por eso cada saco va identificado y puedes rastrear su origen.', 'grivalmar' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"texto-secundario"} -->
<p class="has-texto-secundario-color has-text-color"><?php echo esc_html__( 'Así se lee la etiqueta:', 'grivalmar' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:image {"sizeSlug":"full","metadata":{"name":"<?php echo esc_attr__( 'Diagrama de la etiqueta', 'grivalmar' ); ?>"},"className":"is-ampliable"} -->
<figure class="wp-block-image size-full is-ampliable"><img alt=""/></figure>
<!-- /wp:image -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Ejemplo', 'grivalmar' ); ?>"},"className":"is-style-ejemplo","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-ejemplo"><!-- wp:group {"metadata":{"name":"<?php echo esc_attr__( 'Código', 'grivalmar' ); ?>"},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph -->
<p><?php echo esc_html__( 'LOTE: GFI1560405-25', 'grivalmar' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'INTRALOTE: 42/49', 'grivalmar' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Saco de metabisulfito de sodio de 25 kg, lote GFI1560405-25. El lote tiene 49 unidades y este saco es el número 42.', 'grivalmar' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:list {"textColor":"texto-secundario"} -->
<ul class="wp-block-list has-texto-secundario-color has-text-color"><!-- wp:list-item -->
<li><?php echo esc_html__( 'El intralote va del 1 al 49: cada pallet tiene 49 sacos.', 'grivalmar' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo esc_html__( 'Cada saco lleva una identificación única.', 'grivalmar' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
