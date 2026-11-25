<?php

namespace App\Http\Requests;

use App\Rules\NotSiteDomainEmail;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreConsultingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'user_name' => 'required|string',
            'user_email' => ['required', 'email', new NotSiteDomainEmail],
            'user_service' => 'required|string',
            'user_phone_number' => 'required|string',
            'user_details' => 'required|string|max:2000',
            'gdpr_consent' => 'required|accepted',
        ];
    }
}
