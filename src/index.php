<?php
require_once __DIR__ . '/../app/lib/auth.php';
exigirLogin();
$titulo = "Inicio";
require __DIR__ . '/../app/partials/header.php';
?>

    <p>Hola <?= htmlspecialchars(usuarioActual()['nombre']) ?></p>
    <form method="post" action="/actions/logout.php">
    <button type="submit" class="btn btn-outline-secondary btn-sm">Cerrar sesión</button>
</form>
    

<?php
require __DIR__ . '/../app/partials/footer.php';    
