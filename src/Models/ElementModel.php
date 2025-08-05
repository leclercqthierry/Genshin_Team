<?php

declare (strict_types = 1);

namespace GenshinTeam\Models;

use PDOException;

class ElementModel extends AbstractCrudModel
{
    protected string $table     = 'zell_elements';
    protected string $idField   = 'id_element';
    public const ALLOWED_FIELDS = ['id_element', 'name', 'image_path'];

    /**
     * Insère une nouvelle ligne dans la table associée et retourne son ID.
     *
     * Cette méthode exécute une requête préparée avec les données fournies,
     * puis récupère l'identifiant auto-incrémenté généré par la base.
     *
     * @param array{name: string, image_path: string} $data Données à insérer : nom et chemin de l’image.
     *
     * @return int Identifiant de la ligne nouvellement insérée.
     *
     * @throws PDOException Si la requête échoue.
     */
    public function addWithReturnId(array $data): int
    {
        $stmt = $this->pdo->prepare("INSERT INTO $this->table (name, image_path) VALUES (:name, :image_path)");
        $stmt->execute($data);
        return (int) $this->pdo->lastInsertId(); // 💡 Renvoi clair de l’ID
    }

    /**
     * Ajoute un élément ainsi que ses joyaux associés en base de données.
     *
     * Démarre une transaction, insère l’élément principal, puis insère les joyaux
     * associés avec leurs raretés et images. En cas d’échec, la transaction est annulée.
     *
     * @param string        $elementName   Le nom de l’élément à ajouter.
     * @param string        $elementImage  Le chemin de l’image de l’élément.
     * @param array<int>    $rarities      Liste des raretés des joyaux (entiers).
     * @param array<string> $jewelNames    Liste des noms des joyaux.
     * @param array<string> $jewelImages   Liste des chemins d’image des joyaux.
     *
     * @throws PDOException En cas d’erreur lors de l’insertion ou du commit.
     */
    public function addElement(string $elementName, string $elementImage, array $rarities, array $jewelNames, array $jewelImages): void
    {
        try {
            $this->pdo->beginTransaction();

            // 🔹 Première partie : on enregistre l'élément
            $idReturned = $this->addWithReturnId([
                'name'       => $elementName,
                'image_path' => $elementImage,
            ]);

            // 🔹 Deuxième partie: on enregistre les joyaux associés
            $charJewelImageModel = new CharJewelImageModel($this->pdo, $this->logger);
            for ($i = 0; $i < count($rarities); $i++) {
                $charJewelImageModel->add([
                    'name'       => $jewelNames[$i],
                    'image_path' => $jewelImages[$i],
                    'rarity'     => $rarities[$i],
                    'id_element' => $idReturned,
                ]);
            }

            // Si tout est OK, on valide la transaction
            $this->pdo->commit();
        } catch (PDOException $e) {
            // En cas d’échec, on annule tout
            $this->pdo->rollBack();
            throw $e;
        }

    }
}
