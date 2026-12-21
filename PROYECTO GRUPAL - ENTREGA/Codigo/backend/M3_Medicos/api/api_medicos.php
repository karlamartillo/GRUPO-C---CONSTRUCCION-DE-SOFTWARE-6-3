
<?php

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . "/../control/MedicoControl.php";

try {

    $control = new MedicoControl();

    $medicos = $control->listarMedicos();

    echo json_encode($medicos, JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {

    http_response_code(500);

    echo json_encode([
        "error" => "Error al consultar los médicos"
    ]);

}
?>
