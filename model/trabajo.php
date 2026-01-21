<?php
class trabajo
{
    private $conex;
    public $codigo;
    public $gestion;
    public $titulo;
    public $producto;
    public $fec_pres;
    public $documento;
    public $fec_reg;
    public $estado;    
    public $codigo_carrera;
    public $id_tipo;
    public $id_area;

    public function __construct(){
        try {
            $this->conex = conexion::Conectar();
        } catch (PDOException $e) {
            die($e->getMessage());
        }       
    }
    
    public function Listar(){
        try {
            $stmt = $this->conex->prepare("SELECT t.*, c.nombre AS carrera, ti.nombre AS tipo_trabajo, a.Descripcion AS area 
                FROM trabajo_grado AS t
                INNER JOIN carrera AS c ON t.codigo_carrera = c.codigo
                INNER JOIN tipo AS ti ON ti.id = t.id_tipo
                INNER JOIN area AS a ON a.id = t.id_area
                WHERE t.estado = 1;");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            die($e->getMessage());
        }
    }

    public function ListasDesplegable(string $tableName){
        try {
            $stmt = $this->conex->prepare("SELECT * FROM {$tableName} WHERE estado=1");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            die($e->getMessage());
        }
    }
    public function Insertar(trabajo $tra)
    {
        try {
        $sql = "INSERT INTO trabajo_grado(codigo, gestion, titulo, producto, fecha_presentacion, documento, fecha_registro, codigo_carrera, id_tipo, id_area, estado) VALUES(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1)";
            $this->conex->prepare($sql)->execute(array(
                $tra->codigo,
                $tra->gestion,
                $tra->titulo,
                $tra->producto,
                $tra->fec_pres,
                $tra->documento,
                $tra->fec_reg,
                $tra->codigo_carrera,
                $tra->id_tipo,
                $tra->id_area
            ));
        } catch (PDOException $e) {
            die("Error al insertar: " . $e->getMessage());
        }
    }

    public function Editar(trabajo $tra)
    { 
        try {
            $sql = "UPDATE trabajo_grado  SET gestion=?, titulo=?, producto=?, fecha_presentacion=?, documento=?, codigo_carrera=?, id_tipo=?, id_area=? WHERE codigo=?";
            $stmt = $this->conex->prepare($sql);
            
            $stmt->execute(array(                
                $tra->gestion,
                $tra->titulo,
                $tra->producto,
                $tra->fec_pres,
                $tra->documento,
                $tra->codigo_carrera,
                $tra->id_tipo,                
                $tra->id_area,
                $tra->codigo
            ));
        }catch (PDOException $e) {
            die($e->getMessage());
        }
    }    

    public function Eliminar($codigo) {
        try {
            $sql="UPDATE trabajo_grado  SET estado=0 WHERE codigo=?";
            $this->conex->prepare($sql)->execute(array($codigo));
        } catch (PDOException $e) {
            die($e->getMessage());
        }
    }
}