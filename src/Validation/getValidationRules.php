<?php
header('Content-Type: application/json');

$filepath = PROJECT_ROOT . '/src/Validation/validation-rules.json';

if (file_exists($filepath)) {
    echo file_get_contents($filepath);
} else {
    http_response_code(404);
    echo json_encode(['error' => 'Fichier introuvable']);
}
