<?php
// Clase para conectarse a la base de datos
class Conexion {

    public static function conectar() {
        $host = "localhost";
        $bd = "hospital_db";
        $usuario = "root";
        $clave = "";

        try {
            $con = new PDO("mysql:host=$host;dbname=$bd;charset=utf8", $usuario, $clave);
            $con->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $con;
        } catch (PDOException $e) {
            die("Error al conectar: " . $e->getMessage());
        }
    }
}
?>
