<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

use OpenApi\Attributes as OA;

/**
 * Validation contract for the token login endpoint.
 */
#[OA\Schema(
    schema: "LoginRequest",
    title: "Login Request",
    description: "User credentials for authentication",
    required: ["email", "password"],
    properties: [
        new OA\Property(property: "email", type: "string", format: "email", example: "admin@example.com"),
        new OA\Property(property: "password", type: "string", format: "password", example: "password123"),
        new OA\Property(property: "device_name", type: "string", nullable: true, maxLength: 255, example: "iphone_15"),
    ]
)]
class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
            // Optional client-supplied label for the issued token.
            'device_name' => ['nullable', 'string', 'max:255'],
        ];
    }
}
