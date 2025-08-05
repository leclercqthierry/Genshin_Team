/**
 * Classe responsable de la validation des champs d’un formulaire.
 * Permet d’ajouter dynamiquement des règles, de valider des champs
 * individuellement ou en lot, et de récupérer les erreurs associées.
 */
export class FormValidator {
    /**
     * Initialise l’objet de validation.
     * @constructor
     */
    constructor() {
        /** @type {Object.<string, string>} */
        this.errors = {};
        /** @type {Object.<string, Array<Function>>} */
        this.rulesMap = {};
    }

    /**
     * Définit une erreur pour un champ donné.
     * @param {string} field - Nom du champ.
     * @param {string} message - Message d’erreur à associer.
     */
    setError(field, message) {
        if (!this.errors[field]) {
            this.errors[field] = message;
        }
    }

    /**
     * Indique si des erreurs de validation sont présentes.
     * @returns {boolean}
     */
    hasErrors() {
        return Object.keys(this.errors).length > 0;
    }

    /**
     * Retourne l’objet contenant toutes les erreurs de validation.
     * @returns {Object.<string, string>}
     */
    getErrors() {
        return this.errors;
    }

    /**
     * Réinitialise toutes les erreurs enregistrées.
     */
    clearErrors() {
        this.errors = {};
    }

    /**
     * Valide qu’un champ est requis (non vide).
     * @param {string} field - Nom du champ.
     * @param {string} value - Valeur à vérifier.
     * @param {string} message - Message en cas d’erreur.
     */
    validateRequired(field, value, message) {
        if (value === null || value.trim() === "") {
            this.setError(field, message);
        }
    }

    /**
     * Valide que la valeur du champ correspond à un format e-mail.
     * @param {string} field
     * @param {string} value
     * @param {string} message
     */
    validateEmail(field, value, message) {
        const emailPattern = /^[^@\s]+@[^@\s]+\.[^@\s]+$/;
        if (!emailPattern.test(value.trim())) {
            this.setError(field, message);
        }
    }

    /**
     * Valide que deux valeurs sont identiques.
     * @param {string} field
     * @param {string} value1
     * @param {string} value2
     * @param {string} message
     */
    validateMatch(field, value1, value2, message) {
        if (value1 !== value2) {
            this.setError(field, message);
        }
    }

    /**
     * Valide que la longueur de la valeur est au moins égale au seuil minimum.
     * @param {string} field
     * @param {string} value
     * @param {number} min
     * @param {string} message
     */
    validateMinLength(field, value, min, message) {
        if (value.trim().length < min) {
            this.setError(field, message);
        }
    }

    /**
     * Valide que la longueur de la valeur ne dépasse pas le seuil maximum.
     * @param {string} field
     * @param {string} value
     * @param {number} max
     * @param {string} message
     */
    validateMaxLength(field, value, max, message) {
        if (value.trim().length > max) {
            this.setError(field, message);
        }
    }

    /**
     * Valide que la valeur respecte une expression régulière.
     * @param {string} field
     * @param {string} value
     * @param {RegExp|string} pattern
     * @param {string} message
     */
    validatePattern(field, value, pattern, message) {
        const regex = new RegExp(pattern);
        if (!regex.test(value)) {
            this.setError(field, message);
        }
    }

    /**
     * Ajoute une fonction de validation au champ spécifié.
     * @param {string} field
     * @param {(field: string, value: string, validator: FormValidator) => void} ruleFn
     */
    addRule(field, ruleFn) {
        if (!this.rulesMap[field]) {
            this.rulesMap[field] = [];
        }
        this.rulesMap[field].push(ruleFn);
    }

    /**
     * Applique toutes les règles associées à un champ donné.
     * @param {string} field
     * @param {string} value
     */
    validateField(field, value) {
        const fieldRules = this.rulesMap[field] || [];
        for (const rule of fieldRules) {
            rule(field, value, this);
        }
    }

    /**
     * Valide tous les champs fournis via un objet { fieldName: value }
     * @param {Object.<string, string>} fieldsMap
     */
    validateAll(fieldsMap) {
        this.clearErrors();
        for (const [field, value] of Object.entries(fieldsMap)) {
            this.validateField(field, value);
        }
    }
}
