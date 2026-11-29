<?php 
require __DIR__ . '/../app/conexion.php';
$db = obtenerBD();

try {
    $resultado = $db->command(['ping' => 1])->toArray()[0];
    echo 'Conexión correcta: ok = ' . $resultado['ok'];
} catch (Exception $e) {
    echo 'Error de conexión: ' . $e->getMessage();
}