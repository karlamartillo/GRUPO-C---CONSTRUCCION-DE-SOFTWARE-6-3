
<?php

require_once __DIR__ . "/../modelo/Especialidad.php";

class EspecialidadControl {

    // Consultar especialidades
    public function listarEspecialidades() {

        $especialidad = new Especialidad();

        return $especialidad->listar();
    }

    // Registrar especialidad
    public function registrarEspecialidad($nombre, $descripcion) {

        $especialidad = new Especialidad();

        return $especialidad->registrar($nombre, $descripcion);
    }

    // Editar especialidad
    public function editarEspecialidad($id_especialidad, $nombre, $descripcion) {

        $especialidad = new Especialidad();

        return $especialidad->editar(
            $id_especialidad,
            $nombre,
            $descripcion
        );
    }

    // Eliminar especialidad
    public function eliminarEspecialidad($id_especialidad) {

        $especialidad = new Especialidad();

        return $especialidad->eliminar($id_especialidad);
    }

}
?>
