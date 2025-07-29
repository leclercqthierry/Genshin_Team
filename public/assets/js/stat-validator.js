import { Validator } from "./modules/Validator.js";

Validator.setupForm({
    formSelector: 'form[action="add-stat"], form[action="edit-stat"]',
    inputName: "name",
    actionEdit: "edit-stat",
    rules: [
        (field, value, v) =>
            v.validateRequired(field, value, "Le champ est obligatoire."),
        (field, value, v) =>
            v.validateMinLength(field, value, 2, "2 caractères minimum."),
        (field, value, v) =>
            v.validateMaxLength(field, value, 50, "50 caractères maximum."),
        (field, value, v) =>
            v.validatePattern(
                field,
                value,
                "^[\\w\\s%+]+$",
                "Lettres, chiffres, espaces, % ou + uniquement.",
            ),
    ],
});
