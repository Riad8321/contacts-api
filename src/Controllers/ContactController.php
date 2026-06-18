<?php
declare(strict_types=1);

/**
 * GET /contacts
 */
function listContactsAction(): void
{
    $page    = isset($_GET['page'])     ? (int) $_GET['page']     : 1;
    $perPage = isset($_GET['per_page']) ? (int) $_GET['per_page'] : 20;
    
    $contacts = listContacts($page, $perPage);
    $total    = countContacts();
    
    jsonResponse(200, [
        'data' => $contacts,
        'meta' => [
            'page'        => $page,
            'per_page'    => $perPage,
            'total'       => $total,
            'total_pages' => $total > 0 ? (int) ceil($total / $perPage) : 0,
        ],
    ]);
}

/**
 * GET /contacts/{id}
 */
function showContactAction(int $id): void
{
    $contact = getContactById($id);
    
    if ($contact === null) {
        jsonResponse(404, [
            'error' => 'Contact not found',
            'id'    => $id,
        ]);
    }
    
    jsonResponse(200, $contact);
}

/**
 * POST /contacts
 */
function createContactAction(): void
{
    $data = parseJsonBody();
    
    $errors = validateContactData($data);
    if (!empty($errors)) {
        jsonResponse(422, [
            'error'  => 'Validation failed',
            'errors' => $errors,
        ]);
    }
    
    try {
        $newId = createContact($data);
    } catch (PDOException $e) {
        if ($e->getCode() === '23000' && str_contains($e->getMessage(), '1062')) {
            jsonResponse(409, [
                'error' => 'A contact with this email already exists',
                'field' => 'email',
            ]);
        }
        throw $e;
    }
    
    $contact = getContactById($newId);
    header("Location: /contacts/$newId");
    jsonResponse(201, $contact);
}

/**
 * PUT /contacts/{id}
 */
function updateContactAction(int $id): void
{
    // 1. Vérifier que le contact existe AVANT de valider
    $existing = getContactById($id);
    if ($existing === null) {
        jsonResponse(404, [
            'error' => 'Contact not found',
            'id'    => $id,
        ]);
    }
    
    // 2. Parser le body JSON
    $data = parseJsonBody();
    
    // 3. Validation complète (PUT = remplacement total, partial = false)
    $errors = validateContactData($data, false);
    if (!empty($errors)) {
        jsonResponse(422, [
            'error'  => 'Validation failed',
            'errors' => $errors,
        ]);
    }
    
    // 4. Mise à jour, avec gestion du 409 (email dupliqué)
    try {
        updateContact($id, $data);
    } catch (PDOException $e) {
        if ($e->getCode() === '23000' && str_contains($e->getMessage(), '1062')) {
            jsonResponse(409, [
                'error' => 'A contact with this email already exists',
                'field' => 'email',
            ]);
        }
        throw $e;
    }
    
    // 5. Renvoyer le contact à jour
    $contact = getContactById($id);
    jsonResponse(200, $contact);
}

/**
 * DELETE /contacts/{id}
 */
function deleteContactAction(int $id): void
{
    $deleted = deleteContact($id);
    
    if (!$deleted) {
        jsonResponse(404, [
            'error' => 'Contact not found',
            'id'    => $id,
        ]);
    }
    
    // 204 No Content
    http_response_code(204);
    exit;
}