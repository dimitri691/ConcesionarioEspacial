<?php

class UsuarioController
{
    public $model;

    public function __construct()
    {
        $this->model = new Usuario();
    }

    public function index()
    {
        $usuarios = $this->model->listar();
        require_once __DIR__ . "/../views/usuario/listarUsuarioView.php";

    }

    public function insertar()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

            $imagen = !empty($_FILES['imagen']['name'])
                ? $_FILES['imagen']['name']
                : null;

            $this->model->insertar(
                $_POST['nombre'],
                $_POST['apellidos'],
                $_POST['email'],
                $password,
                $_POST['rol'],
                $imagen
            );

            header('Location: index.php?controller=usuario&action=index');
            exit;
        }

        require_once __DIR__ . "/../views/usuario/crearUsuarioView.php";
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

        $usuario = $this->model->filtrarId($id);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $password = !empty($_POST['password'])
                ? password_hash($_POST['password'], PASSWORD_DEFAULT)
                : $usuario['password'];

            if (!empty($_FILES['imagen']['name'])) {
                $nombreArchivo = basename($_FILES['imagen']['name']);
                $rutaTemporal = $_FILES['imagen']['tmp_name'];
                move_uploaded_file($rutaTemporal, __DIR__ . "/../uploads/" . $nombreArchivo);
                $imagen = $nombreArchivo;
            } else {
                $imagen = $usuario['imagen'];
            }
            $this->model->actualizar(
                $id,
                $_POST['nombre'],
                $_POST['apellidos'],
                $_POST['email'],
                $password,
                $_POST['rol'],
                $imagen
            );

            header('Location: index.php?controller=usuario&action=index');
            exit;
        }

        require_once __DIR__ . '/../views/usuario/editarUsuarioView.php';
    }
    public function eliminar($id)
    {
        // 1️⃣ Eliminar el usuario
        $this->model->eliminar($id);

        // 2️⃣ Redirigir al listado de usuarios
        header('Location: index.php?controller=usuario&action=index');
        exit;
    }

    public function login()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Guardar la página de retorno si existe
        if (isset($_GET['return_id'])) {
            $_SESSION['return_to_nave'] = $_GET['return_id'];
        }

        // Procesar formulario
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email']);
            $password = $_POST['password'];

            $user = $this->model->login($email, $password);

            // Debugging output to help trace issues
            if (!$user) {
                error_log("Login failed: User not found or password mismatch for email $email");
            } elseif ($user === 'rol_incorrecto') {
                error_log("Login failed: Incorrect role for email $email");
            } else {
                error_log("Login success for email $email");
            }

            if ($user && $user !== 'rol_incorrecto') {
                // Login correcto: guardar sesión
                $_SESSION['usuario_id'] = $user['id'];
                $_SESSION['usuario_email'] = $user['email'];
                $_SESSION['usuario_rol'] = $user['rol'];

                // Redirección inteligente
                if ($user['rol'] === 'admin') {
                    header("Location: /ConcesionarioEspacial/index.php?controller=usuario&action=adminPanel");
                } elseif (isset($_SESSION['return_to_nave'])) {
                    $returnId = $_SESSION['return_to_nave'];
                    unset($_SESSION['return_to_nave']); // Limpiar la sesión
                    header("Location: /ConcesionarioEspacial/public/nave.php?id=" . $returnId);
                } else {
                    // Fix: Redirect to public/index.php (Home)
                    header("Location: /ConcesionarioEspacial/public/index.php");
                }
                exit();
            } elseif ($user === 'rol_incorrecto') {
                $error = "No tienes permisos para esta sección.";
            } else {
                $error = "Usuario o contraseña incorrectos";
            }
        }

        // Mostrar la vista de login
        require __DIR__ . "/../views/usuario/loginView.php";
    }

    public function logout()
    {
        session_start();
        session_destroy();
        header("Location: ../public/index.php");
        exit();
    }

    public function adminPanel()
    {
        // Verificar sesión y rol
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_rol'] !== 'admin') {
            header("Location: ../public/index.php");
            exit();
        }

        require_once __DIR__ . "/../views/usuario/adminPanel.php";
    }

}