<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class StoreJobRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Auth::check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'salary' => ['required', 'string', 'regex:/^\$(\d{1,3}(,\d{3})*|\d+)\.\d{2}\s[A-Z]{3}$/'],
            'location' => ['required', 'string', 'max:255'],
            'schedule' => ['required', 'string', 'max:255', Rule::in(['Full Time', 'Part Time', 'Contract'])],
            'url' => ['nullable', 'string', 'url'],
            'featured' => ['boolean'],
            'tags' => ['nullable']
        ];
    }

    protected function prepareForValidation(): void
    {
        // Ensure 'url' is set to null if not provided
        $this->merge([
            'featured' => $this->has('featured'),
        ]);
    }

    protected function passedValidation(): void
    {
        $this->replace(['url' => $this->url ?? null]);
    }
}
