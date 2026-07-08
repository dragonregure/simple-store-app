<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Get(
    path: '/api/orders',
    operationId: 'listOrders',
    summary: 'List orders for the authenticated user',
    security: [['bearerAuth' => []]],
    tags: ['Orders'],
    parameters: [
        new OA\Parameter(name: 'page', in: 'query', required: false, schema: new OA\Schema(type: 'integer', minimum: 1, example: 1)),
        new OA\Parameter(name: 'limit', in: 'query', required: false, schema: new OA\Schema(type: 'integer', minimum: 1, maximum: 100, example: 15)),
    ],
    responses: [
        new OA\Response(
            response: 200,
            description: 'Paginated order list.',
            content: new OA\JsonContent(
                type: 'object',
                properties: [
                    new OA\Property(
                        property: 'data',
                        type: 'array',
                        items: new OA\Items(ref: '#/components/schemas/Order'),
                    ),
                    new OA\Property(property: 'links', type: 'object'),
                    new OA\Property(property: 'meta', type: 'object'),
                ],
            ),
        ),
        new OA\Response(
            response: 401,
            description: 'Unauthenticated.',
            content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse'),
        ),
        new OA\Response(
            response: 422,
            description: 'The query parameters are invalid.',
            content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse'),
        ),
    ],
)]
#[OA\Post(
    path: '/api/orders',
    operationId: 'createOrder',
    summary: 'Create an order with active sale schedule discounts applied',
    security: [['bearerAuth' => []]],
    tags: ['Orders'],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(ref: '#/components/schemas/OrderStoreRequest'),
    ),
    responses: [
        new OA\Response(
            response: 201,
            description: 'Order created.',
            content: new OA\JsonContent(
                type: 'object',
                properties: [
                    new OA\Property(property: 'data', ref: '#/components/schemas/Order'),
                ],
            ),
        ),
        new OA\Response(
            response: 200,
            description: 'Existing idempotent order returned.',
            content: new OA\JsonContent(
                type: 'object',
                properties: [
                    new OA\Property(property: 'data', ref: '#/components/schemas/Order'),
                ],
            ),
        ),
        new OA\Response(
            response: 401,
            description: 'Unauthenticated.',
            content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse'),
        ),
        new OA\Response(
            response: 422,
            description: 'The request body is invalid or stock is insufficient.',
            content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse'),
        ),
    ],
)]
#[OA\Get(
    path: '/api/orders/{id}',
    operationId: 'showOrder',
    summary: 'Show an order for the authenticated user',
    security: [['bearerAuth' => []]],
    tags: ['Orders'],
    parameters: [
        new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer', example: 1)),
    ],
    responses: [
        new OA\Response(
            response: 200,
            description: 'Order details, including ordered products.',
            content: new OA\JsonContent(
                type: 'object',
                properties: [
                    new OA\Property(property: 'data', ref: '#/components/schemas/Order'),
                ],
            ),
        ),
        new OA\Response(
            response: 401,
            description: 'Unauthenticated.',
            content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse'),
        ),
        new OA\Response(
            response: 404,
            description: 'Order not found.',
            content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse'),
        ),
    ],
)]
final class OrderPaths
{
}
