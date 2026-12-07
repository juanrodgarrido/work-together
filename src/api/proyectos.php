<?php
require_once __DIR__ . "/../../app/lib/conexion.php";
require_once __DIR__ . "/../../app/lib/auth.php";
exigirLoginAPI();
$idUsuario = new MongoDB\BSON\ObjectId(usuarioActual()['id']);

$bd = obtenerBD();
$coleccion = $bd->proyectos;
if ($_SERVER['REQUEST_METHOD'] === "GET") {

    $propios = $coleccion->find([
        "organizador_id" => $idUsuario,
    ]);

    $compartidos = $coleccion->find([
        "miembros" => $idUsuario,
    ]);

    $listaPropios = [];
    foreach ($propios as $proyecto) {
        $listaPropios[] = ["id" => (string) $proyecto['_id'], 'nombre' => $proyecto['nombre'], 'descripcion' => $proyecto['descripcion']];
    }

    $listaCompartidos = [];
    foreach ($compartidos as $proyecto) {
        $listaCompartidos[] = ["id" => (string) $proyecto['_id'], 'nombre' => $proyecto['nombre'], 'descripcion' => $proyecto['descripcion']];
    }

    responderJSON(['propios' => $listaPropios, 'compartidos' => $listaCompartidos], 200);

}

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $datos = json_decode(file_get_contents('php://input'), true);
    $nombre = trim($datos['nombre'] ?? "");
    $descripcion = trim($datos['descripcion'] ?? "");

    if ($nombre === "") {
        responderError("El nombre del proyecto es obligatorio", 400);
    }

    if (mb_strlen($nombre) > 30) {
        responderError("El nombre del proyecto es demasiado largo", 400);
    }
    
    if (mb_strlen($descripcion) > 100) {
        responderError("La descripcion del proyecto es demasiado larga", 400);
    }       

    $resultado = $coleccion->insertOne([
        'nombre' => $nombre,
        'descripcion' => $descripcion,
        'organizador_id' => $idUsuario,
        'miembros' => [],
        'creado' => new MongoDB\BSON\UTCDateTime()
    ]);

    $idResultado = $resultado->getInsertedId();


    responderJSON(["id" => (string) $idResultado, "nombre" => $nombre, "descripcion" => $descripcion], 201);



}

if ($_SERVER['REQUEST_METHOD'] === "DELETE") {
    $datos = json_decode(file_get_contents('php://input'), true);
    $idBorrar = trim($datos['id'] ?? "");
    try {
        $idBorrarMongo = new MongoDB\BSON\ObjectId($idBorrar);
    } catch (MongoDB\Driver\Exception\InvalidArgumentException $e) {
        responderError("Id de proyecto no válido", 400);
    }

    $resultado = $coleccion->deleteOne([
        "_id" => $idBorrarMongo,
        "organizador_id" => $idUsuario
    ]);

    if($resultado->getDeletedCount() === 0){
        responderError("El proyecto no existe o no es tuyo", 404);
    }

    $bd->tarjetas->deleteMany([
        "proyecto_id" => $idBorrarMongo,
    ]);

    responderJSON(['id' => $idBorrar], 200);
}
responderError("Método no permitido", 405);