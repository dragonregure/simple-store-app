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
