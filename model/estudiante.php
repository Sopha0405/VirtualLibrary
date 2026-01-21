<?php
class estudiante
{
    public $conex;
    public $ci;
    public $nombre;
    public $a_paterno;
    public $a_materno;
    public $telefono;
    public $correo;
    public $codigo_saga;
    public $anio_ingreso;
    public $fec_reg;
    public $estado;
    public $genero;

    public function __construct(){
        try {
            $this->conex = conexion::Conectar();
        } catch (PDOException $e) {
            die($e->getMessage());
        }       
    }
    
    public function Listar(){
        try {
            $stmt = $this->conex->prepare("SELECT * FROM estudiante WHERE estado=1");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            die($e->getMessage());
        }
    }

    public function Insertar(estudiante$do)
    {
        try {
            $sql = "INSERT INTO estudiante(nombre, a_paterno, a_materno, ci, anio_ingreso, genero, codigo_saga, correo, telefono, estado, fecha_registro) VALUES(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $this->conex->prepare($sql)->execute(array(
                $do->nombre,
                $do->a_paterno,
                $do->a_materno, 
                $do->ci,        
                $do->anio_ingreso,
                $do->genero,
                $do->codigo_saga,
                $do->correo, 
                $do->telefono, 
                $do->estado,
                $do->fec_reg
            ));
        } catch (PDOException $e) {
            die("Error al insertar: " . $e->getMessage()); 
        }
    }
    

    public function Editar(estudiante$do)
    { 
        try {
            // Preparar la consulta
            $sql = "UPDATE estudiante SET nombre=?, a_paterno=?, a_materno=?, genero=?, correo=?, telefono=?, codigo_saga=? WHERE ci=?";
            $stmt = $this->conex->prepare($sql);
            
            // Ejecutar la consulta
            $stmt->execute(array(                
                $do->nombre,
                $do->a_paterno,
                $do->a_materno,             
                $do->genero,    
                $do->correo,
                $do->telefono,
                $do->codigo_saga,
                $do->ci    
            ));
        } catch (PDOException $e) {
            // Registrar el error en un archivo de log
            error_log($e->getMessage(), 3, '/ruta/al/archivo_de_log.log');
            
            // Manejo de errores más seguro
            throw new Exception("Error al editar el docente. Por favor, inténtelo más tarde.");
        }
    }    

    public function Eliminar($ci) {
        try {
            $sql="UPDATE estudiante SET estado=0 WHERE ci=?";
            $this->conex->prepare($sql)->execute(array($ci));
        } catch (PDOException $e) {
            die($e->getMessage());
        }
    }
}
