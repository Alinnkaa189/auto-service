<?php
namespace App\Rules;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
class LatinLogin implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $value = (string) $value;
        if (! preg_match('/^[A-Za-z0-9]+$/', $value)) {
            $fail('Логин может содержать только латинские буквы и цифры.');
        }
        if (mb_strlen($value) < 6) {
            $fail('Логин должен содержать не менее 6 символов.');
        }
    }
}