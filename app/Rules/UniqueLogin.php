<?php
namespace App\Rules;
use App\Models\User;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
class UniqueLogin implements ValidationRule
{
    public function __construct(private ?int $ignoreUserId = null) {}
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $exists = User::query()
            ->where('login', (string) $value)
            ->when($this->ignoreUserId, fn ($q) => $q->where('id', '!=', $this->ignoreUserId))
            ->exists();
        if ($exists) {
            $fail('Такой логин уже зарегистрирован. Придумайте другой.');
        }
    }
}