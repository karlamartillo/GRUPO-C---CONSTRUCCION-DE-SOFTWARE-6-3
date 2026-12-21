
<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . "/../control/MedicoControl.php";
require_once __DIR__ . "/../control/MedicoEspecialidadControl.php";

try {
    $medicoControl = new MedicoControl();
    $asignacionControl = new MedicoEspecialidadControl();

    $medicos = $medicoControl->listarMedicos();
    $asignaciones = [];

    foreach ($medicos as $medico) {
        $especialidades = $asignacionControl->listarEspecialidadesMedico(
            $medico["id_medico"]
        );

        foreach ($especialidades as $especialidad) {
            $asignaciones[] = [
                "id_medico" => (int) $medico["id_medico"],
                "id_especialidad" => (int) $especialidad["id_especialidad"]
            ];
        }
    }

    echo json_encode($asignaciones, JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["error" => "No se pudieron consultar las asignaciones"]);
}
?>
