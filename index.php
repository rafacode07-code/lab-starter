<?php
// Verifica se foi requisitada a rota de healthcheck (ignorando query string)
$requestUri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);

if ($requestUri === '/healthcheck') {
    header('Content-Type: application/json');
    echo json_encode([
        'status' => 'ok',
        'timestamp' => time()
    ]);
    exit;
}

echo "Ambiente WSL2 + Docker + Git + VS Code funcionando!\n";


