# Portfolio de arte de Paula Perosanz

Portfolio personal de ilustración y primer proyecto propio en Desarrollo de Aplicaciones Web (DAW). Empecé creando una galería de cuatro ilustraciones con HTML, CSS y Bootstrap. Después conecté la galería a MySQL con PHP y añadí un panel privado desde el que puedo gestionar las obras.

## Vista previa

![Primera versión de la galería de ilustraciones](./capturas/galeria-fase-1.1.gif)

![Página privada de administración](./capturas/admin.gif)

## Estado del proyecto

 1.1 · Galería estática | Creé la primera versión con HTML, CSS y Bootstrap. 
 1.2 · Galería conectada a MySQL | Incorporé PHP y PDO para consultar las cuatro ilustraciones y mostrarlas con el diseño original.
 2 · Panel privado | Añadí el inicio y cierre de sesión y completé las operaciones de alta, consulta, edición y borrado de obras. 

## Cómo funciona la galería pública

La galería actual se abre desde `index.php`. PHP usa la conexión compartida de `conexion.php` para consultar la tabla `obras` de la base de datos `web_arte`. Cada fila guarda el nombre del archivo de imagen, el texto alternativo, el pie de foto opcional, el orden y la distribución. Los archivos de imagen están en `imagenes/`.

La consulta ordena las obras por `orden` y usa el `id` para desempatar. Con `fetchAll(PDO::FETCH_ASSOC)`, PHP puede acceder a cada dato por el nombre de su columna. Los cambios hechos desde el panel se reflejan en la galería al recargarla.

Cada obra tendrá un valor de `distribución` con tres valores posibles:
| Destacada | Ocupa el ancho disponible de su contenedor. Si tiene pie de foto, se muestra debajo. 
| Media fila | Puede compartir fila con otra obra en pantallas anchas. 
| Centrada | Se muestra centrada en su propia fila. 

## Cómo funciona el panel de administración

El panel está en `admin/`. Para entrar, PHP busca el usuario en la tabla `administradores` y comprueba la contraseña introducida con `password_verify()`. Si las credenciales son correctas, guarda el identificador del administrador en la sesión. Las páginas privadas comprueban esa sesión antes de dar acceso.

La sesión caduca tras 30 minutos de inactividad o al llegar a una hora desde el inicio de sesión. PHP comprueba esos límites al acceder a una página protegida o al recargarla. También se puede cerrar la sesión mediante el botón del panel.

El panel permite consultar, modificar, añadir y eliminar las obras, sus textos, orden y distribuición.

## Cómo ejecutar el proyecto en local

Necesitas PHP con las extensiones `pdo_mysql`, `fileinfo` y `mbstring`, y un servidor MySQL en marcha. El panel también necesita permiso de escritura en `imagenes/` para guardar y borrar archivos. La configuración local usa MySQL en `127.0.0.1:3306` y la base de datos `web_arte`.

1. **Prepara la base de datos.** En una instalación nueva, abre `base_de_datos.sql` en MySQL Workbench y ejecútalo para crear la base de datos, las tablas y las obras iniciales. Si ya tienes la base de datos de la fase 1.2, aplica solo los cambios de estructura que te falten, como la tabla `administradores` y la columna `distribucion`. Ejecutar de nuevo los `INSERT` iniciales puede duplicar las obras.
2. **Crea una cuenta si vas a usar el panel de administración.** Genera el hash de una contraseña propia con `password_hash()` de PHP e inserta el usuario y el hash en la tabla `administradores`, siguiendo las columnas definidas en el SQL. Esta cuenta sirve para entrar al panel. Las credenciales de MySQL del siguiente paso sirven para conectar PHP con la base de datos.
3. **Arranca el servidor de PHP.** Desde la carpeta del proyecto, ejecuta estos comandos en la terminal de macOS con `zsh`. Introduce tu usuario y contraseña de MySQL cuando se te pidan. La contraseña queda oculta mientras escribes.

   read 'WEB_ARTE_USUARIO?Usuario de MySQL: '
   read -rs 'WEB_ARTE_CLAVE?Contraseña de MySQL: '
   export WEB_ARTE_USUARIO WEB_ARTE_CLAVE
   php -S 127.0.0.1:8000
   
4. **Abre la web.** Deja la terminal abierta y entra en la [galería pública](http://127.0.0.1:8000/index.php) o en el [inicio de sesión del panel](http://127.0.0.1:8000/admin/login.php).

## Estructura del proyecto

 `index.html`  Primera versión estática de la galería. 
 `index.php`  Galería pública generada a partir de las obras de MySQL. 
 `conexion.php`  Crea la conexión PDO compartida y lee las credenciales de MySQL desde variables de entorno. 
 `estilos.css`  Estilos propios de la galería. 
 `base_de_datos.sql`  Define la estructura de la base de datos y los datos iniciales de la galería. 
 `admin/login.php`  Muestra el formulario de acceso del panel de admin. y comprueba las credenciales. 
 `admin/proteger_sesion.php`  Comprueba la sesión y aplica los límites de tiempo del acceso. 
 `admin/logout.php`  Procesa el cierre de sesión. 
 `admin/index.php`  Lista las obras y enlaza las acciones de gestión. 
 `admin/anadir.php`  Valida el formulario, guarda la imagen y crea la obra. 
 `admin/editar.php`  Carga una obra por su ID y guarda los cambios del formulario. 
 `admin/eliminar.php`  Muestra la confirmación y procesa el borrado de la obra y, cuando corresponde, de su archivo. 
 `imagenes/`  Contiene el logo, las ilustraciones originales y las imágenes subidas desde el panel. 
 `capturas/`  Guarda las demostraciones de la web que se enlazan desde este README. 

## Qué aprendí

### Fase 2 · Panel privado y gestión de obras

- **Controlar el acceso con sesiones de PHP.** Aprendí a guardar el identificador del administrador al iniciar sesión, comprobarlo desde las páginas privadas y aplicar límites de tiempo. También aprendí a generar un hash con `password_hash()` y comprobar la contraseña con `password_verify()`.
- **Procesar formularios.** Usé `GET` para identificar la obra que abro y `POST` para enviar cambios. Aprendí a validar los campos en PHP y a comprobar un token de sesión en formularios de gestión como el de borrado.
- **Completar un CRUD con consultas preparadas.** Pasé de consultar las obras con `SELECT` a crearlas con `INSERT`, modificarlas con `UPDATE` y eliminarlas con `DELETE`. Usé parámetros como `:id` para pasar los valores de PHP a las consultas.
- **Subir y reemplazar archivos.** Aprendí a usar `multipart/form-data` y `$_FILES`, comprobar el tipo de la imagen y guardarla con un nombre generado. En edición, usé `COALESCE` para conservar la imagen actual cuando dejo vacío el selector.
- **Relacionar los datos con los archivos del proyecto.** Al implementar el borrado entendí que quitar una fila de MySQL y quitar su archivo son dos operaciones distintas. Aprendí a comprobar si otra obra usa la misma imagen antes de retirarla de la carpeta.
- **Adaptar el diseño a una galería dinámica.** Usé clases de Bootstrap según la distribución de cada obra y ajusté el ancho de las destacadas para que las imágenes pequeñas también ocupen todo su contenedor.

## Próximas fases
- Pensar de nuevo que más funciones y páginas quiero incorporar a mi web.
