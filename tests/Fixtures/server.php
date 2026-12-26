<?php

declare(strict_types=1);

$path = $_SERVER['REQUEST_URI'];

if ($path === '/429') {
    http_response_code(429);
    header('RateLimit-Reset: 7');

    return;
}

if ($path === '/302') {
    http_response_code(302);
    header('Location: /outro');

    return;
}

if ($path === '/lento') {
    sleep(1);
}

header('Content-Type: application/json');
echo json_encode([
    'method' => $_SERVER['REQUEST_METHOD'],
    'uri' => $path,
    'body' => file_get_contents('php://input'),
    'contentType' => ($_SERVER['CONTENT_TYPE'] ?? '') === '' ? null : $_SERVER['CONTENT_TYPE'],
    'authorization' => $_SERVER['HTTP_AUTHORIZATION'] ?? null,
]);
