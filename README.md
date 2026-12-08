# Portfolio de arte de Paula Perosanz

Portfolio personal de ilustración y primer proyecto propio con los conocimientos adquiridos en Desarrollo
de Aplicaciones Web (DAW). 
La primera versión presenta una galería de ilustraciones con cuatro obras.


## Autoría

Paula Perosanz.


## Vista previa

![Primera versión de la web, galería de ilustraciones](./capturas/galeria-fase-1.1.gif)


## Estado del proyecto

- **Fase 1.1 · Galería estática.** Creé la primera versión con HTML, CSS y Bootstrap.
- **Fase 1.2 · Galería conectada a MySQL.** Incorporé PHP para consultar los datos de las cuatro ilustraciones y mostrarlas con el diseño original.


## Cómo funciona la galería

La página principal de la fase 1.2 es `index.php`. Cuando abro la galería, PHP se conecta a la base de datos `web_arte` mediante PDO y consulta la tabla `obras`. Cada fila contiene el nombre del archivo de imagen, su texto alternativo, su pie de foto y su posición en la galería.

La consulta usa `ORDER BY orden` para que PHP reciba las obras en el orden de la galería. Después, `fetchAll(PDO::FETCH_ASSOC)` guarda las filas en una lista y me permite acceder a cada dato por el nombre de su columna.

Los archivos de imagen siguen en la carpeta `imagenes/` y MySQL guarda sus nombres y demás datos.


## Cómo ejecutar la galería en local

Necesitas PHP con la extensión `pdo_mysql` y un servidor MySQL en marcha. La configuración actual de `index.php` espera que MySQL esté en `127.0.0.1`, en el puerto `3306`.

1. Abre `base_de_datos.sql` en MySQL Workbench y ejecútalo una vez para crear `web_arte`, crear la tabla `obras` e insertar las cuatro ilustraciones. Si ya tienes las cuatro filas cargadas, salta este paso para evitar duplicados.
2. En la terminal de macOS, sitúate en la carpeta del proyecto y ejecuta estos comandos uno a uno. Introduce los datos de tu usuario de MySQL cuando se te pidan. La contraseña no se muestra mientras la escribes.

   read 'WEB_ARTE_USUARIO?Usuario de MySQL: '
   read -rs 'WEB_ARTE_CLAVE?Contraseña de MySQL: '
   export WEB_ARTE_USUARIO WEB_ARTE_CLAVE
   php -S 127.0.0.1:8000

3. Deja la terminal abierta y entra en [http://127.0.0.1:8000/index.php]. Deberías ver las cuatro ilustraciones.


## Estructura del proyecto

- `index.html` — Página principal original de la galería.
- ìndex.php` - Página principal de la galería con conexión a la BD.
- `estilos.css` — Estilos propios.
- `imagenes/` — Logo e ilustraciones.
- `base_de_datos.sql` BD MySQL con la tabla que contiene todas las ilustraciones de la galería.


## Próximas fases

- **Fase 2.** Crear un panel privado
  para añadirlas, editarlas y eliminarlas.
- **Fase 3.** Organizar las obras por categorías o colecciones y añadir filtros.
- **Fase 4.** Ampliar la web con nuevas secciones y mejoras. Como una pestaña para leer el comic que publicaré, y otra para pequeñas animaciones.


## Qué aprendí en la fase 1.2

- **Conectar PHP con MySQL mediante PDO.** En clase ya había aprendido a escribir consultas SQL. En este proyecto aprendí a ejecutar un `SELECT` desde PHP y a leer las filas que devuelve MySQL.
- **Generar HTML con datos de la base de datos.** Empecé por la ilustración destacada. Usé el nombre del archivo guardado en MySQL para rellenar el atributo `src` de su imagen. Después apliqué la misma idea a las otras ilustraciones, a los textos alternativos (`alt`) y al pie de foto de Evelin, manteniendo el diseño de la galería.
- **Comprobar el funcionamiento por etapas.** Primero usé `prueba.php` para comprobar que el servidor local ejecutaba PHP. Después hice que ese archivo mostrara los cuatro nombres de imagen que devolvía MySQL. Una vez comprobada la consulta, la incorporé a `index.php`.
- **Configurar la conexión sin guardar la contraseña en el código.** Usé variables de entorno para pasarle a PHP el usuario y la contraseña de MySQL desde la terminal.
