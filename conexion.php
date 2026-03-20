<?php

$host="localhost";
$user="admin";
$pass="jhon16006";
$db="empresa";

$conexion = mysqli_connect($host,$user,$pass,$db);
if(!$conexion){
  die("Error de conexion: ".mysqli_connect_error());
}

?>
