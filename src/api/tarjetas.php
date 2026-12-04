<?php
require_once __DIR__ . "/../../app/lib/conexion.php";
require_once __DIR__ . "/../../app/lib/auth.php";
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



    $resultadoProyecto = $bd->proyectos->findOne([
        "_id" => $idProyectoMongo,
        '$or' => [["organizador_id" => $idUsuario], ["miembros" => $idUsuario]]
    ]);

    if ($resultadoProyecto === null) {
        responderError("El proyecto no existe o no tienes acceso", 404);
    }



    $resultadoTarjetas = $coleccion->find(
        ["proyecto_id" => $idProyectoMongo],
        ["sort" => ["orden" => 1]]
    );

    $listaTarjetas = [];

    foreach ($resultadoTarjetas as $tarjeta) {
        $listaTarjetas[] = ["id" => (string) $tarjeta["_id"], "titulo" => $tarjeta['titulo'], "descripcion" => $tarjeta['descripcion'], "columna" => $tarjeta['columna'], "orden" => $tarjeta['orden']];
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

    $resultadoProyecto = $bd->proyectos->findOne([
        "_id" => $idProyectoMongo,
        "organizador_id" => $idUsuario
    ]);

    if ($resultadoProyecto === null) {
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

responderError("Método no permitido", 405);