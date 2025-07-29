<?php

declare (strict_types = 1);

namespace GenshinTeam\Entities;

use GenshinTeam\Validation\EntityValidator;

/**
 * Représente une statistique.
 *
 * Cette classe encapsule les données d'une statistique sans dépendance technique (pas de PDO, pas de Logger).
 * Elle est idéale pour être utilisée dans le domaine métier ou dans les vues.
 */
class Stat
{
    /**
     * Identifiant unique d'une statistique.
     *
     * @var int
     */
    private int $id;

    /**
     * nom de la statistique.
     *
     * @var string
     */
    private string $name;

    private const MIN_LENGTH         = 2;
    private const MAX_LENGTH         = 50;
    private const PATTERN            = '/^[\w\s%+]+$/u';
    private const TEXT_ERROR_PATTERN = "Lettres, chiffres, espaces, % ou + uniquement.";

    public const VALIDATION_RULES = ['name' => [
        'min'     => self::MIN_LENGTH,
        'max'     => self::MAX_LENGTH,
        'pattern' => self::PATTERN,
        'message' => self::TEXT_ERROR_PATTERN,
    ]];

    /**
     * Constructeur de la classe Stat.
     *
     * @param string $name nom de la statistique
     * @param int $id Identifiant unique de la statistique (optionnel, par défaut 0)
     * @throws \InvalidArgumentException Si la statistique n'est pas valide
     */
    public function __construct(string $name, int $id = 0)
    {
        EntityValidator::validateId('Stat', $id);
        EntityValidator::validateString(
            'Statistique',
            $name,
            self::MIN_LENGTH,
            self::MAX_LENGTH,
            self::PATTERN
        );

        $this->name = $name;
        $this->id   = $id;

    }

    /**
     * Récupère l'identifiant unique de la statistique.
     *
     * @return int
     */
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * Récupère la statistique.
     *
     * @return string
     */
    public function getStat(): string
    {
        return $this->name;
    }

    /**
     * Définit une statistique.
     *
     * @param string $stat Statistique
     */
    public function setStat(string $stat): void
    {
        EntityValidator::validateString(
            'Statistique',
            $stat,
            self::MIN_LENGTH,
            self::MAX_LENGTH,
            self::PATTERN
        );

        $this->name = $stat;
    }
}
