<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'ErrorResponse',
    type: 'object',
    required: ['message'],
    properties: [
        new OA\Property(property: 'message', type: 'string', example: 'Product not found.'),
    ],
)]
#[OA\Schema(
    schema: 'ValidationErrorResponse',
    type: 'object',
    required: ['message', 'errors'],
    properties: [
        new OA\Property(property: 'message', type: 'string', example: 'The product code field is required.'),
        new OA\Property(
            property: 'errors',
            type: 'object',
            additionalProperties: new OA\AdditionalProperties(
                type: 'array',
                items: new OA\Items(type: 'string'),
            ),
        ),
    ],
)]
#[OA\Schema(
    schema: 'Product',
    type: 'object',
    required: ['id', 'product_code', 'product_name', 'status', 'quantity', 'price', 'created_at', 'updated_at'],
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'product_code', type: 'string', example: 'PRD-1001AA'),
        new OA\Property(property: 'product_name', type: 'string', example: 'Wireless Mouse Pro'),
        new OA\Property(property: 'status', type: 'integer', enum: [0, 1], example: 1),
        new OA\Property(property: 'quantity', type: 'integer', example: 42),
        new OA\Property(property: 'price', type: 'integer', example: 250000),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', example: '2026-07-07T12:00:00.000000Z'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', example: '2026-07-07T12:00:00.000000Z'),
        new OA\Property(property: 'deleted_at', type: 'string', format: 'date-time', nullable: true, example: null),
    ],
)]
#[OA\Schema(
    schema: 'ProductStoreRequest',
    type: 'object',
    required: ['product_code', 'product_name', 'status', 'quantity', 'price'],
    properties: [
        new OA\Property(property: 'product_code', type: 'string', maxLength: 50, example: 'PRD-1001AA'),
        new OA\Property(property: 'product_name', type: 'string', maxLength: 255, example: 'Wireless Mouse Pro'),
        new OA\Property(property: 'status', type: 'integer', enum: [0, 1], example: 1),
        new OA\Property(property: 'quantity', type: 'integer', minimum: 0, example: 42),
        new OA\Property(property: 'price', type: 'integer', minimum: 0, example: 250000),
    ],
)]
#[OA\Schema(
    schema: 'ProductUpdateRequest',
    type: 'object',
    properties: [
        new OA\Property(property: 'product_code', type: 'string', maxLength: 50, example: 'PRD-1001AB'),
        new OA\Property(property: 'product_name', type: 'string', maxLength: 255, example: 'Wireless Mouse Pro'),
        new OA\Property(property: 'status', type: 'integer', enum: [0, 1], example: 1),
        new OA\Property(property: 'quantity', type: 'integer', minimum: 0, example: 50),
        new OA\Property(property: 'price', type: 'integer', minimum: 0, example: 275000),
    ],
)]
final class ProductSchemas
{
}
