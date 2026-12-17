<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class Bm3AiChatRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $rawMessage = (string) $this->input('message', '');
        $sanitizedMessage = trim((string) preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $rawMessage));

        $rawSlug = $this->input('current_slug');
        $sanitizedSlug = is_string($rawSlug) ? trim($rawSlug) : null;

        $this->merge([
            'message' => $sanitizedMessage,
            'current_slug' => $sanitizedSlug !== '' ? $sanitizedSlug : null,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'message' => ['required', 'string', 'min:1', 'max:500'],
            'current_slug' => ['nullable', 'string', 'max:255', 'regex:/^[A-Za-z0-9\-]+$/'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'message.required' => 'Pertanyaan tidak boleh kosong.',
            'message.min' => 'Pertanyaan tidak boleh kosong.',
            'message.max' => 'Pertanyaan maksimal 500 karakter agar bisa diproses dengan optimal.',
            'current_slug.regex' => 'Parameter artikel tidak valid.',
        ];
    }
}
