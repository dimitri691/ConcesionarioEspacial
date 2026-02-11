<?php

class NaveController
{
    public $model;

    public function __construct()
    {
        $this->model = new Nave();
    }

    public function index()
    {
        $naves = $this->model->listar();
        require_once __DIR__ . '/../views/nave/listarNaveView.php';
    }

    public function insertar()
    {

        require_once __DIR__ . '/../models/Categoria.php';
        $categoriaModel = new Categoria();
        $categorias = $categoriaModel->listar();

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            $imagen = null;

        if (!empty($_FILES['imagen']['name'])) {

            $uploadDir = __DIR__ . '/../uploads/';

            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }

            $nombreArchivo = basename($_FILES['imagen']['name']);
            $rutaTemporal = $_FILES['imagen']['tmp_name'];

            if (!move_uploaded_file($rutaTemporal, $uploadDir . $nombreArchivo)) {
                echo "Error al subir la imagen";
                exit;
            }

            $imagen = $nombreArchivo;
        }
            $this->model->insertar(
                $_POST['categoria_id'],
                $_POST['descripcion'],
                $_POST['fecha_fabricacion'],
                $imagen,
                $_POST['nombre'],
                $_POST['oferta'],
                $_POST['precio'],
                $_POST['stock']
            );
            header('Location: index.php?controller=nave&action=index');
            exit;
        }
        require __DIR__ . '/../views/nave/crearNaveView.php';
    }

    public function editar($id = null)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? $id;
        }

        if (!$id) {
            echo "ID no especificado";
            exit;
        }

        require_once __DIR__ . '/../models/Categoria.php';
        $categoriaModel = new Categoria();
        $categorias = $categoriaModel->listar();

        $nave = $this->model->filtrarId($id);

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            if (!empty($_FILES['imagen']['name'])) {
                $nombreArchivo = basename($_FILES['imagen']['name']);
                $rutaTemporal = $_FILES['imagen']['tmp_name'];
                move_uploaded_file($rutaTemporal, __DIR__ . "/../uploads/" . $nombreArchivo);
                $imagen = $nombreArchivo;
            } else {
                $imagen = $nave['imagen'];
            }

            $this->model->actualizar(
                $id,
                $_POST['categoria_id'],
                $_POST['descripcion'],
                $_POST['fecha_fabricacion'],
                $imagen,
                $_POST['nombre'],
                $_POST['oferta'],
                $_POST['precio'],
                $_POST['stock']
            );

            header('Location: index.php?controller=nave&action=index');
            exit;
        }
        require __DIR__ . '/../views/nave/editarNaveView.php';
    }

    public function eliminar($id)
    {
        $this->model->eliminar($id);
        header('Location: index.php?controller=nave&action=index');
        exit;
    }
}