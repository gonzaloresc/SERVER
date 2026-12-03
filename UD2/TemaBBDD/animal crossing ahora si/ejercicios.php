<?php
require "conexion.php";

/** @var PDO $db */
$consulta=$db->prepare("SELECT nombre,especie,personalidad FROM vecino ORDER BY nombre DESC");
$consulta->execute();/*
while($fila=$consulta->fetch(PDO::FETCH_ASSOC)){
    echo $fila['nombre'] . "->". $fila['tipo']. PHP_EOL;
}*/

// Consulta para tener todas las especies en el selector que hay en el búscador
$consultaEspecie = $db->query("SELECT DISTINCT especie FROM vecino");
$especies= $consultaEspecie->fetchAll(PDO::FETCH_ASSOC);

// Consulta para las personalidades que hay en el búscador
$consultaPersonalidad = $db->query("SELECT DISTINCT personalidad FROM vecino");
$personalidades= $consultaPersonalidad->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <form method="post">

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

        <button type="submit" name="bucar">Buscar</button>
    
    </form>
    <br><br>

    <table border=1>
    <tr><th>Nombre</th><th>Especie</th><th>Personalidad</th><tr>
    <?php
    foreach ($consulta as $value) {
        echo "<tr><td>".$value['nombre'] ."</td><td>". $value['especie']."</td><td>". $value['personalidad']."</td><tr>";
    }
    ?>
    </table>


</body>
</html>

