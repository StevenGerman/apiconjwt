<?php
    //Habilita el acceso desde cualquier origen 
    Header("Access-Control-Allow-Origin: *");
    //Habilita los métodos HTTP permitidos
    Header("Access-Control-Allow-Methods: GET,POST,PUT,DELETE,OPTIONS");
    //Establece el tipo de contenido de la respuesta 
    Header("Content-Type: application/json; charset=UTF-8");
    //Habilita las cabeceras permitidas
    Header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Autorization, X-Requested-With");



    // Manejo del preflight (OPTIONS)
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);  
        exit();
    }
