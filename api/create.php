<?php
require_once __DIR__ . '/../config/db.php';

$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    http_response_code(400);
    echo json_encode(['error' => 'Entrada inválida']);
    exit;
}

// campos esperados
$nombre = trim($input['nombre'] ?? '');
$edad = isset($input['edad']) ? intval($input['edad']) : null;
$peso = isset($input['peso']) ? floatval($input['peso']) : null;
$tipo_consulta = trim($input['tipo_consulta'] ?? '');
$fecha = $input['fecha'] ?? '';
$hora = $input['hora'] ?? '';
$sintomas = trim($input['sintomas'] ?? '');

// validaciones básicas
if ($nombre === '' || $tipo_consulta === '' || $fecha === '' || $hora === '') {
    http_response_code(422);
    echo json_encode(['error' => 'Faltan campos obligatorios']);
    exit;
}

// validar fecha no pasada
$now = new DateTime('now');
$selected = DateTime::createFromFormat('Y-m-d H:i:s', $fecha . ' ' . $hora . ':00');
if (!$selected) $selected = DateTime::createFromFormat('Y-m-d H:i', $fecha . ' ' . $hora);
if (!$selected) {
    http_response_code(422);
    echo json_encode(['error' => 'Fecha/hora inválida']);
    exit;
}
if ($selected < $now) {
    http_response_code(422);
    echo json_encode(['error' => 'No se puede agendar en el pasado']);
    exit;
}

// verificar empalme: misma fecha y hora exacta
$stmt = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE fecha = ? AND hora = ?");
$stmt->execute([$fecha, $hora]);
$count = $stmt->fetchColumn();
if ($count > 0) {
    http_response_code(409);
    echo json_encode(['error' => 'Horario no disponible (empalme)']);
    exit;
}

// insertar
$stmt = $pdo->prepare("INSERT INTO appointments (nombre, edad, peso, tipo_consulta, fecha, hora, sintomas) VALUES (?, ?, ?, ?, ?, ?, ?)");
try {
    $stmt->execute([$nombre, $edad, $peso, $tipo_consulta, $fecha, $hora, $sintomas]);
    $id = $pdo->lastInsertId();
    echo json_encode(['success' => true, 'id' => $id]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Error al guardar: ' . $e->getMessage()]);
}
