<?php

class Categoria
{
    private $db;

    public function __construct()
    {
        $this->db = new Db();
    }

    public function listar()
    {
        $sql = "SELECT * FROM categorias";
        $resultado = $this->db->lanzar_consulta($sql)->fetchAll(PDO::FETCH_ASSOC);
        return $resultado;
    }

    public function filtrarId($id)
    {
        $sql = "SELECT * FROM categorias WHERE id=$id";
        $resultado = $this->db->lanzar_consulta($sql)->fetch(PDO::FETCH_ASSOC);
        return $resultado;
    }

    public function insertar($nombre)
    {
        $sql = "INSERT INTO categorias (nombre) VALUES (:nombre)";
        $this->db->lanzar_consulta($sql, [
            'nombre' => $nombre
        ]);
    }

    public function actualizar($id, $nombre)
    {
        $sql = "UPDATE categorias SET nombre=:nombre WHERE id=:id";
        $this->db->lanzar_consulta($sql, [
            'id' => $id,
            'nombre' => $nombre
        ]);
    }

    public function eliminar($id)
    {
        $sql = "DELETE FROM categorias WHERE id=$id";
        $this->db->lanzar_consulta($sql);
    }
}