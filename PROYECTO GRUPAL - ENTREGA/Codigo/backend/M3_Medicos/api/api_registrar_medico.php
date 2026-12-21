
<?php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    exit;
}

require_once __DIR__ . "/../control/MedicoControl.php";

try {

    $datos = json_decode(file_get_contents("php://input"), true);

    if (
        !$datos ||
        empty($datos["id_usuario"]) ||
        empty($datos["id_consultorio"]) ||
        empty($datos["cedula"]) ||
        empty($datos["nombres"]) ||
        empty($datos["apellidos"]) ||
        empty($datos["telefono"])
    ) {
        http_response_code(400);
        echo json_encode(["error" => "Completa todos los campos"]);
        exit;
    }

    $control = new MedicoControl();

    $resultado = $control->registrarMedico(
        $datos["id_usuario"],
        $datos["id_consultorio"],
        $datos["cedula"],
        $datos["nombres"],
        $datos["apellidos"],
        $datos["telefono"]
    );

    echo json_encode(["success" => $resultado]);

} catch (Exception $e) {

    http_response_code(500);
    echo json_encode(["error" => "No se pudo registrar el médico"]);

}
?>
