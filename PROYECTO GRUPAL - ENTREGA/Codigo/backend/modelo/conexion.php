
<?php

class Conexion {

    public static function conectar() {

        $host = "localhost";
        $baseDatos = "sgcm";
        $usuario = "sgcm_app";
        $contrasena = "MiClaveSGCM2026";

        try {

            $conexion = new PDO(
                "mysql:host=$host;dbname=$baseDatos;charset=utf8mb4",
                $usuario,
                $contrasena
            );

            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            return $conexion;

        } catch (PDOException $e) {

            die("Error de conexión: " . $e->getMessage());

        }
    }
}
?>
