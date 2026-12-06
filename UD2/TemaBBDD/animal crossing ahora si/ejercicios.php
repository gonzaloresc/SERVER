<?php
require "conexion.php";

// Apartado 3

$vecinoFicha = null;

if (isset($_GET['id'])) {
    $consultaFicha = $db->prepare("SELECT id, nombre, especie, personalidad FROM vecino WHERE id = ?");
    $consultaFicha->execute([$_GET['id']]);
    $vecinoFicha = $consultaFicha->fetch(PDO::FETCH_ASSOC);
    // Se usa fetch en vez de fetchAll por que solo se coge uno
}


// Apartado 2

$formNombre = trim($_GET['nombre'] ?? '');

$formEspecie = $_GET['especie'] ?? 'Todos';

$formPersonalidad = $_GET['personalidad'] ?? 'Todos';


/** @var PDO $db */
$consulta=$db->prepare("SELECT id,nombre,especie,personalidad FROM vecino ORDER BY nombre ASC");
$consulta->execute();
$vecinos = $consulta->fetchAll(PDO::FETCH_ASSOC);
/*
while($fila=$consulta->fetch(PDO::FETCH_ASSOC)){
    echo $fila['nombre'] . "->". $fila['tipo']. PHP_EOL;
}*/

// Consulta para tener todas las especies en el selector que hay en el búscador
$consultaEspecie = $db->query("SELECT DISTINCT especie FROM vecino");
$especies= $consultaEspecie->fetchAll(PDO::FETCH_ASSOC);

// Consulta para las personalidades que hay en el búscador
$consultaPersonalidad = $db->query("SELECT DISTINCT personalidad FROM vecino");
$personalidades= $consultaPersonalidad->fetchAll(PDO::FETCH_ASSOC);

// filtros

$listaFiltrada = [];

foreach ($vecinos as $value) {

    $cumple = true; // variable bandera

    if ($formNombre !== '' && !str_contains(strtolower($value['nombre']), strtolower($formNombre))) {
        $cumple = false;
    }

    if ($formEspecie !== 'Todos' && $value['especie'] !== $formEspecie) {
        $cumple = false;
    }

    if ($formPersonalidad !== 'Todos' && $value['personalidad'] !== $formPersonalidad) {
        $cumple = false;
    }

    if ($cumple) {
        $listaFiltrada[] = $value;
    }
}



?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <form method="get">

        <label for="nombre">Búsqueda por nombre</label>
        <input type="text" name="nombre" id="nombre"><br><br>

        <label for="especie">Filtro de especies</label>
        <select name="especie" id="especie">
            <option value="Todos">Todos</option>
            <?php
            foreach($especies as $especie){
                echo "<option value='".$especie['especie']."'>".$especie['especie']."</option>";
            }
            ?>
        </select><br><br>

        <label for="personalidad">Filtro de personalidades</label>
        <select name="personalidad" id="personalidad">
            <option value="Todos">Todas</option>
            <?php
            foreach($personalidades as $personalidad){
                echo "<option value='".$personalidad['personalidad']."'>".$personalidad['personalidad']."</option>";
            }
            ?>
        </select><br><br>

        <button type="submit" name="buscar">Buscar</button>
    
    </form>
    <br><br>

    <?php

    echo "<p>Resultados encontrados: <strong>". count($listaFiltrada). "</strong></p>";

    echo "<table border=1>";
    echo "<tr><th>Nombre</th><th>Especie</th><th>Personalidad</th></tr>";

    foreach ($listaFiltrada as $value) {

        echo "<tr>";
        echo "<td><a href='ficha.php?id=".$value['id'] ."'>". $value['nombre'] ."</a></td>";
        echo "<td>". $value['especie'] ."</td>";
        echo "<td>". $value['personalidad'] ."</td>";
        echo "</tr>";
        
    }
    ?>
    </table>

    <?php ?>


</body>
</html>

