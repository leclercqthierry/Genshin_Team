import { setupForm } from "./modules/form-setup.js";
import { enableRealtimeValidation } from "./modules/realtime-validation.js";

const rarities = ["2", "3", "4", "5"];

/**
 * Crée une règle de validation unique pour un champ donné.
 *
 * @param {Object} config - Configuration des règles.
 * @param {number} config.min - Longueur minimale autorisée.
 * @param {number} config.max - Longueur maximale autorisée.
 * @param {string} config.pattern - Expression régulière sous forme de chaîne (ex: "/^[a-z]+$/u").
 * @param {string} config.message - Message d'erreur à afficher.
 * @returns {Function[]} Tableau contenant une fonction de validation.
 */
function createRule({ min, max, pattern, message }) {
    return [
        (field, value, validator) => {
            validator.validateRequired(
                field,
                value,
                "Ce champ est obligatoire.",
            );
            validator.validateMinLength(field, value, min, message);
            validator.validateMaxLength(field, value, max, message);
            validator.validatePattern(
                field,
                value,
                new RegExp(pattern.slice(1, -2), "u"),
                message,
            );
        },
    ];
}

/**
 * Initialise la validation du formulaire d'édition d'élément et de joyaux.
 *
 * Cette fonction :
 * - Récupère les règles de validation depuis une API distante
 * - Applique les règles au champ "element-name" et aux champs "jewel-name-X" pour chaque rareté
 * - Configure la validation à la soumission via `setupForm`
 * - Active la validation en temps réel via `enableRealtimeValidation`
 *
 * @async
 * @function initValidation
 * @returns {Promise<void>}
 */
async function initValidation() {
    const response = await fetch("/api/getValidationRules.php");
    const ruleset = await response.json();

    const rules = {};
    rules["element-name"] = createRule(ruleset.Element.name);

    setupForm({
        formSelector: "form",
        inputName: "element-name",
        actionEdit: "edit-element",
        rules: rules["element-name"],
    });

    rarities.forEach((rarity) => {
        const inputKey = `jewel-name-${rarity}`;
        rules[inputKey] = createRule(ruleset.CharJewelImage.name);

        setupForm({
            formSelector: "form",
            inputName: inputKey,
            actionEdit: "edit-element",
            rules: rules[inputKey],
        });
    });

    // ⚡ Validation en temps réel
    const allInputNames = [
        "element-name",
        ...rarities.map((r) => `jewel-name-${r}`),
    ];

    enableRealtimeValidation({
        inputNames: allInputNames,
        rules,
        submitSelector: 'button[type="submit"]',
    });
}

document.addEventListener("DOMContentLoaded", initValidation);
