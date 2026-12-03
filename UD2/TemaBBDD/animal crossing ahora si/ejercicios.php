<?php
require "conexion.php";

/** @var PDO $db */
$consulta=$db->prepare("SELECT nombre,especie,personalidad FROM vecino ORDER BY nombre DESC");
$consulta->execute();/*
while($fila=$consulta->fetch(PDO::FETCH_ASSOC)){
    echo $fila['nombre'] . "->". $fila['tipo']. PHP_EOL;
}*/
foreach ($consulta as $value) {
    echo $value['nombre'] . "->". $value['especie']. PHP_EOL;
}