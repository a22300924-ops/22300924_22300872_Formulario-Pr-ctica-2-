<?php
require_once __DIR__ . '/../config/db.php';

$input = json_decode(file_get_contents('php://input'), true);
$id = isset($input['id']) ? intval($input['id']) : 0;
if (!$id) {
    http_response_code(400); echo json_encode(['error' => 'ID requerido']); exit;
}

$nombre = trim($input['nombre'] ?? '');
$edad = isset($input['edad']) ? intval($input['edad']) : null;
$peso = isset($input['peso']) ? floatval($input['peso']) : null;
$tipo_consulta = trim($input['tipo_consulta'] ?? '');
$fecha = $input['fecha'] ?? '';
$hora = $input['hora'] ?? '';
$sintomas = trim($input['sintomas'] ?? '');

if ($nombre === '' || $tipo_consulta === '' || $fecha === '' || $hora === '') {
    http_response_code(422); echo json_encode(['error' => 'Faltan campos']); exit;
}

// validar fecha no pasada
$now = new DateTime('now');
$selected = DateTime::createFromFormat('Y-m-d H:i:s', $fecha . ' ' . $hora . ':00');
if (!$selected) $selected = DateTime::createFromFormat('Y-m-d H:i', $fecha . ' ' . $hora);
if (!$selected) { http_response_code(422); echo json_encode(['error'=>'Fecha/hora inválida']); exit; }
if ($selected < $now) { http_response_code(422); echo json_encode(['error'=>'No se puede agendar en el pasado']); exit; }

// verificar empalme: buscar otro id con misma fecha/hora
$stmt = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE fecha = ? AND hora = ? AND id != ?");
$stmt->execute([$fecha, $hora, $id]);
$count = $stmt->fetchColumn();
if ($count > 0) {
    http_response_code(409); echo json_encode(['error'=>'Horario no disponible']); exit;
}

// actualizar
$stmt = $pdo->prepare("UPDATE appointments SET nombre=?, edad=?, peso=?, tipo_consulta=?, fecha=?, hora=?, sintomas=?, updated_at=NOW() WHERE id=?");
try {
    $stmt->execute([$nombre, $edad, $peso, $tipo_consulta, $fecha, $hora, $sintomas, $id]);
    echo json_encode(['success' => true]);
} catch (Exception $e) {
    http_response_code(500); echo json_encode(['error'=>'Error al actualizar: '.$e->getMessage()]);
}
