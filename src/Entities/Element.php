<?php

declare (strict_types = 1);

namespace GenshinTeam\Entities;

use GenshinTeam\Validation\EntityValidator;
use GenshinTeam\Traits\ValidationRulesLoader;

class Element
{
    use ValidationRulesLoader;

    /**
     * Identifiant unique de l'élément.
     *
     * @var int
     */
    private int $id;

    /**
     * Nom de l'élément
     *
     * @var string
     */
    private string $name;

    /**
     * Chemin de l'image correspondante à l'élément.
     *
     * @var string
     */
    private string $path;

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
            self::$rules = self::getValidationRulesFor("Element");
        }
    }

    /**
     * Initialise un nouvel élément avec toutes ses propriétés validées.
     *
     * @param string $name Nom de l'élément
     * @param string $path Chemin de l'image
     * @param int $id Identifiant de l'image
     *
     * @throws \InvalidArgumentException Si l'un des paramètres est invalide
     */
    public function __construct(string $name, string $path, int $id = 0)
    {
        self::loadRules();

        /** @var array{min: int, max: int, pattern: string} $nameRules */
        $nameRules = self::$rules['name'];

        /** @var array{min: int, max: int, pattern: string} $pathRules */
        $pathRules = self::$rules['path'];

        EntityValidator::validateString(
            'Nom de l\'élément',
            $name,
            $nameRules['min'],
            $nameRules['max'],
            $nameRules['pattern']
        );
        EntityValidator::validateString(
            'Chemin de l\'image',
            $path,
            $pathRules['min'],
            $pathRules['max'],
            $pathRules['pattern']
        );
        EntityValidator::validateId('Elément ID', $id);

        $this->name = $name;
        $this->path = $path;
        $this->id   = $id;
    }

    /**
     * Récupère l'id de l'élément
     * 
     * @return int
     */
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * Récupère le nom de l'élément
     * 
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * Défini le nom de l'élément
     * 
     * @param string $name - Le nom de l'élément
     * @return void
     */
    public function setName(string $name): void
    {
        self::loadRules();

        /** @var array{min: int, max: int, pattern: string} $nameRules */
        $nameRules = self::$rules['name'];

        EntityValidator::validateString(
            'Nom de l\'élément',
            $name,
            $nameRules['min'],
            $nameRules['max'],
            $nameRules['pattern']
        );

        $this->name = $name;
    }

    /**
     * Récupère le chemin du fichier image de l'élément
     * 
     * @return string
     */
    public function getPath(): string
    {
        return $this->path;
    }

    /**
     * Défini le chemin de l'image de l'élément
     * 
     * @param string $path - Le chemin de l'élément
     */
    public function setPath(string $path): void
    {
        self::loadRules();

         /** @var array{min: int, max: int, pattern: string} $pathRules */
        $pathRules = self::$rules['path'];

        EntityValidator::validateString(
            'Chemin de l\'image',
            $path,
            $pathRules['min'],
            $pathRules['max'],
            $pathRules['pattern']
        );

        $this->path = $path;
    }
}
