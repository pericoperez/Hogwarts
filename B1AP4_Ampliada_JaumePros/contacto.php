<?php
// Conexión con la base de datos
$host = "localhost";
$usuario = "root";
$contrasena = ""; // Por defecto en XAMPP está vacío
$bd = "hogwarts";

$conexion = new mysqli($host, $usuario, $contrasena, $bd);

if ($conexion->connect_error) {
    die ("Error de conexión" . $conexion->connect_error);
}

// Recibir datos del formulario
$Nombre = $_POST ['Nombre'];
$Email = $_POST ['Email'];
$Telefono = $_POST ['Telefono'];
$Mensaje = $_POST ['Mensaje'];



// Inesrtar en la base de datos
$sql = "INSERT INTO mensajes (Nombre, Email, Telefono, Mensaje) VALUES (?, ?, ?, ?)";
$stmt = $conexion->prepare ($sql);
$stmt->bind_param("ssss", $Nombre, $Email, $Telefono, $Mensaje);

if ($stmt->execute()) {
    echo "Mensaje enviado correctamente.";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conexion->close();
?>