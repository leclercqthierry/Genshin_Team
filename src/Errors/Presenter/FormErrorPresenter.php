<?php

declare (strict_types = 1);

namespace GenshinTeam\Errors\Presenter;

/**
 * Présente les erreurs de validation champ par champ (formulaires).
 */
class FormErrorPresenter
{
    /**
     * @param array<string, string> $errors Erreurs indexées par nom de champ
     * @return array<string, array{html: string, aria: string}>
     */
    public function presentInlineErrors(array $errors): array
    {
        $output = [];

        foreach ($errors as $field => $message) {
            $escapedField   = htmlspecialchars($field);
            $escapedMessage = htmlspecialchars($message);

            $output[$field] = [
                'html' => sprintf(
                    '<p id="error-%s" class="error-message" aria-live="polite">%s</p>',
                    $escapedField,
                    $escapedMessage
                ),
                'aria' => sprintf(
                    'aria-invalid="true" aria-describedby="error-%s"',
                    $escapedField
                ),
            ];
        }

        return $output;
    }
}
