<?php
require __DIR__ . '/proteger_sesion.php';

$_SESSION['token_alta'] ??= bin2hex(random_bytes(32));
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['token'] ?? '';
    $alt = trim($_POST['texto_alternativo'] ?? '');
    $pie = trim($_POST['pie_de_foto'] ?? '');
    $orden = filter_input(INPUT_POST, 'orden', FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 2147483647],
    ]);
    $distribucion = $_POST['distribucion'] ?? '';
    $imagen = $_FILES['imagen'] ?? [];

    if (!is_string($token) || !hash_equals($_SESSION['token_alta'], $token)) {
        $error = 'El formulario ha caducado. Recarga la página e inténtalo de nuevo.';
    } elseif (!preg_match('/\A.{1,255}\z/us', $alt) || !preg_match('/\A.{0,255}\z/us', $pie)) {
        $error = 'Escribe un texto alternativo y usa como máximo 255 caracteres por campo.';
    } elseif (!$orden || !in_array($distribucion, ['centrada', 'media_fila', 'destacada'], true)) {
        $error = 'Indica un orden válido y elige una distribución.';
    } elseif (($imagen['error'] ?? null) !== UPLOAD_ERR_OK) {
        $error = 'No se ha podido recibir la imagen. Prueba con un archivo más pequeño.';
    } else {
        $extensiones = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];
        $tipo = (new finfo(FILEINFO_MIME_TYPE))->file($imagen['tmp_name']);
        $extension = $extensiones[$tipo] ?? null;

        if ($extension === null) {
            $error = 'Elige una imagen JPG, PNG o WebP.';
        } else {
            require __DIR__ . '/../conexion.php';

            $nombre = bin2hex(random_bytes(16)) . '.' . $extension;
            $destino = __DIR__ . '/../imagenes/' . $nombre;

            if (!move_uploaded_file($imagen['tmp_name'], $destino)) {
                $error = 'No se ha podido guardar el archivo en la carpeta imagenes.';
            } else {
                try {
                    $consulta = $conexion->prepare(
                        'INSERT INTO obras
                            (archivo_imagen, texto_alternativo, pie_de_foto, orden, distribucion)
                         VALUES (:imagen, :alt, :pie, :orden, :distribucion)'
                    );
                    $consulta->execute([
                        'imagen' => $nombre,
                        'alt' => $alt,
                        'pie' => $pie === '' ? null : $pie,
                        'orden' => $orden,
                        'distribucion' => $distribucion,
                    ]);

                    header('Location: index.php', true, 303);
                    exit;
                } catch (PDOException $excepcion) {
                    unlink($destino);
                    error_log($excepcion->getMessage());
                    $error = 'No se ha podido registrar la obra en la base de datos.';
                }
            }
        }
    }
}
?>

<h1>Añadir obra</h1>

<?php if ($error !== ''): ?>
    <p role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>

<form method="post" enctype="multipart/form-data">

    <input type="hidden" name="token"
       value="<?= htmlspecialchars($_SESSION['token_alta'], ENT_QUOTES, 'UTF-8') ?>">

    <p>
        <label for="imagen">Imagen</label>
        <input type="file" id="imagen" name="imagen"
               accept="image/jpeg,image/png,image/webp" required>
    </p>

    <p>
        <label for="texto_alternativo">Texto alternativo</label>
        <input type="text" id="texto_alternativo" name="texto_alternativo"
               maxlength="255" required>
    </p>

    <p>
        <label for="pie_de_foto">Pie de foto (opcional)</label>
        <input type="text" id="pie_de_foto" name="pie_de_foto" maxlength="255">
    </p>

    <p>
        <label for="orden">Orden en la galería</label>
        <input type="number" id="orden" name="orden" min="1" required>
    </p>

    <p>
        <label for="distribucion">Distribución</label>
        <select id="distribucion" name="distribucion" required>
            <option value="centrada">Centrada</option>
            <option value="media_fila">Media fila</option>
            <option value="destacada">Destacada</option>
        </select>
    </p>

    <button type="submit">Guardar obra</button>
</form>

<p><a href="index.php">Volver al panel</a></p>