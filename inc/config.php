<?php
/**
 * Configuración central del sitio.
 *
 * Único archivo donde viven los datos de la empresa y las opciones que usa
 * el código: el JSON-LD de Organization, la imagen por defecto para redes
 * sociales y el procesamiento de imágenes. Para cambiar un dato, editá el
 * arreglo de grivalmar_config() y nada más.
 *
 * Los campos vacíos no se imprimen. Los que dicen "respaldo" toman el valor
 * de los Ajustes de WordPress cuando quedan vacíos.
 *
 * TODO(datos-empresa): completar los campos marcados con TODO cuando la
 * empresa entregue los datos. Mientras estén vacíos, el JSON-LD solo
 * publica el nombre, la URL, el logo y la descripción del sitio: nunca
 * datos inventados.
 *
 * @package Grivalmar
 */

defined( 'ABSPATH' ) || exit;

/**
 * Devuelve la configuración completa o una sola sección.
 *
 * @param string|null $seccion Clave de primer nivel ('organizacion', 'seo', 'imagenes') o null para todo.
 * @return array
 */
function grivalmar_config( $seccion = null ) {
	static $config = null;

	if ( null === $config ) {
		$config = array(

			// Datos para el JSON-LD Organization de la portada.
			'organizacion' => array(
				'nombre'       => '', // Respaldo: título del sitio (Ajustes → Generales).
				'nombre_legal' => '', // TODO(datos-empresa): razón social tal como aparece en el registro.
				'descripcion'  => '', // Respaldo: descripción corta del sitio.
				'telefono'     => '', // TODO(datos-empresa): teléfono en formato internacional (+506 …).
				'email'        => '', // TODO(datos-empresa): correo de contacto público.
				'direccion'    => array(
					'calle'         => '', // TODO(datos-empresa): dirección.
					'ciudad'        => '', // TODO(datos-empresa): cantón o ciudad.
					'provincia'     => '', // TODO(datos-empresa): provincia.
					'codigo_postal' => '', // TODO(datos-empresa): código postal.
					'pais'          => '', // TODO(datos-empresa): código ISO de dos letras ("CR" para Costa Rica).
				),
				'redes'        => array(
					// TODO(datos-empresa): URLs completas de los perfiles oficiales, una por línea.
				),
			),

			'seo'          => array(
				// Imagen para redes sociales cuando la página no tiene imagen destacada.
				// Ruta relativa al tema. La genera `npm run images` (ver scripts/images.config.mjs).
				'imagen_por_defecto' => 'assets/img/dist/og-grivalmar.jpg',
			),

			'imagenes'     => array(
				// Formato al que se convierten los JPEG y PNG que sube el cliente.
				// 'image/avif' solo se usa si el servidor lo soporta; si no, se cae a WebP.
				'formato'          => 'image/webp',
				'calidad'          => 80,
				// Calidad con que se reescribe el JPEG original al quitarle los metadatos.
				// Alta, porque es el respaldo de máxima calidad.
				'calidad_original' => 92,
				// Lado máximo en píxeles de una imagen subida; más grande se reduce.
				'umbral_grande'    => 2560,
			),
		);

		/**
		 * Permite modificar la configuración desde un plugin propio o un mu-plugin.
		 *
		 * @param array $config Configuración completa.
		 */
		$config = apply_filters( 'grivalmar_config', $config );
	}

	if ( null === $seccion ) {
		return $config;
	}

	return isset( $config[ $seccion ] ) ? $config[ $seccion ] : array();
}
