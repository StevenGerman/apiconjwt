<?php

class Conexion extends PDO
{
    private $servidor = 'localhost';
    private $usuario = 'root';
    private $contrasena = '';
    private $nombreBaseDatos = 'biblioteca';

    public function __construct()
    {
        try {
            parent::__construct(
                "mysql:host={$this->servidor};dbname={$this->nombreBaseDatos};charset=utf8",
                $this->usuario,
                $this->contrasena,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]
            );
        } catch (PDOException $e) {
            echo "Error en la conexión: " . $e->getMessage();
            exit;
        }
    }
}
