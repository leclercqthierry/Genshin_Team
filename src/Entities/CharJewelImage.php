<?php

declare (strict_types = 1);

namespace GenshinTeam\Entities;

use GenshinTeam\Traits\HasRarity;
use GenshinTeam\Traits\ValidationRulesLoader;
use GenshinTeam\Validation\EntityValidator;

/**
 * Représente une image de joyau dans l'application Genshin Impact.
 *
 * Cette entité contient les informations nécessaires pour associer une image à un bijou :
 * - nom (valide avec lettres accentuées et espaces),
 * - chemin de l'image (format contrôlé),
 * - rareté du joyau (de 2 à 5),
 * - identifiant du bijou auquel l'image est liée.
 *
 * @package GenshinTeam\Entities
 */
class CharJewelImage
{

    use HasRarity;
    use ValidationRulesLoader;

    /**
     * Identifiant unique de l'image du joyau.
     *
     * @var int
     */
    private int $id;

    /**
     * Nom de l'image.
     *
     * @var string
     */
    private string $name;

    /**
     * Chemin du fichier image.
     *
     * @var string
     */
    private string $imagePath;

    /**
     * Rareté du joyau associée à l’image.
     *
     * @var int
     */
    private int $rarity;

    /**
     * Identifiant de l'élément auquel l’image est liée.
     *
     * @var int
     */
    private int $elementId;

    /**
     * Règles de validation chargées dynamiquement depuis le JSON.
     * @var array<string, mixed>
     */
    private static array $rules = [];

    /**
     * Initialise les règles de validation à partir du JSON (une seule fois).
     */
    private static function loadRules(): void
    {
        if (empty(self::$rules)) {
            self::$rules = self::getValidationRulesFor("CharJewelImage");
        }
    }

    /**
     * Initialise une nouvelle image de joyau avec toutes ses propriétés validées.
     *
     * @param string $name Nom de l'image (lettres accentuées et espaces uniquement, entre MIN_LENGTH et MAX_LENGTH)
     * @param string $imagePath Chemin de l'image (lettres ASCII, / - _ autorisés, entre MIN_LENGTH et MAX_LENGTH)
     * @param int $rarity Rareté du joyau (valeurs autorisées : 2 à 5)
     * @param int $elementId Identifiant de l'élément lié (doit être >= 0)
     * @param int $id Identifiant de l'image (doit être >= 0, optionnel, par défaut 0)
     *
     * @throws \InvalidArgumentException Si l'un des paramètres est invalide :
     * - nom mal formé ou hors limites de longueur
     * - chemin invalide ou hors limites
     * - rareté non autorisée
     * - identifiants négatifs
     */
    public function __construct(string $name, string $imagePath, int $rarity, int $elementId, int $id = 0)
    {
        self::loadRules();

        /** @var array{min: int, max: int, pattern: string} $nameRules */
        $nameRules = self::$rules['name'];

        /** @var array{min: int, max: int, pattern: string} $pathRules */
        $pathRules = self::$rules['path'];

        EntityValidator::validateString(
            'Nom de l\'image',
            $name,
            $nameRules['min'],
            $nameRules['max'],
            $nameRules['pattern']
        );
        EntityValidator::validateString(
            'Chemin de l\'image',
            $imagePath,
            $pathRules['min'],
            $pathRules['max'],
            $pathRules['pattern']
        );
        EntityValidator::validateId('élément ID', $elementId);
        EntityValidator::validateId('Image ID', $id);

        if (! self::isValidRarity($rarity, self::getAvailableRarities())) {
            throw new \InvalidArgumentException('Rareté invalide pour l\'image de joyau.');
        }

        $this->name      = $name;
        $this->imagePath = $imagePath;
        $this->rarity    = $rarity;
        $this->elementId = $elementId;
        $this->id        = $id;
    }

    /**
     * Retourne l'identifiant unique de l'image de joyau.
     *
     * @return int
     */
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * Retourne le nom de l'image.
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * Définit le nom de l'image.
     *
     * @param string $name
     * @throws \InvalidArgumentException Si le nom est invalide.
     * @return void
     */
    public function setName(string $name): void
    {
        self::loadRules();

        /** @var array{min: int, max: int, pattern: string} $nameRules */
        $nameRules = self::$rules['name'];

        EntityValidator::validateString(
            'Nom de l\'image',
            $name,
            $nameRules['min'],
            $nameRules['max'],
            $nameRules['pattern']
        );
        $this->name = $name;
    }

    /**
     * Retourne le chemin de l'image.
     *
     * @return string
     */
    public function getImagePath(): string
    {
        return $this->imagePath;
    }

    /**
     * Définit le chemin de l'image.
     *
     * @param string $imagePath
     * @throws \InvalidArgumentException Si le chemin est invalide.
     * @return void
     */
    public function setImagePath(string $imagePath): void
    {
        self::loadRules();

        /** @var array{min: int, max: int, pattern: string} $pathRules */
        $pathRules = self::$rules['path'];

        EntityValidator::validateString(
            'Chemin de l\'image',
            $imagePath,
            $pathRules['min'],
            $pathRules['max'],
            $pathRules['pattern']
        );
        $this->imagePath = $imagePath;
    }

    /**
     * Retourne la rareté de l'image (2 à 5).
     *
     * @return int
     */
    public function getRarity(): int
    {
        return $this->rarity;
    }

    /**
     * Définit la rareté de l’image.
     *
     * @param int $rarity
     * @throws \InvalidArgumentException Si la rareté est invalide.
     * @return void
     */
    public function setRarity(int $rarity): void
    {
        if (! self::isValidRarity($rarity, self::getAvailableRarities())) {
            throw new \InvalidArgumentException('Image de joyau invalide !');
        }
        $this->rarity = $rarity;
    }

    /**
     * Retourne l'identifiant de l'élément auquel l'image est liée.
     *
     * @return int
     */
    public function getElementId(): int
    {
        return $this->elementId;
    }

    /**
     * Définit l'identifiant de l'élément.
     *
     * @param int $elementId
     * @throws \InvalidArgumentException Si l’ID est invalide.
     * @return void
     */
    public function setElementId(int $elementId): void
    {
        EntityValidator::validateId('Elément ID', $elementId);
        $this->elementId = $elementId;
    }

    /**
     * Retourne la liste des raretés possibles.
     *
     * @return int[]
     */
    public static function getAvailableRarities(): array
    {
        return [
            self::RARITY_2,
            self::RARITY_3,
            self::RARITY_4,
            self::RARITY_5,
        ];
    }
}
