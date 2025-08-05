<?php
declare (strict_types = 1);

namespace GenshinTeam\Validation;

/**
 * Valide des champs de formulaire en appliquant différentes règles
 * (champ requis, email valide, longueur minimale, format avec regex, etc.)
 * et stocke les erreurs éventuelles associées.
 * On suppose que la validation requise est appliquée en premier avant les autres
 */
class FormValidator
{
    /**
     * Tableau associatif des erreurs de validation par champ.
     *
     * @var array<string, string>
     */
    protected array $errors = [];

    /**
     * Vérifie qu'une valeur est renseignée et non vide.
     *
     * @param string      $fieldName   Nom du champ.
     * @param string|null $value   Valeur saisie.
     * @param string      $message Message d'erreur en cas d'absence.
     */
    public function validateRequired(string $fieldName, ?string $value, string $message): void
    {
        if ($value === null || trim($value) === '') {
            $this->errors[$fieldName] = $message;
        }
    }

    /**
     * Vérifie que l'adresse email est valide.
     *
     * @param string      $fieldName   Nom du champ.
     * @param string|null $email   Adresse email à vérifier.
     * @param string      $message Message d'erreur en cas d'email invalide.
     */
    public function validateEmail(string $fieldName, ?string $email, string $message): void
    {
        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->errors[$fieldName] = $message;
        }
    }

    /**
     * Vérifie que deux champs ont une valeur identique.
     *
     * @param string      $field   Champ sur lequel associer l'erreur.
     * @param string|null $value1  Première valeur.
     * @param string|null $value2  Valeur à comparer.
     * @param string      $message Message en cas de non-correspondance.
     */
    public function validateMatch(string $field, ?string $value1, ?string $value2, string $message): void
    {
        if ($value1 !== $value2) {
            $this->errors[$field] = $message;
        }
    }

    /**
     * Vérifie qu'une chaîne respecte une longueur minimale.
     *
     * @param string      $fieldName   Nom du champ concerné.
     * @param string|null $value   Valeur à analyser.
     * @param int         $min     Longueur minimale requise.
     * @param string      $message Message d'erreur en cas d'insuffisance.
     */
    public function validateMinLength(string $fieldName, ?string $value, int $min, string $message): void
    {
        if ($value === null || mb_strlen($value, 'UTF-8') < $min) {
            $this->errors[$fieldName] = $message;
        }
    }

    /**
     * Vérifie qu'une chaîne respecte une longueur minimale.
     *
     * @param string      $fieldName   Nom du champ concerné.
     * @param string|null $value   Valeur à analyser.
     * @param int         $max     Longueur minimale requise.
     * @param string      $message Message d'erreur en cas d'insuffisance.
     */
    public function validateMaxLength(string $fieldName, ?string $value, int $max, string $message): void
    {
        if ($value === null || mb_strlen($value, 'UTF-8') > $max) {
            $this->errors[$fieldName] = $message;
        }
    }

    /**
     * Vérifie qu'une valeur respecte une expression régulière donnée.
     *
     * @param string      $fieldName   Nom du champ à valider.
     * @param string|null $value   Valeur à tester.
     * @param string      $pattern Expression régulière à utiliser.
     * @param string      $message Message d'erreur si le format ne correspond pas.
     */
    public function validatePattern(string $fieldName, ?string $value, string $pattern, string $message): void
    {
        if ($value === null || ! preg_match($pattern, $value)) {
            $this->errors[$fieldName] = $message;
        }
    }

    /**
     * Valide le champs texte (non vide, longueur mini et maxi, pattern)
     *
     * @param string $fieldName Nom du champ à valider
     * @param string|null $value Valeur à tester
     * @param string $entityClass Entité représentée par le champs texte à valider
     * @throws \InvalidArgumentException Si l'entité n'a pas de règles de validation
     */
    public function validateInputText(string $fieldName, ?string $value, string $entityClass, string $property): void
{
    if (!method_exists($entityClass, 'getValidationRulesFor')) {
        throw new \InvalidArgumentException("La classe $entityClass ne fournit pas de méthode getValidationRulesFor().");
    }

    $pos = strrpos($entityClass, '\\');
    $entity = $pos !== false ? substr($entityClass, $pos + 1) : $entityClass;

    /** @var array<string,array{min: int, max: int, pattern: string, message: string}> $rules */
    $rules = $entityClass::getValidationRulesFor($entity);

    $rule = $rules[$property] ?? null;

    if (!is_array($rule)) {
        throw new \InvalidArgumentException("Règle de validation manquante pour la propriété : $property");
    }

    $this->validatePattern($fieldName, $value, $rule['pattern'], $rule['message']);
    $this->validateRequired($fieldName, $value, "Le champ est obligatoire.");
}


    /**
     * Valide l'envoi d'un fichier via un champ de formulaire.
     *
     * Vérifie si le fichier a été correctement uploadé (sans erreur)
     * et s'il contient bien des données (taille non nulle).
     *
     * @param string $fieldName Le nom du champ fichier dans $_FILES.
     * @return bool Retourne true si le fichier est valide, false sinon.
     */
    public function validateFileSend(string $fieldName): bool
    {
        /** @var array<string, int> $file */
        $file = $_FILES[$fieldName];

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $this->errors[$fieldName] = 'Fichier invalide ou erreur lors de l\'upload.';
            return false;
        }

        if ($file['size'] === 0) {
            $this->errors[$fieldName] = 'Aucun fichier envoyé !';
            return false;
        }
        return true;
    }

    /**
     * Vérifie que la taille du fichier envoyé ne dépasse pas une limite maximale.
     *
     * Si le fichier dépasse la taille autorisée, une erreur est enregistrée.
     *
     * @param string $fieldName Le nom du champ fichier dans $_FILES.
     * @param int $maxSize Taille maximale autorisée en octets (par défaut 1 000 000 octets = 1 Mo).
     * @return void
     */
    public function validateFileSize(string $fieldName, $maxSize = 1000000): void
    {
        /** @var array<string, int> $file */
        $file = $_FILES[$fieldName];

        if ($file['size'] > $maxSize) {
            $this->errors[$fieldName] = 'Fichier trop volumineux. Taille maximale : ' . ($maxSize / 1000000) . ' Mo.';
        }
    }

    /**
     * Vérifie que le type MIME du fichier uploadé est autorisé.
     *
     * Utilise la fonction `finfo_file()` pour déterminer le type MIME réel
     * du fichier, puis le compare à la liste des types valides.
     * Si le type n'est pas autorisé, une erreur est enregistrée.
     *
     * @param string $fieldName Le nom du champ fichier dans $_FILES.
     * @param array<int,string> $validTypes Tableau des types MIME autorisés (ex. 'image/jpeg').
     * @throws \RuntimeException Si le fichier n'a pu être ouvert
     * @return void
     */
    public function validateTypeMime(string $fieldName, array $validTypes = ['image/jpeg', 'image/png', 'image/webp']): void
    {
        /** @var array<string, string> $file */
        $file = $_FILES[$fieldName];

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        if ($finfo === false) {
            throw new \RuntimeException("Impossible d'ouvrir la ressource fileinfo.");
        }

        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (! in_array($mimeType, $validTypes)) {
            $this->errors[$fieldName] = 'Type de fichier non autorisé.';
        }
    }

    /**
     * Valide l'image envoyée via un champ de formulaire.
     *
     * Cette méthode vérifie si un fichier a été envoyé, si son type MIME est valide,
     * et si sa taille ne dépasse pas une limite spécifiée.
     *
     * @param string $fieldName Nom du champ d'entrée contenant le fichier image.
     * @param int $maxSize Taille maximale autorisée en octets. Par défaut : 1 000 000.
     * @param array<int,string> $validTypes Types MIME autorisés. Par défaut : ['image/jpeg', 'image/png', 'image/webp'].
     *
     * @return void
     */
    public function validateImage(string $fieldName, int $maxSize = 1000000, array $validTypes = ['image/jpeg', 'image/png', 'image/webp']): void
    {
        if ($this->validateFileSend($fieldName)) {
            $this->validateTypeMime($fieldName, $validTypes);
            $this->validateFileSize($fieldName, $maxSize);
            return;
        }
    }

    /**
     * Détermine si des erreurs de validation ont été détectées.
     *
     * @return bool True s'il existe au moins une erreur.
     */
    public function hasErrors(): bool
    {
        return ! empty($this->errors);
    }

    /**
     * Retourne les erreurs de validation enregistrées.
     *
     * @return array<string, string> Tableau des erreurs indexé par nom de champ.
     */
    public function getErrors(): array
    {
        return $this->errors;
    }

    /**
     * Enregistre un message d’erreur pour un champ spécifique.
     *
     * @param string $field   Le nom du champ concerné par l’erreur.
     * @param string $message Le message d’erreur à associer.
     *
     * @return void
     */
    public function setError(string $field, string $message): void
    {
        $this->errors[$field] = $message;
    }

    /**
     * Assainit une valeur en la convertissant en entier si elle est numérique,
     * sinon retourne une valeur par défaut spécifiée.
     *
     * @param mixed $value   La valeur à nettoyer.
     * @param int   $default La valeur retournée si l’entrée n’est pas numérique (par défaut : 0).
     *
     * @return int La valeur entière nettoyée ou la valeur par défaut.
     */
    public static function sanitizeValue($value, int $default = 0): int
    {
        return is_numeric($value) ? (int) $value : $default;
    }
}
