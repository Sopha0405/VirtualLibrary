<?php
require_once 'model/docente.php';

class docenteController
{
    private $model;

    public function __construct()
    {
        $this->model = new docente(); 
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
        require_once 'view/frdocente.php'; 
        require_once 'view/footer.php';
    }

    public function InsEditar()
    { 
        $do = new docente(); 
        $do->nombre = $_REQUEST['nombre'];
        $do->a_paterno = $_REQUEST['a_paterno']; 
        $do->a_materno = $_REQUEST['a_materno']; 
        $do->ci = $_REQUEST['ci'];           
        $do->anio_ingreso = $_REQUEST['anio_ingreso'];
        $do->genero = $_REQUEST['genero'];
        $do->correo = $_REQUEST['correo']; 
        $do->telefono = $_REQUEST['telefono'];
        $do->estado =$_REQUEST['estado']; 
        $do->fec_reg =$_REQUEST['fec_reg']; 

        try {
            if (isset($_REQUEST['ac']) && $_REQUEST['ac'] == 'nuevo') {
                $this->model->Insertar($do);
            } else if (isset($_REQUEST['ac']) && $_REQUEST['ac'] == 'editar') {
                $do->ci = $_REQUEST['ci'];
                $this->model->Editar($do);
            }
        } catch (Exception $e) {
            // Manejar el error, por ejemplo, registrar el error o mostrar un mensaje
            echo "Error: " . $e->getMessage();
        }           

        // Redirigir después de la operación
        header('Location: index.php?c=docente'); 
    }

    public function Eliminar()
    {
        $this->model->Eliminar($_REQUEST['ci']); 
        header('Location: index.php?c=docente');
    }
}