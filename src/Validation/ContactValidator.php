<?php
declare(strict_types=1);

/**
 * ─────────────────────────────────────────────────────────────────
 * ContactValidator : règles de validation métier d'un contact

 * @param array $data    Les données reçues (déjà parsées du JSON)
 * @param bool  $partial Si true, autorise les champs manquants (pour PATCH)
 *                       Si false, tous les champs requis doivent être présents (POST/PUT)
 * @return array
 */
function validateContactData(array $data, bool $partial = false): array
{
    $errors = [];
    
    // ─── first_name ───
    if (!$partial || isset($data['first_name'])) {
        if (!isset($data['first_name']) || !is_string($data['first_name'])) {
            $errors['first_name'] = 'Le prénom est obligatoire et doit être une chaîne.';
        } else {
            $value = trim($data['first_name']);
            if ($value === '') {
                $errors['first_name'] = 'Le prénom ne peut pas être vide.';
            } elseif (mb_strlen($value) > 100) {
                $errors['first_name'] = 'Le prénom ne doit pas dépasser 100 caractères.';
            }
        }
    }
    
    // ─── last_name ───
    if (!$partial || isset($data['last_name'])) {
        if (!isset($data['last_name']) || !is_string($data['last_name'])) {
            $errors['last_name'] = 'Le nom est obligatoire et doit être une chaîne.';
        } else {
            $value = trim($data['last_name']);
            if ($value === '') {
                $errors['last_name'] = 'Le nom ne peut pas être vide.';
            } elseif (mb_strlen($value) > 100) {
                $errors['last_name'] = 'Le nom ne doit pas dépasser 100 caractères.';
            }
        }
    }
    
    // ─── email ───
    if (!$partial || isset($data['email'])) {
        if (!isset($data['email']) || !is_string($data['email'])) {
            $errors['email'] = 'L\'email est obligatoire et doit être une chaîne.';
        } else {
            $value = trim($data['email']);
            if ($value === '') {
                $errors['email'] = 'L\'email ne peut pas être vide.';
            } elseif (mb_strlen($value) > 255) {
                $errors['email'] = 'L\'email ne doit pas dépasser 255 caractères.';
            } elseif (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
                // filter_var avec FILTER_VALIDATE_EMAIL implémente la RFC 5322.
                // Valide le FORMAT, pas l'existence réelle de l'adresse.
                // Pour confirmer l'existence : envoyer un email de vérification (double opt-in).
                $errors['email'] = 'Le format de l\'email n\'est pas valide.';
            }
        }
    }
    
    // ─── phone (optionnel) ───
    if (isset($data['phone']) && $data['phone'] !== null && $data['phone'] !== '') {
        if (!is_string($data['phone'])) {
            $errors['phone'] = 'Le téléphone doit être une chaîne.';
        } elseif (mb_strlen(trim($data['phone'])) > 30) {
            $errors['phone'] = 'Le téléphone ne doit pas dépasser 30 caractères.';
        }
    }
    
    // ─── company (optionnel) ───
    if (isset($data['company']) && $data['company'] !== null && $data['company'] !== '') {
        if (!is_string($data['company'])) {
            $errors['company'] = 'L\'entreprise doit être une chaîne.';
        } elseif (mb_strlen(trim($data['company'])) > 150) {
            $errors['company'] = 'L\'entreprise ne doit pas dépasser 150 caractères.';
        }
    }
    
    // ─── notes (optionnel) ───
    if (isset($data['notes']) && $data['notes'] !== null && $data['notes'] !== '') {
        if (!is_string($data['notes'])) {
            $errors['notes'] = 'Les notes doivent être une chaîne.';
        } elseif (mb_strlen($data['notes']) > 65535) {
            // 65535 = limite du type TEXT en MySQL (~64KB)
            $errors['notes'] = 'Les notes sont trop longues.';
        }
    }
    
    return $errors;
}
