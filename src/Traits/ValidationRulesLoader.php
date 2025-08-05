<?php

declare (strict_types = 1);

namespace GenshinTeam\Traits;

/**
 * Trait permettant de charger dynamiquement des règles de validation à partir d’un fichier JSON.
 */
Trait ValidationRulesLoader
{
    /**
     * Récupère les règles de validation pour une entité donnée.
     *
     * @param string $entity Nom de l'entité pour laquelle récupérer les règles.
     * @return array <string, mixed> Les règles de validation associées à l'entité, ou un tableau vide si non trouvées.
     */
    /**
     * @return array<string, mixed>
     */
    public static function getValidationRulesFor(string $entity): array
    {
        $json = file_get_contents(PROJECT_ROOT . '/src/Validation/validation-rules.json');
        if ($json === false) {
            return [];
        }

        $rules = json_decode($json, true);
        if (! is_array($rules)) {
            return [];
        }

        $entityRules = $rules[$entity] ?? [];
        if (! is_array($entityRules)) {
            return [];
        }

        // ✅ On reconstruit un tableau avec clés string uniquement
        $filtered = [];
        foreach ($entityRules as $key => $value) {
            if (is_string($key)) {
                $filtered[$key] = $value;
            }
        }

        return $filtered;
    }

}
