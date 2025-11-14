<?php
$conn = new mysqli('localhost', 'root', '', 'mi_base');

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

echo "Conectado correctamente!";
?>