<?php
namespace App\Http\Requests;
use App\Rules\CyrillicName;
use App\Rules\LatinLogin;
use App\Rules\PhoneNumber;
use App\Rules\UniqueLogin;
use Illuminate\Foundation\Http\FormRequest;
class RegisterRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array
    {
        return [
            'login' => ['required', 'string', 'max:30', new LatinLogin(), new UniqueLogin()],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'full_name' => ['required', 'string', 'max:255', new CyrillicName()],
            'phone' => ['required', 'string', new PhoneNumber()],
            'email' => ['required', 'string', 'email:rfc', 'max:255', 'unique:users,email'],
        ];
    }
    public function messages(): array
    {
        return [
            'login.required' => 'Укажите логин.', 'login.max' => 'Логин не должен быть длиннее 30 символов.',
            'password.required' => 'Укажите пароль.', 'password.min' => 'Пароль должен содержать не менее 8 символов.', 'password.confirmed' => 'Пароли не совпадают.',
            'full_name.required' => 'Укажите ФИО.', 'phone.required' => 'Укажите телефон.',
            'email.required' => 'Укажите email.', 'email.email' => 'Email указан неверно.', 'email.unique' => 'Этот email уже используется.',
        ];
    }
    public function attributes(): array { return ['login' => 'логин', 'password' => 'пароль', 'full_name' => 'ФИО', 'phone' => 'телефон', 'email' => 'email']; }
}