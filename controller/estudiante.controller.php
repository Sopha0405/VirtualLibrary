<?php
require_once 'model/estudiante.php';

class estudianteController
{
    private $model;

    public function __construct()
    {
        $this->model = new estudiante(); 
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
        require_once 'view/frestudiante.php'; 
        require_once 'view/footer.php';
    }

    public function InsEditar()
    { 
        $cli = new estudiante(); 
        $cli->nombre = $_REQUEST['nombre'];
        $cli->a_paterno = $_REQUEST['a_paterno']; 
        $cli->a_materno = $_REQUEST['a_materno']; 
        $cli->ci = $_REQUEST['ci'];              
        $cli->anio_ingreso = $_REQUEST['anio_ingreso'];
        $cli->genero = $_REQUEST['genero'];
        $cli->correo = $_REQUEST['correo']; 
        $cli->telefono = $_REQUEST['telefono'];
        $cli->codigo_saga =$_REQUEST['cod_saga']; 
        $cli->estado =$_REQUEST['estado']; 
        $cli->fec_reg =$_REQUEST['fec_reg']; 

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
        header('Location: index.php?c=estudiante'); 
    }

    public function Eliminar()
    {
        $this->model->Eliminar($_REQUEST['ci']); 
        header('Location: index.php?c=estudiante');
    }
}