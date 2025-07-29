<?php

declare (strict_types = 1);

namespace GenshinTeam\Validation;

/**
 * Validation métier réutilisable pour les entités.
 */
class EntityValidator
{
    /**
     * Valide une chaîne de caractères selon des règles génériques.
     *
     * @param string $label Nom du champ (pour les messages d'erreur)
     * @param string $value Valeur à valider
     * @param int $min Longueur minimale
     * @param int $max Longueur maximale
     * @param string $pattern Expression régulière à respecter
     * @throws \InvalidArgumentException Si la valeur est invalide
     */
    public static function validateString(
        string $label,
        string $value,
        int $min,
        int $max,
        string $pattern
    ): void {
        $trimmed = trim($value);

        if (strlen($trimmed) < $min) {
            throw new \InvalidArgumentException("$label trop court (min. $min caractères).");
        }

        if (strlen($trimmed) > $max) {
            throw new \InvalidArgumentException("$label trop long (max. $max caractères).");
        }

        if (! preg_match($pattern, $trimmed)) {
            throw new \InvalidArgumentException("$label contient des caractères non valides.");
        }
    }

    /**
     * Valide qu'un identifiant est positif ou nul.
     *
     * @param string $label Nom de l'entité (utilisé dans le message d'erreur)
     * @param int $id Identifiant à valider
     * @throws \InvalidArgumentException Si l'identifiant est invalide
     */
    public static function validateId(string $label, int $id): void
    {
        if ($id < 0) {
            throw new \InvalidArgumentException("$label invalide : l'identifiant doit être positif.");
        }
    }

}
