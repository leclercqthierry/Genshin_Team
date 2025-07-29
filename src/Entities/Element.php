<?php

declare (strict_types = 1);

namespace GenshinTeam\Entities;

use GenshinTeam\Validation\EntityValidator;

class Element
{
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

    private const NAME_MIN_LENGTH         = 3;
    private const NAME_MAX_LENGTH         = 10;
    private const NAME_PATTERN            = '/^[\p{L}]{3,10}$/u';
    private const TEXT_ERROR_NAME_PATTERN = '3 à 10 lettres (accentuées ou non) uniquement !';
    private const PATH_MIN_LENGTH         = 3;
    private const PATH_MAX_LENGTH         = 255;
    private const PATH_PATTERN            = '/^[A-Za-z\/\-_]+$/u';
    private const TEXT_ERROR_PATH_PATTERN = 'Lettres (sans accents) / - et _ autorisées !';

    public const VALIDATION_RULES = [
        'name' => [
            'min'     => self::NAME_MIN_LENGTH,
            'max'     => self::NAME_MAX_LENGTH,
            'pattern' => self::NAME_PATTERN,
            'message' => self::TEXT_ERROR_NAME_PATTERN,
        ],
        'path' => [
            'min'     => self::PATH_MIN_LENGTH,
            'max'     => self::PATH_MAX_LENGTH,
            'pattern' => self::PATH_PATTERN,
            'message' => self::TEXT_ERROR_PATH_PATTERN,
        ],
    ];

    /**
     * Initialise un nouvel élément avec toutes ses propriétés validées.
     *
     * @param string $name Nom de l'élément
     * @param string $path Chemin de l'image
     * @param int $id Identifiant de l'image
     *
     * @throws \InvalidArgumentException Si l'un des paramètres est invalide :
     * - nom mal formé ou hors limites de longueur
     * - chemin invalide ou hors limites
     * - identifiants négatifs
     */
    public function __construct(string $name, string $path, int $id = 0)
    {
        EntityValidator::validateString('Nom de l\'élément', $name, self::NAME_MIN_LENGTH, self::NAME_MAX_LENGTH, self::NAME_PATTERN);
        EntityValidator::validateString('Chemin de l\'image', $path, self::PATH_MIN_LENGTH, self::PATH_MAX_LENGTH, self::PATH_PATTERN);
        EntityValidator::validateId('Elément ID', $id);

        $this->name = $name;
        $this->path = $path;
        $this->id   = $id;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        EntityValidator::validateString('Nom de l\'élément', $name, self::NAME_MIN_LENGTH, self::NAME_MAX_LENGTH, self::NAME_PATTERN);

        $this->name = $name;
    }

    public function getPath(): string
    {
        return $this->path;
    }

    public function setPath(string $path): void
    {
        EntityValidator::validateString('Chemin de l\'image', $path, self::PATH_MIN_LENGTH, self::PATH_MAX_LENGTH, self::PATH_PATTERN);

        $this->path = $path;
    }
}
