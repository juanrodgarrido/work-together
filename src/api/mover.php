<?php
require_once __DIR__ . "/../../app/lib/conexion.php";
require_once __DIR__ . "/../../app/lib/auth.php";
require_once __DIR__ . "/../../app/lib/permisos.php";

exigirLoginAPI();

$idUsuario = new MongoDB\BSON\ObjectId(usuarioActual()['id']);

$bd = obtenerBD();
$coleccion = $bd->tarjetas;

if ($_SERVER['REQUEST_METHOD'] === "PATCH") {
    $datos = json_decode(file_get_contents('php://input'), true);
    $idTarjeta = trim($datos['id'] ?? "");
    $columna = trim($datos['columna'] ?? "");
    $orden = $datos['orden'] ?? null;

    try {
        $idTarjetaMongo = new MongoDB\BSON\ObjectId($idTarjeta);
    } catch (MongoDB\Driver\Exception\InvalidArgumentException $e) {
        responderError("Id de la tarjeta no válido", 400);
    }

    $columnasValidas = ["ideas", "por_hacer", "en_ello", "hecho"];

    if (!in_array($columna, $columnasValidas)) {
        responderError("Columna no válida", 400);
    }

    if (!is_int($orden) || $orden < 0) {
        responderError("Orden no válido", 400);
    }


    $tarjeta = $coleccion->findOne([
        "_id" => $idTarjetaMongo
    ]);
        

    if ($tarjeta === null || !esOrganizador($bd, $tarjeta['proyecto_id'], $idUsuario)) {
        responderError("La tarjeta no existe o no tienes acceso", 404);
    }

    $cantidad = $coleccion->countDocuments([
        "proyecto_id" => $tarjeta['proyecto_id'],
        "columna" => $columna
    ]);

    $maximo = ($columna === $tarjeta['columna']) ? $cantidad - 1 : $cantidad;

    if ($orden > $maximo) {
        responderError("Orden no válido", 400);
    }


    $coleccion->updateMany(
        [
            "proyecto_id" => $tarjeta['proyecto_id'],
            "columna" => $tarjeta['columna'],
            "orden" => ['$gt' => $tarjeta['orden']]
        ],
        ['$inc' => ["orden" => -1]]
    );

    $coleccion->updateMany(
        [
            "proyecto_id" => $tarjeta['proyecto_id'],
            "columna" => $columna,
            "orden" => ['$gte' => $orden]
        ],
        ['$inc' => ["orden" => 1]]
    );

    $coleccion->updateOne(
        ["_id" => $idTarjetaMongo],
        ['$set' => ["columna" => $columna, "orden" => $orden]]
    );

    responderJSON(["id" => $idTarjeta, "titulo" => $tarjeta['titulo'], "descripcion" => $tarjeta['descripcion'], "columna" => $columna, "orden" => $orden], 200);


}


responderError("Método no permitido", 405);