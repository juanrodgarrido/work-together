<?php

function esOrganizador($bd, $idProyectoMongo, $idUsuario){

return $bd->proyectos->findOne([
        "_id" => $idProyectoMongo,
        "organizador_id" => $idUsuario
    ]) !== null;
}

function tieneAcceso($bd, $idProyectoMongo, $idUsuario){

return  $bd->proyectos->findOne([
        "_id" => $idProyectoMongo,
        '$or' => [["organizador_id" => $idUsuario], ["miembros" => $idUsuario]]
    ]) !== null;
}