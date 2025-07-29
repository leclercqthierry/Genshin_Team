import { Validator } from "./modules/Validator.js";

Validator.setupForm({
    formSelector: 'form[action="add-obtaining"], form[action="edit-obtaining"]',
    inputName: "name",
    actionEdit: "edit-obtaining",
    rules: [
        (field, value, v) =>
            v.validateRequired(field, value, "Le champ est obligatoire."),
        (field, value, v) =>
            v.validateMinLength(field, value, 4, "4 caractères minimum."),
        (field, value, v) =>
            v.validateMaxLength(field, value, 50, "50 caractères maximum."),
        (field, value, v) =>
            v.validatePattern(
                field,
                value,
                /^[\p{L} ]{4,50}$/u,
                "4 à 50 Lettres (accentuées inclues) et espaces uniquement.",
            ),
    ],
});
