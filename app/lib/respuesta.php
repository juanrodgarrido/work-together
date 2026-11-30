<?php

function responderJSON($datos, $codigo){
    http_response_code($codigo);
    header("Content-Type: application/json; charset=utf-8");
    echo json_encode($datos, JSON_UNESCAPED_UNICODE);       
    exit;    

}

function responderError($mensaje, $codigo){     //Esta funcion en realidad es una "tonteria" porque con la de arriba ya arreglaría, pero asi sigo la regla de hacer las cosas lo mas pequeñas posibles
    responderJSON(['error' => $mensaje], $codigo);
}

