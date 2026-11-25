<?php

namespace App\Http\Requests;

use App\Rules\NotSiteDomainEmail;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreContactRequest extends FormRequest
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
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', new NotSiteDomainEmail],
            'phone_number' => 'required|string|max:20',
            'visa_type' => 'nullable|string|max:100',
            'msg_subject' => 'required|string|max:255',
            'message' => 'required|string',
            'gdpr_consent' => 'required|accepted',
        ];
    }
}
