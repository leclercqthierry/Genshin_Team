<?php

declare (strict_types = 1);

namespace GenshinTeam\Entities;

use GenshinTeam\Traits\ValidationRulesLoader;
use GenshinTeam\Validation\EntityValidator;

/**
 * Représente un moyen d'obtention.
 *
 * Cette classe encapsule les données d'un moyen d'obtention sans dépendance technique (pas de PDO, pas de Logger).
 * Elle est idéale pour être utilisée dans le domaine métier ou dans les vues.
 */
class Obtaining
{
    use ValidationRulesLoader;
    /**
     * Identifiant unique d'un moyen d'obtention.
     *
     * @var int $id
     */
    private int $id;

    /**
     * nom du moyen d'obtention.
     *
     * @var string $name
     */
    private string $name;

    /**
     * Règles de validation chargées dynamiquement depuis le JSON.
     * @var array<string, mixed> $rules
     */
    private static array $rules = [];

    /**
     * Initialise les règles de validation à partir du JSON (une seule fois)
     */
    private static function loadRules(): void
    {
        if (empty(self::$rules)) {
            self::$rules = self::getValidationRulesFor("Obtaining");
        }
    }

    /**
     * Constructeur de la classe Obtaining.
     *
     * @param string $name nom du moyen d'obtention
     * @param int $id Identifiant unique du moyen d'obtention (optionnel, par défaut 0)
     * @throws \InvalidArgumentException Si le moyen d'obtention n'est pas valide
     */
    public function __construct(string $name, int $id = 0)
    {
        self::loadRules();

        /** @var array{min:int, max:int, pattern:string} $nameRules */
        $nameRules = self::$rules['name'];

        EntityValidator::validateId('Obtaining', $id);
        EntityValidator::validateString(
            'Nom du moyen d\'obtention',
            $name,
            $nameRules['min'],
            $nameRules['max'],
            $nameRules['pattern']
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
        /** @var array{min:int, max:int, pattern:string} $nameRules */
        $nameRules = self::$rules['name'];

        EntityValidator::validateString(
            'Nom du moyen d\'obtention',
            $obtaining,
            $nameRules['min'],
            $nameRules['max'],
            $nameRules['pattern']
        );

        $this->name = $obtaining;
    }
}
