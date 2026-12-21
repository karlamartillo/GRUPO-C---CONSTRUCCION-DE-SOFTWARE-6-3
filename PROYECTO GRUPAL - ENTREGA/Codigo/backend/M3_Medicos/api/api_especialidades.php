
<?php

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . "/../control/EspecialidadControl.php";

try {

    $control = new EspecialidadControl();

    $especialidades = $control->listarEspecialidades();

    echo json_encode($especialidades, JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {

    http_response_code(500);

    echo json_encode([
        "error" => "Error al consultar las especialidades"
    ]);

}
?>
