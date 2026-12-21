
<?php

require_once __DIR__ . "/../../modelo/conexion.php";

class Medico {

    // Consultar todos los médicos
    public function listar() {

        $conexion = Conexion::conectar();

        $sql = "SELECT
                    m.id_medico,
                    m.id_usuario,
                    m.id_consultorio,
                    m.cedula,
                    m.nombres,
                    m.apellidos,
                    m.telefono,
                    c.codigo AS consultorio
                FROM medicos m
                LEFT JOIN consultorios c
                ON m.id_consultorio = c.id_consultorio";

        $consulta = $conexion->prepare($sql);
        $consulta->execute();

        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    // Registrar un médico
    public function registrar($id_usuario, $id_consultorio, $cedula, $nombres, $apellidos, $telefono) {

        $conexion = Conexion::conectar();

        $sql = "INSERT INTO medicos
                (id_usuario, id_consultorio, cedula, nombres, apellidos, telefono)
                VALUES (?, ?, ?, ?, ?, ?)";

        $consulta = $conexion->prepare($sql);

        return $consulta->execute([
            $id_usuario,
            $id_consultorio,
            $cedula,
            $nombres,
            $apellidos,
            $telefono
        ]);
    }

    // Editar un médico
    public function editar($id_medico, $id_consultorio, $cedula, $nombres, $apellidos, $telefono) {

        $conexion = Conexion::conectar();

        $sql = "UPDATE medicos
                SET id_consultorio = ?,
                    cedula = ?,
                    nombres = ?,
                    apellidos = ?,
                    telefono = ?
                WHERE id_medico = ?";

        $consulta = $conexion->prepare($sql);

        return $consulta->execute([
            $id_consultorio,
            $cedula,
            $nombres,
            $apellidos,
            $telefono,
            $id_medico
        ]);
    }

    // Eliminar un médico
    public function eliminar($id_medico) {

        $conexion = Conexion::conectar();

        // Comprobar si tiene citas
        $sql = "SELECT COUNT(*)
                FROM citas
                WHERE id_medico = ?";

        $consulta = $conexion->prepare($sql);
        $consulta->execute([$id_medico]);

        if ($consulta->fetchColumn() > 0) {
            return false;
        }

        // Eliminar asignaciones de especialidades
        $sql = "DELETE FROM medico_especialidad
                WHERE id_medico = ?";

        $consulta = $conexion->prepare($sql);
        $consulta->execute([$id_medico]);

        // Eliminar horarios
        $sql = "DELETE FROM horarios
                WHERE id_medico = ?";

        $consulta = $conexion->prepare($sql);
        $consulta->execute([$id_medico]);

        // Eliminar médico
        $sql = "DELETE FROM medicos
                WHERE id_medico = ?";

        $consulta = $conexion->prepare($sql);

        return $consulta->execute([$id_medico]);
    }

}
?>


