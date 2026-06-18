<?php
declare(strict_types=1);

require __DIR__ . '/../src/Config/env.php';
require __DIR__ . '/../src/Config/db.php';
require __DIR__ . '/../src/Http/response.php';
require __DIR__ . '/../src/contacts.php';

// Chargement du .env
loadEnv(__DIR__ . '/../.env');

// Activation du mode debug si APP_DEBUG=true
$isDebug = ($_ENV['APP_DEBUG'] ?? 'false') === 'true';


// ─── 2. PRÉPARATION DE LA REQUÊTE ────

$method = $_SERVER['REQUEST_METHOD'];


$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);


$path = rtrim($path, '/');

// ─── 3. ROUTAGE ───

// ─── Route /contacts (collection) ───
if ($path === '/contacts') {
    
    if ($method === 'GET') {
        $contacts = listContacts();
        jsonResponse(200, $contacts);
    }
    
    if ($method === 'POST') {
    $data = parseJsonBody();
    
    // Validation minimale
    $errors = [];
    if (empty(trim($data['first_name'] ?? ''))) $errors['first_name'] = 'Obligatoire';
    if (empty(trim($data['last_name'] ?? '')))  $errors['last_name']  = 'Obligatoire';
    if (empty(trim($data['email'] ?? '')))      $errors['email']      = 'Obligatoire';
    elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Format invalide';
    
    if (!empty($errors)) {
        jsonResponse(422, ['error' => 'Validation failed', 'errors' => $errors]);
    }
    
    try {
        $newId = createContact($data);
        $contact = getContactById($newId);
        header("Location: /contacts/$newId");
        jsonResponse(201, $contact);
    } catch (PDOException $e) {
        if ($e->getCode() === '23000' && str_contains($e->getMessage(), '1062')) {
            jsonResponse(409, ['error' => 'A contact with this email already exists']);
        }
        jsonResponse(500, ['error' => 'Database error']);
    }
        
    }
    
    //Header Allow OBLIGATOIRE selon la RFC 9110
    header('Allow: GET, POST');
    jsonResponse(405, [
        'error'   => 'Method not allowed',
        'allowed' => ['GET', 'POST'],
    ]);
}

// ─── Route /contacts/{id} (ressource individuelle) ───
if (preg_match('#^/contacts/(\d+)$#', $path, $matches)) {
    $id = (int) $matches[1];
    
    if ($method === 'GET') {
        $contact = getContactById($id);
        if ($contact === null) {
            jsonResponse(404, ['error' => 'Contact not found']);
        }
        jsonResponse(200, $contact);
    
    }
    
    if ($method === 'PUT') {
    $existing = getContactById($id);
    if ($existing === null) {
        jsonResponse(404, ['error' => 'Contact not found']);
    }
    
    $data = parseJsonBody();
    
    $errors = [];
    if (empty(trim($data['first_name'] ?? ''))) $errors['first_name'] = 'Obligatoire';
    if (empty(trim($data['last_name'] ?? '')))  $errors['last_name']  = 'Obligatoire';
    if (empty(trim($data['email'] ?? '')))      $errors['email']      = 'Obligatoire';
    elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Format invalide';

    if (!empty($errors)) {
        jsonResponse(422, ['error' => 'Validation failed', 'errors' => $errors]);
    }

    try {
        updateContact($id, $data);
        $contact = getContactById($id);
        jsonResponse(200, $contact);
    } catch (PDOException $e) {
        jsonResponse(500, ['error' => 'Database error']);
    }
}
    
    if ($method === 'DELETE') {
        $deleted = deleteContact($id);
        if ($deleted) {
            http_response_code(204);
            exit;
        } else {
            jsonResponse(404, ['error' => 'Contact not found']);
        }
    }
    
    // Méthode non supportée → 405 avec header Allow
    header('Allow: GET, PUT, DELETE');
    jsonResponse(405, [
        'error'   => 'Method not allowed',
        'allowed' => ['GET', 'PUT', 'DELETE'],
    ]);
}

// ─── Aucune route ne matche → 404 ───
jsonResponse(404, [
    'error'  => 'Route not found',
    'path'   => $path,
    'method' => $method,
]);