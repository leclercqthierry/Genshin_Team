import { setupForm } from "./modules/form-setup.js";
import { enableRealtimeValidation } from "./modules/realtime-validation.js";

/**
 * Crée les règles de validation pour le champ "name" du formulaire d'obtention.
 *
 * @param {Object} config - Configuration des règles.
 * @param {number} config.min - Longueur minimale autorisée.
 * @param {number} config.max - Longueur maximale autorisée.
 * @param {string} config.pattern - Expression régulière sous forme de chaîne (ex: "/^[a-z]+$/u").
 * @param {string} config.message - Message d'erreur personnalisé pour le motif.
 * @returns {Function[]} Tableau contenant une fonction de validation.
 */
function createStatRules(config) {
    return [
        (field, value, validator) => {
            validator.validateRequired(
                field,
                value,
                "Le champ est obligatoire.",
            );
            validator.validateMinLength(
                field,
                value,
                config.min,
                `Au moins ${config.min} caractères.`,
            );
            validator.validateMaxLength(
                field,
                value,
                config.max,
                `Au maximum ${config.max} caractères.`,
            );
            validator.validatePattern(
                field,
                value,
                new RegExp(config.pattern.slice(1, -2), "u"),
                config.message,
            );
        },
    ];
}

/**
 * Initialise la validation du formulaire d'ajout ou d'édition d'une "Obtaining".
 *
 * Cette fonction :
 * - Récupère les règles de validation depuis une API distante
 * - Crée les règles pour le champ "name"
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

    const obtainingConfig = ruleset.Obtaining.name;
    const rules = {};
    rules["name"] = createStatRules(obtainingConfig);

    setupForm({
        formSelector:
            'form[action="add-obtaining"], form[action="edit-obtaining"]',
        inputName: "name",
        actionEdit: "edit-obtaining",
        rules: rules["name"],
    });

    enableRealtimeValidation({
        inputNames: ["name"],
        rules,
        submitSelector:
            'form[action="add-obtaining"] button[type="submit"], form[action="edit-obtaining"] button[type="submit"]',
    });
}

initValidation();
