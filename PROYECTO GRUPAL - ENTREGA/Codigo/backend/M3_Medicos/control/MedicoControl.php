
<?php

require_once __DIR__ . "/../modelo/Medico.php";

class MedicoControl {

    // Consultar médicos
    public function listarMedicos() {

        $medico = new Medico();

        return $medico->listar();
    }

    // Registrar médicos
    public function registrarMedico($id_usuario, $id_consultorio, $cedula, $nombres, $apellidos, $telefono) {

        $medico = new Medico();

        return $medico->registrar(
            $id_usuario,
            $id_consultorio,
            $cedula,
            $nombres,
            $apellidos,
            $telefono
        );
    }

    // Editar médicos
    public function editarMedico($id_medico, $id_consultorio, $cedula, $nombres, $apellidos, $telefono) {

        $medico = new Medico();

        return $medico->editar(
            $id_medico,
            $id_consultorio,
            $cedula,
            $nombres,
            $apellidos,
            $telefono
        );
    }

    // Eliminar médicos
    public function eliminarMedico($id_medico) {

        $medico = new Medico();

        return $medico->eliminar($id_medico);
    }

}
?>


