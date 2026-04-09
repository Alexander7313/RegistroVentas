<?php
// api/sales.php - Enhanced Sales Backend
header('Content-Type: application/json');
require_once 'db.php';

$method = $_SERVER['REQUEST_METHOD'];

// --- GET REQUESTS (LIST or SINGLE) ---
if ($method === 'GET') {
    $id = $_GET['id'] ?? null;
    
    try {
        if ($id) {
            $stmt = $pdo->prepare("SELECT * FROM ventas WHERE id = ?");
            $stmt->execute([$id]);
            $sale = $stmt->fetch();
            echo json_encode($sale ?: ['error' => 'Not found']);
        } else {
            $stmt = $pdo->query("SELECT * FROM ventas ORDER BY created_at DESC");
            echo json_encode($stmt->fetchAll());
        }
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => $e->getMessage()]);
    }
} 

// --- POST REQUESTS (CREATE or UPDATE) ---
elseif ($method === 'POST') {
    $action = $_POST['action'] ?? 'create';
    $cliente = $_POST['cliente'] ?? '';
    $producto = $_POST['producto'] ?? '';
    $cantidad = intval($_POST['cantidad'] ?? 0);
    $precio = floatval($_POST['precio'] ?? 0);
    $total = $cantidad * $precio;

    if (empty($cliente) || empty($producto) || $cantidad <= 0 || $precio <= 0) {
        echo json_encode(['success' => false, 'message' => 'Datos inválidos o incompletos']);
        exit;
    }

    try {
        if ($action === 'update') {
            $id = $_POST['id'] ?? null;
            if (!$id) {
                echo json_encode(['success' => false, 'message' => 'ID faltante']);
                exit;
            }
            $sql = "UPDATE ventas SET cliente = ?, producto = ?, cantidad = ?, precio_unitario = ?, total = ? WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$cliente, $producto, $cantidad, $precio, $total, $id]);
            echo json_encode(['success' => true, 'message' => 'Venta actualizada']);
        } else {
            $sql = "INSERT INTO ventas (cliente, producto, cantidad, precio_unitario, total) VALUES (?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$cliente, $producto, $cantidad, $precio, $total]);
            echo json_encode(['success' => true, 'message' => 'Venta registrada']);
        }
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}
?>
