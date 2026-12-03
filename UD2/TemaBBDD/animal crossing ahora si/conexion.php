<?php
try{
    $db= new PDO("mysql:host=127.0.0.1;dbname=isla_animal_crossing","root","");
}catch(PDOException $e){
    echo "Error al conectarse a la base de datos".$e->getMessage();
}
