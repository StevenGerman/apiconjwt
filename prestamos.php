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
        if(isset($_GET['idPrestamo'])){
            $sql = "SELECT * FROM PRESTAMOS WHERE idPrestamo = :idPrestamo";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':idPrestamo',$_GET['idPrestamo'],PDO::PARAM_INT);
            $stmt->execute();
            $datos = $stmt->fetch();

            if($datos){
                http_response_code(200);
                echo json_encode($datos);
                return;
            }else{
                http_response_code(404);
                echo json_encode(['error' => 'No se encontró el préstamo']);
                return;
            }
        }else{
            $sql = "SELECT idPrestamo,presFechaDev,presFechaSal,presObservacion,personaID,libroID FROM PRESTAMOS";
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


    function postRequest(PDO $pdo){
        $data = json_decode(file_get_contents('php://input'));
        if(!isset($data->presFechaSal, $data->presFechaDev, $data->personaID, $data->libroID)){
            http_response_code(400);
            echo json_encode(['error'=>'Faltan campos obligatorios']);
            return;
        }

        $sql = "INSERT INTO prestamos (presFechaSal, presFechaDev, presObservacion, personaID,libroID)
        VALUES (:presFechaSal, :presFechaDev, :presObservacion,:personaID,:libroID)";

        $fechaDevolucion = isset($data->presFechaDev) ? $data->presFechaDev : null;
        $presObservacion = isset($data->presObservacion) ? $data->presObservacion : null;

        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':presFechaSal', $data->presFechaSal);
        $stmt->bindParam(':presFechaDev', $fechaDevolucion);
        $stmt->bindParam(':presObservacion', $presObservacion);
        $stmt->bindParam(':personaID', $data->personaID);
        $stmt->bindParam(':libroID', $data->libroID);

        if($stmt->execute()){
            $idPost = $pdo->lastInsertId();
            http_response_code(201);
            echo json_encode($idPost);
        }else{
            http_response_code(500);
            echo json_encode(['Error' => 'No se pudo crear el prestamo']);
        }
    }

    function putRequest(PDO $pdo){
        $data = json_decode(file_get_contents('php://input'));

        $sql = "UPDATE prestamos SET presFechaSal=:presFechaSal, presFechaDev=: presFechaDev,presObservacion=:presObservacion, personaID=:personaID, libroID=:libroID 
        WHERE idPrestamo=:idPrestamo";

        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':presFechaSal', $data->presFechaSal);
        $stmt->bindParam(':presFechaDev', $data->presFechaDev);
        $stmt->bindParam(':presObservacion', $data->presObservacion);
        $stmt->bindParam(':personaID', $data->personaID);
        $stmt->bindParam(':libroId', $data->libroID);
        $stmt->bindParam(':idPrestamo', $data->idPrestamo);

        if($stmt->execute()){
            http_response_code(200);
            echo json_encode(['message' => 'Error en servidor']);
        } else{
            http_response_code(500);
            echo json_encode(['message' => 'Error en servidor']);
        }

    }


    function deleteRequest(PDO $pdo){
        if(isset($_GET['idPrestamo'])){
            $sql = "DELETE FROM prestamos WHERE idPrestamo = :idPrestamo";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':idPrestamo', $idPrestamo, PDO::PARAM_INT);
            if($stmt->execute()){
                if($stmt->rowCount() > 0){
                    http_response_code(200);
                    echo json_encode(['message'=>'El Prestamo fue eliminado']);

                }else{
                    http_response_code(404);
                    echo json_encode(['Error'=> 'El Prestamo no exite']);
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