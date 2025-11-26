<?php
session_start();
require_once __DIR__ . '/../config/db.php';

$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    echo json_encode(['error' => 'Datos inválidos']);
    exit;
}

$user = trim($input['username'] ?? '');
$pass = trim($input['password'] ?? '');

if ($user === '' || $pass === '') {
    echo json_encode(['error' => 'Campos vacíos']);
    exit;
}

// Buscamos el usuario
$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE username = ?");
$stmt->execute([$user]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$row) {
    echo json_encode(['error' => 'Usuario no encontrado']);
    exit;
}

// Validar password (MD5)
if ($row['password'] !== md5($pass)) {
    echo json_encode(['error' => 'Contraseña incorrecta']);
    exit;
}

// Crear sesión
$_SESSION['usuario'] = $row['username'];
$_SESSION['nombre'] = $row['nombre'];

echo json_encode(['success' => true]);
