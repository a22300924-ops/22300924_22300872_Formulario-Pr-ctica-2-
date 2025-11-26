<?php

require_once __DIR__ . '/../config/db.php';

$input = json_decode(file_get_contents('php://input'), true);
$id = isset($input['id']) ? intval($input['id']) : 0;
if (!$id) { http_response_code(400); echo json_encode(['error'=>'ID requerido']); exit; }

$stmt = $pdo->prepare("DELETE FROM appointments WHERE id = ?");
try {
    $stmt->execute([$id]);
    echo json_encode(['success' => true]);
} catch (Exception $e) {
    http_response_code(500); echo json_encode(['error'=>'Error al eliminar: '.$e->getMessage()]);
}
