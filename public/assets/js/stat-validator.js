import { setupForm } from "./modules/form-setup.js";
import { enableRealtimeValidation } from "./modules/realtime-validation.js";

/**
 * Crée un tableau de fonctions de validation pour le champ "Stat" selon une configuration donnée.
 *
 * @param {Object} config - Configuration des règles de validation.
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
 * Initialise la validation du formulaire "Stat" en :
 * - Récupérant les règles de validation depuis une API
 * - Configurant la validation à la soumission via `setupForm`
 * - Activant la validation en temps réel via `enableRealtimeValidation`
 * @async
 * @function initValidation
 * @returns {Promise<void>}
 */
async function initValidation() {
    const response = await fetch("/api/getValidationRules.php");
    const ruleset = await response.json();

    const statConfig = ruleset.Stat.name;
    const rules = {};
    rules["name"] = createStatRules(statConfig);

    setupForm({
        formSelector: 'form[action="add-stat"], form[action="edit-stat"]',
        inputName: "name",
        actionEdit: "edit-stat",
        rules: rules["name"],
    });

    enableRealtimeValidation({
        inputNames: ["name"],
        rules,
        submitSelector:
            'form[action="add-stat"] button[type="submit"], form[action="edit-stat"] button[type="submit"]',
    });
}

initValidation();
