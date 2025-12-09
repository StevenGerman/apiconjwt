<?php
require __DIR__ ."/vendor/autoload.php";
require_once ('cors.php');
require_once('conexion.php');
require_once('auth.php');

$pdo = new Conexion();
$auth = new Auth();

switch ($_SERVER['REQUEST_METHOD']){
    case 'POST':
        postRequest($pdo,$auth);
        break;
    
    default:
        header("Allow: POST");
        http_response_code(405);
        echo json_encode(["error" => "Method Not Allowed"]);
        break;
}

function postRequest(PDO $pdo, AUTH $auth){
    $data = json_decode(file_get_contents('php://input'));

    if(!isset($data->perDni, $data->perContrasena)){
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Faltan credenciales"]);
        exit;
    }

    $perDni = trim($data->perDni);
    $perContrasena = $data->perContrasena;

    $sql = "SELECT idPersona, perContrasena, rolID 
            FROM personas 
            WHERE perDni = :perDni";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':perDni', $perDni);
    $stmt->execute();

    $usuario = $stmt->fetch();

    // Usuario inexistente
    if(!$usuario){
        http_response_code(404);
        echo json_encode([
            "success" => false,
            "message" => "Usuario no encontrado"
        ]);
        return;
    }

    

    //  Verificar contraseña
    if(!password_verify($perContrasena, $usuario['perContrasena'])){
        http_response_code(401);
        echo json_encode([
            "success" => false,
            "message" => "Contraseña incorrecta"
        ]);   
        return;
    }
    $token = $auth->generateToken($usuario['idPersona'],$usuario['rolID']);
    http_response_code(200);
    echo json_encode([
        "success" => true,
        "message" => "Login exitoso",
        "token" => $token,
        "user" => [
            "id" => $usuario['idPersona'],
            "rol" => $usuario['rolID']
        ]
    ]);
}






?>
