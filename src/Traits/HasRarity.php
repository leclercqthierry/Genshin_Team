<?php

declare (strict_types = 1);

namespace GenshinTeam\Traits;

/**
 * Fournit des constantes et des méthodes utilitaires liées à la notion de rareté.
 *
 * Ce trait est destiné à être utilisé dans des entités ou composants qui manipulent
 * des objets avec différents niveaux de rareté (ex. objets, joyaux, équipements...).
 *
 * Il expose :
 * - Des constantes de rareté (`RARITY_1` à `RARITY_5`)
 * - Une méthode pour obtenir la couleur associée à une rareté (`getRarityColor`)
 * - Une méthode pour récupérer toutes les raretés disponibles (`getAvailableRarities`)
 * - Une méthode pour valider une rareté (`isValidRarity`)
 */
trait HasRarity
{
    public const RARITY_1 = 1;
    public const RARITY_2 = 2;
    public const RARITY_3 = 3;
    public const RARITY_4 = 4;
    public const RARITY_5 = 5;

    /**
     * Retourne la couleur hexadécimale associée à une rareté.
     *
     * @param int $rarity
     * @return string
     */
    public static function getRarityColor(int $rarity): string
    {
        return match ($rarity) {
            self::RARITY_1 => '#A8A8A8',   // gris
            self::RARITY_2 => '#43DF7E',   // vert
            self::RARITY_3 => '#4EB1FF',   // bleu
            self::RARITY_4 => '#B960F5',   // violet
            self::RARITY_5 => '#FFD700',   // doré
            default => 'rgba(0, 0, 0, 0)', // transparent par défaut
        };
    }

    /**
     * Retourne toutes les raretés disponibles.
     *
     * @return int[]
     */
    public static function getAvailableRarities(): array
    {
        return [
            self::RARITY_1,
            self::RARITY_2,
            self::RARITY_3,
            self::RARITY_4,
            self::RARITY_5,
        ];
    }

    /**
     * Vérifie si une rareté donnée est valide selon une plage autorisée.
     *
     * Si aucune plage n’est fournie, utilise celle retournée par la méthode
     * statique `getAvailableRarities()` de la classe appelante.
     *
     * @param int $rarity La rareté à valider.
     * @param int[]|null $allowed Liste facultative des raretés autorisées.
     *
     * @return bool `true` si la rareté est dans la plage autorisée, sinon `false`.
     */
    public static function isValidRarity(int $rarity, ?array $allowed = null): bool
    {
        $allowed ??= static::getAvailableRarities();
        return in_array($rarity, $allowed, true);
    }
}
