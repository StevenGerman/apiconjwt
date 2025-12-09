<?php
require_once('cors.php');
require_once('conexion.php');

$pdo = new Conexion();

switch ($_SERVER['REQUEST_METHOD']){
    case 'POST':
        postRequest($pdo);
        break;
    
    default:
        header("Allow: POST");
        http_response_code(405);
        echo json_encode(["error" => "Method Not Allowed"]);
        break;
}

function postRequest(PDO $pdo){
    // Decodificar JSON como objeto
    $data = json_decode(file_get_contents("php://input"));

    if(isset($data->perNombre, $data->perApellido, $data->perDni, $data->perContrasena)){
        $perNombre = trim($data->perNombre);
        $perApellido = trim($data->perApellido);
        $perDni = trim($data->perDni);
        $perContrasena = $data->perContrasena;

        // Verificar si el DNI ya existe
        $stmtUsuarioExistente = $pdo->prepare("SELECT idPersona FROM personas WHERE perDni = :perDni");
        $stmtUsuarioExistente->bindParam(':perDni', $perDni);
        $stmtUsuarioExistente->execute();

        if($stmtUsuarioExistente->fetchColumn()){
            http_response_code(400);
            echo json_encode(['error' => 'El usuario ya está registrado']);
            return;
        }

        // Hashear contraseña
        $hashedPassword = password_hash($perContrasena, PASSWORD_BCRYPT);
        $rol = 1; // estudiante

        // Insertar usuario
        $sql = "INSERT INTO personas (perNombre, perApellido, perDni, perContrasena, rolID) 
                VALUES (:perNombre, :perApellido, :perDni, :perContrasena, :rolID)";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':perNombre', $perNombre);
        $stmt->bindParam(':perApellido', $perApellido);
        $stmt->bindParam(':perDni', $perDni);
        $stmt->bindParam(':perContrasena', $hashedPassword);
        $stmt->bindParam(':rolID', $rol, PDO::PARAM_INT);

        try {
            $stmt->execute();
            http_response_code(201);
            echo json_encode(['message'=>'Usuario creado exitosamente']);
        } catch(PDOException $e){
            http_response_code(500);
            echo json_encode(['error'=>'Error al crear usuario', 'detalle'=>$e->getMessage()]);
        }

    } else {
        http_response_code(400);
        echo json_encode(['error'=>'Debe proporcionar nombre, apellido, DNI y contraseña']);
        return;
    }
}
?>
