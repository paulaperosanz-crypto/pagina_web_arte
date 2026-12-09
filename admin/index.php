<?php
require __DIR__ . '/proteger_sesion.php';

$_SESSION['token_salida'] ??= bin2hex(random_bytes(32));

require __DIR__ . '/../conexion.php';

$consulta = $conexion->query(
    'SELECT id, archivo_imagen, orden FROM obras ORDER BY orden, id'
);

$obras = $consulta->fetchAll(PDO::FETCH_ASSOC);

?>

<form method="post" action="logout.php">
  <input type="hidden" name="token_salida" value="<?= $_SESSION['token_salida'] ?>">
  <button type="submit">Cerrar sesión</button>
</form>

<h1>Panel de gestió de contenido</h1>

<h2>Ilustraciones HIGHLIGHTS</h2>

<a href="anadir_obra.php">Añadir obra</a>

<table>
  <thead>
    <tr>
      <th>ID</th>
      <th>Archivo</th>
      <th>Orden</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($obras as $obra): ?>
      <tr>
        <td><?= (int) $obra['id'] ?></td>
        <td><?= htmlspecialchars($obra['archivo_imagen'], ENT_QUOTES, 'UTF-8') ?></td>
        <td><?= (int) $obra['orden'] ?></td>
        <th>Acciones</th>
        <td>
        <a href="editar_obra.php?id=<?= (int) $obra['id'] ?>">Editar</a>
        <a href="eliminar_obra.php?id=<?= (int) $obra['id'] ?>">Eliminar</a>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>