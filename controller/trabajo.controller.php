<?php
require_once 'model/trabajo.php';

class trabajoController
{
    private $model;

    public function __construct()
    {
        $this->model = new trabajo();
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
        require_once 'view/frtrabajo.php';
        require_once 'view/footer.php';
    }
    public function InsEditar()
    {
        $tra = new trabajo();
        $tra->codigo = $_REQUEST['codigo'];
        $tra->gestion = $_REQUEST['gestion'];
        $tra->titulo = $_REQUEST['titulo'];
        $tra->producto = $_REQUEST['producto'];
        $tra->fec_pres = $_REQUEST['fec_pres'];
        $tra->fec_reg = $_REQUEST['fec_reg'];
        $tra->codigo_carrera = $_REQUEST['codigo_carrera'];
        $tra->id_tipo = $_REQUEST['id_tipo'];
        $tra->id_area = $_REQUEST['id_area'];
    
        try {
            if (isset($_REQUEST['ac']) && $_REQUEST['ac'] == 'nuevo') {
                // Manejo de archivo al crear un nuevo registro
                if (isset($_FILES['documento']) && $_FILES['documento']['error'] == UPLOAD_ERR_OK) {
                    $tra->documento = $this->uploadFile($_FILES['documento']);
                } else {
                    throw new Exception("Error al subir el archivo. Por favor, inténtalo nuevamente.");
                }
                $this->model->Insertar($tra);
                header('Location: ?c=trabajo');
            } elseif (isset($_REQUEST['ac']) && $_REQUEST['ac'] == 'editar') {
                // Manejo de archivo al editar un registro
                if (isset($_REQUEST['editar_documento']) && $_REQUEST['editar_documento'] === 'on') {
                    // Se seleccionó el checkbox para actualizar el archivo
                    if (isset($_FILES['documento']) && $_FILES['documento']['error'] == UPLOAD_ERR_OK) {
                        $tra->documento = $this->uploadFile($_FILES['documento']);
                    } else {
                        throw new Exception("Error al subir el archivo. Por favor, inténtalo nuevamente.");
                    }
                } else {
                    // Si no se seleccionó el checkbox, se mantiene el documento actual
                    if (isset($_REQUEST['documento_actual']) && !empty($_REQUEST['documento_actual'])) {
                        $tra->documento = $_REQUEST['documento_actual'];
                    } else {
                        throw new Exception("El documento no puede ser nulo.");
                    }
                }
                $this->model->Editar($tra);
                header('Location: ?c=trabajo');
            }
        } catch (Exception $e) {
            echo "Error: " . $e->getMessage();
        }
    }
    
    
    private function uploadFile($file)
    {
        $directorio = 'uploads/documentos/';
        if (!is_dir($directorio)) {
            mkdir($directorio, 0755, true);
        }

        $nombreArchivo = uniqid() . '_' . basename($file['name']);
        $rutaDestino = $directorio . $nombreArchivo;

        if (move_uploaded_file($file['tmp_name'], $rutaDestino)) {
            return $rutaDestino;
        } else {
            throw new Exception("Error al mover el archivo al directorio destino.");
        }
    }

    public function Eliminar()
    {
        try {
            $this->model->Eliminar($_REQUEST['codigo']);
            header('Location: index.php?c=trabajo');
        } catch (Exception $e) {
            echo "Error al eliminar: " . $e->getMessage();
        }
    }
}
