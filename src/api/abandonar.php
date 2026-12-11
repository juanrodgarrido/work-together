<?php
require_once __DIR__ . "/../../app/lib/conexion.php";
require_once __DIR__ . "/../../app/lib/auth.php";

exigirLoginAPI();

$idUsuario = new MongoDB\BSON\ObjectId(usuarioActual()['id']);

$bd = obtenerBD();
$coleccion = $bd->proyectos;

if ($_SERVER['REQUEST_METHOD'] === "DELETE") {
    $datos = json_decode(file_get_contents('php://input'), true);

    $idProyecto = trim($datos['proyecto'] ?? "");

    try {
        $idProyectoMongo = new MongoDB\BSON\ObjectId($idProyecto);
    } catch (MongoDB\Driver\Exception\InvalidArgumentException $e) {
        responderError("Id de proyecto no valido", 400);
    }   

    $resultado = $coleccion->updateOne(
        ["_id" => $idProyectoMongo],
        ['$pull' => ["miembros" => $idUsuario]]
    );

    if ($resultado->getModifiedCount() === 0) {
        responderError("El proyecto no existe o no eres miembro", 404);
    }

    responderJSON(["id" => $idProyecto], 200);
}

responderError("Metodo no permitido", 405);