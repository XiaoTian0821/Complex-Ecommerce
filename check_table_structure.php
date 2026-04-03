<?php
require_once 'config/db.php';

header('Content-Type: application/json');

try {
    // Get Address table structure
    $stmt = $pdo->query("DESCRIBE Addresses");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'table_name' => 'Addresses',
        'columns' => $columns,
        'success' => true
    ], JSON_PRETTY_PRINT);
} catch (Exception $e) {
    echo json_encode([
        'error' => $e->getMessage(),
        'success' => false
    ], JSON_PRETTY_PRINT);
}
?>
