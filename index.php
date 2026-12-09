<?php
require __DIR__ . '/conexion.php';

$consulta = $conexion->query(
    'SELECT archivo_imagen, texto_alternativo, pie_de_foto, distribucion
     FROM obras
     ORDER BY orden, id'
);

$obras = $consulta->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">


<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    <link rel="stylesheet" href="estilos.css">
    <meta charset="UTF-8">
    <meta name="vewport" content="width=device-width, initial-scale=1">
    <title>Illustrations | Paula Perosanz</title>
    <link rel="icon" type="image/png" href="imagenes/favicon.png">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@600&display=swap">
</head>

<body>
    <header class="text-center pt-2 pb-4">
        <img class="img-fluid logo-web" src="imagenes/logo_web_4.png" alt="Paula Perosanz">
    </header>

    <main>
        <h1 class="text-center">HIGHLIGHT</h1>

       <div class="container-fluid px-3" style="max-width: 3000px;">
        <div class="row gx-4 justify-content-center galeria-obras">

    <?php foreach ($obras as $obra): ?>
      <?php
      $distribucion = $obra['distribucion'];

      if ($distribucion === 'media_fila') {
          $claseColumna = 'col-12 col-md-6';
          $claseImagen = 'ilustracion-horizontal';
      } else {
          $claseColumna = 'col-12';
          $claseImagen = $distribucion === 'destacada' ? 'img-fluid w-100' : 'img-fluid';
      }
      ?>

      <div class="<?= $claseColumna ?>">
        <?php if ($distribucion === 'destacada'): ?>
          <figure class="mx-auto" style="width: calc(100% - 80px); max-width: 3000px; margin-bottom: 75px;">
        <?php elseif ($distribucion === 'centrada'): ?>
          <figure class="m-0 obra-final">
        <?php else: ?>
          <figure class="m-0">
        <?php endif; ?>

          <img
            class="<?= $claseImagen ?>"
            src="imagenes/<?= htmlspecialchars($obra['archivo_imagen'], ENT_QUOTES, 'UTF-8') ?>"
            alt="<?= htmlspecialchars($obra['texto_alternativo'], ENT_QUOTES, 'UTF-8') ?>"
          >

          <?php if ($distribucion === 'destacada' && !empty($obra['pie_de_foto'])): ?>
            <figcaption><?= htmlspecialchars($obra['pie_de_foto'], ENT_QUOTES, 'UTF-8') ?></figcaption>
          <?php endif; ?>
        </figure>
      </div>
    <?php endforeach; ?>

  </div>
</div>
    </main>

    <footer class="pie-pagina">
        <small>© 2026 Paula Perosanz · Todos los derechos reservados.</small>
    </footer>

</body>

</html>