<?php

require_once __DIR__ . '/../config/db.php';

$stmt = $pdo->query("SELECT * FROM appointments ORDER BY fecha ASC, hora ASC");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode(['data' => $rows]);
