<?php
declare (strict_types = 1);

namespace GenshinTeam\Renderer;

/**
 * Interface RendererInterface
 *
 * Définit le contrat pour les classes responsables du rendu des vues.
 * Permet d'abstraire le moteur de rendu pour faciliter les tests et la modularité.
 *
 * @package GenshinTeam\Renderer
 */
interface RendererInterface
{
    /**
     * Génère le contenu HTML d'une vue en injectant des données.
     *
     * @param string $view Le nom de la vue à rendre (sans extension).
     * @param array<string, mixed> $data Les données à injecter dans la vue.
     *
     * @return string Le HTML généré.
     */
    public function render(string $view, array $data = []): string;
}
