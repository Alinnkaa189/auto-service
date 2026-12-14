<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class StoreApplicationRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array
    {
        return [
            'branch_id' => ['required', 'integer', 'exists:branches,id'],
            'service_id' => ['required', 'integer', 'exists:services,id'],
            'car_id' => ['nullable', 'integer', 'exists:cars,id'],
            'mark' => ['required_without:car_id', 'nullable', 'string', 'max:50'],
            'model' => ['required_without:car_id', 'nullable', 'string', 'max:50'],
            'starts_at' => ['required', 'date', 'after_or_equal:today'],
            'payment_method' => ['required', 'in:cash,sbp'],
        ];
    }
    public function messages(): array
    {
        return [
            'branch_id.required' => 'Выберите филиал.', 'branch_id.exists' => 'Выбранного филиала нет в системе.',
            'service_id.required' => 'Выберите услугу.', 'mark.required_without' => 'Укажите марку автомобиля.',
            'model.required_without'=> 'Укажите модель автомобиля.', 'starts_at.required' => 'Укажите дату и время.',
            'starts_at.after_or_equal' => 'Дата визита не может быть в прошлом.', 'payment_method.in' => 'Выберите способ оплаты: очно или СБП.',
        ];
    }
}