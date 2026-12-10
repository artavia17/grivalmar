<?php
/**
 * Funciones del tema Grivalmar.
 *
 * Este archivo solo carga los módulos de /inc. Cada módulo agrupa una
 * responsabilidad para que sea fácil encontrar y mantener cada cosa:
 *
 * - config.php       Datos de la empresa y opciones editables (un solo lugar).
 * - idiomas.php      Sitio multilingüe sin plugins: idiomas, traducciones, URLs y hreflang.
 * - setup.php        Soportes del tema.
 * - enqueue.php      Estilos y scripts del frontend y del editor.
 * - blocks.php       Registro automático de los bloques compilados en /build.
 * - images.php       Formatos, calidad, tamaños y <picture> por dispositivo.
 * - svg.php          Subida segura de SVG (logos e íconos) a la Biblioteca de medios.
 * - contacto.php     Formulario de contacto: recibe los envíos, manda el correo y guarda "Mensajes".
 * - seo.php          Título, meta descripción, Open Graph, canonical, JSON-LD y sitemap.
 * - performance.php  Limpieza del <head>, precarga de fuentes y carga de assets.
 * - security.php     Versión de WordPress oculta, XML-RPC desactivado, API REST
 *                    cerrada a los visitantes y usuarios ocultos.
 * - comentarios.php  Comentarios apagados en todo el sitio.
 * - acceso.php       Dirección de ingreso propia en vez de wp-login.php.
 * - cookies.php      Aviso de cookies y consentimiento por categorías.
 *
 * @package Grivalmar
 */

defined( 'ABSPATH' ) || exit;

define( 'GRIVALMAR_DIR', get_template_directory() );
define( 'GRIVALMAR_URI', get_template_directory_uri() );

foreach ( array( 'config', 'idiomas', 'setup', 'enqueue', 'blocks', 'images', 'svg', 'iconos', 'contacto', 'seo', 'performance', 'security', 'comentarios', 'acceso', 'cookies' ) as $grivalmar_modulo ) {
	require_once GRIVALMAR_DIR . '/inc/' . $grivalmar_modulo . '.php';
}
unset( $grivalmar_modulo );
