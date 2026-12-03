<?php
require "conexion.php";
/** @var PDO $db */
$protoConsulta="SELECT * FROM pokemon";
$consultaNumpokedex=$db->query("SELECT count(*) FROM pokemon");
$numpokedex=$consultaNumpokedex->fetchColumn();
$consultaNumCapturados=$db->query("SELECT COUNT(DISTINCT pokemon_id) FROM `captura`");
$numCapturados=$consultaNumCapturados->fetchColumn();
$parametros=[];
if(isset($_POST["eliminar"])){
    $idEliminar=$_POST["id"];
    $consultaEliminar=$db->prepare("DELETE FROM captura WHERE id=?");
    $consultaEliminar->execute([$idEliminar]);
}
if(isset($_POST["lvlup"])){
    $idUpdate=$_POST["id"];
    $consultaUpdate=$db->prepare("UPDATE captura SET nivel=nivel+1 WHERE id=?");
    $consultaUpdate->execute([$idUpdate]);
}
if(isset($_GET["nombre"]) && !empty($_GET["nombre"])){
   $protoConsulta= $protoConsulta." WHERE nombre=?";
   $parametros[]=$_GET["nombre"];
}else if(isset($_GET["tipo"]) && $_GET["tipo"]!="Todos"){
    $protoConsulta= $protoConsulta." WHERE tipo=?";
    $parametros[]=$_GET["tipo"];
    if(isset($_GET["tipo2"]) && !empty($_GET["tipo2"])){
        $protoConsulta= $protoConsulta." AND tipo2=?";
        $parametros[]=$_GET["tipo2"];
    }
}
if(isset($_POST["captura"])){
    $idCaptura=$_POST["id"];
    $apodoCaptura=$_POST["apodo"];
    $nivelCaptura=$_POST["nivel"];
    $consultaCaptura=$db->prepare("INSERT INTO `captura` (`id`, `pokemon_id`, `apodo`, `nivel`) VALUES (NULL, ?, ?, ?)");
    $consultaCaptura->execute([$idCaptura, $apodoCaptura, $nivelCaptura]);
}
if(isset($_GET["pendientes"])){
    $protoConsulta="SELECT p.id, p.nombre, p.tipo, p.tipo2 FROM pokemon as p LEFT JOIN captura as c ON c.pokemon_id=p.id WHERE c.id is null";
}
$consulta=$db->prepare($protoConsulta);
$consulta->execute($parametros);
$pokemones = $consulta->fetchAll(PDO::FETCH_ASSOC);

$consultaTipos= $db->query("SELECT DISTINCT tipo FROM pokemon");
$tipos= $consultaTipos->fetchAll(PDO::FETCH_ASSOC);

$consultaTipos2= $db->query("SELECT DISTINCT tipo2 FROM pokemon");
$tipos2= $consultaTipos2->fetchAll(PDO::FETCH_ASSOC);

$consultaCapturas= $db->query("SELECT c.id, c.apodo, p.nombre, c.nivel FROM `captura` AS c JOIN pokemon AS p ON p.id=c.pokemon_id");
$capturas= $consultaCapturas->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pokemones</title>
</head>
<body>
<?php
if(isset($_GET["id"])){
    $id=$_GET["id"];
    $nombre=$pokemones[$id-1]["nombre"];
    $tipo=$pokemones[$id-1]["tipo"];
    $tipo2=$pokemones[$id-1]["tipo2"];
}
?>
<h3>Capturados <?=$numCapturados?> de <?=$numpokedex?></h3>
<?php if (isset($_GET["id"])): ?>
    <h1><?= $id?> - <?= $nombre?> - <?= $tipo?> - <?= $tipo2?></h1>
    <form method="post">
        <input type="text" name="apodo">
        <input type="number" name="nivel">
        <input type="hidden" name="id" value="<?= $id ?>">
        <button type="submit" name="captura">Capturar</button>
    </form>
<?php endif;?>
<form>
    <input type="text" name="nombre">
    <button type="submit">Buscar</button>
</form>
<form>
    <select name="tipo">
        <option value="Todos">Todos</option>
        <?php
        foreach($tipos  as $tipo){
            echo "<option value='".$tipo['tipo']."'>".$tipo['tipo']."</option>";
        }
        ?>
    </select>
    <select name="tipo2">
        <?php
        foreach($tipos2  as $tipo2){
            echo "<option value='".$tipo2['tipo2']."'>".$tipo2['tipo2']."</option>";
        }
        ?>
    </select>
    <button type="submit">Buscar tipos</button>
</form>
<form>
    <button name="pendientes" type="submit">Ver pendientes</button>
</form>
<ul>
    <?php
    foreach($pokemones as $pokemon){
        $id=$pokemon['id'];
        echo "<li>"."<a href='index.php?id=$id'>".$pokemon["id"]." - ".$pokemon["nombre"]."</a>"."</li>";
    }
    ?>
</ul>
<h1>Capturas:</h1>
<?php if(count($capturas)==0):?>
    <h2>No hay capturas</h2>
<?php endif;?>
<ul>
    <?php foreach($capturas as $captura):?>
        <li>
            <?= $captura["apodo"]?>(<?= $captura["nombre"]?>)-><?= $captura["nivel"]?>
            <form method="post">
                <input type="hidden" name="id" value="<?= $captura['id']?>">
                <button type="submit" name="lvlup" value="lvl">Subir nivel</button>
                <button type="submit" name="eliminar" value="del">eliminar</button>
            </form>
        </li>
    <?php endforeach;?>
</ul>
</body>
</html>