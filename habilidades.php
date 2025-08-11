<?php
// Datos de conexión
$host = 'localhost';
$user = 'root';       // usuario por defecto de XAMPP
$password = '';       // sin contraseña por defecto en XAMPP
$dbname = 'mi_pagina_web';

// Crear conexión
$conn = new mysqli($host, $user, $password, $dbname);

// Revisar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
?>
