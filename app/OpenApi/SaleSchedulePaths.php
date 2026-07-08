<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Get(
    path: '/api/sale-schedules',
    operationId: 'listSaleSchedules',
    summary: 'List sale schedules',
    security: [['bearerAuth' => []]],
    tags: ['Sale Schedules'],
    parameters: [
        new OA\Parameter(name: 'page', in: 'query', required: false, schema: new OA\Schema(type: 'integer', minimum: 1, example: 1)),
        new OA\Parameter(name: 'limit', in: 'query', required: false, schema: new OA\Schema(type: 'integer', minimum: 1, maximum: 100, example: 15)),
    ],
    responses: [
        new OA\Response(
            response: 200,
            description: 'Paginated sale schedule list.',
            content: new OA\JsonContent(
                type: 'object',
                properties: [
                    new OA\Property(
                        property: 'data',
                        type: 'array',
                        items: new OA\Items(ref: '#/components/schemas/SaleSchedule'),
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
    path: '/api/sale-schedules',
    operationId: 'createSaleSchedule',
    summary: 'Create a sale schedule',
    security: [['bearerAuth' => []]],
    tags: ['Sale Schedules'],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(ref: '#/components/schemas/SaleScheduleStoreRequest'),
    ),
    responses: [
        new OA\Response(
            response: 201,
            description: 'Sale schedule created.',
            content: new OA\JsonContent(
                type: 'object',
                properties: [
                    new OA\Property(property: 'data', ref: '#/components/schemas/SaleSchedule'),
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
            description: 'The request body is invalid.',
            content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse'),
        ),
    ],
)]
#[OA\Get(
    path: '/api/sale-schedules/{id}',
    operationId: 'showSaleSchedule',
    summary: 'Show a sale schedule',
    security: [['bearerAuth' => []]],
    tags: ['Sale Schedules'],
    parameters: [
        new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer', example: 1)),
    ],
    responses: [
        new OA\Response(
            response: 200,
            description: 'Sale schedule details, including products.',
            content: new OA\JsonContent(
                type: 'object',
                properties: [
                    new OA\Property(property: 'data', ref: '#/components/schemas/SaleSchedule'),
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
            description: 'Sale schedule not found.',
            content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse'),
        ),
    ],
)]
final class SaleSchedulePaths
{
}
