<?php
$conexion =  new mysqli("localhost", "root", "", "system_ed");
$conexion->set_charset("utf8");
if ($conexion->connect_error) {
    die("La conexion ha fallado: " . $conexion->connect_error);
}
?>