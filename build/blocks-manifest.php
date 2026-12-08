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
	'hero' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'grivalmar/hero',
		'version' => '0.1.0',
		'title' => 'Hero',
		'category' => 'grivalmar',
		'icon' => 'cover-image',
		'description' => 'Portada a ancho completo: foto de fondo por dispositivo, capa de color y contenido en dos columnas (marca, título, texto y botones).',
		'keywords' => array(
			'portada',
			'banner',
			'hero',
			'encabezado',
			'fondo'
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
