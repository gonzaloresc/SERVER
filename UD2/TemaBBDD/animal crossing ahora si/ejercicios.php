<?php
session_start();
require "conexion.php";

// Apartado 5

if (isset($_POST['tema'])) {

    $tema = $_POST['tema'];

    if ($tema === 'borrar') {
        setcookie('tema', '', time() -3600);
        unset($_COOKIE['tema']); // Investigacion
    } elseif ($tema === 'oscuro'){
        setcookie('tema',$tema, time() + (30*24*60*60));
        $_COOKIE['tema'] = $tema;
    } else {
        setcookie('tema','claro', time() + (30*24*60*60));
        $_COOKIE['tema'] = 'claro';
    }
}

// Variable para el tema de la pag si no existe se pone claro
$varTemaPag = $_COOKIE['tema'] ?? 'claro';


// Apartado 4

if (isset($_POST['iniciar_sesion'])) {
    $representante = $_POST['representante'];
    $isla = $_POST['isla'];

    if ($representante !== '' && $isla !== '') {
        $_SESSION['representante'] = $representante;
        $_SESSION['isla'] = $isla;
    }
}

if (isset($_POST['cerrar_sesion'])) {
    session_unset(); // Para que se cierre sin recargar
    session_destroy();
}

// Apartado 6

$respuesta = '';

if (isset($_POST['invitar']) && isset($_SESSION['representante']) && isset($_SESSION['isla'])) {
    $vecinoId = $_POST['vecino_id'];
    $apodo = $_POST['apodo'];
    $parcela = $_POST['parcela'];

    if ($vecinoId === '' || $apodo === '' || !is_numeric($parcela)) {
        // Hay que poner is_numeric por que con is_integer no lo lee bien por que es un string
        $respuesta = "Rellena todos los campos";
    } elseif (strlen($apodo) > 60) {
        $respuesta = "No mas de 60 caracteres";
    } elseif ($parcela < 1 || $parcela > 10) {
        $respuesta = "La parcela tiene que estar entre 1 y 10";
    } else {
        // Ver que el vecino no esté
        $consultarVecino = $db->prepare("SELECT id FROM habitante WHERE vecino_id = ?");
        $consultarVecino->execute([$vecinoId]);

        // Ver que la parcela no esté
        $consultarParcela = $db->prepare("SELECT id FROM habitante WHERE parcela = ?");
        $consultarParcela->execute([$parcela]);

        if ($consultarVecino->fetch()) {
            $respuesta = "El vecino ya está";
        } elseif ($consultarParcela->fetch()) {
            $respuesta = "La parcela ya está ocupada";
        } else {
            $consultaInvitar = $db->prepare("INSERT INTO habitante (vecino_id, apodo, parcela) VALUES (?, ?, ?)");
            $consultaInvitar->execute([$vecinoId, $apodo, $parcela]);
            $respuesta = "Vecino añadido correctamente";
        }
    }
}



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
    <style>
        body.claro {
            background-color: white;
            color: black;
        }
        body.oscuro {
            background-color: black;
            color: white;
        }

    </style>
</head>
<body class="<?php echo $varTemaPag; ?>">

    <!-- Inicio del body (un comentario sin más, es para orientarme) -->

    <?php

        if (isset($_SESSION['representante']) && isset($_SESSION['isla'])){
            echo "<p>Representante: <strong>".$_SESSION['representante']."</strong> Isla: <strong>".$_SESSION['isla']."</strong></p>";
            echo "<form method='post'>";
            echo "<button type='submit' name='cerrar_sesion'>Cerrar sesion</button>";
            echo "</form>";
        } else {
            echo "<form method='post'>";
            echo "<label for='representante'>Representante: </label>";
            echo "<input type='text' name='representante' id='representante'>";

            echo "<label for='isla'>Isla: </label>";
            echo "<input type='text' name='isla' id='isla'>";

            echo "<button type='submit' name='iniciar_sesion'>Entrar</button>";
            echo "</form>";
        }
    ?>

    <br><br>

    <!-- Colores de tema -->
     <p>Tema:</p>
    <form method="post">
        <button type="submit" name="tema" value="claro">Claro</button>
        <button type="submit" name="tema" value="oscuro">Oscuro</button>
        <button type="submit" name="tema" value="borrar">Borrar</button>
    </form>
    
    <br><br>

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

        if ($vecinoFicha){
            echo "<h2>Ficha de ".$vecinoFicha['nombre']."</h2>";
            echo "<p><strong>Especie: </strong>". $vecinoFicha['especie'] ."</p>";
            echo "<p><strong>Personalidad: </strong>". $vecinoFicha['personalidad'] ."</p>";
            echo "<hr>";
        }

    echo "<p>Resultados encontrados: <strong>". count($listaFiltrada). "</strong></p>";

    echo "<table border=1>";
    echo "<tr><th>Nombre</th><th>Especie</th><th>Personalidad</th></tr>";

    foreach ($listaFiltrada as $value) {

        echo "<tr>";
        echo "<td><a href='?id=".$value['id'] ."'>". $value['nombre'] ."</a></td>";
        echo "<td>". $value['especie'] ."</td>";
        echo "<td>". $value['personalidad'] ."</td>";
        echo "</tr>";
        
    }
    ?>
    </table>

    <?php
    
    // Zona privada

    if(isset($_SESSION['representante']) && isset($_SESSION['isla'])){
        echo "<h2>Gestión de habitantes de ".$_SESSION['isla']."</h2>";
        
        if($respuesta !== '') { echo "<p>".$respuesta."</p>"; }
        ?>
        <h2>Invitar nuevo vecino<h2>            
        <form method="post">
            <label for="vecino_id">Vecino: </label>
            <select name="vecino_id" id="vecino_id">
                <?php
                foreach ($vecinos as $v){ echo "<option value='".$v['id']."'>".$v['nombre']."</option>"; }
                ?>
            </select>

            <label for="apodo">Apodo: </label>
            <input type="text" name="apodo" id="apodo">

            <label for="parcela">Parcela: </label>
            <input type="text" name="parcela" id="parcela">

            <button type="submit" name="invitar">Invitar</button>
        </form>
        <hr>

        <?php

    } else {
        echo "<p>Tienes que iniciar sesión para gestionar habitantes</p>";
        echo "<hr>"; // frontend
    }

    ?>


</body>
</html>

