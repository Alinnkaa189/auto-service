<?php
namespace App\Rules;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
class CyrillicName implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! preg_match('/^[А-Яа-яЁё\s-]+$/u', (string) $value)) {
            $fail('Поле :attribute может содержать только кириллицу и пробелы.');
        }
    }
}