<?php
declare(strict_types=1);

require __DIR__ . '/../src/Config/env.php';
require __DIR__ . '/../src/Config/db.php';
require __DIR__ . '/../src/Http/response.php';
require __DIR__ . '/../src/Validation/ContactValidator.php';
require __DIR__ . '/../src/Repositories/ContactRepository.php';
require __DIR__ . '/../src/Controllers/ContactController.php';

loadEnv(__DIR__ . '/../.env');

$isDebug = ($_ENV['APP_DEBUG'] ?? 'false') === 'true';

$method = $_SERVER['REQUEST_METHOD'];
$path   = rtrim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');

if ($path === '/contacts') {
    if ($method === 'GET')  listContactsAction();
    if ($method === 'POST') createContactAction();
    header('Allow: GET, POST');
    jsonResponse(405, ['error' => 'Method not allowed', 'allowed' => ['GET', 'POST']]);
}

if (preg_match('#^/contacts/(\d+)$#', $path, $matches)) {
    $id = (int) $matches[1];
    if ($method === 'GET')    showContactAction($id);
    if ($method === 'PUT')    updateContactAction($id);
    if ($method === 'DELETE') deleteContactAction($id);
    header('Allow: GET, PUT, DELETE');
    jsonResponse(405, ['error' => 'Method not allowed', 'allowed' => ['GET', 'PUT', 'DELETE']]);
}

jsonResponse(404, ['error' => 'Route not found', 'path' => $path, 'method' => $method]);