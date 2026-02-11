<?php

class Nave
{
    private $db;

    public function __construct()
    {
        $this->db = new Db();
    }

    public function listar()
    {
        $sql = "SELECT naves.*, categorias.nombre as categoria_nombre 
            FROM naves
            JOIN categorias ON naves.categoria_id = categorias.id
            ORDER BY categorias.nombre, naves.id";
        return $this->db->lanzar_consulta($sql)->fetchAll(PDO::FETCH_ASSOC);
    }


    public function filtrarId($id)
    {
        $sql = "SELECT * FROM naves WHERE id=$id";
        $resultado = $this->db->lanzar_consulta($sql)->fetch(PDO::FETCH_ASSOC);
        return $resultado;
    }

    public function insertar($categoria_id, $descripcion, $fecha_fabricacion, $imagen, $nombre, $oferta, $precio, $stock)
    {
        $sql = "INSERT INTO naves (categoria_id,descripcion,fecha_fabricacion,imagen,nombre,oferta,precio,stock) VALUES (:categoria_id,:descripcion,:fecha_fabricacion,:imagen,:nombre,:oferta,:precio,:stock)";
        $this->db->lanzar_consulta($sql, [
            'categoria_id' => $categoria_id,
            'descripcion' => $descripcion,
            'fecha_fabricacion' => $fecha_fabricacion,
            'imagen' => $imagen,
            'nombre' => $nombre,
            'oferta' => $oferta,
            'precio' => $precio,
            'stock' => $stock
        ]);
    }

    public function actualizar($id, $categoria_id, $descripcion, $fecha_fabricacion, $imagen, $nombre, $oferta, $precio, $stock)
    {
        $sql = "UPDATE naves SET categoria_id=:categoria_id,descripcion=:descripcion,fecha_fabricacion=:fecha_fabricacion,imagen=:imagen,nombre=:nombre,oferta=:oferta,precio=:precio,stock=:stock WHERE id=:id";
        $this->db->lanzar_consulta($sql, [
            'id' => $id,
            'categoria_id' => $categoria_id,
            'descripcion' => $descripcion,
            'fecha_fabricacion' => $fecha_fabricacion,
            'imagen' => $imagen,
            'nombre' => $nombre,
            'oferta' => $oferta,
            'precio' => $precio,
            'stock' => $stock
        ]);
    }

    public function eliminar($id)
    {
        $sql = "DELETE FROM naves WHERE id=$id";
        $this->db->lanzar_consulta($sql);
    }

    public function listarDisponibles()
    {
        $sql = "SELECT * FROM naves WHERE stock > 0";
        return $this->db->lanzar_consulta($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listarNovedades()
    {
        $sql = "SELECT * FROM naves ORDER BY id DESC LIMIT 3";
        return $this->db->lanzar_consulta($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listarDisponiblesCategoria()
    {
        $sql = "SELECT * FROM naves 
        JOIN categorias ON naves.categoria_id = categorias.id
        WHERE naves.stock > 0";
        return $this->db->lanzar_consulta($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}