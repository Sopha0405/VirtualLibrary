<?php
require_once 'model/usuario.php';

class usuarioController
{
    private $model;

    public function __construct()
    {
        $this->model = new usuario(); 
    }    

    public function Index()
    {
        require_once 'view/header.php';
        require_once 'view/dashboard.php';
        require_once 'view/footer.php';
    }

    public function IndexPage()
    {
        require_once 'view/header.php';
        require_once 'view/frusuario.php'; 
        require_once 'view/footer.php';
    }

    public function InsEditar()
    { 
        $cli = new usuario(); 
        $cli->nombre = $_REQUEST['nombre'];
        $cli->id_rol_us = $_REQUEST['id_rol_us'];
        $cli->a_paterno = $_REQUEST['a_paterno']; 
        $cli->a_materno = $_REQUEST['a_materno']; 
        $cli->nombre_usuario = $_REQUEST['nombre_usuario'];
        $cli->ci = $_REQUEST['ci'];              
        $cli->contra = $_REQUEST['contra'];
        $cli->fecha_reg = $_REQUEST['fecha_reg'];
        $cli->correo = $_REQUEST['correo']; 
        $cli->telefono = $_REQUEST['telefono']; 
        $cli->estado =$_REQUEST['estado']; 

        try {
            if (isset($_REQUEST['ac']) && $_REQUEST['ac'] == 'nuevo') {
                $this->model->Insertar($cli);
            } else if (isset($_REQUEST['ac']) && $_REQUEST['ac'] == 'editar') {
                $cli->ci = $_REQUEST['ci'];
                $this->model->Editar($cli);
            }
        } catch (Exception $e) {
            // Manejar el error, por ejemplo, registrar el error o mostrar un mensaje
            echo "Error: " . $e->getMessage();
        }           

        // Redirigir después de la operación
        header('Location: index.php?c=usuario'); 
    }

    public function Eliminar()
    {
        $this->model->Eliminar($_REQUEST['ci']); 
        header('Location: index.php?c=usuario');
    }
}