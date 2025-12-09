<?php

    require_once 'cors.php';
    require_once 'conexion.php';
    require_once 'auth.php';

    $pdo = new Conexion();
    $auth = new Auth();

    
    try {
        $auth->validateToken();
    } catch (Exception $e) {
        http_response_code(401);
        echo json_encode(["error" => $e->getMessage()]);
        exit;
    }

switch($_SERVER['REQUEST_METHOD']){
    case 'GET':
        getRequest($pdo);
        break;
    case 'POST':
        postRequest($pdo);
        break;
    case 'PUT':
        putRequest($pdo);
        break;
    case 'DELETE';
        deleteRequest($pdo);
        break;
    default:
        header("Allow: GET, POST, PUT, DELETE");
        http_response_code(405);
        echo json_encode([
            "error" => "Method Not Allowed"
        ]);
        break;
}

function getRequest(PDO $pdo){
    if(isset($_GET['idMateria'])){
        $sql = "SELECT * FROM materias WHERE idMateria = :idMateria";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(":idMateria",$_GET['idMateria'],PDO::PARAM_INT);
        $stmt->execute();
        $datos = $stmt->fetchAll();
        if($datos){
            http_response_code(200);
            echo json_encode($datos);
            return;
        }else{
            http_response_code(404);
            echo json_encode(['Error' => 'Materia no encontrada']);
            return;
        }
    }else{
        $sql = "SELECT idMateria,matNombre FROM materias";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(":idMateria",$_GET['idMateria'],PDO::PARAM_INT);
        $stmt->execute();
        $datos = $stmt->fetchAll();
        if($datos){
            http_response_code(200);
            echo json_encode($datos);
            return;
        }
    }
}

function postRequest(PDO $pdo){
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);

    if (!isset($data['matNombre'])) {
        http_response_code(400);
        echo json_encode(['error' => 'El nombre de la materia es obligatorio']);
        return;
    }

    $sql = "INSERT INTO materias matNombre VALUES :matNombre";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':matNombre', $data['matNombre']);

    if($stmt->execute()){
        http_response_code(201);
        echo json_encode([
            'idMateria' => $pdo->lastInsertId(),
            'matNombre' => $data['matNombre']
        ]);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Error al crear la materia']);
    }
}

function putRequest(PDO $pdo){
    if(!isset($_GET['idMateria'])){
        http_response_code(400);
        echo json_encode(['error' => 'ID de la Materia requerido para actualizar']);
        return;
    }
    
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);

    if (!isset($data['matNombre'])) {
        http_response_code(400);
        echo json_encode(['error' => 'El nombre de la materia es obligatorio para actualizar']);
        return;
    }

    $sql = "UPDATE materias SET matNombre = :matNombre WHERE idMateria = :idMateria";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':matNombre', $data['matNombre']);
    $stmt->bindParam(':idMateria', $_GET['idMateria'], PDO::PARAM_INT);

    if($stmt->execute()){
        if($stmt->rowCount() > 0){
            http_response_code(200);
            echo json_encode(['message' => 'Materia actualizada exitosamente']);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Materia no encontrada o sin cambios']);
        }
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Error al actualizar la materia']);
    }
}

function deleteRequest(PDO $pdo){
    if(isset($_GET['idMateria'])){
        $sql = "DELETE FROM materias WHERE idMateria = :idMateria";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':idMateria', $_GET['idMateria'], PDO::PARAM_INT);
        
        if($stmt->execute()){
            if($stmt->rowCount() > 0){
                http_response_code(204);
            } else {
                http_response_code(404);
                echo json_encode(['error'=> 'La Materia no existe']);
            }
        } else {
            http_response_code(500);
            echo json_encode(['error'=> 'No se pudo eliminar la materia']);
        }
    } else {
        http_response_code(400);
        echo json_encode(['error' => 'ID de Materia requerido para eliminar']);
    }
}

?>