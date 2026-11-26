<?php
require_once __DIR__ . '/../../includes/auth.php';
require_access('shop');

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$p = $id ? db_one(
    "SELECT p.*, s.name AS store, b.name AS branch, b.address,
            ci.name AS city, d.name AS department, co.name AS country
       FROM products p
       JOIN stores s       ON s.id  = p.store_id
       JOIN branches b     ON b.id  = s.branch_id
       JOIN cities ci      ON ci.id = b.city_id
       JOIN departments d  ON d.id  = ci.department_id
       JOIN countries co   ON co.id = d.country_id
      WHERE p.id = $1 AND p.deleted_at IS NULL AND p.is_active = TRUE",
    [$id]
) : null;

if (!$p) {
    flash('warning', 'Producto no disponible.');
    redirect('modules/shop/index.php');
}

$page_title  = $p['name'];
$active_menu = 'shop';
$noImage     = BASE_URL . 'assets/img/no-image.svg';
require __DIR__ . '/../../includes/header.php';
?>
<a href="index.php" class="btn btn-link pl-0 mb-3"><i class="fas fa-arrow-left"></i> Volver al catálogo</a>
<div class="card shadow mb-4">
    <div class="row no-gutters">
        <div class="col-md-6">
            <img src="<?= e(img_url($p['image_url']) ?: $noImage) ?>" class="img-fluid w-100 h-100"
                 style="object-fit:cover;min-height:320px" alt="" onerror="this.src='<?= $noImage ?>'">
        </div>
        <div class="col-md-6">
            <div class="card-body p-4">
                <code class="small"><?= e($p['sku']) ?></code>
                <h2 class="h3 font-weight-bold text-gray-900 mt-1"><?= e($p['name']) ?></h2>
                <p class="h3 text-primary font-weight-bold my-3"><?= money($p['price']) ?></p>
                <p class="text-gray-700"><?= nl2br(e($p['description'])) ?></p>
                <hr>
                <dl class="row small mb-0">
                    <dt class="col-4">Disponibles</dt><dd class="col-8"><?= e($p['stock']) ?> und.</dd>
                    <dt class="col-4">Tienda</dt><dd class="col-8"><?= e($p['store']) ?></dd>
                    <dt class="col-4">Sucursal</dt><dd class="col-8"><?= e($p['branch']) ?> — <?= e($p['address']) ?></dd>
                    <dt class="col-4">Ubicación</dt><dd class="col-8"><?= e($p['city']) ?>, <?= e($p['department']) ?>, <?= e($p['country']) ?></dd>
                </dl>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
