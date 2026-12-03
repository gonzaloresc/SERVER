<?php
require "conexion.php";

/** @var PDO $db */
$consulta=$db->prepare("SELECT nombre,tipo FROM pokemon LIMIT 15");
$consulta->execute();/*
while($fila=$consulta->fetch(PDO::FETCH_ASSOC)){
    echo $fila['nombre'] . "->". $fila['tipo']. PHP_EOL;
}*/
foreach ($consulta as $value) {
    echo $value['nombre'] . "->". $value['tipo']. PHP_EOL;
}