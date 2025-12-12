<?php
//para llamar a la conexion require_once
require_once "conexion.php";

try{
$db = Database::connect();

echo "Conexion esitosa";

}catch(PDOException $e){
    echo "error de conexion".$e->getMessage();

}






?>