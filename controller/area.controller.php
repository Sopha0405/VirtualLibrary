<?php
require_once 'model/area.php';

class areaController
{
    private $model;

    public function __construct()
    {
        $this->model = new area(); 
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
        require_once 'view/frarea.php'; 
        require_once 'view/footer.php';
    }

    public function InsEditar()
    { 
        $ca = new area(); 
        $ca->descripcion = $_REQUEST['descripcion'];
        $ca->id = $_REQUEST['id'];               
        $ca->estado =$_REQUEST['estado']; 
        $ca->fecha_registro =$_REQUEST['fecha_registro']; 

        try {
            if (isset($_REQUEST['ac']) && $_REQUEST['ac'] == 'nuevo') {
                $this->model->Insertar($ca);
            } else if (isset($_REQUEST['ac']) && $_REQUEST['ac'] == 'editar') {
                $ca->id = $_REQUEST['id'];
                $this->model->Editar($ca);
            }
        } catch (Exception $e) {
            // Manejar el error, por ejemplo, registrar el error o mostrar un mensaje
            echo "Error: " . $e->getMessage();
        }           

        // Redirigir después de la operación
        header('Location: index.php?c=area'); 
    }

    public function Eliminar()
    {
        $this->model->Eliminar($_REQUEST['id']); 
        header('Location: index.php?c=area');
    }
}