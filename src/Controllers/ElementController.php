<?php

declare (strict_types = 1);

namespace GenshinTeam\Controllers;

use GenshinTeam\Connexion\Database;
use GenshinTeam\Entities\CharJewelImage;
use GenshinTeam\Entities\Element;
use GenshinTeam\Errors\Presenter\ErrorPresenterInterface;
use GenshinTeam\Models\ElementModel;
use GenshinTeam\Renderer\Renderer;
use GenshinTeam\Session\SessionManager;
use GenshinTeam\Traits\ImagePathTrait;
use GenshinTeam\Validation\FormValidator;
use Psr\Log\LoggerInterface;

class ElementController extends AbstractCrudController
{

    use ImagePathTrait;

    /** @var int[] $rarities */
    private array $rarities;
    private int $numberOfRarities;
    private ElementModel $elementModel;

    /**
     * Constructeur principal du contrôleur.
     *
     * @param Renderer $renderer Moteur de rendu de templates.
     * @param LoggerInterface $logger Logger PSR-3 pour journalisation.
     * @param ErrorPresenterInterface $errorPresenter Présentateur d'erreurs.
     * @param SessionManager $session Gestionnaire de session pour l’état utilisateur.
     * @param ElementModel|null $elementModel (optionnel) instance du modèle injectée pour testabilité.
     */
    public function __construct(
        Renderer $renderer,
        LoggerInterface $logger,
        ErrorPresenterInterface $errorPresenter,
        SessionManager $session,
        ?ElementModel $elementModel = null
    ) {
        parent::__construct(
            $renderer,
            $logger,
            $errorPresenter,
            $session,
            $elementModel ?: new ElementModel(Database::getInstance(), $logger)
        );

        $this->rarities         = CharJewelImage::getAvailableRarities();
        $this->numberOfRarities = count($this->rarities);
        $this->elementModel     = new ElementModel(Database::getInstance(), $logger);
    }

    /**
     * Retourne le nom de la route pour l'ajout d'un élément.
     *
     * @return string La route d'ajout.
     */
    protected function getAddRoute(): string
    {
        return 'add-element';
    }

    /**
     * Retourne le nom de la route pour la modification d'une statistique.
     *
     * @return string La route de modification.
     */
    protected function getEditRoute(): string
    {
        return 'edit-element';
    }

    /**
     * Retourne le nom de la route pour la suppression d'une statistique.
     *
     * @return string La route de suppression.
     */
    protected function getDeleteRoute(): string
    {
        return 'delete-element';
    }

    /**
     * Valide les champs liés à un élément et ses joyaux selon leurs raretés.
     *
     * Cette méthode initialise un validateur de formulaire, puis valide :
     * - Le nom de l'élément associé à une classe spécifique.
     * - L'image de l'élément.
     * - Les noms et images des joyaux selon les raretés spécifiées.
     *
     * @param string $elementName Nom de l'élément à valider.
     * @param string[] $jewelNames Tableau des noms de joyaux, indexés en lien avec $rarities.
     * @param int[] $rarities Tableau des types de raretés utilisés comme suffixes pour les champs.
     *
     * @return FormValidator Instance du validateur contenant toutes les validations effectuées.
     */
    private function validateElementFields(string $elementName, array $jewelNames, array $rarities): FormValidator
    {
        if (count($jewelNames) !== $this->numberOfRarities || count($rarities) !== $this->numberOfRarities) {
            throw new \InvalidArgumentException('Nombre de joyaux ou de raretés invalide.');
        }

        $validator = new FormValidator();
        $validator->validateInputText('element-name', $elementName, Element::class, 'name');
        $validator->validateImage('element-image');

        for ($i = 0; $i < $this->numberOfRarities; $i++) {
            $validator->validateInputText('jewel-name-' . $rarities[$i], $jewelNames[$i], CharJewelImage::class, 'name');
            $validator->validateImage('jewel-image-' . $rarities[$i]);
        }

        return $validator;
    }

    /**
     * Récupère les données textuelles du formulaire liées à l'élément et ses joyaux.
     *
     * Cette méthode extrait le nom de l'élément et les noms des joyaux depuis $_POST.
     * Elle applique un trim pour nettoyer les valeurs, et retourne un tableau contenant
     * le nom de l'élément suivi des noms des joyaux dans l'ordre des raretés.
     *
     * @return string[] Tableau contenant le nom de l'élément en première position,
     *               suivi des noms des joyaux (indexés comme dans $rarities).
     */
    private function getTextFields(): array
    {
        $tab         = [];
        $elementName = trim(is_string($_POST['element-name']) ? $_POST['element-name'] : '');
        array_push($tab, $elementName);
        for ($i = 0; $i < $this->numberOfRarities; $i++) {
            $jewelName[$i] = trim(is_string($_POST['jewel-name-' . $this->rarities[$i]]) ? $_POST['jewel-name-' . $this->rarities[$i]] : '');
            array_push($tab, $jewelName[$i]);
        }
        return $tab;

    }

    /**
     * Gère les erreurs de validation du formulaire d'ajout d'élément.
     *
     * Cette méthode récupère les erreurs issues du validateur, puis conserve
     * les anciennes valeurs saisies pour les réafficher dans le formulaire.
     * Elle prépare les données à injecter dans la vue, puis affiche le formulaire.
     *
     * @param FormValidator $validator Instance du validateur contenant les erreurs.
     * @param string $elementName Nom de l'élément saisi par l'utilisateur.
     * @param string[] $jewelNames Tableau des noms de joyaux correspondant aux raretés.
     *
     * @return void
     */
    private function handleValidationErrors(FormValidator $validator, string $elementName, array $jewelNames): void
    {
        if (count($jewelNames) !== $this->numberOfRarities) {
            throw new \InvalidArgumentException('Nombre de joyaux ou de raretés invalide.');
        }

        $this->errors = $validator->getErrors();

        $old                 = [];
        $old['element-name'] = $elementName;
        for ($i = 0; $i < $this->numberOfRarities; $i++) {
            $old['jewel-name-' . $this->rarities[$i]] = $jewelNames[$i];
        }

        $this->addData('old', $this->getOld($old));

        $this->showAddForm();

    }

    /**
     * Vérifie si un objet avec un nom ou un chemin d'image existe déjà dans le modèle spécifié.
     *
     * Utilise les champs autorisés définis par la constante ALLOWED_FIELDS de l'entité passée.
     * Si une correspondance est trouvée, une erreur est ajoutée, les données précédentes sont restaurées,
     * et le formulaire d'ajout est réaffiché.
     *
     * @param string $name       Nom de l’objet à vérifier.
     * @param string $imagePath  Chemin de l’image à vérifier.
     * @param string $field      Champ à pré-remplir dans le formulaire en cas de doublon.
     * @param string $model      Nom complet (FQCN) de la classe du modèle contenant la constante ALLOWED_FIELDS.
     *
     * @return void
     */
    private function objectAlreadyExist(string $name, string $imagePath, string $field, string $model): void
    {
        /** @var string[] $allowedFields */
        $allowedFields = $model::ALLOWED_FIELDS;

        if ($this->model->existsByField('name', $name, $allowedFields)) {
            $this->addError('global', $name . ' existe déjà !');
            $this->setOld([$field => $name]);
            $this->showAddForm();
            return;
        }

        if ($this->model->existsByField('image_path', $imagePath, $allowedFields)) {
            $this->addError('global', 'L\'image' . $imagePath . ' existe déjà !');
            $this->showAddForm();
            return;

        }
    }

    /**
     * Traite l'image d'un élément en générant son chemin et en vérifiant son unicité.
     *
     * @param string $elementName Le nom de l'élément à traiter.
     * @param array<string, array{name: string}> $uploadedFiles Tableau des fichiers uploadés, contenant au moins 'element-image' avec une clé 'name'.
     *
     * @return string Le chemin généré pour l'image de l'élément.
     */
    private function processElementImage(string $elementName, array $uploadedFiles): string
    {
        $elementImage = $this->generateImagePath(
            $uploadedFiles['element-image']['name'],
            PROJECT_ROOT,
            'Elements/'
        );

        $this->objectAlreadyExist(
            $elementName,
            $elementImage,
            'element-name',
            'GenshinTeam\\Models\\ElementModel'
        );

        return $elementImage;
    }

    /**
     * Traite les images de joyaux en générant leurs chemins et en vérifiant leur unicité.
     *
     * @param array<int, string> $jewelNames Tableau des noms de joyaux, indexés par rareté.
     * @param array<string, array{name: string}> $uploadedFiles Tableau des fichiers uploadés, avec des clés comme 'jewel-image-1', 'jewel-image-2', etc.
     *
     * @return array<int, string> Tableau des chemins d'images générés, indexés par rareté.
     */
    private function processJewelImages(array $jewelNames, array $uploadedFiles): array
    {
        $jewelImages = [];

        for ($i = 0; $i < $this->numberOfRarities; $i++) {
            $rarity    = $this->rarities[$i];
            $fieldName = 'jewel-image-' . $rarity;

            $imagePath = $this->generateImagePath(
                $uploadedFiles[$fieldName]['name'],
                PROJECT_ROOT,
                'Char_jewels/'
            );

            $this->objectAlreadyExist(
                $jewelNames[$i],
                $imagePath,
                $fieldName,
                'GenshinTeam\\Models\\CharJewelImageModel'
            );

            $jewelImages[$i] = $imagePath;
        }

        return $jewelImages;
    }

    /**
     * Enregistre un élément avec son image et ses joyaux associés dans le modèle.
     *
     * @param string $elementName Nom de l'élément.
     * @param string $elementImage Chemin de l'image de l'élément.
     * @param array<int, string> $jewelNames Tableau des noms de joyaux, indexé par rareté.
     * @param array<int, string> $jewelImages Tableau des chemins d'images de joyaux, indexé par rareté.
     *
     * @return void
     */
    private function saveElement(string $elementName, string $elementImage, array $jewelNames, array $jewelImages): void
    {
        $this->elementModel->addElement(
            $elementName,
            $elementImage,
            $this->rarities,
            $jewelNames,
            $jewelImages
        );
    }

    /**
     * Sauvegarde les fichiers d'image uploadés pour l'élément et ses joyaux.
     *
     * @param array<string, array{tmp_name: string}> $uploadedFiles Tableau des fichiers uploadés, contenant les clés 'element-image' et 'jewel-image-{rarity}'.
     * @param string $elementImage Chemin de destination pour l'image de l'élément.
     * @param array<int, string> $jewelImages Tableaux des chemins de destination pour les images de joyaux, indexés par rareté.
     *
     * @return void
     */
    private function saveImages(array $uploadedFiles, string $elementImage, array $jewelImages): void
    {
        move_uploaded_file($uploadedFiles['element-image']['tmp_name'], $elementImage);

        for ($i = 0; $i < $this->numberOfRarities; $i++) {
            $rarity    = $this->rarities[$i];
            $fieldName = 'jewel-image-' . $rarity;

            move_uploaded_file($uploadedFiles[$fieldName]['tmp_name'], $jewelImages[$i]);
        }
    }

    /**
     * Affiche un message de succès après l'ajout d'un élément.
     *
     * @return void
     */
    private function showSuccessMessage(): void
    {
        $this->addData('title', 'Succès');
        $this->addData('content', '<div role="alert">élément ajouté !</div>');
        $this->renderDefault();
    }

    // --- AJOUT ---

    /**
     * Gère l'ajout d'un moyen d'obtention via POST.
     */
    protected function handleAdd(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            $this->showAddForm();
            return;
        }

        if (! $this->verifyCsrfOrShowError(fn() => $this->showAddForm())) {
            return;
        }

        try {
            $textFieldsValues = $this->getTextFields();
            $elementName      = $textFieldsValues[0];

            /** @var array<int, string> $jewelNames */
            $jewelNames = array_values(array_slice($textFieldsValues, 1));

            $validator = $this->validateElementFields($elementName, $jewelNames, $this->rarities);
            if ($validator->hasErrors()) {
                $this->handleValidationErrors($validator, $elementName, $jewelNames);
                return;
            }

            /** @var array<string, array{name: string, tmp_name: string}> $uploadedFiles */
            $uploadedFiles = $_FILES;

            $elementImage = $this->processElementImage($elementName, $uploadedFiles);
            $jewelImages  = $this->processJewelImages($jewelNames, $uploadedFiles);

            $this->saveElement($elementName, $elementImage, $jewelNames, $jewelImages);
            $this->saveImages($uploadedFiles, $elementImage, $jewelImages);

            $this->showSuccessMessage();

        } catch (\Throwable $e) {
            $this->handleException($e);
        }
    }

    /**
     * Affiche le formulaire d'ajout.
     */
    protected function showAddForm(): void
    {
        $this->addData('title', 'Ajouter un moyen élément');
        $this->addData('content', $this->renderer->render('element/add-element', [
            'errors'   => $this->getErrors(),
            'old'      => $this->getOld(),
            'mode'     => 'add',
            'isEdit'   => false,
            'rarities' => CharJewelImage::getAvailableRarities(),
        ]));
        $this->addData('scripts', '
            <script src="' . BASE_URL . '/public/assets/js/animation/arrow.js"></script>
            <script src="' . BASE_URL . '/public/assets/js/preview-img.js"></script>
            <script type="module" src="' . BASE_URL . '/public/assets/js/element-validator.js"></script>
        ');

        $this->renderDefault();
    }

    protected function handleEdit(): void
    {

    }

    protected function handleDelete(): void
    {

    }

    protected function showList(): void
    {

    }
}
