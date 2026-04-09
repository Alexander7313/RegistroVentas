<?php
header('Content-Type: application/json');
require_once 'db.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST') {
    $producto = trim($_POST['producto'] ?? '');

    if (empty($producto)) {
        echo json_encode(['success' => false, 'message' => 'El nombre del producto es obligatorio']);
        exit;
    }

    try {
        $stmt = $pdo->prepare('DELETE FROM ventas WHERE producto = ?');
        $stmt->execute([$producto]);
        $deletedRows = $stmt->rowCount();

        if ($deletedRows > 0) {
            echo json_encode(['success' => true, 'message' => "Se eliminaron $deletedRows venta(s) del producto '$producto'."]);
        } else {
            echo json_encode(['success' => false, 'message' => 'No se encontró ningún producto con ese nombre']);
        }
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
}
?>
