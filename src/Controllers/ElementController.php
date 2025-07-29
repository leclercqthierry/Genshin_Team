<?php

declare (strict_types = 1);

namespace GenshinTeam\Controllers;

use GenshinTeam\Connexion\Database;
use GenshinTeam\Entities\CharJewelImage;
use GenshinTeam\Entities\Element;
use GenshinTeam\Models\ElementModel;
use GenshinTeam\Renderer\Renderer;
use GenshinTeam\Session\SessionManager;
use GenshinTeam\Traits\ImagePathTrait;
use GenshinTeam\Utils\ErrorPresenterInterface;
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

    private function objectAlreadyExist(string $name, string $imagePath, string $field, string $model): void
    {
        if ($this->model->existsByField('name', $name, $model::ALLOWED_FIELDS)) {
            $this->addError('global', $name . ' existe déjà !');
            $this->setOld([$field => $name]);
            $this->showAddForm();
            return;
        }

        if ($this->model->existsByField('image_path', $imagePath, $model::ALLOWED_FIELDS)) {
            $this->addError('global', 'L\'image' . $imagePath . ' existe déjà !');
            $this->showAddForm();
            return;

        }
    }

    // --- AJOUT ---

    /**
     * Gère l'ajout d'un moyen d'obtention via POST.
     */
    protected function handleAdd(): void
    {
        // Vérification du token csrf
        if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
            if (! $this->verifyCsrfOrShowError(fn() => $this->showAddForm())) {
                return;
            }

            // Récupération et nettoyage des champs text postés
            $textFieldsValues = $this->getTextFields();

            $elementName = $textFieldsValues[0];
            $jewelNames  = array_slice($textFieldsValues, 1);

            try {
                // Validation du formulaire
                $validator = $this->validateElementFields($elementName, $jewelNames, $this->rarities);

                // Gestion des erreurs de validation
                if ($validator->hasErrors()) {
                    $this->handleValidationErrors($validator, $elementName, $jewelNames);
                }

                // Unicité des noms et images
                $elementImage = $this->generateImagePath($_FILES['element-image']['name'], PROJECT_ROOT, 'Elements/');
                $this->objectAlreadyExist($elementName, $elementImage, 'element-name', 'GenshinTeam\\Models\\ElementModel');

                for ($i = 0; $i < $this->numberOfRarities; $i++) {
                    $jewelImages[$i] = $this->generateImagePath($_FILES['jewel-image-' . $this->rarities[$i]]['name'], PROJECT_ROOT, 'Char_jewels/');
                    $this->objectAlreadyExist($jewelNames[$i], $jewelImages[$i], 'jewel-image-' . $this->rarities[$i], 'GenshinTeam\\Models\\CharJewelImageModel');
                }

                // Enregistrement en BDD
                $this->elementModel->addElement($elementName, $elementImage, $this->rarities, $jewelNames, $jewelImages);

                // Enregistrement des images sur le serveur
                // Pas de vérification préalable puisque le chemin existerait déjà en BDD (cas traité)
                move_uploaded_file($_FILES['element-image']['tmp_name'], $elementImage);
                for ($i = 0; $i < $this->numberOfRarities; $i++) {
                    move_uploaded_file($_FILES['jewel-image-' . $this->rarities[$i]]['tmp_name'], $jewelImages[$i]);
                }

                $this->addData('title', 'Succès');
                $this->addData('content', '<div role="alert">élément ajouté !</div>');
                $this->renderDefault();

            } catch (\Throwable $e) {
                $this->handleException($e);
            }

        } else {
            $this->showAddForm();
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
