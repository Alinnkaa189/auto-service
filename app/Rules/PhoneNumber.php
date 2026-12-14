<?php
namespace App\Rules;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
class PhoneNumber implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! preg_match('/^8\(\d{3}\)\d{3}-\d{2}-\d{2}$/', (string) $value)) {
            $fail('Телефон должен быть в формате 8(XXX)XXX-XX-XX.');
        }
    }
}