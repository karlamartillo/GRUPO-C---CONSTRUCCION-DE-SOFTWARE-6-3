
<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    exit;
}

require_once __DIR__ . "/../control/EspecialidadControl.php";

try {
    $datos = json_decode(file_get_contents("php://input"), true);

    if (
        !$datos ||
        empty($datos["id_especialidad"]) ||
        empty($datos["nombre"]) ||
        empty($datos["descripcion"])
    ) {
        http_response_code(400);
        echo json_encode(["error" => "Completa todos los campos"]);
        exit;
    }

    $control = new EspecialidadControl();

    $resultado = $control->editarEspecialidad(
        $datos["id_especialidad"],
        $datos["nombre"],
        $datos["descripcion"]
    );

    echo json_encode(["success" => $resultado]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["error" => "No se pudo editar la especialidad"]);
}
?>
