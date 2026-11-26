<!-- Sidebar dinámico: se construye con los menús del perfil -->
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <a class="sidebar-brand d-flex align-items-center justify-content-center"
       href="<?= BASE_URL . home_path() ?>">
        <div class="sidebar-brand-icon rotate-n-15"><i class="fas fa-wine-bottle"></i></div>
        <div class="sidebar-brand-text mx-2">LOS <b>PARCEROS</b></div>
    </a>

    <hr class="sidebar-divider my-0">
    <div class="sidebar-heading mt-3">Menú</div>

    <?php foreach (user_menus() as $menu): ?>
        <li class="nav-item <?= $menu['code'] === $active_menu ? 'active' : '' ?>">
            <a class="nav-link" href="<?= BASE_URL . e($menu['url']) ?>">
                <i class="<?= e($menu['icon']) ?> fa-fw"></i>
                <span><?= e($menu['name']) ?></span>
            </a>
        </li>
    <?php endforeach; ?>

    <hr class="sidebar-divider">

    <li class="nav-item">
        <a class="nav-link" href="<?= BASE_URL ?>tienda.php">
            <i class="fas fa-store-alt fa-fw"></i>
            <span>Ver la tienda</span>
        </a>
    </li>

    <hr class="sidebar-divider d-none d-md-block">
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle" aria-label="Colapsar menú"></button>
    </div>
</ul>
