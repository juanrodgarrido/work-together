<?php
require_once __DIR__  . '/../app/lib/conexion.php';
require_once __DIR__  . '/../app/lib/auth.php';
$errores = [];


if (usuarioActual() !== null) {
    header('Location: /');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = mb_strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $nombre = trim($_POST['nombre'] ?? '');

    if ($email === '') {
        $errores['email'] = "El email es obligatorio";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errores['email'] = "El email debe tener un formato correcto";
    } elseif (mb_strlen($email) > 100) {
        $errores['email'] = "El email no puede ser tan largo";
    }

    if ($password === '') {
        $errores['password'] = "La contraseña es obligatoria";
    } elseif (mb_strlen($password) < 8) {
        $errores['password'] = "La contraseña debe tener al menos 8 caracteres";
    }

    if ($nombre === '') {
        $errores['nombre'] = "El nombre es obligatorio";
    } elseif (mb_strlen($nombre) > 100) {
        $errores['nombre'] = "El nombre no puede ser tan largo";
    }



    if(empty($errores)){
        $bd = obtenerBD();
        $coleccion = $bd->usuarios;
        try {
            $coleccion->insertOne([
                'nombre' => $nombre,
                'email' => $email,
                'password' => password_hash($password, PASSWORD_DEFAULT),       
                'creado' => new MongoDB\BSON\UTCDateTime()      
            ]);
            $_SESSION['aviso'] = ['tipo' => 'success', 'texto' => 'Te has registrado con éxito'];
            header('Location: /login.php');
             exit;


        } catch (MongoDB\Driver\Exception\BulkWriteException $e) {
            $codigoerror = $e->getCode();
            if ($codigoerror === 11000) {
                $errores['email'] = "Este email ya está registrado";
            } else {
                throw $e;
            }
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
                    <h1 class="h3 fw-bold mb-1">Crear cuenta</h1>
                    <p class="text-body-secondary mb-4">Regístrate para crear y compartir proyectos.</p>

                    <form method="post" novalidate>
                        <div class="mb-3">
                            <label for="nombre" class="form-label small fw-medium">Nombre</label>
                            <input type="text" id="nombre" name="nombre"
                                   class="form-control <?= isset($errores['nombre']) ? 'is-invalid' : '' ?>"
                                   value="<?= htmlspecialchars($nombre ?? '') ?>">
                            <?php if (isset($errores['nombre'])): ?>
                                <div class="invalid-feedback"><?= $errores['nombre'] ?></div>
                            <?php endif; ?>
                        </div>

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
                            <?php else: ?>
                                <div class="form-text">Mínimo 8 caracteres.</div>
                            <?php endif; ?>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">Crear cuenta</button>
                    </form>

                    <p class="text-body-secondary text-center mt-4 mb-0">
                        ¿Ya tienes cuenta? <a href="/login.php">Inicia sesión</a>
                    </p>
                </div>

            </div>
        </div>
    </div>
</main>

<?php 
require __DIR__ . '/../app/partials/footer.php';
