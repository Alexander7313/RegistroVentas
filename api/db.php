<?php
// API/db.php - Data Layer (Persistence)
$host = 'localhost';
$db   = 'ventas_db';
$user = 'root';
$pass = ''; // XAMPP default es vacío
$charset = 'utf8mb4';

try {
    // 1. Conexión inicial para asegurar que la DB existe
    $pdo_init = new PDO("mysql:host=$host", $user, $pass);
    $pdo_init->exec("CREATE DATABASE IF NOT EXISTS `$db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    
    // 2. Conectar a la DB específica
    $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    $pdo = new PDO($dsn, $user, $pass, $options);

    // 3. ACTUALIZACIÓN DE ESTRUCTURA (Forzamos recreación para el cambio de tipo)
    $pdo->exec("DROP TABLE IF EXISTS ventas");
    $pdo->exec("CREATE TABLE ventas (
        id INT AUTO_INCREMENT PRIMARY KEY,
        cliente VARCHAR(150) NOT NULL,
        producto VARCHAR(150) NOT NULL,
        cantidad INT NOT NULL,
        precio_unitario DECIMAL(10,2) NOT NULL,
        total DECIMAL(10,2) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");


    // OPCIONAL: Eliminar la tabla vieja 'clientes' para limpieza (referente a tu imagen)
    $pdo->exec("DROP TABLE IF EXISTS clientes");

} catch (\PDOException $e) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => "Error de base de datos: " . $e->getMessage()]);
    exit;
}
?>
