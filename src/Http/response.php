<?php
declare(strict_types=1);

/** Utilitaires HTTP pour l'API */

/**
 * Renvoie une réponse JSON avec le code HTTP donné.
 * 
 * @param int   $status Code HTTP (200, 201, 400, 404, 422, etc.)
 * @param array $data   Données à sérialiser en JSON
 */
function jsonResponse(int $status, array $data): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

/**
 * Lire et parser le body JSON d'une requête HTTP.
 * @return array Le body parsé en tableau associatif
 */
function parseJsonBody(): array
{
    $body = file_get_contents('php://input');
    
    $data = json_decode($body, true);

    if ($data === null && json_last_error() !== JSON_ERROR_NONE) {
        jsonResponse(400, [
            'error'  => 'Invalid JSON body',
            'detail' => json_last_error_msg(),
        ]);
    }
    if (!is_array($data)) {
        jsonResponse(400, ['error' => 'JSON body must be an object']);
    }
    
    return $data;
}
