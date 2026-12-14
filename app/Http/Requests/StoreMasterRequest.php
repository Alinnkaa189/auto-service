<?php
namespace App\Http\Requests;
use App\Rules\CyrillicName;
use App\Rules\LatinLogin;
use App\Rules\PhoneNumber;
use App\Rules\UniqueLogin;
use Illuminate\Foundation\Http\FormRequest;
class StoreMasterRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array
    {
        return [
            'login' => ['required', 'string', 'max:30', new LatinLogin(), new UniqueLogin()],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'full_name' => ['required', 'string', 'max:255', new CyrillicName()],
            'phone' => ['required', 'string', new PhoneNumber()],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'service_ids' => ['array'],
            'service_ids.*'=> ['integer', 'exists:services,id'],
        ];
    }
    public function messages(): array { return ['service_ids.*.exists' => 'Выбрана несуществующая услуга.']; }
}