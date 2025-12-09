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

switch ($_SERVER['REQUEST_METHOD']){
        case 'GET':
            getRequest($pdo);
            break;
        case 'DELETE':
            deleteRequest($pdo);
            break;
        default:
        header("Allow: GET, DELETE");
        http_response_code(405);
        echo json_encode([
            "error" => "Method Not Allowed"
        ]);
        break;
    }

    function getRequest(PDO $pdo){


        if(isset($_GET['idRol'])){
            $sql = "SELECT * FROM roles WHERE idRol = :idRol";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':idRol', $_GET['idRol']);    
            $stmt->execute();
            $datos = $stmt->fetch();

            if($datos){
                http_response_code(200);
                echo json_encode($datos);
                return;
            }else{
                http_response_code(404);
                echo json_encode(['error' => 'No se encontro ningun rol']);
                return;
            }
            
        }else{
            $sql = "SELECT idRol,rolNombre FROM roles";
            $stmt = $pdo->prepare($sql);
            $stmt->execute();
            $datos = $stmt->fetchAll();
            if($datos){
                http_response_code(200);
                echo json_encode($datos);
            }else{
                http_response_code(200);
                echo json_encode([]);
            }
        }


    }

    function deleteRequest(PDO $pdo){
        if(isset($_GET['idRol'])){
            $sql = "DELETE FROM roles WHERE idRol = :idRol";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':idRol', $idRol, PDO::PARAM_INT);
            if($stmt->execute()){
                if($stmt->rowCount() > 0){
                    http_response_code(200);
                    echo json_encode(['message'=>'El rol fue eliminado']);

                }else{
                    http_response_code(404);
                    echo json_encode(['Error'=> 'El Rol no exite']);
                    return;
                }
            }
        }else{
            http_response_code(400);
            echo json_encode(['error' => 'Entrada inválida']);
            return;
        }
        
    }


    


?>