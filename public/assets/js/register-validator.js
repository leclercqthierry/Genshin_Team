import { setupForm } from "./modules/form-setup.js";
import { enableRealtimeValidation } from "./modules/realtime-validation.js";

/**
 * Initialise la validation du formulaire d'inscription utilisateur.
 *
 * Cette fonction :
 * - Récupère dynamiquement les règles de validation depuis une API
 * - Crée des règles personnalisées pour les champs : nickname, email, password, confirm-password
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
    const userConfig = ruleset.User;

    /**
     * Crée les règles de validation pour le champ "nickname".
     *
     * @param {Object} config - Configuration des règles.
     * @returns {Function[]} Tableau de fonctions de validation.
     */
    function createNicknameRules(config) {
        return [
            (field, value, validator) => {
                validator.validateRequired(field, value, "Pseudo requis.");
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
     * Crée les règles de validation pour le champ "password".
     *
     * @param {Object} config - Configuration des règles.
     * @returns {Function[]} Tableau de fonctions de validation.
     */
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
        nickname: createNicknameRules(userConfig.nickname),
        password: createPasswordRules(userConfig.password),
        email: [
            (field, value, validator) => {
                validator.validateRequired(field, value, "Email requis.");
                validator.validateEmail(field, value, "Email invalide.");
            },
        ],
        "confirm-password": [
            (field, value, validator) => {
                validator.validateRequired(
                    field,
                    value,
                    "Confirmation requise.",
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
        formSelector: 'form[action="register"]',
        inputName: "nickname",
        actionEdit: "register",
        rules: rules.nickname,
    });

    setupForm({
        formSelector: 'form[action="register"]',
        inputName: "password",
        actionEdit: "register",
        rules: rules.password,
    });

    setupForm({
        formSelector: 'form[action="register"]',
        inputName: "email",
        actionEdit: "register",
        rules: rules.email,
    });

    setupForm({
        formSelector: 'form[action="register"]',
        inputName: "confirm-password",
        actionEdit: "register",
        rules: rules["confirm-password"],
    });

    enableRealtimeValidation({
        inputNames: ["nickname", "email", "password", "confirm-password"],
        rules,
        submitSelector: 'form[action="register"] button[type="submit"]',
    });
}

initValidation();
