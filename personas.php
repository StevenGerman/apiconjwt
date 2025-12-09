<?php

require_once('cors.php');
require_once('conexion.php');

$pdo = new Conexion();

switch ($_SERVER['REQUEST_METHOD']){
        case 'GET':
            getRequest($pdo);
            break;
        case 'POST':
            postRequest($pdo);
            break;
        case 'PUT':
            putRequest($pdo);
            break;
        case 'DELETE':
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

        if(isset($_GET['idPersona'])){
            $sql = "SELECT * FROM Personas WHERE idPersona = :idPersona";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':idPersona',$_GET['idPersona'], PDO::PARAM_INT);
            $stmt->execute();
            $datos =  $stmt->fetchAll();

            if($datos){
                http_response_code(200);
                echo json_encode($datos);
            }else{
                http_response_code(404);
                echo json_encode(['error' => 'Persona no encontrada']);
            }

        }
        // Si se proporciona el parámetro 'perNombre', busca por nombre
        elseif (isset($_GET['perNombre'])) {

            $perNombre = strtolower($_GET['perNombre']);
            $sql = "SELECT * FROM Personas WHERE LOWER(perNombre) LIKE :perNombre";
            $stmt = $pdo->prepare($sql);

            $stmt->bindValue(':perNombre', '%' . $perNombre . '%', PDO::PARAM_STR);
            $stmt->execute();
            $datos = $stmt->fetchAll();
            if($datos){
                http_response_code(200);
                echo json_encode($datos);
            }else{
                http_response_code(404);
                echo json_encode(['error' => 'Persona no encontrada']);
            }
        }
        // Si no se proporciona ningún parámetro, obtiene todos las personas
        else {

            $sql = "SELECT p.idPersona, p.perNombre, p.perApellido, p.perDni,p.perContrasena,r.idRol,r.rolNombre FROM personas as p INNER JOIN roles as r ON p.rolID = r.idRol";
            $stmt = $pdo->prepare($sql);
            $stmt->execute();

            $datos = $stmt->fetchAll();
            if($datos){
                http_response_code(200);
                echo json_encode($datos);
            }else{
                http_response_code(404);
                echo json_encode(['error' => 'No se encontraron personas']);
            }
        }
        exit;
    }

    function postRequest(PDO $pdo){
        $data = json_decode(file_get_contents("php://input"));
        if(isset($data->perNombre)){
            $sql = "INSERT INTO personas (perNombre,perApellido,perDni,perContrasena,rolID) 
            VALUES (:perNombre,:perApellido,:perDni,:perContrasena,:rolID)";
            $stmt = $pdo->prepare($sql);

            $stmt->bindParam(':perNombre',$data->perNombre);
            $stmt->bindParam(':perApellido',$data->perApellido);
            $stmt->bindParam(':perDni', $data->perDni);
            $stmt->bindParam(':perContrasena', $data->perContrasena);
            $stmt->bindParam(':rolID', $data->rolID);

            if($stmt->execute()){
            $idPost = $pdo->lastInsertId();
            http_response_code(201);
            echo json_encode(['id' => $idPost]);
            } else {
                http_response_code(500);
                echo json_encode(['error' => 'No se pudo crear el usuario']);
            }
            exit;



        }
    }
    function putRequest(PDO $pdo){
        $data = json_decode(file_get_contents("php://input"));

        if(isset($data->perNombre)){
            $sql = "UPDATE personas set perNombre=:perNombre, perApellido=:perApellido, perDni=:perDni, perContrasena=:perContrasena, rolID=:rolID 
                    WHERE idPersona = :idPersona";
            $stmt = $pdo->prepare($sql);

            $stmt->bindParam(':perNombre',$data->perNombre);
            $stmt->bindParam(':perApellido',$data->perApellido);
            $stmt->bindParam(':perDni', $data->perDni);
            $stmt->bindParam(':perContrasena', $data->perContrasena);
            $stmt->bindParam(':rolID', $data->rolID);
            $stmt->bindParam(':idPersona', $data->idPersona);

            if($stmt->execute()){
                http_response_code(200);
                echo json_encode(['message' => 'Actualización exitosa']);
            }else{
                http_response_code(500);
                echo json_encode(['error' => 'No se pudo actualizar los datos del ususario']);
            }
        }else{
            http_response_code(400);
            echo json_encode(['error' => 'Entrada Inválida']);
        }
        exit;
    }

    function deleteRequest($pdo){
    // Verifica si se proporciona 'idPersona'
        if (isset($_GET['idPersona'])) {
            $sql = "DELETE FROM Personas WHERE idPersona=:idPersona";
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':idPersona', $_GET['idPersona']);
            if ($stmt->execute()) {
                http_response_code(200);
                echo json_encode(['message' => 'Eliminación exitosa']); // Retorna un mensaje de éxito
            } else {
                http_response_code(500);
                echo json_encode(['error' => 'No se pudo eliminar la persona']);
            }
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Entrada inválida']);
        }
        exit;
    }
    



?>