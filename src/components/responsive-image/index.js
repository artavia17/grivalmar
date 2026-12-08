/**
 * Imagen por dispositivo (art direction): componentes compartidos del editor.
 *
 * Todo bloque propio con imagen los usa, para que se edite igual en todos lados:
 *
 *   const [ dispositivo, setDispositivo ] = useState( 'desktop' );
 *   <ResponsiveImagePanel value={ attributes.imagen } onChange={ … }
 *       dispositivo={ dispositivo } onDispositivoChange={ setDispositivo } />
 *   <ResponsiveImagePreview value={ attributes.imagen } dispositivo={ dispositivo } />
 *
 * Atributo en block.json:
 *   "imagen": { "type": "object", "default": { "desktop": 0, "tablet": 0, "mobile": 0, "alt": "" } }
 *
 * En render.php se imprime con grivalmar_responsive_picture( $attributes['imagen'], … ).
 */
import './editor.scss';

export { default as ResponsiveImagePanel } from './panel';
export { default as ResponsiveImagePreview } from './preview';
export {
	IMAGEN_VACIA,
	DISPOSITIVOS,
	normalizarImagen,
	useAdjunto,
	altEfectivo,
} from './utils';
