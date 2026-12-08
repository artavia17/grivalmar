<?php
/**
 * Sitio multilingüe sin plugins.
 *
 * Cómo funciona (resumen; el detalle está en cada archivo de inc/idiomas/):
 *
 * - Los idiomas son términos de la taxonomía "grivalmar_idioma"
 *   (Ajustes → Idiomas). Cada uno tiene nombre, código (el slug: es, en…),
 *   idioma de WordPress (locale), orden en el selector y descripción corta
 *   del sitio. Uno es el principal: sus páginas no llevan prefijo en la URL.
 *   Para agregar un idioma basta con crear un término nuevo.
 * - Cada página se traduce como una página aparte, editada con los mismos
 *   bloques en el editor de WordPress. Las traducciones de una misma página
 *   comparten un "grupo" (meta _grivalmar_grupo). El panel "Idioma" del
 *   editor muestra el idioma de la página y crea o abre sus traducciones.
 * - URLs: idioma principal sin prefijo (/quienes-somos/), los demás con su
 *   código delante (/en/about-us/). Cada versión tiene su canonical, su
 *   <html lang> y los <link rel="alternate" hreflang> hacia las demás, para
 *   que Google indexe cada idioma por separado.
 * - Menús (wp_navigation) y textos del tema también se traducen: los menús
 *   como cualquier contenido; las partes de plantilla y los patterns con una
 *   versión "-{código}" (cabecera-acciones-en); los textos de los archivos
 *   del tema con los archivos de traducción de /languages.
 * - Portada: si el visitante entra a la raíz sin haber elegido idioma, se lo
 *   lleva a la portada del idioma de su navegador (solo en la raíz y solo la
 *   primera vez; el selector guarda la elección en una cookie).
 *
 * @package Grivalmar
 */

defined( 'ABSPATH' ) || exit;

foreach ( array( 'nucleo', 'admin', 'traducciones', 'rutas', 'plantillas', 'seo' ) as $grivalmar_parte ) {
	require_once GRIVALMAR_DIR . '/inc/idiomas/' . $grivalmar_parte . '.php';
}
unset( $grivalmar_parte );
