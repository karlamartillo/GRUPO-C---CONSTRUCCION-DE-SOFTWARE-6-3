
<?php

require_once __DIR__ . "/../../modelo/conexion.php";

class MedicoEspecialidad {

    // Asignar especialidad a un médico
    public function asignar($id_medico, $id_especialidad) {

        $conexion = Conexion::conectar();

        $sql = "INSERT INTO medico_especialidad
                (id_medico, id_especialidad)
                VALUES (?, ?)";

        $consulta = $conexion->prepare($sql);

        return $consulta->execute([
            $id_medico,
            $id_especialidad
        ]);
    }

    // Consultar especialidades de un médico
    public function listarPorMedico($id_medico) {

        $conexion = Conexion::conectar();

        $sql = "SELECT e.id_especialidad, e.nombre, e.descripcion
                FROM especialidades e
                INNER JOIN medico_especialidad me
                ON e.id_especialidad = me.id_especialidad
                WHERE me.id_medico = ?";

        $consulta = $conexion->prepare($sql);
        $consulta->execute([$id_medico]);

        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    // Eliminar una asignación
    public function eliminar($id_medico, $id_especialidad) {

        $conexion = Conexion::conectar();

        $sql = "DELETE FROM medico_especialidad
                WHERE id_medico = ?
                AND id_especialidad = ?";

        $consulta = $conexion->prepare($sql);

        return $consulta->execute([
            $id_medico,
            $id_especialidad
        ]);
    }

}
?>

