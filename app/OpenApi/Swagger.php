<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\OpenApi(
    info: new OA\Info(
        version: '1.0.0',
        title: 'Simple Store API',
        description: 'API documentation for Simple Store.',
    ),
    servers: [
        new OA\Server(
            url: '/',
            description: 'Current application host',
        ),
    ],
)]
#[OA\SecurityScheme(
    securityScheme: 'bearerAuth',
    type: 'http',
    description: 'Bearer token returned by the login endpoint.',
    scheme: 'bearer',
    bearerFormat: 'API token',
)]
#[OA\Post(
    path: '/api/login',
    operationId: 'login',
    summary: 'Log in and create a bearer token',
    tags: ['Auth'],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['email', 'password'],
            properties: [
                new OA\Property(
                    property: 'email',
                    type: 'string',
                    format: 'email',
                    example: 'test@example.com',
                ),
                new OA\Property(
                    property: 'password',
                    type: 'string',
                    format: 'password',
                    example: 'password',
                ),
            ],
        ),
    ),
    responses: [
        new OA\Response(
            response: 200,
            description: 'Login succeeded and a bearer token was created.',
            content: new OA\JsonContent(
                type: 'object',
                properties: [
                    new OA\Property(
                        property: 'data',
                        type: 'object',
                        properties: [
                            new OA\Property(
                                property: 'token_type',
                                type: 'string',
                                example: 'Bearer',
                            ),
                            new OA\Property(
                                property: 'access_token',
                                type: 'string',
                                example: '1a2b3c4d5e6f',
                            ),
                            new OA\Property(
                                property: 'user',
                                type: 'object',
                                properties: [
                                    new OA\Property(
                                        property: 'id',
                                        type: 'integer',
                                        example: 1,
                                    ),
                                    new OA\Property(
                                        property: 'name',
                                        type: 'string',
                                        example: 'Example User',
                                    ),
                                    new OA\Property(
                                        property: 'email',
                                        type: 'string',
                                        format: 'email',
                                        example: 'test@example.com',
                                    ),
                                ],
                            ),
                        ],
                    ),
                ],
            ),
        ),
        new OA\Response(
            response: 422,
            description: 'The login request is invalid or the credentials are incorrect.',
        ),
    ],
)]
#[OA\Get(
    path: '/api/health',
    operationId: 'healthCheck',
    summary: 'Check API health',
    tags: ['Health'],
    responses: [
        new OA\Response(
            response: 200,
            description: 'The API is available.',
            content: new OA\JsonContent(
                type: 'object',
                properties: [
                    new OA\Property(
                        property: 'status',
                        type: 'string',
                        example: 'ok',
                    ),
                    new OA\Property(
                        property: 'service',
                        type: 'string',
                        example: 'Laravel',
                    ),
                ],
            ),
        ),
    ],
)]
final class Swagger
{
}
