# Portfolio de arte de Paula Perosanz

Portfolio personal de ilustración y primer proyecto propio con los conocimientos adquiridos en Desarrollo
de Aplicaciones Web (DAW). 
La primera versión presenta una galería de ilustraciones con cuatro obras.

## Autoría

Paula Perosanz.

## Vista previa

![Primera versión de la web, galería de ilustraciones](./capturas/galeria-fase-1.1.gif)

## Fase 1 · Galería pública

La galería se adapta al ancho de la pantalla. Las ilustraciones horizontales
pueden verse en paralelo en escritorio y se apilan verticalmente en pantallas estrechas.

- **HTML** para organizar la galería. Cada obra está dentro de un `<figure>`.
  La ilustración principal incluye un pie de imagen con `<figcaption>`.
- **Bootstrap** para la cuadrícula responsive, el centrado y parte del espaciado.
- **CSS propio** para el aspecto de la página y el tamaño adaptable del logo.

## Cómo ver la web

Abre `index.html` en un navegador. Se necesita conexión a internet para
cargar Bootstrap y la tipografía desde sus respectivos servicios.

## Estructura del proyecto

- `index.html` — Página principal de la galería.
- `estilos.css` — Estilos propios.
- `imagenes/` — Logo e ilustraciones.

## Próximas fases

- **Fase 2.** Cargar las obras desde MySQL con PHP y crear un panel privado
  para añadirlas, editarlas y eliminarlas.
- **Fase 3.** Organizar las obras por categorías o colecciones y añadir filtros.
- **Fase 4.** Ampliar la web con nuevas secciones y mejoras. Como una pestaña para leer el comic que publicaré, y otra para pequeñas animaciones.

## Qué aprendí

- A organizar una galería con HTML semántico, usando `<figure>` para
  agrupar cada obra y `<figcaption>` cuando la ilustración tiene un pie.
- A combinar las clases de Bootstrap con CSS propio para adaptar
  la distribución de las obras a pantallas de distintos tamaños.
- A ajustar el ancho del logo al tamaño de la ventana y comprobar
  en el navegador a partir de qué ancho empezaba a reducirse.