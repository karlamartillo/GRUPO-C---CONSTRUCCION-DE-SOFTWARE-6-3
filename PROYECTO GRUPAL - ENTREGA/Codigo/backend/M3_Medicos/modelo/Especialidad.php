
<?php

require_once __DIR__ . "/../../modelo/conexion.php";

class Especialidad {

    // Consultar especialidades
    public function listar() {

        $conexion = Conexion::conectar();

        $sql = "SELECT * FROM especialidades ORDER BY nombre";

        $consulta = $conexion->prepare($sql);
        $consulta->execute();

        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    // Registrar especialidad
    public function registrar($nombre, $descripcion) {

        $conexion = Conexion::conectar();

        $sql = "INSERT INTO especialidades (nombre, descripcion)
                VALUES (?, ?)";

        $consulta = $conexion->prepare($sql);

        return $consulta->execute([
            $nombre,
            $descripcion
        ]);
    }

    // Editar especialidad
    public function editar($id_especialidad, $nombre, $descripcion) {

        $conexion = Conexion::conectar();

        $sql = "UPDATE especialidades
                SET nombre = ?, descripcion = ?
                WHERE id_especialidad = ?";

        $consulta = $conexion->prepare($sql);

        return $consulta->execute([
            $nombre,
            $descripcion,
            $id_especialidad
        ]);
    }

    // Eliminar especialidad
    public function eliminar($id_especialidad) {

        $conexion = Conexion::conectar();

        // Comprobar si tiene citas registradas
        $sql = "SELECT COUNT(*)
                FROM citas
                WHERE id_especialidad = ?";

        $consulta = $conexion->prepare($sql);
        $consulta->execute([$id_especialidad]);

        $cantidad = $consulta->fetchColumn();

        // No permitir eliminar si tiene citas
        if ($cantidad > 0) {
            return false;
        }

        // Eliminar relaciones con médicos
        $sql = "DELETE FROM medico_especialidad
                WHERE id_especialidad = ?";

        $consulta = $conexion->prepare($sql);
        $consulta->execute([$id_especialidad]);

        // Eliminar especialidad
        $sql = "DELETE FROM especialidades
                WHERE id_especialidad = ?";

        $consulta = $conexion->prepare($sql);

        return $consulta->execute([$id_especialidad]);
    }

}
?>
