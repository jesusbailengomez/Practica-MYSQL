<?php
require "accesoPDO.php";

header('Content-Type: application/json');

$response = [
    "success" => false,
    "message" => "",
    "data" => null
];

try {

    // Comprobar que llega el id por GET
    if (!isset($_POST["id"]) || !is_numeric($_POST["id"])) {
        throw new Exception("ID no válido");
    }

    $id = intval($_POST["id"]);

    $alumno = new accesoPDO();

    // Comprobar si el usuario existe
    $usuarioExistente = $alumno->getUsuario($id);

    if (!$usuarioExistente) {
        throw new Exception("El alumno no existe");
    }

    // Recoger SOLO los campos que vienen informados por POST
    $datosActualizar = [];

    $camposPermitidos = [
        "nombre",
        "apellidos",
        "password",
        "telefono",
        "email",
        "sexo",
        "fecha_nacimiento"
    ];

    foreach ($camposPermitidos as $campo) {
        if (isset($_POST[$campo]) && trim($_POST[$campo]) !== "") {
            $datosActualizar[$campo] = trim($_POST[$campo]);
        }
    }

    if (empty($datosActualizar)) {
        throw new Exception("No se enviaron datos para modificar");
    }

    // Ejecutar actualización
    $filas = $alumno->modificarUsuario($id, $datosActualizar);

    // Obtener usuario actualizado
    $usuarioActualizado = $alumno->getUsuario($id);

    $response["success"] = true;
    $response["message"] = "Alumno modificado correctamente";
    $response["data"] = $usuarioActualizado;

} catch (Exception $e) {

    $response["success"] = false;
    $response["message"] = $e->getMessage();
}

echo json_encode($response);