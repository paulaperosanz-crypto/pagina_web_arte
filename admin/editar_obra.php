<?php
require __DIR__ . '/proteger_sesion.php';
require __DIR__ . '/../conexion.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1],
]);

if (!$id) {
    http_response_code(400);
    exit('ID de obra no válido.');
}

$consulta = $conexion->prepare('SELECT pie_de_foto, orden, distribucion FROM obras WHERE id = :id');
$consulta->execute(['id' => $id]);
$obra = $consulta->fetch(PDO::FETCH_ASSOC);

if (!$obra) {
    http_response_code(404);
    exit('No se encontró esa obra.');
}

$_SESSION['token_edicion'] ??= bin2hex(random_bytes(32));
$pie = $obra['pie_de_foto'] ?? '';
$orden = (int) $obra['orden'];
$distribucion = $obra['distribucion'];

$distribuciones = [
    'destacada' => 'Destacada',
    'media_fila' => 'Media fila',
    'centrada' => 'Centrada',
];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['token_edicion'] ?? '';

    if (!is_string($token) || !hash_equals($_SESSION['token_edicion'], $token)) {
        http_response_code(403);
        exit('Petición no válida.');
    }

    $pieEnviado = $_POST['pie_de_foto'] ?? null;
    $ordenEnviado = filter_input(INPUT_POST, 'orden', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1, 'max_range' => 2147483647],
    ]);
    $distribucionEnviada = $_POST['distribucion'] ?? '';

    if (!is_string($pieEnviado) || mb_strlen(trim($pieEnviado)) > 255) {
    $error = 'El pie de foto debe tener como máximo 255 caracteres.';
    } elseif ($ordenEnviado === false || $ordenEnviado === null) {
    $error = 'Introduce un número entero positivo para el orden.';
    } elseif (!is_string($distribucionEnviada) || !isset($distribuciones[$distribucionEnviada])) {
    $error = 'Selecciona una distribución válida.';
    } else {
    $pie = trim($pieEnviado);

    $nombreNuevo = null;
    $destinoNuevo = null;
    $imagen = $_FILES['imagen'] ?? [];
    $errorSubida = $imagen['error'] ?? UPLOAD_ERR_NO_FILE;

    if ($errorSubida === UPLOAD_ERR_OK) {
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
            $nombreNuevo = bin2hex(random_bytes(16)) . '.' . $extension;
            $destinoNuevo = __DIR__ . '/../imagenes/' . $nombreNuevo;

            if (!move_uploaded_file($imagen['tmp_name'], $destinoNuevo)) {
                $error = 'No se ha podido guardar la imagen nueva.';
            }
        }
    } elseif ($errorSubida !== UPLOAD_ERR_NO_FILE) {
        $error = 'No se ha podido recibir la imagen. Prueba con un archivo más pequeño.';
    }

    $actualizar = $conexion->prepare(
        'UPDATE obras
         SET pie_de_foto = :pie, orden = :orden, distribucion = :distribucion, archivo_imagen = COALESCE(:imagen, archivo_imagen)
         WHERE id = :id'
    );
    $actualizar->execute([
        'pie' => $pie === '' ? null : $pie,
        'orden' => $ordenEnviado,
        'distribucion' => $distribucionEnviada,
        'imagen' => $nombreNuevo,
        'id' => $id,
    ]);

    header('Location: index.php', true, 303);
    exit;
}
}
?>



<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Editar obra</title>
</head>
<body>
  <h1>Editar obra</h1>

  <?php if ($error !== ''): ?>
    <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
  <?php endif; ?>

  <form method="post" enctype="multipart/form-data">
    <input type="hidden" name="token_edicion" value="<?= $_SESSION['token_edicion'] ?>">

    <label for="pie_de_foto">Pie de foto</label>
    <textarea id="pie_de_foto" name="pie_de_foto" maxlength="255"><?= htmlspecialchars($pie, ENT_QUOTES, 'UTF-8') ?></textarea>

    <label for="orden">Orden</label>
    <input type="number" id="orden" name="orden" min="1" step="1"
       value="<?= (int) $orden ?>" required>

    <label for="distribucion">Distribución</label>
    <select id="distribucion" name="distribucion" required>
    <?php foreach ($distribuciones as $valor => $etiqueta): ?>
        <option value="<?= $valor ?>" <?= $distribucion === $valor ? 'selected' : '' ?>>
            <?= $etiqueta ?>
        </option>
    <?php endforeach; ?>
    </select>

    <p>
    <label for="imagen">Reemplazar imagen (opcional)</label>
    <input type="file" id="imagen" name="imagen"
           accept="image/jpeg,image/png,image/webp">
    </p>

    <button type="submit">Guardar cambios</button>
    <a href="index.php">Volver al panel</a>
  </form>
</body>
</html>