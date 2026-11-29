<?php

namespace App\Http\Requests\Staf;

use App\Models\Official;
use Illuminate\Foundation\Http\FormRequest;

class GenerateLetterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $user = $this->user();
        return $user && ($user->isStaf() || $user->isAdmin());
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'signer_id' => ['required', 'exists:officials,id'],
        ];
    }

    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [
            'signer_id.required' => 'Pilih pejabat penandatangan surat dinas.',
            'signer_id.exists' => 'Pejabat penandatangan tidak ditemukan dalam sistem.',
        ];
    }

    /**
     * Validate that signer can sign and is active.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($v) {
            $signerId = (int) $this->input('signer_id');
            $official = Official::find($signerId);

            if ($official && (!$official->can_sign || !$official->is_active)) {
                $v->errors()->add('signer_id', 'Pejabat yang dipilih tidak memiliki kewenangan menandatangani surat atau sedang nonaktif.');
            }
        });
    }
}
