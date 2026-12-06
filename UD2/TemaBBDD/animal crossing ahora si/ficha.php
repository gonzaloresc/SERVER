<?php

require "conexion.php";

/** @var PDO $db */

$id = $_GET['id'] ?? null;
// El id si no viene, es null

if (!$id || !is_numeric($id)) {
    header("Location: ejercicios.php");
    exit;
}

$consulta = $db->prepare("SELECT id, nombre, especie, presonalidad FROM vecino WHERE id = :id");
$consulta->execute([':id' => $id]); // La id la cogemos ahora

$vecino = $consulta->fetch(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ficha vecino</title>
</head>
<body>
    
</body>
</html>