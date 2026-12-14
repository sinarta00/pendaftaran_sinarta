<?php

namespace App\Http\Requests;

use App\Enums\InformationSource;
use App\Rules\Recaptcha;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRbiParticipantRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|unique:rbi_participants,email',
            'phone' => 'required|string|max:20',
            'birth_place' => 'required|string|max:255',
            'birth_date' => 'required|date|before_or_equal:' . date('Y-m-d', strtotime('-18 years')),
            'gender' => 'required|in:L,P',
            'domisili_kota' => 'required|string|max:255',
            'education' => 'required|in:SMA/SMK,D3,S1,S2,S3',
            'training_schedule_id' => 'required|exists:training_schedules,id',
            'work_experience_years' => 'required|integer|min:3',
            'company_name' => 'nullable|string|max:255',
            'information_source' => ['required', Rule::in(array_column(InformationSource::cases(), 'value'))],
            'agreement_checkbox' => 'required|accepted',
            'g-recaptcha-response' => ['required', new Recaptcha],
        ];
    }

    public function messages(): array
    {
        return [
            'birth_date.before_or_equal' => 'Usia minimal peserta adalah 18 tahun.',
            'work_experience_years.min' => 'Pengalaman kerja minimal 3 tahun di bidang mesin-mesin industri.',
            'g-recaptcha-response.required' => 'Harap centang "I\'m not a robot" untuk melanjutkan.',
        ];
    }
}
