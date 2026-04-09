<?php
// api/sales.php - Sales Backend
header('Content-Type: application/json');
require_once 'db.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST') {
    $cliente = $_POST['cliente'] ?? '';
    $producto = $_POST['producto'] ?? '';
    $cantidad = intval($_POST['cantidad'] ?? 0);
    $precio = floatval($_POST['precio'] ?? 0);
    $total = $cantidad * $precio;


    // Backend Validation
    if (empty($cliente) || empty($producto)) {
        echo json_encode(['success' => false, 'message' => 'El cliente y el producto son obligatorios']);
        exit;
    }

    if ($cantidad <= 0 || $precio <= 0) {
        echo json_encode(['success' => false, 'message' => 'Valores no pueden ser negativos o cero']);
        exit;
    }

    try {
        $sql = "INSERT INTO ventas (cliente, producto, cantidad, precio_unitario, total) VALUES (?, ?, ?, ?, ?)";
        $stmt= $pdo->prepare($sql);
        $stmt->execute([$cliente, $producto, $cantidad, $precio, $total]);
        
        echo json_encode(['success' => true, 'message' => 'Venta registrada correctamente']);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
}
?>
