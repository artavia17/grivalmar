/**
 * Configuración de `npm run images`.
 *
 * Cada imagen nueva del tema va a assets/img/src/ con un nombre en
 * minúscula, con guiones y descriptivo (hero-planta-camaron.jpg). Si es una
 * foto, se agrega acá con el ancho máximo en que se muestra en el diseño.
 */
export default {
	// Calidad de WebP/AVIF/JPEG (0–100).
	calidad: 80,

	// Anchos candidatos para las versiones responsive. Se generan solo los
	// que no superan el máximo de cada foto (2 × anchoMostrado, para retina).
	anchos: [ 480, 768, 1024, 1440, 1920, 2560 ],

	// Ancho mostrado por defecto (en px CSS) si una foto no está en `fotos`.
	anchoMostradoPorDefecto: 960,

	// Fotos: ancho máximo en px CSS en que se muestra cada una en el diseño.
	// Ejemplo: 'hero-planta-camaron.jpg': { anchoMostrado: 1440 },
	//
	// `recortes` genera versiones con otra proporción para tablet y mobile
	// (art direction): proporcion = ancho / alto, centroX = punto horizontal
	// que queda al centro (0 izquierda, 1 derecha), anchoMostrado = ancho
	// máximo en px CSS en ese dispositivo.
	fotos: {
		// Fondo del hero del Home. Contenido de la Biblioteca de medios: se
		// procesa con --src/--dist. PROVISORIA: tiene marca de agua de iStock.
		'hero-bodega-insumos-quimicos.png': {
			anchoMostrado: 1920,
			recortes: {
				tablet: { proporcion: 1, centroX: 0.6, anchoMostrado: 1199 },
				mobile: { proporcion: 0.6, centroX: 0.68, anchoMostrado: 767 },
			},
		},
		// Foto de "Quiénes somos" del Home (tarjeta con foto). Contenido de la
		// Biblioteca: se procesa con --src/--dist. En el Figma mide 722 px de
		// ancho; el original tiene 1145, así que queda en 1145 (no se agranda).
		// PROVISORIA: tiene marca de agua de iStock (hay que licenciarla).
		'quienes-somos-bodega-contenedores-ibc.png': {
			anchoMostrado: 722,
		},
		// Foto de "Producto estrella" del Home (pestañas, Grillo MÁS). Contenido
		// de la Biblioteca: se procesa con --src/--dist. En escritorio cubre
		// toda la tarjeta (1536 × 792 en el Figma). El PNG del diseño traía las
		// esquinas redondeadas con transparencia: se recortaron 14 px por lado.
		// Mobile (foto arriba de la tarjeta, elegido por el usuario el
		// 07/12/2026): 4:3 centrada en el guante y el camarón.
		'producto-estrella-camaron-grillo-mas.png': {
			anchoMostrado: 1536,
			recortes: {
				mobile: {
					proporcion: 4 / 3,
					centroX: 0.66,
					anchoMostrado: 767,
				},
			},
		},
		// Fotos de "Soluciones" del Home (tres tarjetas con foto de fondo,
		// 08/12/2026). Contenido de la Biblioteca: se procesan con --src/--dist.
		// En el Figma cada tarjeta mide unos 500 × 466 px; los PNG del diseño
		// miden 789 × 740 (la misma proporción), así que quedan en 789 (no se
		// agrandan). PROVISORIAS: las tres tienen marca de agua de iStock.
		'soluciones-acuicola-piscinas-camaron.png': { anchoMostrado: 500 },
		'soluciones-nutricion-animal-camarones.png': { anchoMostrado: 500 },
		'soluciones-productos-quimicos-bodega-sacos.png': {
			anchoMostrado: 500,
		},
	},

	// Archivos derivados de otro: icono del sitio e imagen para redes sociales.
	derivados: [
		{
			// Icono del sitio para Ajustes → Generales. PNG cuadrado de 512 px,
			// con fondo blanco porque iOS pinta de negro la transparencia.
			origen: 'isotipo-grivalmar.svg',
			destino: 'icono-sitio-grivalmar-512.png',
			ancho: 512,
			alto: 512,
			fondo: '#ffffff',
			margen: 0.1,
		},
		{
			// Imagen por defecto para compartir en redes (Open Graph), 1200 × 630.
			// JPEG porque no todas las redes aceptan WebP.
			origen: 'isotipo-grivalmar.svg',
			destino: 'og-grivalmar.jpg',
			ancho: 1200,
			alto: 630,
			fondo: '#ffffff',
			margen: 0.3,
		},
	],
};
