<?php
class conexion {
    public static function Conectar()
    {
        try 
        {
            $dsn="mysql:host=localhost;dbname=biblioteca";
            $user="root";
            $password="123";
            $conex = new PDO($dsn,$user,$password);
            return $conex;
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
    }
}