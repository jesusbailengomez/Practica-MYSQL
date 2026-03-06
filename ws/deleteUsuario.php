<?php
require "accesoPDO.php";

header('Content-Type: application/json');

$response = [
    "success" => false,
    "message" => "",
    "data" => null
];

try {

    if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
        throw new Exception("ID inválido");
    }

    $id = intval($_GET["id"]);

    $alumno = new accesoPDO();

    // Buscar primero el usuario
    $datosAlumno = $alumno->getUsuario($id);

    if (!$datosAlumno) {
        throw new Exception("Usuario no encontrado");
    }

    // Eliminar usuario
    $filasAfectadas = $alumno->deleteUsuario($id);

    if ($filasAfectadas > 0) {
        $response["success"] = true;
        $response["message"] = "Usuario eliminado correctamente";
        $response["data"] = $datosAlumno;
    } else {
        throw new Exception("No se pudo eliminar el usuario");
    }

} catch (Exception $e) {

    $response["success"] = false;
    $response["message"] = $e->getMessage();
    $response["data"] = null;
}

echo json_encode($response);