<?php
declare(strict_types=1);

/* ContactRepository : accès aux données de la table contacts */

function listContacts(int $page = 1, int $perPage = 20): array
{
    $pdo = getDb();
    
    $page    = max(1, $page);
    $perPage = max(1, min(100, $perPage));
    $offset  = ($page - 1) * $perPage;
    
    $sql = "SELECT id, first_name, last_name, email, phone, company, notes,
                   created_at, updated_at
            FROM contacts
            ORDER BY created_at DESC
            LIMIT $perPage OFFSET $offset";
    
    $stmt = $pdo->query($sql);
    return $stmt->fetchAll();
}

function countContacts(): int
{
    $pdo = getDb();
    $stmt = $pdo->query("SELECT COUNT(*) AS total FROM contacts");
    $row = $stmt->fetch();
    return (int) $row['total'];
}

function getContactById(int $id): ?array
{
    $pdo = getDb();
    
    $sql = "SELECT id, first_name, last_name, email, phone, company, notes,
                   created_at, updated_at
            FROM contacts
            WHERE id = :id";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id]);
    
    $contact = $stmt->fetch();
    
    return $contact === false ? null : $contact;
}

/**
 * Créer un contact
 * 
 * @param array $data Données VALIDÉES (la validation est faite en amont)
 * @return int        L'id auto-incrémenté du nouveau contact
 * @throws PDOException  En cas d'erreur SQL (ex : UNIQUE violé sur l'email)
 */
function createContact(array $data): int
{
    $pdo = getDb();
    
    $sql = "INSERT INTO contacts (first_name, last_name, email, phone, company, notes)
            VALUES (:first_name, :last_name, :email, :phone, :company, :notes)";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'first_name' => trim($data['first_name']),
        'last_name'  => trim($data['last_name']),
        'email'      => strtolower(trim($data['email'])),
        'phone'      => !empty($data['phone'])   ? trim($data['phone'])   : null,
        'company'    => !empty($data['company']) ? trim($data['company']) : null,
        'notes'      => !empty($data['notes'])   ? trim($data['notes'])   : null,
    ]);
    
    return (int) $pdo->lastInsertId();
}

/**
 * Met à jour un contact existant (remplacement complet - sémantique PUT REST).
 * 
 * @param int   $id   Identifiant du contact à mettre à jour
 * @param array $data Données VALIDÉES (la validation est faite en amont)
 * @return bool   
 * @throws PDOException 
 */
function updateContact(int $id, array $data): bool
{
    $pdo = getDb();
    
    $sql = "UPDATE contacts 
            SET first_name = :first_name,
                last_name  = :last_name,
                email      = :email,
                phone      = :phone,
                company    = :company,
                notes      = :notes
            WHERE id = :id";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'id'         => $id,
        'first_name' => trim($data['first_name']),
        'last_name'  => trim($data['last_name']),
        'email'      => strtolower(trim($data['email'])),
        'phone'      => !empty($data['phone'])   ? trim($data['phone'])   : null,
        'company'    => !empty($data['company']) ? trim($data['company']) : null,
        'notes'      => !empty($data['notes'])   ? trim($data['notes'])   : null,
    ]);
    
    return $stmt->rowCount() > 0;
}

/**
 * Supprime un contact par son id.
 * 
 * @param int $id
 * @return bool      true si supprimé, false si aucune ligne affectée (contact inexistant)
 */
function deleteContact(int $id): bool
{
    $pdo = getDb();
    
    $stmt = $pdo->prepare("DELETE FROM contacts WHERE id = :id");
    $stmt->execute(['id' => $id]);
    
    return $stmt->rowCount() > 0;
}