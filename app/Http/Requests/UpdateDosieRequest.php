<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateDosieRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
        // auth()->user()->hasRole(':admin,editor');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // 'reden_broj'            => ['required', 'integer', 'max:9999'],
            //  'godina'                => ['required', 'integer', 'digits:4', 'min:1900', 'max:' . (date('Y') + 1)],
            'istrazuvaci'           => ['required', 'array', 'min:1'],
            'istrazuvaci.*'         => ['required', 'string', 'max:255', 'regex:/^\S+\s+\S+/'],
            'mentori'               => ['required', 'array', 'min:1'],
            'mentori.*'             => ['required', 'string', 'max:255', 'regex:/^\S+\s+\S+/'],
            'sorabotnici'           => ['required', 'array', 'min:1'],
            'sorabotnici.*'         => ['required', 'string', 'max:255', 'regex:/^\S+\s+\S+/'],
            'naseleni_mesta'        => ['required', 'array', 'min:1'],
            'naseleni_mesta.*'      => ['required', 'string', 'max:255'],
            'klucni_zborovi'        => ['required', 'array', 'min:1'],
            'klucni_zborovi.*'      => ['required', 'string', 'max:255'],
            //'etnicki_predel_id'     => ['required', 'exists:etnicki_predels,id']
        ];
    }
}
