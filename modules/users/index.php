<?php
/**
 * Usuarios: se migra de la v1.0 y se le agrega la columna Perfil.
 */
require_once __DIR__ . '/../../includes/auth.php';
require_access('users');

$page_title  = 'Usuarios';
$active_menu = 'users';

$filtros = [
    'todos'     => '',
    'activos'   => 'AND u.status = true',
    'inactivos' => 'AND u.status = false',
];
$estado = $_GET['estado'] ?? 'todos';
if (!isset($filtros[$estado])) {
    $estado = 'todos';
}

$users = db_all(
    "SELECT u.id, u.firstname || ' ' || u.lastname AS name, u.email, u.url_photo, u.status,
            p.code AS profile_code, p.name AS profile
       FROM users u
       JOIN profiles p ON p.id = u.profile_id
      WHERE u.deleted_at IS NULL {$filtros[$estado]}
      ORDER BY name"
);

require __DIR__ . '/../../includes/header.php';
?>
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Listado de usuarios (<?= count($users) ?>)</h6>
        <div class="d-flex align-items-center mt-2 mt-sm-0">
            <form method="get" class="form-inline mr-2">
                <select name="estado" class="custom-select custom-select-sm" onchange="this.form.submit()" aria-label="Filtrar por estado">
                    <option value="todos"     <?= $estado === 'todos'     ? 'selected' : '' ?>>Todos</option>
                    <option value="activos"   <?= $estado === 'activos'   ? 'selected' : '' ?>>Activos</option>
                    <option value="inactivos" <?= $estado === 'inactivos' ? 'selected' : '' ?>>Inactivos</option>
                </select>
            </form>
            <?php if (is_admin()): ?>
                <a href="form.php" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Nuevo usuario</a>
            <?php endif; ?>
        </div>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="thead-light">
            <tr><th style="width:70px">Foto</th><th>Nombre</th><th>Correo</th><th>Perfil</th><th>Estado</th>
                <th class="text-center" style="width:160px">Acciones</th></tr>
            </thead>
            <tbody>
            <?php if (!$users): ?>
                <tr><td colspan="6" class="text-center text-muted py-4">No hay usuarios para mostrar.</td></tr>
            <?php endif; ?>
            <?php foreach ($users as $u): $activo = pg_bool($u['status']); ?>
                <tr>
                    <td class="text-center">
                        <img src="<?= BASE_URL . e($u['url_photo'] ?: DEFAULT_PHOTO) ?>" class="user-photo" alt="Foto">
                    </td>
                    <td><?= e($u['name']) ?></td>
                    <td><?= e($u['email']) ?></td>
                    <td><span class="badge badge-<?= $u['profile_code'] === 'ADMIN' ? 'primary' : 'secondary' ?>">
                        <?= e($u['profile']) ?></span></td>
                    <td><span class="badge badge-<?= $activo ? 'success' : 'danger' ?>"><?= $activo ? 'Activo' : 'Inactivo' ?></span></td>
                    <td class="text-center text-nowrap">
                        <?php if (is_admin()): ?>
                        <a href="form.php?id=<?= $u['id'] ?>" class="btn btn-warning btn-sm" title="Editar"><i class="fas fa-edit"></i></a>
                        <?php if ($u['id'] != current_user()['id']): ?>
                        <form action="status.php" method="post" class="d-inline">
                            <input type="hidden" name="id" value="<?= $u['id'] ?>">
                            <button class="btn btn-info btn-sm" title="<?= $activo ? 'Desactivar' : 'Activar' ?>">
                                <i class="fas <?= $activo ? 'fa-user-lock' : 'fa-user-check' ?>"></i></button>
                        </form>
                        <form action="delete.php" method="post" class="d-inline"
                              onsubmit="return confirm('¿Eliminar el usuario?')">
                            <input type="hidden" name="id" value="<?= $u['id'] ?>">
                            <button class="btn btn-danger btn-sm" title="Eliminar"><i class="fas fa-trash"></i></button>
                        </form>
                        <?php endif; ?>
                        <?php else: ?>
                            <span class="small text-muted">Solo lectura</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
