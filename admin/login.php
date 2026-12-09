<?php
session_start();

$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario'] ?? '');
    $contrasena = $_POST['contrasena'] ?? '';

  	require __DIR__ . '/../conexion.php';

    $consulta = $conexion->prepare(
        'SELECT id, password_hash FROM administradores WHERE usuario = :usuario'
    );
    $consulta->execute(['usuario' => $usuario]);
    $administradora = $consulta->fetch(PDO::FETCH_ASSOC);

    if ($administradora && password_verify($contrasena, $administradora['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['administradora_id'] = $administradora['id'];
        $_SESSION['inicio_sesion'] = time();
        $_SESSION['ultima_actividad'] = $_SESSION['inicio_sesion'];
        header('Location: index.php');
        exit;
    } else {
        $mensaje = 'Usuario o contraseña incorrectos.';
    }
}
?>


<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Acceso al panel</title>
</head>
<body>
  <main>
    <h1>Acceso al panel de gestión de contenido</h1>
    
    <?php if ($mensaje !== ''): ?>
        <p><?= htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <form method="post" action="login.php">
      <label for="usuario">Usuario</label>
      <input type="text" id="usuario" name="usuario" autocomplete="username" required>

      <label for="contrasena">Contraseña</label>
      <input type="password" id="contrasena" name="contrasena"
             autocomplete="current-password" required>

      <button type="submit">Entrar</button>
    </form>
  </main>
</body>
</html>