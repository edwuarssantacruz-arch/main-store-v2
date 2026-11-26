<?php
require_once __DIR__ . '/../../includes/auth.php';
require_admin();

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if ($id && $id != current_user()['id']) {
    $row = db_one(
        "UPDATE users SET status = NOT status
          WHERE id = $1 AND deleted_at IS NULL
          RETURNING status",
        [$id]
    );
    if ($row) {
        flash('success', pg_bool($row['status']) ? 'Usuario activado.' : 'Usuario desactivado.');
    }
}
redirect('modules/users/index.php');
