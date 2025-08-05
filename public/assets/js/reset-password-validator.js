import { setupForm } from "./modules/form-setup.js";
import { enableRealtimeValidation } from "./modules/realtime-validation.js";

/**
 * Initialise la validation du formulaire de réinitialisation de mot de passe.
 *
 * Cette fonction :
 * - Récupère les règles de validation depuis une API distante
 * - Crée des règles personnalisées pour le champ "password" et "confirm-password"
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
    const passwordConfig = ruleset.User.password;

    function createPasswordRules(config) {
        return [
            (field, value, validator) => {
                validator.validateRequired(
                    field,
                    value,
                    "Mot de passe requis.",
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

    const rules = {
        password: createPasswordRules(passwordConfig),
        "confirm-password": [
            (field, value, validator) => {
                validator.validateRequired(
                    field,
                    value,
                    "Confirmation obligatoire.",
                );
                const password = document.querySelector(
                    'input[name="password"]',
                ).value;
                validator.validateMatch(
                    field,
                    password,
                    value,
                    "Les mots de passe ne correspondent pas.",
                );
            },
        ],
    };

    setupForm({
        formSelector: 'form[action="reset-password"]',
        inputName: "password",
        actionEdit: "reset-password",
        rules: rules.password,
    });

    setupForm({
        formSelector: 'form[action="reset-password"]',
        inputName: "confirm-password",
        actionEdit: "reset-password",
        rules: rules["confirm-password"],
    });

    enableRealtimeValidation({
        inputNames: ["password", "confirm-password"],
        rules,
        submitSelector: 'form[action="reset-password"] button[type="submit"]',
    });
}

initValidation();
