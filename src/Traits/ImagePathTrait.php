<?php

declare (strict_types = 1);

namespace GenshinTeam\Traits;

trait ImagePathTrait
{
    public function generateImagePath(string $name, string $root, string $subDirectory): string
    {
        $finalDirectory = $root . '/public/assets/img/';
        $tmp            = explode('.', $name);

        // Sécurité basique : éviter erreur si pas d'extension
        if (count($tmp) < 2) {
            throw new \InvalidArgumentException('Nom de fichier invalide : extension manquante.');
        }

        // Nettoyage du nom du fichier
        $imageName = $this->sanitizeFileName($tmp[0]);

        return $finalDirectory . $subDirectory . $imageName . '.' . $tmp[1];
    }

    private function sanitizeFileName(string $fileName): string
    {
        // Remplacer les caractères accentués
        $nom = iconv('UTF-8', 'ASCII//TRANSLIT', $fileName);

        // Supprimer les caractères non ASCII restants
        $nom = preg_replace('/[^A-Za-z0-9\' ]/', '', $fileName);

        // Remplacer espaces et apostrophes par des underscores
        $nom = str_replace([' ', "'"], '_', $fileName);

        return $fileName;
    }

}
