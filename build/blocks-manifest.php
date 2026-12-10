<?php
// This file is generated. Do not modify it manually.
return array(
	'badge' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'grivalmar/badge',
		'version' => '0.1.0',
		'title' => 'Insignia',
		'category' => 'grivalmar',
		'icon' => 'shield',
		'description' => 'Etiqueta en forma de píldora, con ícono opcional. Por ejemplo, «Distribuidor oficial de Grillo MÁS».',
		'keywords' => array(
			'badge',
			'etiqueta',
			'píldora',
			'distintivo'
		),
		'textdomain' => 'grivalmar',
		'attributes' => array(
			'texto' => array(
				'type' => 'string',
				'default' => '',
				'role' => 'content'
			),
			'icono' => array(
				'type' => 'string',
				'default' => 'escudo-check'
			)
		),
		'supports' => array(
			'html' => false,
			'color' => array(
				'text' => true,
				'background' => true
			),
			'__experimentalBorder' => array(
				'color' => true,
				'radius' => true,
				'style' => true,
				'width' => true
			),
			'spacing' => array(
				'padding' => true,
				'margin' => array(
					'top',
					'bottom'
				)
			),
			'typography' => array(
				'fontSize' => true,
				'__experimentalFontWeight' => true
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'campo-formulario' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'grivalmar/campo-formulario',
		'version' => '0.1.0',
		'title' => 'Campo de formulario',
		'category' => 'grivalmar',
		'parent' => array(
			'grivalmar/formulario-contacto'
		),
		'icon' => 'edit-large',
		'description' => 'Un campo del Formulario de contacto: texto corto, correo, teléfono, número, lista de opciones, casilla o texto largo. El tipo, si es obligatorio y el largo máximo se eligen en la barra lateral.',
		'keywords' => array(
			'campo',
			'input',
			'formulario',
			'field'
		),
		'textdomain' => 'grivalmar',
		'attributes' => array(
			'tipo' => array(
				'type' => 'string',
				'enum' => array(
					'texto',
					'correo',
					'telefono',
					'numero',
					'lista',
					'casilla',
					'textoLargo'
				),
				'default' => 'texto'
			),
			'etiqueta' => array(
				'type' => 'string',
				'default' => '',
				'role' => 'content'
			),
			'nombre' => array(
				'type' => 'string',
				'default' => ''
			),
			'nombreFijo' => array(
				'type' => 'boolean',
				'default' => false
			),
			'obligatorio' => array(
				'type' => 'boolean',
				'default' => false
			),
			'maximo' => array(
				'type' => 'number',
				'default' => 0
			),
			'opciones' => array(
				'type' => 'string',
				'default' => '',
				'role' => 'content'
			),
			'anchoCompleto' => array(
				'type' => 'boolean'
			),
			'autocompletar' => array(
				'type' => 'string',
				'default' => ''
			)
		),
		'supports' => array(
			'html' => false,
			'reusable' => false,
			'className' => false,
			'customClassName' => false
		),
		'editorScript' => 'file:./index.js',
		'render' => 'file:./render.php'
	),
	'derechos' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'grivalmar/derechos',
		'version' => '0.1.0',
		'title' => 'Derechos reservados',
		'category' => 'grivalmar',
		'icon' => 'info-outline',
		'description' => 'Línea de derechos: "© año NOMBRE DEL SITIO." y una frase. El año cambia solo cada enero y el nombre sale de Ajustes → Generales; la frase se escribe sobre el bloque (vacía, "Todos los derechos reservados." en el idioma de la página).',
		'keywords' => array(
			'copyright',
			'derechos',
			'año',
			'pie'
		),
		'textdomain' => 'grivalmar',
		'attributes' => array(
			'texto' => array(
				'type' => 'string',
				'default' => '',
				'role' => 'content'
			)
		),
		'supports' => array(
			'html' => false,
			'align' => array(
				'wide',
				'full'
			),
			'color' => array(
				'text' => true,
				'background' => false
			),
			'typography' => array(
				'fontSize' => true
			),
			'spacing' => array(
				'margin' => array(
					'top',
					'bottom'
				)
			)
		),
		'editorScript' => 'file:./index.js',
		'render' => 'file:./render.php'
	),
	'formulario-contacto' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'grivalmar/formulario-contacto',
		'version' => '0.2.0',
		'title' => 'Formulario de contacto',
		'category' => 'grivalmar',
		'icon' => 'email-alt',
		'description' => 'Formulario que envía el mensaje por correo y guarda una copia en Mensajes. Cada campo es un bloque "Campo de formulario": se agregan, quitan y ordenan como cualquier bloque. El destino y el aviso de envío van en la barra lateral; la verificación antibots y el botón, al final.',
		'keywords' => array(
			'contacto',
			'formulario',
			'correo',
			'mensaje',
			'contact',
			'form'
		),
		'textdomain' => 'grivalmar',
		'attributes' => array(
			'destinatario' => array(
				'type' => 'string',
				'default' => '',
				'role' => 'content'
			),
			'textoBoton' => array(
				'type' => 'string',
				'default' => '',
				'role' => 'content'
			),
			'mensajeEnviado' => array(
				'type' => 'string',
				'default' => '',
				'role' => 'content'
			)
		),
		'supports' => array(
			'html' => false,
			'multiple' => true,
			'spacing' => array(
				'margin' => array(
					'top',
					'bottom'
				)
			)
		),
		'editorScript' => 'file:./index.js',
		'viewScript' => 'file:./view.js',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php',
		'allowedBlocks' => array(
			'grivalmar/campo-formulario'
		)
	),
	'hero' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'grivalmar/hero',
		'version' => '0.1.0',
		'title' => 'Hero',
		'category' => 'grivalmar',
		'icon' => 'cover-image',
		'description' => 'Portada a ancho completo con foto de fondo por dispositivo y capa de color. Tres diseños: "Portada" (marca, título, texto y botones en dos columnas), "Producto" (logo e ilustración del producto, contenido y ficha de datos) y "Página" (antetítulo, título, texto y botones en una columna a la izquierda).',
		'keywords' => array(
			'portada',
			'banner',
			'hero',
			'encabezado',
			'fondo'
		),
		'textdomain' => 'grivalmar',
		'attributes' => array(
			'diseno' => array(
				'type' => 'string',
				'enum' => array(
					'portada',
					'producto',
					'pagina'
				),
				'default' => 'portada'
			),
			'imagen' => array(
				'type' => 'object',
				'default' => array(
					'desktop' => 0,
					'tablet' => 0,
					'mobile' => 0,
					'alt' => ''
				)
			),
			'capaColor' => array(
				'type' => 'string',
				'default' => 'contraste'
			),
			'capaOpacidad' => array(
				'type' => 'number',
				'default' => 70
			),
			'align' => array(
				'type' => 'string',
				'default' => 'full'
			),
			'animacion' => array(
				'type' => 'boolean',
				'default' => true
			)
		),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'align' => array(
				'wide',
				'full'
			),
			'color' => array(
				'text' => true,
				'background' => false,
				'link' => false
			),
			'spacing' => array(
				'padding' => array(
					'top',
					'bottom'
				),
				'margin' => array(
					'top',
					'bottom'
				)
			),
			'dimensions' => array(
				'minHeight' => true
			)
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'imagen-responsive' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'grivalmar/imagen-responsive',
		'version' => '0.1.0',
		'title' => 'Imagen responsive',
		'category' => 'grivalmar',
		'icon' => 'format-image',
		'description' => 'Imagen suelta con versiones distintas para desktop, tablet y mobile.',
		'keywords' => array(
			'imagen',
			'foto',
			'picture',
			'mobile',
			'tablet'
		),
		'textdomain' => 'grivalmar',
		'attributes' => array(
			'imagen' => array(
				'type' => 'object',
				'default' => array(
					'desktop' => 0,
					'tablet' => 0,
					'mobile' => 0,
					'alt' => ''
				)
			),
			'prioridad' => array(
				'type' => 'boolean',
				'default' => false
			)
		),
		'supports' => array(
			'html' => false,
			'align' => array(
				'wide',
				'full'
			),
			'spacing' => array(
				'margin' => true
			)
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'selector-idioma' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'grivalmar/selector-idioma',
		'version' => '0.1.0',
		'title' => 'Selector de idioma',
		'category' => 'grivalmar',
		'icon' => 'translation',
		'description' => 'Enlaces a la página actual en cada idioma del sitio (Ajustes → Idiomas). Si una página no está traducida, lleva a la portada de ese idioma.',
		'keywords' => array(
			'idioma',
			'language',
			'traducción',
			'inglés',
			'español'
		),
		'textdomain' => 'grivalmar',
		'attributes' => array(
			'mostrar' => array(
				'type' => 'string',
				'enum' => array(
					'codigo',
					'nombre'
				),
				'default' => 'codigo'
			)
		),
		'supports' => array(
			'html' => false,
			'color' => array(
				'text' => true,
				'link' => true
			),
			'spacing' => array(
				'margin' => true
			),
			'typography' => array(
				'fontSize' => true,
				'__experimentalFontWeight' => true,
				'__experimentalTextTransform' => true
			)
		),
		'editorScript' => 'file:./index.js',
		'viewScript' => 'file:./view.js',
		'render' => 'file:./render.php'
	)
);
