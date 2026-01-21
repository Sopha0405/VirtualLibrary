<?php
require_once 'model/carrera.php';

class carreraController
{
    private $model;

    public function __construct()
    {
        $this->model = new carrera(); 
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
        require_once 'view/frcarrera.php'; 
        require_once 'view/footer.php';
    }

    public function InsEditar()
    { 
        $ca = new carrera(); 
        $ca->nombre = $_REQUEST['nombre'];
        $ca->codigo = $_REQUEST['codigo'];               
        $ca->anio_creacion = $_REQUEST['anio_creacion'];
        $ca->estado =$_REQUEST['estado']; 
        $ca->fec_reg =$_REQUEST['fec_reg']; 

        try {
            if (isset($_REQUEST['ac']) && $_REQUEST['ac'] == 'nuevo') {
                $this->model->Insertar($ca);
            } else if (isset($_REQUEST['ac']) && $_REQUEST['ac'] == 'editar') {
                $ca->codigo = $_REQUEST['codigo'];
                $this->model->Editar($ca);
            }
        } catch (Exception $e) {
            // Manejar el error, por ejemplo, registrar el error o mostrar un mensaje
            echo "Error: " . $e->getMessage();
        }           

        // Redirigir después de la operación
        header('Location: index.php?c=carrera'); 
    }

    public function Eliminar()
    {
        $this->model->Eliminar($_REQUEST['codigo']); 
        header('Location: index.php?c=carrera');
    }
}