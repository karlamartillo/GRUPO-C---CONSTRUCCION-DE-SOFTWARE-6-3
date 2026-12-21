
<?php

require_once __DIR__ . "/../modelo/MedicoEspecialidad.php";

class MedicoEspecialidadControl {

    // Asignar especialidad
    public function asignarEspecialidad($id_medico, $id_especialidad) {

        $modelo = new MedicoEspecialidad();

        return $modelo->asignar($id_medico, $id_especialidad);
    }

    // Consultar especialidades de un médico
    public function listarEspecialidadesMedico($id_medico) {

        $modelo = new MedicoEspecialidad();

        return $modelo->listarPorMedico($id_medico);
    }

    // Eliminar asignación
    public function eliminarAsignacion($id_medico, $id_especialidad) {

        $modelo = new MedicoEspecialidad();

        return $modelo->eliminar($id_medico, $id_especialidad);
    }

}



