<?php
class area
{
    private $conex;
    public $id;
    public $descripcion;
    public $fecha_registro;
    public $estado;

    public function __construct(){
        try {
            $this->conex = conexion::Conectar();
        } catch (PDOException $e) {
            die($e->getMessage());
        }       
    }
    
    public function Listar(){
        try {
            $stmt = $this->conex->prepare("SELECT * FROM area WHERE estado=1");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            die($e->getMessage());
        }
    }

    public function Insertar(area $ca)
    {
        try {
            $sql = "INSERT INTO area(descripcion, id, estado, fecha_registro) VALUES(?, ?, ?, ?)";
            $this->conex->prepare($sql)->execute(array(
                $ca->descripcion,
                $ca->id,
                $ca->estado,
                $ca->fecha_registro
            ));
        } catch (PDOException $e) {
            die("Error al insertar: " . $e->getMessage()); 
        }
    }
    

    public function Editar(area$ca)
    { 
        try {
            // Preparar la consulta
            $sql = "UPDATE area SET descripcion=? WHERE id=?";
            $stmt = $this->conex->prepare($sql);
            
            // Ejecutar la consulta
            $stmt->execute(array(                
                $ca->descripcion,
                $ca->id  
            ));
        } catch (PDOException $e) {
            // Registrar el error en un archivo de log
            error_log($e->getMessage(), 3, '/ruta/al/archivo_de_log.log');
            
            // Manejo de errores más seguro
            throw new Exception("Error al editar el area. Por favor, inténtelo más tarde.");
        }
    }    

    public function Eliminar($id) {
        try {
            $sql="UPDATE area SET estado=0 WHERE id=?";
            $this->conex->prepare($sql)->execute(array($id));
        } catch (PDOException $e) {
            die($e->getMessage());
        }
    }
}
