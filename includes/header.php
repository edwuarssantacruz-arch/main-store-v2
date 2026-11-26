<?php
/**
 * Variables que define cada página ANTES de incluir este archivo:
 *   $page_title  => título de la pestaña y del encabezado
 *   $active_menu => code del menú a resaltar en el sidebar
 */
$page_title  = $page_title  ?? 'Licores Los Parceros';
$active_menu = $active_menu ?? '';
$auth_user   = current_user();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?= e($page_title) ?> | Licores Los Parceros</title>
    <link rel="icon" type="image/png" href="<?= BASE_URL ?>assets/img/Main-Store-ICONO.png">
    <link href="<?= BASE_URL ?>assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="<?= BASE_URL ?>assets/css/sb-admin-2.min.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>assets/css/app.css" rel="stylesheet">
</head>
<body id="page-top">
<div id="wrapper">

    <?php require __DIR__ . '/sidebar.php'; ?>

    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">

            <!-- Topbar -->
            <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3" aria-label="Abrir menú">
                    <i class="fa fa-bars"></i>
                </button>
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item d-flex align-items-center mr-3">
                        <span class="badge badge-<?= is_admin() ? 'primary' : 'secondary' ?> px-2 py-1">
                            <?= e($auth_user['profile_name']) ?>
                        </span>
                    </li>
                    <li class="nav-item d-flex align-items-center mr-3 small topbar-user-name">
                        <span class="img-profile-initial mr-2"><?= e(strtoupper(mb_substr($auth_user['firstname'], 0, 1))) ?></span>
                        <span class="d-none d-sm-inline"><?= e($auth_user['name']) ?></span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>logout.php" title="Cerrar sesión" aria-label="Cerrar sesión">
                            <i class="fas fa-sign-out-alt fa-fw"></i>
                        </a>
                    </li>
                </ul>
            </nav>

            <div class="container-fluid">
                <h1 class="h3 mb-4 text-gray-800"><?= e($page_title) ?></h1>
                <?php show_flash(); ?>
