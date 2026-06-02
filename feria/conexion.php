<?php

$host="localhost";
$usuario="root";
$contra="";
$nombd="autos"

$conexion=mysqli_connect($host,$usuario,$contra,$nombd);

if (!$conexion) {
    echo "error al conectar con MYSQL";
}


?>