<?php

require __DIR__ ."/../vendor/autoload.php";

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class Auth{

    private $key = "MI_CLAVE_SECRETA";

    public function generateToken($idPersona,$rolID){
        $now = time();
        $payload = [
            "iat" => $now,
            "exp" => $now + 3600,
            "data" => [
                "id" => $idPersona,
                "rolID" => $rolID
            ]
        ];
        return JWT::encode($payload, $this->key, "HS256");
    }

    public function validateToken(){
    $headers = getallheaders();

    $authHeader = trim($headers["Authorization"]);

    // Eliminar la palabra Bearer y espacios sobrantes
    if (stripos($authHeader, 'Bearer ') === 0) {
        $jwt = trim(substr($authHeader, 7));
    } else {
        throw new Exception("Formato de token inválido");
    }

        return JWT::decode($jwt,new Key($this->key, "HS256"));
    }



}

?>