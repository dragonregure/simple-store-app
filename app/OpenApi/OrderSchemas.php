<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'OrderProduct',
    type: 'object',
    required: ['id', 'product_code', 'product_name', 'applied_price', 'quantity'],
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'product_code', type: 'string', example: 'PRD-1001AA'),
        new OA\Property(property: 'product_name', type: 'string', example: 'Wireless Mouse Pro'),
        new OA\Property(property: 'applied_price', type: 'integer', example: 250000),
        new OA\Property(property: 'quantity', type: 'integer', example: 2),
    ],
)]
#[OA\Schema(
    schema: 'Order',
    type: 'object',
    required: ['id', 'idempotency_key', 'order_number', 'user_id', 'total', 'created_at', 'updated_at'],
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'idempotency_key', type: 'string', example: 'checkout-8f44d8f5-4c14-4f67-a20d-3b6f0a08c8f1'),
        new OA\Property(property: 'order_number', type: 'string', example: 'ORD-20260707-A1B2C3D4'),
        new OA\Property(property: 'user_id', type: 'integer', example: 1),
        new OA\Property(property: 'total', type: 'integer', example: 500000),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', example: '2026-07-07T12:00:00.000000Z'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', example: '2026-07-07T12:00:00.000000Z'),
        new OA\Property(property: 'deleted_at', type: 'string', format: 'date-time', nullable: true, example: null),
        new OA\Property(
            property: 'products',
            type: 'array',
            items: new OA\Items(ref: '#/components/schemas/OrderProduct'),
        ),
    ],
)]
#[OA\Schema(
    schema: 'OrderStoreRequest',
    type: 'object',
    required: ['idempotency_key', 'products'],
    properties: [
        new OA\Property(
            property: 'idempotency_key',
            type: 'string',
            maxLength: 100,
            example: 'checkout-8f44d8f5-4c14-4f67-a20d-3b6f0a08c8f1',
        ),
        new OA\Property(
            property: 'products',
            type: 'array',
            minItems: 1,
            items: new OA\Items(
                type: 'object',
                required: ['product_id', 'quantity'],
                properties: [
                    new OA\Property(property: 'product_id', type: 'integer', example: 1),
                    new OA\Property(property: 'quantity', type: 'integer', minimum: 1, example: 2),
                ],
            ),
        ),
    ],
)]
final class OrderSchemas
{
}
