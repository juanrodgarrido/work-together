<?php
require_once __DIR__ . '/../app/lib/conexion.php';
require_once __DIR__ . '/../app/lib/auth.php';


if (usuarioActual() !== null) {
    header('Location: /');
    exit;
}
$errores = [];
$aviso = $_SESSION['aviso'] ?? null;
unset($_SESSION['aviso']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = mb_strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    if ($email === '') {
        $errores['email'] = "El email es obligatorio";

    }

    if ($password === '') {
        $errores['password'] = "La contraseña es obligatoria";

    }

    if (empty($errores)) {
        $usuario = obtenerBD()->usuarios->findOne(['email' => $email]);

        if ($usuario === null || !password_verify($password, $usuario['password'])) {
            $errores['general'] = "Email o contraseña incorrectos";
        } else {
            session_regenerate_id(true);
            $_SESSION['usuario'] = [
                'id' => (string) $usuario['_id'],
                'nombre' => $usuario['nombre'],
            ];

            header('Location: /');
            exit;
        }



    }

}
require __DIR__ . '/../app/partials/header.php';
?>

<main class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-sm-8 col-md-6 col-lg-4">
                <a href="/" class="d-flex align-items-center justify-content-center gap-2 mb-4 fs-4 fw-bold text-body text-decoration-none font-titulo">
                    <img src="/img/icono.svg" width="28"  height="28" alt="">
                    Work Together
                </a>

                <div class="card bg-body-tertiary rounded-4 p-4">
                    <h1 class="h3 fw-bold mb-1">Iniciar sesión</h1>
                    <p class="text-body-secondary mb-4">Accede a todos tus proyectos.</p>
                    <?php if ($aviso !== null): ?>
                    <div class="alert alert-<?= $aviso['tipo'] ?>"><?= $aviso['texto'] ?></div>
                    <?php endif; ?>
                    <?php if (isset($errores['general'])): ?>
                    <div class="alert alert-danger"><?= $errores['general'] ?></div>
                    <?php endif; ?>

                    <form method="post" novalidate>                      

                        <div class="mb-3">
                            <label for="email" class="form-label small fw-medium">Email</label>
                            <input type="email" id="email" name="email" placeholder="tu@email.com"
                                   class="form-control <?= isset($errores['email']) ? 'is-invalid' : '' ?>"
                                   value="<?= htmlspecialchars($email ?? '') ?>">
                            <?php if (isset($errores['email'])): ?>
                                <div class="invalid-feedback"><?= $errores['email'] ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label small fw-medium">Contraseña</label>
                            <input type="password" id="password" name="password"
                                   class="form-control <?= isset($errores['password']) ? 'is-invalid' : '' ?>">
                            <?php if (isset($errores['password'])): ?>
                                <div class="invalid-feedback"><?= $errores['password'] ?></div>      
                             <?php endif; ?>                  
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">Iniciar sesión</button>
                    </form>

                    <p class="text-body-secondary text-center mt-4 mb-0">
                        ¿No tienes cuenta? <a href="/registro.php">Regístrate</a>
                    </p>
                </div>

            </div>
        </div>
    </div>
</main>
<?php
require __DIR__ . '/../app/partials/footer.php';