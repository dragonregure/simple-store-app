<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'Store',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'user_id', type: 'integer', example: 1),
        new OA\Property(property: 'store_name', type: 'string', example: 'Main Store'),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', nullable: true),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', nullable: true),
    ],
)]
#[OA\Get(
    path: '/api/stores',
    operationId: 'listStores',
    summary: "Fetch the authenticated user's stores",
    security: [['bearerAuth' => []]],
    tags: ['Stores'],
    parameters: [
        new OA\Parameter(
            name: 'page',
            description: 'Page number.',
            in: 'query',
            required: false,
            schema: new OA\Schema(type: 'integer', minimum: 1, default: 1),
        ),
        new OA\Parameter(
            name: 'limit',
            description: 'Number of stores per page. Maximum 100.',
            in: 'query',
            required: false,
            schema: new OA\Schema(type: 'integer', minimum: 1, maximum: 100, default: 15),
        ),
    ],
    responses: [
        new OA\Response(
            response: 200,
            description: 'Paginated stores owned by the authenticated user.',
            content: new OA\JsonContent(
                type: 'object',
                properties: [
                    new OA\Property(
                        property: 'data',
                        type: 'array',
                        items: new OA\Items(ref: '#/components/schemas/Store'),
                    ),
                    new OA\Property(property: 'links', type: 'object'),
                    new OA\Property(property: 'meta', type: 'object'),
                ],
            ),
        ),
        new OA\Response(response: 401, description: 'Unauthenticated.'),
        new OA\Response(response: 422, description: 'Invalid pagination query parameters.'),
    ],
)]
#[OA\Get(
    path: '/api/stores/{id}',
    operationId: 'showStore',
    summary: "Fetch an authenticated user's store by ID",
    security: [['bearerAuth' => []]],
    tags: ['Stores'],
    parameters: [
        new OA\Parameter(
            name: 'id',
            description: 'Store ID.',
            in: 'path',
            required: true,
            schema: new OA\Schema(type: 'integer', minimum: 1),
        ),
    ],
    responses: [
        new OA\Response(
            response: 200,
            description: 'Store owned by the authenticated user.',
            content: new OA\JsonContent(
                type: 'object',
                properties: [
                    new OA\Property(property: 'data', ref: '#/components/schemas/Store'),
                ],
            ),
        ),
        new OA\Response(response: 401, description: 'Unauthenticated.'),
        new OA\Response(response: 404, description: 'Store was not found for the authenticated user.'),
    ],
)]
final class StorePaths
{
}
