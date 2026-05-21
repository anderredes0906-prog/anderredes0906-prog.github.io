<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = "127.0.0.1";       // Cambiar 'localhost' por '127.0.0.1' a veces ayuda con los puertos
$user = "root";            
$password = "";            
$database = "gym_system";  
$port = 3307;              // ⚠️ REEMPLAZA ESTE NÚMERO POR EL PUERTO QUE VISTE EN XAMPP

// Pasar el puerto como quinto parámetro en la conexión
$conexion = new mysqli($host, $user, $password, $database, $port);

if ($conexion->connect_error) {
    die("Error de conexión a la base de datos: " . $conexion->connect_error);
}

$conexion->set_charset("utf8");
?>