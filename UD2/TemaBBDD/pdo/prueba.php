<?php
require 'conexion.php';
/** @var PDO $db */
/*$consulta=$db->query("SELECT * FROM pokemon");
$consulta->fetchAll(PDO::FETCH_ASSOC);
while($actual=$consulta->fetch(PDO::FETCH_ASSOC)){
    echo $actual['nombre'].PHP_EOL;
}*/

$consulta=$db->prepare("SELECT * FROM pokemon WHERE id<=? AND tipo=?");
$consulta->execute([10,'Planta']);
while($actual=$consulta->fetch(PDO::FETCH_ASSOC)) {
    echo $actual['nombre'] . PHP_EOL;
}
$insercion=$db->prepare("INSERT INTO pokemon (id,nombre,tipo) VALUES(?,?,?)");
$insercion->execute([152,"Fuecoco",'Fuego']);