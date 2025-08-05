<?php
declare (strict_types = 1);

namespace GenshinTeam\Models;

use GenshinTeam\Models\Interfaces\CrudModelInterface;
use PDO;
use PDOException;
use Psr\Log\LoggerInterface;

/**
 * Modèle CRUD abstrait générique pour les entités simples.
 *
 * Les classes filles doivent définir :
 * - $table : nom de la table SQL
 * - $idField : nom du champ de l'identifiant primaire
 * - $nameField : champ principal manipulé (souvent un nom ou une valeur descriptive)
 */
abstract class AbstractCrudModel implements CrudModelInterface
{
    protected PDO $pdo;

    protected LoggerInterface $logger;

    /** @var string Nom de la table (défini dans la classe fille) */
    protected string $table;

    /** @var string Nom de la colonne représentant l'identifiant */
    protected string $idField;

    /**
     * @param PDO $pdo Instance PDO injectée
     * @param LoggerInterface $logger Logger PSR-3 injecté
     */
    public function __construct(PDO $pdo, LoggerInterface $logger)
    {
        $this->pdo    = $pdo;
        $this->logger = $logger;
    }

    /**
     * Insère une nouvelle ligne dans la table en fonction des données fournies.
     *
     * Génère automatiquement les noms de colonnes et les placeholders à partir des clés du tableau.
     * Construit et exécute une requête préparée sécurisée pour éviter les injections SQL.
     *
     * @param array<string, mixed> $data Tableau associatif de données à insérer (clé = nom de colonne).
     *
     * @return bool Retourne true si l’insertion a réussi, false sinon.
     *
     * @throws PDOException Si la requête échoue ou que la base déclenche une erreur.
     */
    public function add(array $data): bool
    {
        // Extraire les noms de colonnes et les placeholders
        $columns      = array_keys($data);
        $placeholders = array_map(fn($col) => ':' . $col, $columns);

        // Construire la requête SQL
        $sql = sprintf(
            "INSERT INTO %s (%s) VALUES (%s)",
            $this->table,
            implode(', ', $columns),
            implode(', ', $placeholders)
        );

        // Préparer et exécuter
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($data);
    }

    /**
     * Récupère tous les enregistrements de la table en triant selon un champ donné.
     *
     * Si aucun champ n’est spécifié, le tri se fait par défaut sur le champ identifiant principal.
     * La méthode vérifie que le champ de tri est autorisé, et lève une exception en cas contraire.
     *
     * @param string[] $allowedFields Liste de champs autorisés
     * @param string|null $orderBy Champ utilisé pour trier les résultats. Doit faire partie des champs autorisés.
     * @return array<int, array<string, string|int>> Liste des enregistrements sous forme de tableaux associatifs.
     * @throws \InvalidArgumentException Si le champ de tri n’est pas autorisé.
     * @throws \RuntimeException En cas d’échec de la requête SQL.
     */
    public function getAll(array $allowedFields, ?string $orderBy = null): array
    {

        if ($orderBy !== null && ! in_array($orderBy, $allowedFields, true)) {
            throw new \InvalidArgumentException("Champ non autorisé : $orderBy");
        }

        $sql = "SELECT * FROM {$this->table} ORDER BY ";
        $sql .= $orderBy !== null ? "{$orderBy}" : "{$this->idField}";
        $stmt = $this->pdo->query($sql);

        if ($stmt === false) {
            throw new \RuntimeException("Erreur lors de la requête SQL");
        }

        /** @var array<int, array<string, int|string>> $results */
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return $results;
    }

    /**
     * Récupère un enregistrement par son ID.
     *
     * @param int $id Identifiant de l'enregistrement
     * @return array<string, mixed>|null Données de la ligne ou null si non trouvé
     */
    public function get(int $id): ?array
    {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM {$this->table} WHERE {$this->idField} = :id"
        );
        $stmt->execute(['id' => $id]);

        /** @var array<string, mixed>|false $row */
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return is_array($row) ? $row : null;
    }

    public function update(int $id, array $data): bool
    {
        // Construction dynamique des paires clé=valeur pour le SET
        $setParts = [];
        foreach ($data as $key => $value) {
            $setParts[] = "$key = :$key";
        }

        // Générer la requête SQL
        $sql = sprintf(
            "UPDATE %s SET %s WHERE %s = :id",
            $this->table,
            implode(', ', $setParts),
            $this->idField
        );

        // Ajouter l'identifiant aux paramètres
        $data['id'] = $id;

        // Préparer et exécuter
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($data);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare(
            "DELETE FROM {$this->table} WHERE {$this->idField} = :id"
        );

        return $stmt->execute(['id' => $id]);
    }

    /**
     * Vérifie si un enregistrement existe selon un champ spécifique.
     *
     * Le nom du champ doit être défini dans la propriété $allowedFields pour éviter
     * toute injection SQL. Cette méthode effectue une requête avec une clause LIMIT 1
     * pour une vérification rapide.
     *
     * @param string $field Nom du champ à tester (doit être autorisé)
     * @param string|int $value Valeur à rechercher pour ce champ
     * @param string[] $allowedFields Liste de champs autorisés
     * @return bool Retourne true si un enregistrement existe, false sinon
     * @throws \InvalidArgumentException Si le champ fourni n’est pas autorisé
     */
    public function existsByField(string $field, string | int $value, array $allowedFields): bool
    {
        // Sécuriser le nom du champ pour éviter l'injection SQL
        if (! in_array($field, $allowedFields, true)) {
            throw new \InvalidArgumentException("Champ non autorisé : $field");
        }

        $sql  = "SELECT 1 FROM {$this->table} WHERE {$field} = :value LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['value' => $value]);

        return $stmt->fetchColumn() !== false;
    }

    /**
     * Récupère la liste des champs autorisés pour une entité donnée.
     *
     * Cette méthode accède à la constante ALLOWED_FIELDS définie dans la classe de l'entité
     * et la retourne sous forme de tableau.
     *
     * @param string $entity Le nom complet de la classe de l'entité (avec namespace).
     *
     * @return array<string> Un tableau contenant les noms des champs autorisés.
     */
    public function getAllowedFields(string $entity): array
    {
        /** @var string[] $allowedFields */
        $allowedFields = $entity::ALLOWED_FIELDS;
        return $allowedFields;
    }
}
