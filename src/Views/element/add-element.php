<?php
/**
 * @var array<string, string> $errors
 * @var array<string, string> $old
 */

use function PHPUnit\Framework\assertIsString;

$isEdit            = $isEdit ?? false;
$title             = $isEdit ? 'Éditer un élément' : 'Ajouter un élément';
$action            = $isEdit ? 'edit-element' : 'add-element';
$errorElementName  = isset($errors["element-name"]) ? htmlspecialchars(($errors["element-name"])) : '';
$errorElementImage = isset($errors["element-image"]) ? htmlspecialchars(($errors["element-image"])) : '';

$fieldHtml = '
    <p class="mb-4 text-sm text-(--font-color) text-center w-full">
        Entrez les noms et chargez les images associées :
        <sup class="text-red-500"><b>*</b></sup>
    </p>

    <div class="flex flex-col gap-2 items-center">
        <!-- Champ de l\'élément -->
        <fieldset
                class="p-1.5 border-[3px] border-[var(--bg-primary)] rounded flex flex-col items-start w-[270px] gap-2"
        >
            <legend class="text-(--font-color)">Elément</legend>
            <label for="element-name" class="text-(--font-color)">Nom:</label>
            <div class="relative focus-within:arrow-indicator input-wrapper w-full">
                <input
                    type="text"
                    id="element-name"
                    name="element-name"
                    value="' . (isset($old["element-name"]) ? htmlspecialchars((string) $old["element-name"]) : "") . '"
                    class="rounded border-gray-300 shadow-sm focus:ring-blue-500 p-2 w-full text-sm bg-(--font-color) text-(--bg-primary)"
                >
                <p class="js-error mt-1 text-xs text-pink-300 min-h-4 text-center w-full">' . $errorElementName . '</p>
            </div>
            <input
                type="file"
                id="element-image"
                name="element-image"
                accept="image/*"
                class="font-(Roboto) w-full p-2.5 rounded-[50px] border-0 bg-(--bg-primary) text-(--font-color) text-center transition-colors duration-400 ease-in-out hover:cursor-pointer hover:bg-(--font-color) hover:text-(--bg-primary)"
            >
            <p class="js-error mt-1 text-xs text-pink-300 min-h-4 text-center w-full">' . $errorElementImage . '</p>
        </fieldset>

        <!-- Champs pour les 4 raretés -->
        <hr class="my-4 border-[var(--font-color)]">
        <div class="flex flex-wrap justify-evenly gap-2.5">

';
/**
 * @var array<int,string> $rarities
 * @var array<int,string> $label
 * @var array<int,string> $errorJewelName
 * @var array<int,string> $errorJewelImage
 */
for ($i = 0; $i < count($rarities); $i++) {
    $label[$i]           = ucfirst($rarities[$i]);
    $errorJewelName[$i]  = isset($errors["jewel-name-" . $rarities[$i]]) ? htmlspecialchars(($errors["jewel-name-" . $rarities[$i]])) : '';
    $errorJewelImage[$i] = isset($errors["jewel-image-" . $rarities[$i]]) ? htmlspecialchars(($errors["jewel-image-" . $rarities[$i]])) : '';
    $fieldHtml .= '
        <fieldset
                class="p-1.5 border-[3px] border-[var(--bg-primary)] rounded flex flex-col items-start gap-2"
        >
            <legend class="text-(--font-color)">Joyau de rareté ' . $label[$i] . ':</legend>
            <label for="jewel-name-' . $rarities[$i] . '" class="text-(--font-color)">Nom:</label>
            <div class="relative focus-within:arrow-indicator input-wrapper w-full">
                <input
                    type="text"
                    id="jewel-name-' . $rarities[$i] . '"
                    name="jewel-name-' . $rarities[$i] . '"
                    value="' . htmlspecialchars($old["jewel-name-$rarities[$i]"] ?? "") . '"
                    class="rounded border-gray-300 shadow-sm focus:ring-blue-500 p-2 w-full text-sm bg-(--font-color) text-(--bg-primary)"
                >
                <p class="js-error mt-1 text-xs text-pink-300 min-h-4 text-center w-full">' . $errorJewelName[$i] . '</p>
            </div>

            <input
                type="file"
                id="jewel-image-' . $rarities[$i] . '"
                name="jewel-image-' . $rarities[$i] . '"
                accept="image/*"
                class="font-(Roboto) w-full p-2.5 rounded-[50px] border-0 bg-(--bg-primary) text-(--font-color) text-center transition-colors duration-400 ease-in-out hover:cursor-pointer hover:bg-(--font-color) hover:text-(--bg-primary)"
            >
            <p class="js-error mt-1 text-xs text-pink-300 min-h-4 text-center w-full">' . $errorJewelImage[$i] . '</p>
        </fieldset>
    ';
}

$fieldHtml .= '</div></div>';

include __DIR__ . '/../partials/add-item.php';
