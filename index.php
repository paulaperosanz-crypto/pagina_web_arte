<?php
$conexion = new PDO(
    'mysql:host=127.0.0.1;port=3306;dbname=web_arte;charset=utf8mb4',
    getenv('WEB_ARTE_USUARIO'),
    getenv('WEB_ARTE_CLAVE')
);

$consulta = $conexion->query(
    'SELECT archivo_imagen, texto_alternativo, pie_de_foto FROM obras ORDER BY orden'
);

$obras = $consulta->fetchAll(PDO::FETCH_ASSOC);
$destacada = $obras[0];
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
        <figure class="mx-auto obra-destacada">
            <img class="img-fluid" src="imagenes/<?= htmlspecialchars($destacada['archivo_imagen'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($destacada['texto_alternativo'], ENT_QUOTES, 'UTF-8') ?>">
            <?php if (!empty($destacada['pie_de_foto'])): ?>
            <figcaption><?= htmlspecialchars($destacada['pie_de_foto'], ENT_QUOTES, 'UTF-8') ?></figcaption>
            <?php endif; ?>
        </figure>


        <div class="container-fluid px-3" style="max-width: 3000px;">
            <div class="row gx-4 justify-content-center galeria-obras">

                <div class="col-12 col-md-6">
                    <figure class="m-0">
                        <img class="ilustracion-horizontal" src="imagenes/<?= htmlspecialchars($obras[1]['archivo_imagen'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($obras[1]['texto_alternativo'], ENT_QUOTES, 'UTF-8') ?>">
                    </figure>
                </div>

                <div class="col-12 col-md-6">
                    <figure class="m-0">
                        <img class="ilustracion-horizontal" src="imagenes/<?= htmlspecialchars($obras[2]['archivo_imagen'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($obras[2]['texto_alternativo'], ENT_QUOTES, 'UTF-8') ?>">
                    </figure>
                </div>

                <div class="col-10 col-md-5">
                    <figure class="m-0 obra-final">
                        <img class="img-fluid" src="imagenes/<?= htmlspecialchars($obras[3]['archivo_imagen'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($obras[3]['texto_alternativo'], ENT_QUOTES, 'UTF-8') ?>">
                    </figure>
                </div>

            </div>
        </div>
    </main>

    <footer class="pie-pagina">
        <small>© 2026 Paula Perosanz · Todos los derechos reservados.</small>
    </footer>

</body>

</html>