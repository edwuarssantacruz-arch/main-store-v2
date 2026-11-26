<?php
require_once __DIR__ . '/includes/auth.php';

// Si ya inició sesión, lo enviamos a su página de inicio
if (current_user()) {
    redirect(home_path());
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $user = db_one(
        "SELECT u.id, u.firstname || ' ' || u.lastname AS name, u.firstname, u.lastname,
                u.email, u.password, u.url_photo AS photo, u.profile_id,
                p.code AS profile_code, p.name AS profile_name
           FROM users u
           JOIN profiles p ON p.id = u.profile_id
          WHERE u.email = $1
            AND u.status = true
            AND u.deleted_at IS NULL
            AND p.deleted_at IS NULL",
        [$email]
    );

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);       // evita fijación de sesión
        unset($user['password']);          // nunca guardar el hash en sesión
        $user['id']         = (int) $user['id'];
        $user['profile_id'] = (int) $user['profile_id'];
        $user['photo']      = $user['photo'] ?: DEFAULT_PHOTO;
        $_SESSION['user'] = $user;
        redirect(home_path());
    }
    $error = 'Correo o contraseña incorrectos.';
}
?>
<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Licores Los Parceros | Iniciar sesión</title>

    <link rel="icon" type="image/png" href="<?= BASE_URL ?>assets/img/Main-Store-ICONO.png">

    <!-- SB Admin 2 -->
    <link href="<?= BASE_URL ?>assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>assets/css/sb-admin-2.min.css" rel="stylesheet">

    <!-- Fuente -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
          rel="stylesheet">

    <!-- Estilos personalizados -->
    <link href="<?= BASE_URL ?>assets/css/login.css" rel="stylesheet">

</head>

<body>

    <div class="login-container">

        <!-- SECCIÓN IZQUIERDA -->

        <div class="login-banner">

            <div class="banner-content">

                <h1>
                    LICORES
                    <span>LOS PARCEROS</span>
                </h1>

                <div class="gold-line"></div>

                <h3>¡Bienvenido!</h3>

                <p>
                    Disfruta de nuestra variedad de bebidas
                    y descubre todo lo que tenemos para ofrecerte.
                </p>

                <div class="banner-icon">
                    <i class="fas fa-wine-bottle"></i>
                </div>

            </div>

            <div class="banner-footer">
                TU TIENDA DE LICORES DE CONFIANZA
            </div>

        </div>

        <!-- SECCIÓN DERECHA -->

        <div class="login-form-section">

            <div class="login-box">

                <div class="login-logo">

                    <i class="fas fa-wine-glass-alt"></i>

                    <h2>LOS PARCEROS</h2>

                    <p>INICIAR SESIÓN</p>

                </div>

                <div class="welcome-text">

                    <h3>¡Qué bueno tenerte aquí!</h3>

                    <p>Ingresa tus datos para continuar.</p>

                </div>

                <?php if ($error !== '') { ?>
                    <div class="login-error">
                        <i class="fas fa-exclamation-circle"></i>
                        <?= htmlspecialchars($error) ?>
                    </div>
                <?php } ?>

                <!-- FORMULARIO -->

                <form action="login.php" method="POST">

                    <div class="form-group">

                        <label for="email">
                            Correo electrónico
                        </label>

                        <div class="input-group">

                            <div class="input-group-prepend">
                                <span class="input-group-text">
                                    <i class="fas fa-envelope"></i>
                                </span>
                            </div>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                class="form-control"
                                placeholder="Ingresa tu correo"
                                autocomplete="email"
                                value="<?= htmlspecialchars($email) ?>"
                                required>

                        </div>

                    </div>

                    <div class="form-group">

                        <label for="password">
                            Contraseña
                        </label>

                        <div class="input-group">

                            <div class="input-group-prepend">
                                <span class="input-group-text">
                                    <i class="fas fa-lock"></i>
                                </span>
                            </div>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-control"
                                placeholder="Ingresa tu contraseña"
                                autocomplete="current-password"
                                required>

                            <div class="input-group-append">

                                <button
                                    class="btn password-toggle"
                                    type="button"
                                    id="togglePassword"
                                    aria-label="Mostrar contraseña">

                                    <i class="fas fa-eye"></i>

                                </button>

                            </div>

                        </div>

                    </div>

                    <div class="form-options">

                        <a href="#" class="forgot-password">
                            ¿Olvidaste tu contraseña?
                        </a>

                    </div>

                    <button type="submit" class="btn-login">

                        <i class="fas fa-sign-in-alt"></i>

                        INGRESAR

                    </button>

                </form>

                <div class="register-link">

                    <p>¿Todavía no tienes una cuenta?</p>

                    <p>Solicítala al administrador de la tienda.</p>

                </div>

                <div class="back-home">

                    <a href="tienda.php">
                        <i class="fas fa-arrow-left"></i>
                        Volver a la página principal
                    </a>

                </div>

            </div>

        </div>

    </div>

    <!-- JAVASCRIPT -->

    <script>

        // Mostrar y ocultar contraseña

        const togglePassword = document.getElementById("togglePassword");

        const password = document.getElementById("password");

        togglePassword.addEventListener("click", function () {

            const visible = password.type === "password";

            password.type = visible ? "text" : "password";

            this.innerHTML = visible
                ? '<i class="fas fa-eye-slash"></i>'
                : '<i class="fas fa-eye"></i>';

            this.setAttribute(
                "aria-label",
                visible ? "Ocultar contraseña" : "Mostrar contraseña"
            );

        });

    </script>

</body>
</html>
