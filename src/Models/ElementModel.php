<?php

declare (strict_types = 1);

namespace GenshinTeam\Models;

use PDOException;

class ElementModel extends AbstractCrudModel
{
    protected string $table     = 'zell_elements';
    protected string $idField   = 'id_element';
    public const ALLOWED_FIELDS = ['id_element', 'name', 'image_path'];

    public function addWithReturnId(array $data): int
    {
        $stmt = $this->pdo->prepare("INSERT INTO $this->table (name, image_path) VALUES (:name, :image_path)");
        $stmt->execute($data);
        return (int) $this->pdo->lastInsertId(); // 💡 Renvoi clair de l’ID
    }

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
