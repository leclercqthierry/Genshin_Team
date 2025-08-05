<?php

declare (strict_types = 1);

namespace GenshinTeam\Entities;

use GenshinTeam\Traits\ValidationRulesLoader;
use GenshinTeam\Validation\EntityValidator;

/**
 * Représente une statistique.
 *
 * Cette classe encapsule les données d'une statistique sans dépendance technique (pas de PDO, pas de Logger).
 * Elle est idéale pour être utilisée dans le domaine métier ou dans les vues.
 */
class Stat
{
    use ValidationRulesLoader;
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
            self::$rules = self::getValidationRulesFor("Stat");
        }
    }

    /**
     * Constructeur de la classe Stat.
     *
     * @param string $name nom de la statistique
     * @param int $id Identifiant unique de la statistique (optionnel, par défaut 0)
     * @throws \InvalidArgumentException Si la statistique n'est pas valide
     */
    public function __construct(string $name, int $id = 0)
    {

        self::loadRules();

        /** @var array{min: int, max:int, pattern:string} $nameRules */
        $nameRules = self::$rules['name'];

        EntityValidator::validateId('Stat', $id);
        EntityValidator::validateString(
            'Statistique',
            $name,
            $nameRules['min'],
            $nameRules['max'],
            $nameRules['pattern']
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
        self::loadRules();

        /** @var array{min: int, max:int, pattern:string} $nameRules */
        $nameRules = self::$rules;

        EntityValidator::validateString(
            'Statistique',
            $stat,
            $nameRules['min'],
            $nameRules['max'],
            $nameRules['pattern']
        );

        $this->name = $stat;
    }
}
