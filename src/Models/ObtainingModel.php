<?php

declare (strict_types = 1);

namespace GenshinTeam\Models;

/**
 * Modèle représentant un mode d'obtention dans l'application.
 *
 * Cette classe hérite des fonctionnalités CRUD génériques de AbstractCrudModel.
 * Elle est associée à la table 'zell_obtaining', avec l'identifiant principal 'id_obtaining'
 * et le champ 'name' pour désigner le nom de l'obtention.
 */
class ObtainingModel extends AbstractCrudModel
{
    /**
     * @var string Nom de la table associée au modèle.
     */
    protected string $table = 'zell_obtaining';

    /**
     * @var string Nom du champ identifiant principal.
     */
    protected string $idField = 'id_obtaining';

    /**
     * @var string[] Liste de champs autorisés
     */
    public const ALLOWED_FIELDS = ['id_obtaining', 'name'];
}
