<?php
require_once __DIR__ . '/../../includes/auth.php';
require_admin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

$row = ['id' => '', 'firstname' => '', 'lastname' => '', 'ident_number' => '',
         'mobile_phone' => '', 'email' => '', 'profile_id' => '', 'url_photo' => ''];

if ($id) {
    $row = db_one(
        "SELECT id, firstname, lastname, ident_number, mobile_phone, email, profile_id, url_photo
           FROM users WHERE id = $1 AND deleted_at IS NULL",
        [$id]
    );
    if (!$row) {
        flash('danger', 'El usuario no existe.');
        redirect('modules/users/index.php');
    }
}

// NUEVO en v2.0: lista de perfiles para el select
$profiles = db_all("SELECT id, name FROM profiles WHERE deleted_at IS NULL ORDER BY name");

$is_me = $id && $id == current_user()['id'];

$page_title  = $id ? 'Editar usuario' : 'Nuevo usuario';
$active_menu = 'users';

$extra_js = <<<'HTML'
<script>
    document.getElementById('photo').addEventListener('change', function () {
        if (this.files && this.files[0]) {
            document.getElementById('preview').src = URL.createObjectURL(this.files[0]);
            this.nextElementSibling.textContent = this.files[0].name;
        }
    });
</script>
HTML;

require __DIR__ . '/../../includes/header.php';
?>
<div class="card shadow mb-4" style="max-width:860px">
    <div class="card-body">
        <form action="save.php" method="post" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= e($row['id']) ?>">

            <div class="row">
                <div class="col-md-3 text-center mb-4">
                    <img id="preview" src="<?= BASE_URL . e($row['url_photo'] ?: DEFAULT_PHOTO) ?>"
                         class="rounded-circle mb-3"
                         style="width:130px;height:130px;object-fit:cover;border:3px solid #d4af37" alt="Foto">
                    <div class="custom-file text-left">
                        <input type="file" class="custom-file-input" name="photo" id="photo"
                               accept="image/png, image/jpeg, image/webp, image/gif">
                        <label class="custom-file-label" for="photo">Foto</label>
                    </div>
                    <small class="d-block text-muted mt-2">Opcional · máx. 2MB</small>
                </div>

                <div class="col-md-9">
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label>Nombres *</label>
                            <input name="firstname" class="form-control" maxlength="100" required value="<?= e($row['firstname']) ?>">
                        </div>
                        <div class="form-group col-md-6">
                            <label>Apellidos *</label>
                            <input name="lastname" class="form-control" maxlength="100" required value="<?= e($row['lastname']) ?>">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label>Cédula *</label>
                            <input name="ident_number" class="form-control" maxlength="20" required value="<?= e($row['ident_number']) ?>">
                        </div>
                        <div class="form-group col-md-6">
                            <label>Celular</label>
                            <input name="mobile_phone" class="form-control" maxlength="20" value="<?= e($row['mobile_phone']) ?>">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Correo *</label>
                        <input type="email" name="email" class="form-control" maxlength="150" required value="<?= e($row['email']) ?>">
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label>Perfil *</label>
                            <select name="profile_id" class="form-control" required <?= $is_me ? 'disabled' : '' ?>>
                                <?php foreach ($profiles as $pr): ?>
                                    <option value="<?= $pr['id'] ?>" <?= $pr['id'] == $row['profile_id'] ? 'selected' : '' ?>>
                                        <?= e($pr['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <?php if ($is_me): ?>
                                <small class="text-muted">No puedes cambiar tu propio perfil.</small>
                            <?php endif; ?>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Contraseña <?= $id ? '(dejar vacía para no cambiarla)' : '*' ?></label>
                            <input type="password" name="password" class="form-control" minlength="6" <?= $id ? '' : 'required' ?>>
                        </div>
                    </div>

                    <button class="btn btn-success"><i class="fas fa-save"></i> Guardar</button>
                    <a href="index.php" class="btn btn-secondary">Cancelar</a>
                </div>
            </div>
        </form>
    </div>
</div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
