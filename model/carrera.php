<?php
class carrera
{
    private $conex;
    public $codigo;
    public $nombre;
    public $anio_creacion;
    public $fec_reg;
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
            $stmt = $this->conex->prepare("SELECT * FROM carrera WHERE estado=1");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            die($e->getMessage());
        }
    }

    public function Insertar(carrera $ca)
    {
        try {
            $sql = "INSERT INTO carrera(nombre, codigo, anio_creacion, estado, fecha_registro) VALUES(?, ?, ?, ?, ?)";
            $this->conex->prepare($sql)->execute(array(
                $ca->nombre,
                $ca->codigo,
                $ca->anio_creacion,
                $ca->estado,
                $ca->fec_reg
            ));
        } catch (PDOException $e) {
            die("Error al insertar: " . $e->getMessage()); 
        }
    }
    

    public function Editar(carrera$ca)
    { 
        try {
            // Preparar la consulta
            $sql = "UPDATE carrera SET nombre=?, anio_creacion=? WHERE codigo=?";
            $stmt = $this->conex->prepare($sql);
            
            // Ejecutar la consulta
            $stmt->execute(array(                
                $ca->nombre,
                $ca->anio_creacion,
                $ca->codigo  
            ));
        } catch (PDOException $e) {
            // Registrar el error en un archivo de log
            error_log($e->getMessage(), 3, '/ruta/al/archivo_de_log.log');
            
            // Manejo de errores más seguro
            throw new Exception("Error al editar el carrera. Por favor, inténtelo más tarde.");
        }
    }    

    public function Eliminar($codigo) {
        try {
            $sql="UPDATE carrera SET estado=0 WHERE codigo=?";
            $this->conex->prepare($sql)->execute(array($codigo));
        } catch (PDOException $e) {
            die($e->getMessage());
        }
    }
}
