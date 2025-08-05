<?php
namespace GenshinTeam\Models\Interfaces;

/**
 * Interface définissant les opérations CRUD de base pour un modèle.
 *
 * Chaque implémentation doit gérer :
 * - l’ajout d’une valeur simple (souvent un nom, libellé ou statistique)
 * - la modification d’un enregistrement existant
 * - la récupération d’un ou plusieurs enregistrements
 * - la suppression d’un enregistrement par son identifiant
 */
interface CrudModelInterface
{
    /**
     * Ajoute une nouvelle valeur dans la table.
     *
     * @param array<string,string|int> $data Tableau de valeurs à insérer dans la table
     * @return bool True si succès, false en cas d'échec
     */
    public function add(array $data): bool;

    /**
     * Met à jour dynamiquement un enregistrement dans la table.
     *
     * Les champs à modifier doivent être passés dans le tableau associatif `$data`,
     * où les clés correspondent aux noms de colonnes et les valeurs aux nouvelles données.
     *
     * @param int $id Identifiant unique de l'enregistrement à mettre à jour
     * @param array<string, string|int> $data Paires clé => valeur représentant les colonnes à modifier
     * @return bool Retourne true si la mise à jour SQL s'est déroulée avec succès, false sinon
     */

    public function update(int $id, array $data): bool;

    /**
     * Récupère tous les enregistrements de la table en triant selon un champ donné.
     *
     * @param string[] $allowedFields Liste de champs autorisés
     * @param string|null $orderBy Champ utilisé pour trier les résultats. Doit faire partie des champs autorisés.
     * @return array<int, array<string, string|int>> Liste des enregistrements sous forme de tableaux associatifs.
     */
    public function getAll(array $allowedFields, ?string $orderBy = null): array;

    /**
     * Récupère un enregistrement unique par son ID.
     *
     * @param int $id Identifiant de la ligne
     * @return array<string, string|int>|null Tableau associatif ou null si non trouvé
     */
    public function get(int $id): ?array;

    /**
     * Supprime un enregistrement par son ID.
     *
     * @param int $id Identifiant de la ligne à supprimer
     * @return bool True si la suppression a réussi
     */
    public function delete(int $id): bool;

    /**
     * Vérifie si un enregistrement existe selon un champ spécifique.
     *
     * @param string $field Nom du champ à tester (doit être autorisé)
     * @param string|int $value Valeur à rechercher pour ce champ
     * @param string[] $allowedFields Liste de champs autorisés
     * @return bool Retourne true si un enregistrement existe, false sinon
     */
    public function existsByField(string $field, string | int $value, array $allowedFields): bool;
}
