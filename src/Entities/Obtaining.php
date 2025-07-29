<?php

declare (strict_types = 1);

namespace GenshinTeam\Entities;

use GenshinTeam\Validation\EntityValidator;

/**
 * Représente un moyen d'obtention.
 *
 * Cette classe encapsule les données d'un moyen d'obtention sans dépendance technique (pas de PDO, pas de Logger).
 * Elle est idéale pour être utilisée dans le domaine métier ou dans les vues.
 */
class Obtaining
{
    /**
     * Identifiant unique d'un moyen d'obtention.
     *
     * @var int
     */
    private int $id;

    /**
     * nom du moyen d'obtention.
     *
     * @var string
     */
    private string $name;

    private const MIN_LENGTH         = 4;
    private const MAX_LENGTH         = 50;
    private const PATTERN            = '/^[\p{L} ]{4,50}$/u';
    private const TEXT_ERROR_PATTERN = "4 à 50 Lettres (accentuées inclues) et espaces uniquement.";

    public const VALIDATION_RULES = ['name' => [
        'min'     => self::MIN_LENGTH,
        'max'     => self::MAX_LENGTH,
        'pattern' => self::PATTERN,
        'message' => self::TEXT_ERROR_PATTERN,
    ]];

    /**
     * Constructeur de la classe Obtaining.
     *
     * @param string $name nom du moyen d'obtention
     * @param int $id Identifiant unique du moyen d'obtention (optionnel, par défaut 0)
     * @throws \InvalidArgumentException Si le moyen d'obtention n'est pas valide
     */
    public function __construct(string $name, int $id = 0)
    {
        EntityValidator::validateId('Obtaining', $id);
        EntityValidator::validateString(
            'Nom du moyen d\'obtention',
            $name,
            self::MIN_LENGTH,
            self::MAX_LENGTH,
            self::PATTERN
        );

        $this->name = $name;
        $this->id   = $id;
    }

    /**
     * Récupère l'identifiant unique du moyen d'obtention.
     *
     * @return int
     */
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * Récupère le moyen d'obtention.
     *
     * @return string
     */
    public function getObtaining(): string
    {
        return $this->name;
    }

    /**
     * Définit un moyen d'obtention.
     *
     * @param string $obtaining Moyen d'obtention
     */
    public function setObtaining(string $obtaining): void
    {
        EntityValidator::validateString(
            'Nom du moyen d\'obtention',
            $obtaining,
            self::MIN_LENGTH,
            self::MAX_LENGTH,
            self::PATTERN
        );

        $this->name = $obtaining;
    }
}
