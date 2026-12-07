<?php
require_once __DIR__ . "/../../app/lib/conexion.php";
require_once __DIR__ . "/../../app/lib/auth.php";
require_once __DIR__ . "/../../app/lib/permisos.php";

exigirLoginAPI();

$idUsuario = new MongoDB\BSON\ObjectId(usuarioActual()['id']);

$bd = obtenerBD();
$coleccion = $bd->proyectos;


if ($_SERVER['REQUEST_METHOD'] === "GET") {
    $idProyecto = trim($_GET['proyecto'] ?? "");

    try {
        $idProyectoMongo = new MongoDB\BSON\ObjectId($idProyecto);
    } catch (MongoDB\Driver\Exception\InvalidArgumentException $e) {
        responderError("Id de proyecto no válido", 400);
    }

    if (!tieneAcceso($bd, $idProyectoMongo, $idUsuario)) {
        responderError("El proyecto no existe o no tienes acceso", 404);
    }

    $proyecto = $coleccion->findOne(["_id" => $idProyectoMongo]);

    $organizador = $bd->usuarios->findOne(["_id" => $proyecto['organizador_id']]);

    $miembros = $bd->usuarios->find(
        ["_id" => ['$in' => $proyecto['miembros']]],
        ['sort' => ['nombre' => 1]]
    );

    $listaMiembros = [];
    foreach ($miembros as $miembro) {
        $listaMiembros[] = [
            "id" => (string) $miembro['_id'],
            "nombre" => $miembro['nombre'],
            "email" => $miembro['email']
        ];
    }

    responderJSON([
        "organizador" => [
            "id" => (string) $organizador['_id'],
            "nombre" => $organizador['nombre'],
            "email" => $organizador['email']
        ],
        "miembros" => $listaMiembros
    ], 200);
}


if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $datos = json_decode(file_get_contents('php://input'), true);
    $idProyecto = trim($datos['proyecto'] ?? "");
    $email = mb_strtolower(trim($datos['email'] ?? ""));

    if ($email === "") {
        responderError("El email es obligatorio", 400);
    }

    try {
        $idProyectoMongo = new MongoDB\BSON\ObjectId($idProyecto);
    } catch (MongoDB\Driver\Exception\InvalidArgumentException $e) {
        responderError("Id de proyecto no válido", 400);
    }

    if (!esOrganizador($bd, $idProyectoMongo, $idUsuario)) {
        responderError("El proyecto no existe o no es tuyo", 404);
    }

    $usuario = $bd->usuarios->findOne(["email" => $email]);

    if ($usuario === null) {
        responderError("No hay ningún usuario registrado con ese email", 404);
    }

    if ((string) $usuario['_id'] === (string) $idUsuario) {
        responderError("No puedes invitarte a ti mismo", 400);
    }

    $resultado = $coleccion->updateOne(
        ["_id" => $idProyectoMongo],
        ['$addToSet' => ["miembros" => $usuario['_id']]]
    );

    if ($resultado->getModifiedCount() === 0) {
        responderError("Ese usuario ya es miembro", 400);
    }

    responderJSON([
        "id" => (string) $usuario['_id'],
        "nombre" => $usuario['nombre'],
        "email" => $usuario['email']
    ], 201);
}



if ($_SERVER['REQUEST_METHOD'] === "DELETE") {
    $datos = json_decode(file_get_contents('php://input'), true);
    $idProyecto = trim($datos['proyecto'] ?? "");
    $idMiembro = trim($datos['miembro'] ?? "");

    try {
        $idProyectoMongo = new MongoDB\BSON\ObjectId($idProyecto);
    } catch (MongoDB\Driver\Exception\InvalidArgumentException $e) {
        responderError("Id de proyecto no válido", 400);
    }

    try {
        $idMiembroMongo = new MongoDB\BSON\ObjectId($idMiembro);
    } catch (MongoDB\Driver\Exception\InvalidArgumentException $e) {
        responderError("Id de miembro no válido", 400);
    }

    if (!esOrganizador($bd, $idProyectoMongo, $idUsuario)) {
        responderError("El proyecto no existe o no es tuyo", 404);
    }

    $resultado = $coleccion->updateOne(
        ["_id" => $idProyectoMongo],
        ['$pull' => ["miembros" => $idMiembroMongo]]
    );

    if ($resultado->getModifiedCount() === 0) {
        responderError("Ese usuario no es miembro del proyecto", 404);
    }

    responderJSON(["id" => $idMiembro], 200);
}


responderError("Método no permitido", 405);