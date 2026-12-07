<?php
require_once __DIR__ . "/../../app/lib/conexion.php";
require_once __DIR__ . "/../../app/lib/auth.php";
require_once __DIR__ . "/../../app/lib/permisos.php";

exigirLoginAPI();

$idUsuario = new MongoDB\BSON\ObjectId(usuarioActual()['id']);

$bd = obtenerBD();
$coleccion = $bd->tarjetas;

if ($_SERVER['REQUEST_METHOD'] === "GET") {

    $idProyecto = $_GET['proyecto'] ?? "";

    try {
        $idProyectoMongo = new MongoDB\BSON\ObjectId($idProyecto);
    } catch (MongoDB\Driver\Exception\InvalidArgumentException $e) {
        responderError("Id de proyecto no válido", 400);
    }


    if (!tieneAcceso($bd, $idProyectoMongo, $idUsuario)) {
        responderError("El proyecto no existe o no tienes acceso", 404);
    }

    $resultadoTarjetas = $coleccion->find(
        ["proyecto_id" => $idProyectoMongo],
        ["sort" => ["orden" => 1]]
    );

    $listaTarjetas = [];

    foreach ($resultadoTarjetas as $tarjeta) {
        $listaTarjetas[] = ["id" => (string) $tarjeta["_id"], "titulo" => $tarjeta['titulo'], "descripcion" => $tarjeta['descripcion'], "columna" => $tarjeta['columna'], "orden" => $tarjeta['orden'], "checklist" => $tarjeta['checklist'] ?? []];
    }

    responderJSON($listaTarjetas, 200);



}

if ($_SERVER['REQUEST_METHOD'] === "POST") {

    $datos = json_decode(file_get_contents('php://input'), true);
    $idProyecto = trim($datos['proyecto'] ?? "");
    $titulo = trim($datos['titulo'] ?? "");
    $descripcion = trim($datos['descripcion'] ?? "");

    if ($titulo === "") {
        responderError("El titulo de la tarjeta es obligatorio", 400);
    }

    if (mb_strlen($titulo) > 50) {
        responderError("El titulo de la tarjeta es demasiado largo", 400);
    }
    if (mb_strlen($descripcion) > 300) {
        responderError("La descripcion de la tarjeta es demasiado larga", 400);
    }


    try {
        $idProyectoMongo = new MongoDB\BSON\ObjectId($idProyecto);
    } catch (MongoDB\Driver\Exception\InvalidArgumentException $e) {
        responderError("Id de proyecto no válido", 400);
    }

    if (!esOrganizador($bd, $idProyectoMongo, $idUsuario)) {
        responderError("El proyecto no existe o no tienes acceso", 404);
    }

    $cantidadOrden = $coleccion->countDocuments([
        "proyecto_id" => $idProyectoMongo,
        "columna" => "ideas"
    ]);

    $resultado = $coleccion->insertOne([
        "proyecto_id" => $idProyectoMongo,
        "titulo" => $titulo,
        "descripcion" => $descripcion,
        "columna" => "ideas",
        "orden" => $cantidadOrden,
        "checklist" => [],
        "creado" => new MongoDB\BSON\UTCDateTime()
    ]);


    $idResultado = $resultado->getInsertedId();


    responderJSON(["id" => (string) $idResultado, "titulo" => $titulo, "descripcion" => $descripcion, "columna" => "ideas", "orden" => $cantidadOrden], 201);







}


if ($_SERVER['REQUEST_METHOD'] === "PATCH") {
    $datos = json_decode(file_get_contents('php://input'), true);
    $idTarjeta = trim($datos['id'] ?? "");          
    $titulo = trim($datos['titulo'] ?? "");
    $descripcion = trim($datos['descripcion'] ?? "");

    if ($titulo === "") {
        responderError("El titulo de la tarjeta es obligatorio", 400);
    }

    if (mb_strlen($titulo) > 50) {
        responderError("El titulo de la tarjeta es demasiado largo", 400);
    }
    if (mb_strlen($descripcion) > 300) {
        responderError("La descripcion de la tarjeta es demasiado larga", 400);
    }

    try {
        $idTarjetaMongo = new MongoDB\BSON\ObjectId($idTarjeta);
    } catch (MongoDB\Driver\Exception\InvalidArgumentException $e) {
        responderError("Id de la tarjeta no válido", 400);
    }


    $tarjeta = $coleccion->findOne([
        "_id" => $idTarjetaMongo
    ]);

    if ($tarjeta === null) {
        responderError("La tarjeta no existe o no tienes acceso", 404);
    }

    if (!esOrganizador($bd, $tarjeta['proyecto_id'], $idUsuario)) {
        responderError("La tarjeta no existe o no tienes acceso", 404);
    }

    $coleccion->updateOne([
        "_id" => $idTarjetaMongo,
    ], ['$set' => ["titulo" => $titulo, "descripcion" => $descripcion]]);

    responderJSON(["id" => $idTarjeta, "titulo" => $titulo, "descripcion" => $descripcion, "columna" => $tarjeta['columna'], "orden" => $tarjeta['orden']], 200);



}

if ($_SERVER['REQUEST_METHOD'] === "DELETE") {

    $datos = json_decode(file_get_contents('php://input'), true);
    $idTarjeta = trim($datos['id'] ?? "");

    try {
        $idTarjetaMongo = new MongoDB\BSON\ObjectId($idTarjeta);
    } catch (MongoDB\Driver\Exception\InvalidArgumentException $e) {
        responderError("Id de la tarjeta no válido", 400);
    }

    $tarjeta = $coleccion->findOne([
        "_id" => $idTarjetaMongo
    ]);

    if ($tarjeta === null) {
        responderError("La tarjeta no existe o no tienes acceso", 404);
    }

    if (!esOrganizador($bd, $tarjeta['proyecto_id'], $idUsuario)) {
        responderError("La tarjeta no existe o no tienes acceso", 404);
    }

    $coleccion->deleteOne([
        "_id" => $idTarjetaMongo,
    ]);

    $coleccion->updateMany(
        [
            "proyecto_id" => $tarjeta['proyecto_id'],
            "columna" => $tarjeta['columna'],
            "orden" => ['$gt' => $tarjeta['orden']]
        ],
        ['$inc' => ["orden" => -1]]
    );

    responderJSON(["id" => $idTarjeta, "titulo" => $tarjeta['titulo'], "descripcion" => $tarjeta['descripcion'], "columna" => $tarjeta['columna'], "orden" => $tarjeta['orden']], 200);


}

responderError("Método no permitido", 405);