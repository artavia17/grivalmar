# Grivalmar: tema de bloques

Tema de bloques (Full Site Editing) del sitio corporativo de Grivalmar. Funciona solo con WordPress core, sin plugins de terceros.

## Instalación

Requiere Node 20.10 o superior (`.nvmrc` indica 22).

```bash
cd wp-content/themes/grivalmar
npm install
npm run build
```

Después se activa en **Apariencia → Temas**.

`build/` y `assets/img/dist/` se versionan. El sitio funciona sin compilar; solo hace falta `npm` para cambiar código o imágenes.

## Comandos

| Comando | Qué hace |
| --- | --- |
| `npm run start` | Compila bloques y scripts del editor, y recompila con cada cambio. |
| `npm run build` | Compila para producción en `build/`. |
| `npm run images` | Procesa `assets/img/src/` y deja el resultado en `assets/img/dist/` (WebP/AVIF, tamaños, icono, imagen para redes). |
| `npm run images -- --src <carpeta> --dist <carpeta>` | Prepara fotos de contenido (por ejemplo, el fondo del hero) para subirlas a Medios: una versión WebP por dispositivo, sin EXIF. |
| `npm run fonts` | Copia Inter (subconjunto latino) de `node_modules` a `assets/fonts/inter/`. |
| `npm run lint:js` / `npm run lint:css` | Revisa el estilo del código. |
| `npm run i18n:pot` → `i18n:po` → `i18n:compilar` | Textos del tema en otros idiomas (ver "Idiomas"). Usan `wp`, así que se corren en el "Open site shell" de Local. |

## Cuándo usar pattern, estilo de bloque o bloque propio

1. **`theme.json`**: colores, tipografía, espaciados, botones y anchos. Todo lo global va acá primero.
2. **Pattern** (`patterns/*.php`): secciones que se repiten, armadas con bloques nativos. El editor puede cambiar todo lo que tienen.
3. **Estilo de bloque** (`styles/blocks/*.json`): otra apariencia para un bloque nativo, por ejemplo los botones Primario y Secundario o el párrafo Antetítulo. Sus valores se editan en Apariencia → Editor → Estilos. Se prefiere antes que crear un bloque.
4. **Bloque dinámico propio** (`src/blocks/<nombre>/`: `block.json` + `edit.js` + `render.php`): solo para componentes de estructura fija que los bloques nativos no resuelven. Usa `InnerBlocks` donde el contenido interno varía.

Un bloque nuevo dentro de `src/blocks/` se compila y se registra solo; no hay que tocar PHP.

## Nada quemado

Ni contenido, ni colores, ni anchos, ni márgenes, ni tipografías fijos en el código. El contenido se edita en el editor de bloques; colores, anchos, espaciados y tipografía, en **Apariencia → Editor → Estilos**. `theme.json` solo trae los valores por defecto, y el CSS del tema usa únicamente variables de WordPress (`--wp--preset--*`, `--wp--style--*`, `--wp--custom--*`).

Lo que se guarda en Estilos tiene prioridad sobre `theme.json`. Para versionarlo, pasar esos valores a `theme.json` y después usar **Estilos → ⋮ → Restablecer estilos** (detalle en `CLAUDE.md`).

## Secciones

Cada sección del Home es un pattern (categoría Grivalmar en el insertador). Se inserta en la página y todo se edita ahí.

Todas las secciones quedan separadas por el mismo aire. Si se arma una nueva, en el panel **Dimensiones → Relleno** usar el espaciado **Sección** arriba y abajo, o **Sección con fondo** si la sección tiene un color de fondo a todo el ancho (como la franja gris de "Cómo trabajamos").

- **Quiénes somos (tarjeta con foto):** Grupo con el estilo **Tarjeta** (fondo blanco, esquinas redondeadas y sombra suave; se cambia en Estilos → Bloques → Grupo → Tarjeta). La foto se elige en la barra lateral del bloque "Imagen responsive", con su texto alternativo. Si la tarjeta va justo después del hero, sube sobre él sola.
- **Cómo trabajamos (lista con íconos):** franja gris con un encabezado centrado (estilo de Grupo **Encabezado**: en laptop y escritorio el título crece como en el diseño) y una lista de puntos separados por líneas (estilo de Grupo **Filas**; tamaño de los títulos y color de los textos en Estilos → Bloques → Grupo → Filas). Cada punto es un Grupo con un bloque **Ícono**, un título y un texto: para agregar uno, se duplica un punto. El ícono se cambia con "Reemplazar" en la barra del bloque Ícono (colección "Grivalmar").
- **Producto estrella (pestañas con foto):** bloque **Pestañas** de WordPress con el estilo **Vitrina** (tarjeta oscura con las pestañas montadas sobre su borde; colores y radio en Estilos → Bloques → Pestañas → Vitrina). Para agregar una pestaña conviene **duplicar una** (⋮ → Duplicar): la copia trae la foto, el texto, la tabla y los botones, y su botón aparece solo en la lista; después se le cambia el nombre. "Añadir pestaña" crea una vacía, sin nombre y con un solo párrafo. Si no entran a lo ancho, se deslizan hacia el costado, de borde a borde de la pantalla. Al cambiar de pestaña, la píldora azul se desliza hasta la nueva, la foto nueva se funde sobre la anterior con un zoom suave, el texto sube en cascada y la tarjeta ajusta su alto de a poco (tiempos en `theme.json` → `settings.custom.vitrina.cambio`) (`src/secciones/vitrina.js`; con "reducir movimiento" no se anima). En mobile y tablet vertical la foto va arriba; en tablet horizontal y escritorio, el texto va a la izquierda y la foto a la derecha, fundiéndose hacia el texto. En laptop y escritorio, el relleno, el logo y el párrafo crecen con la tarjeta hasta el tamaño del diseño (`theme.json` → `settings.custom.vitrina.escritorio`); desde 1440 px la foto ocupa toda la tarjeta, detrás del texto (`vitrina.amplio`). Cada pestaña tiene su foto (barra lateral del bloque "Imagen responsive"), el logo (bloque Imagen: el de Grillo MÁS está en la Biblioteca), título, texto, una tabla con el estilo **Datos** (etiqueta y valor separados por líneas) y dos botones (estilos **Claro** y **Secundario**).
- **Nuestro negocio (título y texto centrados):** título en azul y dos párrafos centrados (estilo de Grupo **Mensaje**: en laptop y escritorio el título corta como en el diseño y el cierre va en un solo renglón). El último lleva el estilo de párrafo **Cierre**, que lo separa más del resto, como frase de cierre (color en Estilos → Bloques → Párrafo → Cierre). En tablet, los párrafos forman una columna de unos 540 px, así todos se ven del mismo ancho. No trae relleno arriba porque va después de "Producto estrella", que ya deja su aire; si se mueve, se agrega en el panel Dimensiones del grupo.
- **Soluciones (tarjetas con foto):** tres tarjetas con la foto de fondo, un título, un texto y el enlace "Ver soluciones" (estilo de párrafo **Enlace con flecha**: la flecha la pone el estilo). Cada tarjeta es un Grupo con el estilo **Tarjeta con foto** y toda la tarjeta lleva a su enlace. Las tarjetas van en un Grupo con el estilo **Deslizable**: en el teléfono es un slider que se desliza con el dedo, con puntos debajo (`src/secciones/deslizable.js`). La foto se elige en la barra lateral del bloque "Imagen responsive". Para sumar una tarjeta, se duplica una. Va sin título propio, después de "Nuestro negocio".
- **Productos respaldados (tarjeta oscura con logos):** Grupo con el estilo **Tarjeta oscura** (fondo oscuro, esquinas redondeadas y contenido centrado; la parte resaltada del título, marcada con el formato **Acento**, sale en celeste), un Grupo con el estilo **Logos** (los logos en fila, centrados) y un botón con el estilo **Azul**. Cada logo es un bloque Imagen: se elige en la Biblioteca (versión para fondo oscuro) y su tamaño se pone en **Ajustes → Dimensiones → Ancho**; si no entran en la pantalla, se achican todos en la misma proporción. Para sumar un logo, se duplica uno. Va después de "Soluciones".
- **Alianzas comerciales (perfiles y logos):** franja oscura a todo el ancho (Grupo con fondo **Oscuro** y la clase `is-contexto-oscuro`: la parte resaltada del título sale en amarillo). Adentro: un Grupo **Encabezado** (antetítulo, título y párrafo centrados), un Grupo con el estilo **Perfiles** (filas separadas por líneas, cada una con un título, una descripción y una lista de beneficios sin viñetas), un Grupo con el estilo **Llamado** (un botón **Claro** centrado con una nota debajo) y un Grupo con el estilo **Logos en cuadros** (logos de aliados, cada uno en un cuadro igual; en el teléfono, de a tres por fila). Para sumar un perfil o un logo, duplicar uno. Hoy los cinco logos son el de Grillo MÁS, de ejemplo: cambiarlos por los de los aliados reales. "Proponer una alianza" apunta a `#` hasta que exista la página de contacto.
- **Pie de página:** franja azul marino con la marca (logo blanco, frase y redes), un mensaje con el botón de WhatsApp, las oficinas y la línea de derechos (bloque **Derechos reservados**: el año cambia solo). Viene del pattern "Pie de página", que carga la parte de plantilla del pie; los textos salen traducidos. Los enlaces de las redes apuntan a `#` hasta tener los perfiles.
- **Contacto (texto y formulario):** franja gris a todo el ancho, pegada a la de Alianzas. Las dos columnas llevan el estilo de Columnas **Texto y formulario** (con la tablet vertical van una debajo de la otra). A la izquierda, el título, un texto, el botón "¿Lo conversamos?" (WhatsApp), una línea y los datos de contacto (Grupo con el estilo **Datos de contacto**: cada etiqueta es un párrafo con el estilo **Antetítulo** y cada dato un párrafo sin tamaño elegido (crece con la pantalla, como los otros párrafos); los enlaces de correo y teléfono van sin subrayado). A la derecha, un Grupo con el estilo **Panel** (tarjeta blanca) con el bloque **Formulario de contacto**. Cada campo es un bloque **Campo de formulario**: para agregar uno, el "+" dentro del formulario (o duplicar uno); en la barra lateral se elige el tipo (texto corto, correo, teléfono, número, lista de opciones, casilla o texto largo), si es obligatorio, las opciones de una lista, el largo máximo y si ocupa toda la fila. La etiqueta se escribe sobre el campo. Lo que llega de cada campo se valida según su tipo, va en el correo y se guarda en Mensajes, sin tocar código. En la barra lateral del formulario (panel "Envío") se eligen el correo que recibe los mensajes ("Enviar a"; vacío = el de Ajustes → Generales) y el aviso que aparece al enviar; el texto del botón se escribe sobre él. Cada mensaje llega por correo y queda una copia en **Mensajes** (menú de wp-admin, solo administradores), guardada antes del correo. Los campos con asterisco son obligatorios; antes del botón, una suma o resta comprueba que no es un robot (la operación cambia sola en cada intento).
- **Diferenciales (tres frases):** tres columnas centradas, cada una con un título de estilo **Destacado** (palabra grande y liviana; tamaño y peso en Estilos → Bloques → Título → Destacado) y una frase en el color "Texto secundario". En mobile van una debajo de la otra, separadas por líneas finas; en laptop y escritorio, las líneas son verticales entre las columnas (estilo de Grupo **Frases**). En tablet y escritorio cada título se achica solo para entrar en un renglón.

- **Hero de producto (Grillo MÁS):** el bloque **Hero** con el diseño "Producto" (en el insertador, "Hero de producto"). Zonas fijas: la marca (logo del producto e ilustración, que se apaga hacia abajo), el contenido (insignias, título, texto, botón y nota) y la ficha (una insignia y los datos, cada uno un Grupo con el estilo **Dato**). Las insignias azules llevan el estilo de Insignia **Azul**. Lo usa la página "Grillo MÁS".

- **Calificación y etiqueta (Grillo MÁS):** Columnas con el estilo **Foto y texto** (con la tablet vertical, el título va arriba a lo ancho y la foto al lado del texto). Dos columnas: el logo de Grivalmar con "ECUADOR S.A.S.", el título y una foto (Imagen responsive con el estilo **Redondeada**); y el botón "Nomenclatura de empaques" (estilo **Azul**, a todo el ancho), los textos, el diagrama de la etiqueta (una imagen), un recuadro con un ejemplo (Grupo con el estilo **Ejemplo**: su primer Grupo es la caja del código) y una lista.
- **Hero de página (Quiénes somos):** el bloque Hero con el diseño **Página** (variación "Hero de página"): antetítulo, título, párrafo y botón en una columna a la izquierda, sobre una foto de fondo. Es el mismo bloque de Inicio: fondo, capa y animación se manejan igual. La parte resaltada del título (formato Acento) sale en celeste.
- **Cifras (Quiénes somos):** Grupo con el estilo **Cifras** (a todo el ancho, con una línea abajo) y un Grupo por cifra con dos párrafos: el valor y la descripción. Dos por fila en el teléfono y cuatro desde tablet, separadas por líneas finas. Para sumar una, se duplica un Grupo "Cifra".
- **Cómo trabajamos contigo (Quiénes somos):** Columnas con el estilo **Foto lateral** (la foto llena el alto del texto desde el iPad acostado) y, en la columna de texto, un Grupo con el estilo **Pasos** (cada paso: número, título y texto, separados por líneas). Para sumar un paso, se duplica uno y se cambia su número.
- **Misión, compromiso y visión (Quiénes somos):** franja gris con un Grupo "Encabezado" alineado a la izquierda y una grilla de tres Grupos con el estilo **Tarjeta con ícono** (ícono, título corto en mayúsculas y texto). Para sumar una tarjeta, se duplica una; el ícono se cambia en la Biblioteca de medios.
- **Oficinas (Quiénes somos):** Columnas con el Grupo "Encabezado" y un párrafo, y una grilla de dos Grupos con el estilo **Tarjeta con borde** (ícono de ubicación, nombre, texto, separador, dirección y teléfono). Para sumar una oficina, se duplica una tarjeta.
- **¿Quieres conocernos? (Quiénes somos):** el mismo estilo **Tarjeta de llamado**, con un Grupo en fila adentro: título y texto a la izquierda y el botón a la derecha (en el teléfono, abajo).
- **Índice (Soluciones):** Grupo con el estilo **Índice** (a todo el ancho, con una línea abajo) y un Grupo por ítem con dos párrafos: el número y el título, que enlaza al ancla de su sección. Para sumar uno, se duplica un Grupo "Ítem"; a la sección de destino se le pone el ancla en Avanzado → Ancla HTML.
- **Industrias (Soluciones):** Columnas con el estilo **Foto lateral**: la foto con una **Insignia** después (se ubica sola sobre la foto, abajo a la izquierda) y, al lado, antetítulo, título, texto, una lista con el estilo **Checks** y un enlace con flecha. Cada sección lleva su ancla (Avanzado → Ancla HTML) para el Índice.
- **Enlaces con raya:** estilo de Grupo para una fila de enlaces (las redes del pie): al pasar el cursor, una raya corta se desliza bajo cada enlace, como en el menú de la cabecera y en EN | ES.
- **Acciones (Responsabilidad social):** franja gris con un "Encabezado" y una grilla "Deslizable" (slider en el teléfono) de Grupos **Tarjeta con borde** (sin borde sobre la franja), cada uno con un bloque Ícono con el estilo **En cuadro**, un título y un texto.
- **Declaración destacada (Responsabilidad social):** **Tarjeta de llamado** con antetítulo, una frase (H2 sin tamaño: lo pone el estilo), insignias de contorno, un separador y un párrafo.
- **Llamado a la acción (Grillo MÁS):** Grupo con el estilo **Tarjeta de llamado** (caja oscura, acento amarillo) con unas Columnas: el título a la izquierda y el texto, los botones y una nota a la derecha. "Distribuir Grillo MÁS" lleva a la sección "Alianzas comerciales" de la portada (ancla `alianzas`). La nota no lleva tamaño: lo pone el estilo (más chica en el teléfono).

## Ampliar imágenes al hacer clic

En la barra lateral del bloque **Imagen** y de **Imagen responsive**, panel "Al hacer clic", la opción **Ampliar al hacer clic**: al tocar la imagen se agranda sobre la página, sobre un fondo oscuro, y al cerrarla vuelve a su lugar. No usarla si la imagen es un enlace. En Inicio está activa en la foto de Quiénes somos, en la foto y el logo de Producto estrella y en los logos de Productos respaldados.

## Página Contacto y formulario precargado

La página **Contacto** (`/contacto/`, en inglés `/en/contact/`) tiene la misma sección que Inicio. El botón Contacto de la cabecera lleva ahí. Un enlace puede llegar con campos del formulario ya elegidos o escritos, con el nombre del campo en la dirección: `/contacto/?tipo=alianza-comercial#formulario` elige "Alianza comercial" en "Tipo de consulta", y `&mensaje=Hola%20...` escribe el mensaje. Así están "Ser aliado comercial", "Proponer una alianza", "Solicitar ficha técnica" y "Distribuir Grillo MÁS".

## Íconos

Los íconos del tema (`assets/icons/`) están registrados como la colección "Grivalmar" del bloque Ícono de WordPress (`inc/iconos.php`): aparecen en la "Biblioteca de íconos" junto a los de WordPress. Son de línea y se dibujan solo con `<path>`, porque WordPress limpia los SVG registrados; el trazo lo pone `assets/css/iconos.css`. Para agregar uno: el SVG (24 × 24, solo `<path>`, con la clase `grivalmar-icono-trazo`) y una entrada en `grivalmar_iconos()`.

## Cabecera y menú

Se editan en **Apariencia → Editor**, sin tocar código:

- **Enlaces del menú:** Navegación → "Menú principal" (y "Menú principal (English)" para inglés).
- **Logo:** el logo del sitio (Identidad del sitio). Sobre fondos oscuros se usa con el estilo "Blanco".
- **Idioma y botón Contacto:** Patrones → Partes de plantilla → "Acciones de la cabecera". Es una sola parte, que aparece en la barra y en el menú móvil. El selector de idioma es un bloque que toma los idiomas de Ajustes → Idiomas: no se escriben enlaces a mano.
- **Tarjeta del menú móvil:** Patrones → Partes de plantilla → "Menú móvil".

La barra queda fija arriba al hacer scroll. Su color, radio y sombra están en Estilos → Bloques → Grupo → Barra.

La Biblioteca de medios acepta SVG (logos e íconos) solo de administradores, y rechaza los que traen scripts o referencias externas.

Al agregar o renombrar un archivo en `patterns/`, subir `Version` en `style.css` y `package.json`: WordPress guarda la lista de patterns en caché hasta que cambia la versión.

La página actual del menú se marca en naranja (color **Naranja (página actual)** de la paleta). Para que un enlace se marque, tiene que apuntar a la página (elegirla en el enlace del menú), no a una dirección escrita a mano.

## Idiomas (español e inglés, sin plugins)

El sitio es multilingüe con lo que trae WordPress: cada idioma tiene sus propias páginas y menús, enlazados entre sí. El idioma principal (español) va sin prefijo (`/`) y los demás con su código (`/en/`).

- **Idiomas del sitio:** Ajustes → Idiomas. Para agregar uno (por ejemplo, portugués): nombre, código (`pt`, va en la dirección y en hreflang), "Idioma de WordPress" (WordPress descarga sus textos al guardar), orden en el selector y lema del sitio en ese idioma. Uno solo es el principal.
- **Traducir una página o entrada:** en el editor, barra lateral → panel **Idioma** → "Crear traducción". Se crea un borrador con los mismos bloques; se traduce cada bloque y se publica. Desde ese panel se salta de una versión a la otra. El título SEO y la meta descripción se cargan en cada versión.
- **Traducir un menú:** Apariencia → Editor → Navegación → el menú → panel **Idioma** → "Crear traducción". Se cambian las etiquetas y los enlaces de la copia.
- **Partes de plantilla y patterns con texto propio:** si una parte se editó en el Editor del sitio, su texto queda fijo. Para otro idioma se crea otra parte con el código al final del slug (por ejemplo `cabecera-acciones-en`) y se usa sola en ese idioma.
- **Textos del tema** (botón "Contacto", página 404, textos del editor): están en `languages/`. Al agregar textos nuevos o un idioma nuevo: `npm run i18n:pot`, después `npm run i18n:po` (o crear `languages/<locale>.po` copiando el `.pot`), traducir el `.po` con Poedit o un editor de texto, y `npm run i18n:compilar`.

**SEO:** cada versión tiene su `<html lang>`, su canonical, los `<link rel="alternate" hreflang>` hacia las otras (más `x-default`, que es la versión en el idioma principal) y su `og:locale`. El sitemap lista todas. Una página pedida con la dirección de otro idioma redirige (301) a la suya.

**Idioma del navegador:** la primera visita a la portada (`/`) va a la portada del idioma del navegador (302), si existe. No se redirige nunca en otras páginas, ni si se llega desde otra página del sitio (el escritorio de WordPress no cuenta), ni a los buscadores (no mandan idioma: ven la portada principal y encuentran las demás por hreflang). Si el visitante elige un idioma en el selector, se guarda en la cookie `grivalmar_idioma` (1 año) y manda sobre el navegador: para probar la detección, usar una ventana privada. Es una cookie de preferencia, sin datos personales: mencionarla en la política de cookies.

## Seguridad: agregar en `wp-config.php`

El tema no edita `wp-config.php`. Antes de publicar, agregar esta línea arriba de `/* That's all, stop editing! */`:

```php
define( 'DISALLOW_FILE_EDIT', true ); // Apaga los editores de archivos de temas y plugins en wp-admin.
```
