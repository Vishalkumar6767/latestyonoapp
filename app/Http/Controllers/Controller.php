<?php

namespace App\Http\Controllers;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: "1.0.0",
    title: "Latest Yono App API Documentation",
    description: "Interactive Swagger API documentation for the Latest Yono App backend. Frontends can easily test and integrate with these API endpoints.",
)]
#[OA\Server(
    url: "/api/v1",
    description: "V1 API Server (Default)"
)]
#[OA\SecurityScheme(
    securityScheme: "sanctum",
    type: "http",
    name: "Authorization",
    in: "header",
    scheme: "bearer",
    bearerFormat: "JWT",
    description: "Enter your Sanctum token to authorize requests."
)]
#[OA\Tag(
    name: "Authentication",
    description: "Endpoints for authentication, user profiles, and session management using Sanctum tokens."
)]
#[OA\Tag(
    name: "Apps",
    description: "Public app directory, listings, downloads, and app-specific meta."
)]
#[OA\Tag(
    name: "Settings",
    description: "Global configuration and site-wide maps."
)]
#[OA\Tag(
    name: "Navigation",
    description: "Dynamic layout blocks, sidebars, and menus."
)]
#[OA\Tag(
    name: "Content Pages",
    description: "Content management pages (privacy, terms, etc.) with geo-restrictions and localization."
)]

#[OA\Schema(
    schema: "ErrorResponse",
    title: "Standard Error Envelope",
    properties: [
        new OA\Property(property: "success", type: "boolean", example: false),
        new OA\Property(property: "message", type: "string", example: "Requested resource not found.")
    ]
)]
#[OA\Schema(
    schema: "ValidationErrorResponse",
    title: "Form Validation Error Response",
    properties: [
        new OA\Property(property: "success", type: "boolean", example: false),
        new OA\Property(property: "message", type: "string", example: "The given data was invalid."),
        new OA\Property(
            property: "errors",
            type: "object",
            additionalProperties: new OA\AdditionalProperties(
                type: "array",
                items: new OA\Items(type: "string")
            ),
            example: [
                "email" => ["The email field is required."],
                "password" => ["The password must be at least 8 characters."]
            ]
        )
    ]
)]
abstract class Controller
{
    //
}


