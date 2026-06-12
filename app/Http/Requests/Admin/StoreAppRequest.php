<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validation contract for creating an app listing from the admin panel.
 */
class StoreAppRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Route-level auth middleware guards these endpoints; any authenticated
        // admin reaching this point is permitted to create listings.
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title'          => ['required', 'string', 'max:255'],
            'logo'           => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'signup_bonus'   => ['nullable', 'numeric', 'min:0', 'max:99999999.99'],
            'min_withdrawal' => ['nullable', 'numeric', 'min:0', 'max:99999999.99'],
            'rating'         => ['nullable', 'numeric', 'between:0,5'],
            'download_count' => ['nullable', 'string', 'max:50'],
            'download_url'   => ['required', 'url', 'max:2048'],
            'review_text'    => ['nullable', 'string'],
            'is_hot'         => ['nullable', 'boolean'],
            'is_active'      => ['nullable', 'boolean'],
        ];
    }

    /**
     * Normalise checkbox presence into strict booleans before validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_hot'    => $this->boolean('is_hot'),
            'is_active' => $this->boolean('is_active'),
        ]);
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'logo.max'   => 'The logo may not be larger than 2MB.',
            'logo.mimes' => 'The logo must be a JPEG, PNG, JPG or WEBP image.',
            'download_url.url' => 'Please provide a valid download URL.',
        ];
    }
}
