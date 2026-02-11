<?php

class CategoriaController
{
    public $model;

    public function __construct()
    {
        $this->model = new Categoria();
    }

    public function index()
    {   
        $categorias = $this->model->listar();
        require_once 'views/categoria/listarCategoriaView.php';
    }

    public function insertar()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->model->insertar($_POST['nombre']);
            header('Location:index.php?controller=categoria&action=index');
            exit;
        }
        require_once 'views/categoria/crearCategoriaView.php';
    }

    public function editar($id)
    {
        $categorias = $this->model->filtrarId($id);
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->model->actualizar($_POST['id'], $_POST['nombre']);
            header('Location:index.php?controller=categoria&action=index');
            exit;
        }
        require_once 'views/categoria/editarCategoriaView.php';
    }

    public function eliminar($id)
    {
        $this->model->eliminar($id);
        header('Location:index.php?controller=categoria&action=index');
        exit;
    }

}