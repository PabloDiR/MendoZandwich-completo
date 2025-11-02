<?php
include("../includes/conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST["nombre"] ?? "";
    $correo = $_POST["correo"] ?? "";
    $numero = $_POST["numero"] ?? "";
    $direccion = $_POST["direccion"] ?? "";
    $mensaje = $_POST["mensaje"] ?? "";

    $stmt = $conn->prepare("INSERT INTO suscripciones (nombre, correo, numero, direccion, mensaje) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $nombre, $correo, $numero, $direccion, $mensaje);

    if ($stmt->execute()) {
        echo "<script>alert('Suscripción enviada correctamente'); window.location.href='../suscripcion.html';</script>";
    } else {
        echo "<script>alert('Error al guardar la suscripción'); window.history.back();</script>";
    }

    $stmt->close();
}
$conn->close();
?>
