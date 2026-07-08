<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'SaleScheduleProduct',
    type: 'object',
    required: ['id', 'product_name'],
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'product_name', type: 'string', example: 'Wireless Mouse Pro'),
    ],
)]
#[OA\Schema(
    schema: 'SaleSchedule',
    type: 'object',
    required: [
        'id',
        'sale_schedule_name',
        'discount_in_percent',
        'start_at',
        'end_at',
        'created_at',
        'updated_at',
    ],
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'sale_schedule_name', type: 'string', nullable: true, example: 'Mid-year Sale'),
        new OA\Property(property: 'discount_in_percent', type: 'integer', minimum: 0, maximum: 100, example: 20),
        new OA\Property(property: 'start_at', type: 'string', format: 'date-time', example: '2026-07-07T00:00:00.000000Z'),
        new OA\Property(property: 'end_at', type: 'string', format: 'date-time', example: '2026-07-14T23:59:59.000000Z'),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', example: '2026-07-07T12:00:00.000000Z'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', example: '2026-07-07T12:00:00.000000Z'),
        new OA\Property(property: 'deleted_at', type: 'string', format: 'date-time', nullable: true, example: null),
        new OA\Property(
            property: 'products',
            type: 'array',
            items: new OA\Items(ref: '#/components/schemas/SaleScheduleProduct'),
        ),
    ],
)]
#[OA\Schema(
    schema: 'SaleScheduleStoreRequest',
    type: 'object',
    required: ['discount_in_percent', 'start_at', 'end_at', 'products'],
    properties: [
        new OA\Property(property: 'sale_schedule_name', type: 'string', nullable: true, maxLength: 255, example: 'Mid-year Sale'),
        new OA\Property(property: 'discount_in_percent', type: 'integer', minimum: 0, maximum: 100, example: 20),
        new OA\Property(property: 'start_at', type: 'string', format: 'date-time', example: '2026-07-07T00:00:00Z'),
        new OA\Property(property: 'end_at', type: 'string', format: 'date-time', example: '2026-07-14T23:59:59Z'),
        new OA\Property(
            property: 'products',
            type: 'array',
            minItems: 1,
            items: new OA\Items(type: 'integer', example: 1),
        ),
    ],
)]
final class SaleScheduleSchemas
{
}
