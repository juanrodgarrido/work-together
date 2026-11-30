<?php
require __DIR__ . '/../../app/lib/conexion.php';
$bd = obtenerBD();
$coleccion = $bd->usuarios;
$resultado = $coleccion->createIndex(["email" => 1], ["unique" => true]);
echo $resultado . "\n";