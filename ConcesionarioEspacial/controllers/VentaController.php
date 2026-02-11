<?php


class VentaController
{
    public $model;

    public function __construct()
    {
        $this->model = new Venta();
    }

    public function index()
    {
        $ventas = $this->model->listar();
        require __DIR__ . '/../views/venta/listarVentaView.php';
    }

    public function insertar()
    {

        require_once __DIR__ . '/../models/Usuario.php';
        $usuarioModel = new Usuario();
        $usuarios = $usuarioModel->listar();

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->model->insertar(
                $_POST['coste_total'],
                $_POST['estado'],
                $_POST['fecha'],
                $_POST['hangar_entrega'],
                $_POST['planeta_destino'],
                $_POST['sector'],
                $_POST['usuario_id']
            );
            header('Location: index.php?controller=venta&action=index');
            exit();
        }
        require __DIR__ . '/../views/venta/crearVentaView.php';
    }

    public function editar($id)
    {
        require_once __DIR__ . '/../models/Usuario.php';
        $usuarioModel = new Usuario();
        $usuarios = $usuarioModel->listar();
        // Traer la venta por ID para precargar el formulario
        $venta = $this->model->filtrarId($id); // devuelve array con datos de la venta

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->model->actualizar(
                $id,
                $_POST['coste_total'],
                $_POST['estado'],
                $_POST['fecha'],
                $_POST['hangar_entrega'],
                $_POST['planeta_destino'],
                $_POST['sector'],
                $_POST['usuario_id']
            );

            header('Location: index.php?controller=venta&action=index');
            exit();
        }

        require __DIR__ . '/../views/venta/editarVentaView.php';
    }


    public function eliminar($id)
    {
        $this->model->eliminar($id);
        header('Location: index.php?controller=venta&action=index');
        exit();
    }
}