<?php

class Venta
{
    private $db;

    public function __construct()
    {
        $this->db = new Db();
    }

    public function listar()
    {
        $sql = "
        SELECT 
            v.*,
            u.nombre AS usuario_nombre,
            u.apellidos AS usuario_apellidos,
            u.email AS usuario_email
        FROM ventas v
        JOIN usuarios u ON v.usuario_id = u.id
    ";

        return $this->db
            ->lanzar_consulta($sql)
            ->fetchAll(PDO::FETCH_ASSOC);
    }



    public function filtrarId($id)
    {
        $sql = "SELECT * FROM ventas WHERE id=$id";
        $resultado = $this->db->lanzar_consulta($sql)->fetch(PDO::FETCH_ASSOC);
        return $resultado;
    }

    public function insertar($coste_total, $estado, $fecha, $hangar_entrega, $planeta_destino, $sector, $usuario_id)
    {

        $sql = "INSERT INTO ventas (coste_total,estado,fecha,hangar_entrega,planeta_destino,sector,usuario_id) VALUES (:coste_total,:estado,:fecha,:hangar_entrega,:planeta_destino,:sector,:usuario_id)";
        $this->db->lanzar_consulta($sql, [
            'coste_total' => $coste_total,
            'estado' => $estado,
            'fecha' => $fecha,
            'hangar_entrega' => $hangar_entrega,
            'planeta_destino' => $planeta_destino,
            'sector' => $sector,
            'usuario_id' => $usuario_id
        ]);
    }

    public function actualizar($id, $coste_total, $estado, $fecha, $hangar_entrega, $planeta_destino, $sector, $usuario_id)
    {
        $sql = "UPDATE ventas SET coste_total=:coste_total,estado=:estado,fecha=:fecha,hangar_entrega=:hangar_entrega,planeta_destino=:planeta_destino,sector=:sector,usuario_id=:usuario_id WHERE id=:id";
        $this->db->lanzar_consulta($sql, [
            'id' => $id,
            'coste_total' => $coste_total,
            'estado' => $estado,
            'fecha' => $fecha,
            'hangar_entrega' => $hangar_entrega,
            'planeta_destino' => $planeta_destino,
            'sector' => $sector,
            'usuario_id' => $usuario_id
        ]);
    }

    public function eliminar($id)
    {
        $sql = "DELETE FROM ventas WHERE id=$id";
        $this->db->lanzar_consulta($sql);
    }

}