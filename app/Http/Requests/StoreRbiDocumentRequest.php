<?php

namespace App\Http\Requests;

use App\Rules\Recaptcha;
use Illuminate\Foundation\Http\FormRequest;

class StoreRbiDocumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'ktp_number' => 'required|string|max:20',
            'diploma_number' => 'required|string|max:50',
            'scan_ktp' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'cv_file' => 'required|file|mimes:pdf|max:2048',
            'photo_file' => 'required|file|mimes:jpg,jpeg,png|max:2048',
            'scan_diploma' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'integrity_pact' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'health_certificate' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'work_experience_letter' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'g-recaptcha-response' => ['required', new Recaptcha],
        ];
    }

    public function messages(): array
    {
        return [
            'g-recaptcha-response.required' => 'Harap centang "I\'m not a robot" untuk melanjutkan.',
        ];
    }
}
