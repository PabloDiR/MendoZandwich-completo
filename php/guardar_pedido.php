<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("../includes/conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $producto = $_POST["producto"] ?? "";
    $cantidad = intval($_POST["cantidad"] ?? 1);
    $total = floatval($_POST["total"] ?? 0);

    if (empty($producto) || $total <= 0) {
        echo "<script>alert('Faltan datos para guardar el pedido'); window.history.back();</script>";
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO pedidos (producto, cantidad, total) VALUES (?, ?, ?)");
    if (!$stmt) {
        die("Error al preparar la consulta: " . $conn->error);
    }

    $stmt->bind_param("sid", $producto, $cantidad, $total);

    if ($stmt->execute()) {
        $params = http_build_query([
            'producto' => $producto,
            'cantidad' => $cantidad,
            'total'    => $total,
        ]);
        header("Location: ../confirmacion.html?" . $params);
        exit;
    } else {
        echo "<script>alert('Error al guardar el pedido: " . $stmt->error . "'); window.history.back();</script>";
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Acceso no permitido.";
}
?>
