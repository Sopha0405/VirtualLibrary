<?php
class usuario
{
    private $conex;
    public $ci;
    public $id_rol_us;
    public $nombre;
    public $a_paterno;
    public $a_materno;
    public $telefono;
    public $correo;
    public $contra;
    public $fecha_reg;
    public $estado;
    public $nombre_usuario;
    public $fecha_cambio;

    public function __construct(){
        try {
            $this->conex = conexion::Conectar();
        } catch (PDOException $e) {
            die($e->getMessage());
        }       
    }
    
    public function Listar(){
        try {
            $stmt = $this->conex->prepare("SELECT u.*, r.descripcion AS cargo 
            FROM usuario AS u
            INNER JOIN rol1 AS r ON u.id_rol_us= r.id
            WHERE u.estado = 1;");           
             $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            die($e->getMessage());
        } 
    }

    public function Insertar(usuario$do)
    {
        try {
            $sql = "INSERT INTO usuario(ci,id_rol_us, nombre, a_paterno, a_materno,estado, fecha_registro, correo, telefono, nombre_usuario,contrasena,fecha_cambio ) VALUES(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $this->conex->prepare($sql)->execute(array(
                $do->ci,
                $do->id_rol_us,
                $do->nombre,
                $do->a_paterno, 
                $do->a_materno,        
                $do->estado,
                $do->fecha_reg,
                $do->correo, 
                $do->telefono, 
                $do->nombre_usuario,
                $do->contra,
                $do->fecha_cambio
            ));
        } catch (PDOException $e) {
            die("Error al insertar: " . $e->getMessage()); 
        }
    }
    

    public function Editar(usuario$do)
    { 
        try {
            // Preparar la consulta
            $sql = "UPDATE usuario SET nombre=?, a_paterno=?, a_materno=?, telefono=?, correo=? WHERE ci=?";
            $stmt = $this->conex->prepare($sql);
            
            // Ejecutar la consulta
            $stmt->execute(array(                
                $do->nombre,
                $do->a_paterno,
                $do->a_materno,             
                $do->telefono,    
                $do->correo,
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
            $sql="UPDATE usuario SET estado=0 WHERE ci=?";
            $this->conex->prepare($sql)->execute(array($ci));
        } catch (PDOException $e) {
            die($e->getMessage());
        }
    }
}
