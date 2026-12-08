<?php
/**
 * Editor de imágenes Imagick que quita todos los metadatos salvo el perfil de color.
 *
 * WordPress conserva a propósito EXIF, IPTC y XMP en las imágenes que genera.
 * EXIF puede incluir la ubicación GPS y el modelo del teléfono con que se
 * sacó la foto. Como WordPress ya aplicó la orientación EXIF a los píxeles
 * antes de generar los tamaños, se pueden quitar sin que las fotos se giren.
 *
 * Se carga desde grivalmar_editores_imagen() (inc/images.php), cuando
 * WordPress ya incluyó WP_Image_Editor_Imagick.
 *
 * @package Grivalmar
 */

defined( 'ABSPATH' ) || exit;

/**
 * Imagick de core con limpieza completa de metadatos.
 */
class Grivalmar_Image_Editor_Imagick extends WP_Image_Editor_Imagick {

	/**
	 * Quita todos los perfiles de la imagen excepto los de color (icc, icm).
	 *
	 * @return true|WP_Error
	 */
	protected function strip_meta() {
		if ( ! is_callable( array( $this->image, 'getImageProfiles' ) ) || ! is_callable( array( $this->image, 'removeImageProfile' ) ) ) {
			return parent::strip_meta();
		}

		try {
			foreach ( $this->image->getImageProfiles( '*', true ) as $clave => $valor ) {
				if ( ! in_array( $clave, array( 'icc', 'icm' ), true ) ) {
					$this->image->removeImageProfile( $clave );
				}
			}
		} catch ( Exception $e ) {
			return new WP_Error( 'image_strip_meta_error', $e->getMessage() );
		}

		return true;
	}
}
