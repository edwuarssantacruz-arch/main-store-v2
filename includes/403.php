<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 - Acceso denegado</title>
    <link rel="icon" type="image/png" href="<?= BASE_URL ?>assets/img/Main-Store-ICONO.png">
    <link href="<?= BASE_URL ?>assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;800&display=swap" rel="stylesheet">
    <link href="<?= BASE_URL ?>assets/css/sb-admin-2.min.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>assets/css/app.css" rel="stylesheet">
</head>
<body class="bg-gradient-primary">
<div class="container text-center text-white" style="padding-top:15vh">
    <i class="fas fa-lock fa-3x text-primary mb-4"></i>
    <h1 class="display-1 font-weight-bold text-primary">403</h1>
    <p class="lead">Su perfil no tiene permiso para acceder a esta opción.</p>
    <a href="<?= BASE_URL . (current_user() ? home_path() : 'login.php') ?>" class="btn btn-light">Volver al inicio</a>
</div>
</body>
</html>
