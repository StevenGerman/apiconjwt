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

    function getRequest(PDO $pdo) {


        //Filtro idLibro
        if(isset($_GET['idLibro'])){
            $sql = "SELECT * FROM libros WHERE idLibro = :idLibro";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':idLibro', $_GET['idLibro'], PDO::PARAM_INT);
            $stmt->execute();

            $datos = $stmt->fetchAll();

            if($datos){
                http_response_code(200);
                echo json_encode($datos);
            }else{
                http_response_code(404);
                echo json_encode(["error" => "Libro no encontrado"]);
            }

            exit;
        }

        $sql = "SELECT 
                        l.idLibro,
                        l.libTitulo,
                        l.libAnio,
                        l.libNotaDeContenido,
                        e.idEditorial,
                        e.ediNombre,
                        m.idMateria,
                        m.matNombre,
                        a.idAutor,
                        a.autNombre,
                        a.autApellido
                    FROM libros AS l
                    INNER JOIN editoriales AS e ON l.editorialID = e.idEditorial
                    INNER JOIN materias AS m ON l.materiaID = m.idMateria
                    INNER JOIN autores AS a ON l.autorID = a.idAutor";
            $stmt= $pdo->prepare($sql);
            $stmt->execute();
            $datos = $stmt->fetchAll();
            http_response_code(200);
            echo json_encode($datos);
            exit;
    }

    function postRequest(PDO $pdo) {
        //Lee el JSON 
        $data = json_decode(file_get_contents('php://input'));

        //Validar campos mínimos
        if(!isset($data->libTitulo)){
            http_response_code(400);
            echo json_encode(['error' => 'Faltan datos obligatorios']);
            exit;
        }
        $sql = "INSERT INTO libros (libTitulo, libAnio, libNotaDeContenido, editorialID,materiaID,autorID) 
        VALUES
        (:libTitulo, :libAnio, :libNotaDeContenido, :editorialID, :materiaID, :autorID)";

        $stmt = $pdo->prepare($sql);

        $stmt->bindParam(':libTitulo', $data->libTitulo);
        $stmt->bindParam(':libAnio', $data->libAnio);
        $stmt->bindParam(':libNotaDeContenido', $data->libNotaDeContenido);
        $stmt->bindParam(':editorialID', $data->editorialID);
        $stmt->bindParam(':materiaID', $data->materiaID);
        $stmt->bindParam(':autorID', $data->autorID);
        
        if($stmt->execute()){
            $idPost = $pdo->lastInsertId();
            http_response_code(201);
            echo json_encode(['id' => $idPost]);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'No se pudo crear el libro']);
        }
        exit;
    }

    function putRequest(PDO $pdo) {
        $data = json_decode(file_get_contents('php://input'));

        if(!isset($data->idLibro)){
            http_response_code(400);
            echo json_encode(['error' => 'Falta idLibro']);
            exit;
        }

        $sql = "UPDATE libros SET
                    libTitulo = :libTitulo,
                    libAnio = :libAnio,
                    libNotaDeContenido = :libNotaDeContenido,
                    editorialID = :editorialID,
                    materiaID = :materiaID,
                    autorID = :autorID
                WHERE idLibro = :idLibro";
        $stmt = $pdo->prepare($sql);

        $stmt->bindParam(':libTitulo', $data->libTitulo);
        $stmt->bindParam(':libAnio', $data->libAnio);
        $stmt->bindParam(':libNotaDeContenido', $data->libNotaDeContenido);
        $stmt->bindParam(':editorialID', $data->editorialID);
        $stmt->bindParam(':materiaID', $data->materiaID);
        $stmt->bindParam(':autorID', $data->autorID);
        $stmt->bindParam(':idLibro', $data->idLibro);

        

        if($stmt->execute()){
            http_response_code(200);
            echo json_encode(['message' => 'Actualización exitosa']);
        } else{
            http_response_code(500);
            echo json_encode(['error' => 'Error en el servidor']);
        }

        exit;

    }

    function deleteRequest(PDO $pdo) {
        if(isset($_GET['idLibro'])){
            $sql = "DELETE FROM libros WHERE idLibro = :idLibro";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':idLibro',$_GET['idLibro'],PDO::PARAM_INT);

            if($stmt->execute()){

                if($stmt->rowCount() > 0){
                    http_response_code(200);
                    echo json_encode(['message' => 'Eliminación exitosa']);
                }else {
                    http_response_code(404);
                    echo json_encode(['error' => 'El libro no existe']);
                }
            }else{
                http_response_code(500);
                echo json_encode(['error' => 'No se pudo eliminar el libro']);
            }

        }else{
            http_response_code(400);
            echo json_encode(['error' => 'Entrada inválida']);
        }
        exit;
    }

?>