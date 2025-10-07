<?php
$host = "localhost";
$usuario = "root";
$clave = "1234";
$bd = "workshop3";

$conexion = new mysqli($host, $usuario, $clave, $bd);

if ($conexion->connect_error) {
    die("❌ Error de conexión: " . $conexion->connect_error);
}

$conexion->set_charset("utf8");
