<?php
require_once __DIR__ . '/../../includes/auth.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('modules/users/index.php');
}

$id           = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$firstname    = trim($_POST['firstname'] ?? '');
$lastname     = trim($_POST['lastname'] ?? '');
$ident_number = trim($_POST['ident_number'] ?? '');
$mobile_phone = trim($_POST['mobile_phone'] ?? '');
$email        = trim($_POST['email'] ?? '');
$profile_id   = filter_input(INPUT_POST, 'profile_id', FILTER_VALIDATE_INT);
$password     = $_POST['password'] ?? '';

$back  = 'modules/users/form.php' . ($id ? "?id=$id" : '');
$is_me = $id && $id == current_user()['id'];

if ($is_me) {
    $profile_id = current_user()['profile_id'];
}

if ($firstname === '' || $lastname === '' || $ident_number === '' || $email === '' || !$profile_id) {
    flash('danger', 'Nombres, apellidos, cédula, correo y perfil son obligatorios.');
    redirect($back);
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    flash('danger', 'El correo no es válido.');
    redirect($back);
}
if (!$id && strlen($password) < 6) {
    flash('danger', 'La contraseña debe tener al menos 6 caracteres.');
    redirect($back);
}
if ($id && $password !== '' && strlen($password) < 6) {
    flash('danger', 'La nueva contraseña debe tener al menos 6 caracteres.');
    redirect($back);
}
if (!db_one("SELECT 1 FROM profiles WHERE id = $1 AND deleted_at IS NULL", [$profile_id])) {
    flash('danger', 'El perfil no existe.');
    redirect($back);
}
if (db_one("SELECT 1 FROM users WHERE email = $1 AND id <> $2", [$email, $id ?: 0])) {
    flash('danger', 'Ese correo ya está registrado.');
    redirect($back);
}
if (db_one("SELECT 1 FROM users WHERE ident_number = $1 AND id <> $2", [$ident_number, $id ?: 0])) {
    flash('danger', 'Esa cédula ya está registrada.');
    redirect($back);
}

$current = null;
if ($id) {
    $current = db_one("SELECT url_photo FROM users WHERE id = $1 AND deleted_at IS NULL", [$id]);
    if (!$current) {
        flash('danger', 'El usuario no existe.');
        redirect('modules/users/index.php');
    }
}

$photos_dir = __DIR__ . '/../../assets/img/photos/';
$old_photo  = $current['url_photo'] ?? DEFAULT_PHOTO;
$new_photo  = $old_photo ?: DEFAULT_PHOTO;
$uploaded   = false;

if (isset($_FILES['photo']) && $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE) {
    $file = $_FILES['photo'];
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
    $mime = $file['error'] === UPLOAD_ERR_OK ? (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']) : '';

    if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 2 * 1024 * 1024 || !isset($allowed[$mime])) {
        flash('danger', 'Foto no válida: solo jpg, png, webp o gif de máximo 2MB.');
        redirect($back);
    }
    if (!is_dir($photos_dir)) {
        mkdir($photos_dir, 0755, true);
    }
    $file_name = 'user_' . bin2hex(random_bytes(6)) . '.' . $allowed[$mime];
    if (!move_uploaded_file($file['tmp_name'], $photos_dir . $file_name)) {
        flash('danger', 'No se pudo guardar la foto en el servidor.');
        redirect($back);
    }
    $new_photo = 'assets/img/photos/' . $file_name;
    $uploaded  = true;
}

try {
    if ($id) {
        db_exec(
            "UPDATE users SET firstname = $1, lastname = $2, ident_number = $3, mobile_phone = $4,
                              email = $5, profile_id = $6, url_photo = $7
              WHERE id = $8 AND deleted_at IS NULL",
            [$firstname, $lastname, $ident_number, $mobile_phone, $email, $profile_id, $new_photo, $id]
        );
        if ($password !== '') {
            db_exec("UPDATE users SET password = $1 WHERE id = $2",
                    [password_hash($password, PASSWORD_DEFAULT), $id]);
        }
        flash('success', 'Usuario actualizado.');
    } else {
        db_exec(
            "INSERT INTO users (firstname, lastname, ident_number, mobile_phone, email, password, profile_id, url_photo)
             VALUES ($1, $2, $3, $4, $5, $6, $7, $8)",
            [$firstname, $lastname, $ident_number, $mobile_phone, $email,
             password_hash($password, PASSWORD_DEFAULT), $profile_id, $new_photo]
        );
        flash('success', 'Usuario creado.');
    }
} catch (RuntimeException $ex) {
    if ($uploaded && is_file($photos_dir . basename($new_photo))) {
        unlink($photos_dir . basename($new_photo));
    }
    flash('danger', 'No se pudo guardar el usuario.');
    redirect($back);
}

if ($uploaded && $old_photo && $old_photo !== DEFAULT_PHOTO && is_file($photos_dir . basename($old_photo))) {
    unlink($photos_dir . basename($old_photo));
}

if ($is_me) {
    $_SESSION['user']['firstname'] = $firstname;
    $_SESSION['user']['lastname']  = $lastname;
    $_SESSION['user']['name']      = $firstname . ' ' . $lastname;
    $_SESSION['user']['email']     = $email;
    $_SESSION['user']['photo']     = $new_photo;
}

redirect('modules/users/index.php');
