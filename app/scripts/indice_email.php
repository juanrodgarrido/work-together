<?php
require_once __DIR__ . '/../lib/conexion.php';
$bd = obtenerBD();
$coleccion = $bd->usuarios;
$resultado = $coleccion->createIndex(["email" => 1], ["unique" => true]);
echo $resultado . "\n";