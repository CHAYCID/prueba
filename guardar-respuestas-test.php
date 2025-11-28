<?php
session_start();
include 'config.php';

header('Content-Type: application/json');

try {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $pdo = conectarDB();
    
    // Guardar el resultado del test si el usuario está registrado
    if (isset($_SESSION['usuario_id'])) {
        $stmt = $pdo->prepare("
            INSERT INTO test_resultados (usuario_id, nivel, puntaje, total_preguntas, fecha_test) 
            VALUES (?, ?, ?, ?, NOW())
        ");
        
        $stmt->execute([
            $_SESSION['usuario_id'],
            $data['nivel'],
            $data['puntaje'],
            $data['total']
        ]);
    }
    
    // Guardar estadísticas globales
    $stmt = $pdo->prepare("
        INSERT INTO estadisticas_test (nombre_usuario, nivel, puntaje, total_preguntas, fecha_test) 
        VALUES (?, ?, ?, ?, NOW())
    ");
    
    $stmt->execute([
        $data['nombre_usuario'] ?? 'Anónimo',
        $data['nivel'],
        $data['puntaje'],
        $data['total']
    ]);
    
    echo json_encode(['success' => true, 'message' => 'Resultados guardados correctamente']);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>
