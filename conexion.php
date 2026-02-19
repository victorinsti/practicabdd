<?php

$conex = mysqli_connect("localhost","root","","formulario");

if(!$conex){
    die("Error de conexión: " . mysqli_connect_error());
}

?>
