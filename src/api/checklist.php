<?php
require_once __DIR__ . "/../../app/lib/conexion.php";
require_once __DIR__ . "/../../app/lib/auth.php";
require_once __DIR__ . "/../../app/lib/permisos.php";

exigirLoginAPI();

$idUsuario = new MongoDB\BSON\ObjectId(usuarioActual()['id']);

$bd = obtenerBD();
$coleccion = $bd->tarjetas;

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $datos = json_decode(file_get_contents('php://input'), true);
    $idTarjeta = trim($datos['id'] ?? "");
    $texto = trim($datos['texto'] ?? "");

    if ($texto === "") {
        responderError("El texto del elemento es obligatorio", 400);
    }

    if (mb_strlen($texto) > 100) {
        responderError("El texto del elemento es demasiado largo", 400);
    }

    try {
        $idTarjetaMongo = new MongoDB\BSON\ObjectId($idTarjeta);
    } catch (MongoDB\Driver\Exception\InvalidArgumentException $e) {
        responderError("Id de la tarjeta no válido", 400);
    }

    $tarjeta = $coleccion->findOne(["_id" => $idTarjetaMongo]);

    if ($tarjeta === null || !esOrganizador($bd, $tarjeta['proyecto_id'], $idUsuario)) {
        responderError("La tarjeta no existe o no tienes acceso", 404);
    }

    $elemento = [
        "id" => (string) new MongoDB\BSON\ObjectId(),
        "texto" => $texto,
        "hecho" => false
    ];

    $coleccion->updateOne(
        ["_id" => $idTarjetaMongo],
        ['$push' => ["checklist" => $elemento]]
    );

    $tarjetaActualizada = $coleccion->findOne(["_id" => $idTarjetaMongo]);

    responderJSON($tarjetaActualizada['checklist'], 201);
}


if ($_SERVER['REQUEST_METHOD'] === "PATCH") {
    $datos = json_decode(file_get_contents('php://input'), true);
    $idTarjeta = trim($datos['id'] ?? "");
    $idElemento = trim($datos['elemento'] ?? "");
    $hecho = $datos['hecho'] ?? null;

    if (!is_bool($hecho)) {
        responderError("El valor de hecho no es válido", 400);
    }

    try {
        $idTarjetaMongo = new MongoDB\BSON\ObjectId($idTarjeta);
    } catch (MongoDB\Driver\Exception\InvalidArgumentException $e) {
        responderError("Id de la tarjeta no válido", 400);
    }

    $tarjeta = $coleccion->findOne(["_id" => $idTarjetaMongo]);

    if ($tarjeta === null || !tieneAcceso($bd, $tarjeta['proyecto_id'], $idUsuario)) {
        responderError("La tarjeta no existe o no tienes acceso", 404);
    }

    $resultado = $coleccion->updateOne(
        ["_id" => $idTarjetaMongo, "checklist.id" => $idElemento],
        ['$set' => ['checklist.$.hecho' => $hecho]]
    );

    if ($resultado->getMatchedCount() === 0) {
        responderError("El elemento no existe", 404);
    }

    $tarjetaActualizada = $coleccion->findOne(["_id" => $idTarjetaMongo]);

    responderJSON($tarjetaActualizada['checklist'], 200);
}


if ($_SERVER['REQUEST_METHOD'] === "DELETE") {
    $datos = json_decode(file_get_contents('php://input'), true);
    $idTarjeta = trim($datos['id'] ?? "");
    $idElemento = trim($datos['elemento'] ?? "");

    try {
        $idTarjetaMongo = new MongoDB\BSON\ObjectId($idTarjeta);
    } catch (MongoDB\Driver\Exception\InvalidArgumentException $e) {
        responderError("Id de la tarjeta no válido", 400);
    }

    $tarjeta = $coleccion->findOne(["_id" => $idTarjetaMongo]);

    if ($tarjeta === null || !esOrganizador($bd, $tarjeta['proyecto_id'], $idUsuario)) {
        responderError("La tarjeta no existe o no tienes acceso", 404);
    }

    $resultado = $coleccion->updateOne(
        ["_id" => $idTarjetaMongo],
        ['$pull' => ["checklist" => ["id" => $idElemento]]]
    );

    if ($resultado->getModifiedCount() === 0) {
        responderError("El elemento no existe", 404);
    }

    $tarjetaActualizada = $coleccion->findOne(["_id" => $idTarjetaMongo]);

    responderJSON($tarjetaActualizada['checklist'], 200);
}


responderError("Método no permitido", 405);