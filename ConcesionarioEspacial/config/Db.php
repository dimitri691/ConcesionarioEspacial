<?php
require_once("config.php");
class Db
{
    private $conexion;

    public function __construct()
    {
        $this->conexion();
    }

    public function conexion()
    {
        try {
            $dns = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            $this->conexion = new PDO($dns, DB_USER, DB_PASS);
            $this->conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $this->conexion;
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            exit();
        }
    }

    public function lanzar_consulta($sql, $parametros = [])
    {
        try {
            $sentencia = $this->conexion->prepare($sql);
            $sentencia->execute($parametros); // ahora sí pasan los parámetros
            return $sentencia;
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            exit();
        }
    }

}