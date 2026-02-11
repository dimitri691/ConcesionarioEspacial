<?php

class Usuario
{
    private $db;

    public function __construct()
    {
        $this->db = new Db();
    }

    public function listar()
    {
        $sql = "SELECT * FROM usuarios";
        $resultado = $this->db->lanzar_consulta($sql)->fetchAll(PDO::FETCH_ASSOC);
        return $resultado;
    }


    public function filtrarId($id)
    {
        $sql = "SELECT * FROM usuarios WHERE id = :id";
        $stmt = $this->db->lanzar_consulta($sql, ['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }




    public function insertar($nombre, $apellidos, $email, $password, $rol, $imagen)
    {
        $sql = "INSERT INTO usuarios (nombre,apellidos,email,password,rol,imagen) VALUES (:nombre,:apellidos,:email,:password,:rol,:imagen)";
        $this->db->lanzar_consulta($sql, [
            'nombre' => $nombre,
            'apellidos' => $apellidos,
            'email' => $email,
            'password' => $password,
            'rol' => $rol,
            'imagen' => $imagen
        ]);
    }

    public function actualizar($id, $nombre, $apellidos, $email, $password, $rol, $imagen)
    {
        $sql = "UPDATE usuarios SET nombre=:nombre,apellidos=:apellidos,email=:email,password=:password,rol=:rol,imagen=:imagen WHERE id=:id";
        $this->db->lanzar_consulta($sql, [
            'id' => $id,
            'nombre' => $nombre,
            'apellidos' => $apellidos,
            'email' => $email,
            'password' => $password,
            'rol' => $rol,
            'imagen' => $imagen
        ]);
    }

    public function eliminar($id)
    {
        $sql = "DELETE FROM usuarios WHERE id=$id";
        $this->db->lanzar_consulta($sql);
    }
    public function filtrarRol($rol)
    {
        $sql = "SELECT * FROM usuarios WHERE rol=$rol";
        $resultado = $this->db->lanzar_consulta($sql)->fetchAll(PDO::FETCH_ASSOC);
        return $resultado;
    }

    public function login($email, $password)
    {
        $sql = "SELECT * FROM usuarios WHERE email = :email LIMIT 1";
        $stmt = $this->db->lanzar_consulta($sql, ['email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user)
            return false;

        // Verificar contraseña hasheada
        if (!password_verify($password, $user['password']))
            return false;

        // Verificar rol (Permitir usuario y admin por ahora para pruebas)
        if ($user['rol'] !== 'usuario' && $user['rol'] !== 'admin')
            return 'rol_incorrecto';

        return $user;
    }




}