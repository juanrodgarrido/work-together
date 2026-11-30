<?php
require_once __DIR__ . '/../app/lib/auth.php';
exigirLogin();
$titulo = "Inicio";
require __DIR__ . '/../app/partials/header.php';
?>

    <p>Hola <?= htmlspecialchars(usuarioActual()['nombre']) ?></p>

    

<?php
require __DIR__ . '/../app/partials/footer.php';    
