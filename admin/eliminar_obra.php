<?php
require __DIR__ . '/proteger_sesion.php';
require __DIR__ . '/../conexion.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1],
]);

if (!$id) {
    http_response_code(400);
    exit('Identificador de obra no válido.');
}

$_SESSION['token_eliminacion'] ??= bin2hex(random_bytes(32));
$confirmado = $_SERVER['REQUEST_METHOD'] === 'POST';

if ($confirmado) {
    $token = $_POST['token_eliminacion'] ?? '';

    if (!is_string($token) || !hash_equals($_SESSION['token_eliminacion'], $token)) {
        http_response_code(403);
        exit('Petición no válida.');
    }
}

$mensaje = '';

try {
    if ($confirmado) {
        $conexion->beginTransaction();
    }

    $sql = 'SELECT archivo_imagen FROM obras WHERE id = :id';
    if ($confirmado) {
        $sql .= ' FOR UPDATE';
    }

    $consulta = $conexion->prepare($sql);
    $consulta->execute(['id' => $id]);
    $archivo = $consulta->fetchColumn();

    if ($archivo === false) {
        if ($confirmado) {
            $conexion->rollBack();
        }

        http_response_code(404);
        exit('La obra ya no existe.');
    }

    if ($confirmado) {
        $borrar = $conexion->prepare('DELETE FROM obras WHERE id = :id');
        $borrar->execute(['id' => $id]);

        $referencias = $conexion->prepare(
            'SELECT COUNT(*) FROM obras WHERE archivo_imagen = :archivo'
        );
        $referencias->execute(['archivo' => $archivo]);
        $imagenCompartida = (int) $referencias->fetchColumn() > 0;

        $conexion->commit();

        if (!$imagenCompartida) {
            $mensaje = 'La obra se borró de la galería. Revisa el archivo en la carpeta imagenes.';

            if (preg_match('/\A[^\/\\\\]+\.(?:jpe?g|png|webp|gif)\z/i', $archivo)) {
                $ruta = __DIR__ . '/../imagenes/' . $archivo;

                if (!file_exists($ruta) || (is_file($ruta) && unlink($ruta))) {
                    $mensaje = '';
                }
            }
        }

        if ($mensaje === '') {
            header('Location: index.php', true, 303);
            exit;
        }
    }
} catch (PDOException $excepcion) {
    if ($conexion->inTransaction()) {
        $conexion->rollBack();
    }

    error_log($excepcion->getMessage());
    http_response_code(500);
    exit('No se ha podido eliminar la obra.');
}
?>

<h1>Eliminar obra</h1>

<?php if ($mensaje !== ''): ?>
    <p role="alert"><?= htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8') ?></p>
    <a href="index.php">Volver al panel</a>
<?php else: ?>
    <p>
        ¿Quieres eliminar la obra con la imagen
        <strong><?= htmlspecialchars($archivo, ENT_QUOTES, 'UTF-8') ?></strong>?
    </p>

    <form method="post">
        <input type="hidden" name="token_eliminacion"
               value="<?= htmlspecialchars($_SESSION['token_eliminacion'], ENT_QUOTES, 'UTF-8') ?>">
        <button type="submit">Sí, eliminar obra</button>
        <a href="index.php">Cancelar</a>
    </form>
<?php endif; ?>