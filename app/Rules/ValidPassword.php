<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;

class ValidPassword implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $errors = [];
        // Проверка минимальной длины 
        if (strlen($value) < 5) {
            $errors[] = 'be at least 5 characters';
        }

        // Проверка наличия хотя бы одной заглавной буквы
        if (!preg_match('/[A-Z]/', $value)) {
            $errors[] = 'contain at least one uppercase letter';
        }

        // Проверка наличия хотя бы одной строчной буквы
        if (!preg_match('/[a-z]/', $value)) {
            $errors[] = 'contain at least one lowercase letter';
        }

        // Проверка то, что пароль состоит из латинских букв 
        if (!preg_match('/^[a-zA-Z0-9#_$-]+$/', $value)) {
            $errors[] = 'consist of Latin letters, numbers and allowed special characters';
        }

        // Проверка наличия хотя бы одного символа (специального символа) 
        if (!preg_match('/[#_$-]/', $value)) {
            $errors[] = 'consist at least one special character #_$-';
        }

        // Если есть ошибки валидации, возвращаем сообщение об ошибке
        if (!empty($errors)) {
            $errorMessage = 'The password must ' . implode(', ', $errors);
            $fail($errorMessage);
        }
    }

}
