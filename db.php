<?php
// Configuración de la base de datos (AJUSTADA A MIS PUERTOS)
$host = "localhost";
$usuario = "root";      
$password = "";         
$base_datos = "kitty_beauty";
$puerto = 3307; 

// Crear la conexión especificando el puerto
$conn = new mysqli($host, $usuario, $password, $base_datos, $puerto);

// Verificar si hubo error
if ($conn->connect_error) {
    die("Fallo la conexión: " . $conn->connect_error);
}
?>