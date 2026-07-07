<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Get(
    path: '/api/products',
    operationId: 'listProducts',
    summary: 'List products',
    security: [['bearerAuth' => []]],
    tags: ['Products'],
    parameters: [
        new OA\Parameter(name: 'page', in: 'query', required: false, schema: new OA\Schema(type: 'integer', minimum: 1, example: 1)),
        new OA\Parameter(name: 'limit', in: 'query', required: false, schema: new OA\Schema(type: 'integer', minimum: 1, maximum: 100, example: 15)),
        new OA\Parameter(name: 'product_name', in: 'query', required: false, schema: new OA\Schema(type: 'string', example: 'mouse')),
        new OA\Parameter(name: 'product_code', in: 'query', required: false, schema: new OA\Schema(type: 'string', example: 'PRD-1001')),
    ],
    responses: [
        new OA\Response(
            response: 200,
            description: 'Paginated product list.',
            content: new OA\JsonContent(
                type: 'object',
                properties: [
                    new OA\Property(
                        property: 'data',
                        type: 'array',
                        items: new OA\Items(ref: '#/components/schemas/Product'),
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
    path: '/api/products',
    operationId: 'createProduct',
    summary: 'Create a product',
    security: [['bearerAuth' => []]],
    tags: ['Products'],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(ref: '#/components/schemas/ProductStoreRequest'),
    ),
    responses: [
        new OA\Response(
            response: 201,
            description: 'Product created.',
            content: new OA\JsonContent(
                type: 'object',
                properties: [
                    new OA\Property(property: 'data', ref: '#/components/schemas/Product'),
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
    path: '/api/products/{id}',
    operationId: 'showProduct',
    summary: 'Show a product',
    security: [['bearerAuth' => []]],
    tags: ['Products'],
    parameters: [
        new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer', example: 1)),
    ],
    responses: [
        new OA\Response(
            response: 200,
            description: 'Product details.',
            content: new OA\JsonContent(
                type: 'object',
                properties: [
                    new OA\Property(property: 'data', ref: '#/components/schemas/Product'),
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
            description: 'Product not found.',
            content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse'),
        ),
    ],
)]
#[OA\Put(
    path: '/api/products/{id}',
    operationId: 'updateProduct',
    summary: 'Update a product',
    security: [['bearerAuth' => []]],
    tags: ['Products'],
    parameters: [
        new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer', example: 1)),
    ],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(ref: '#/components/schemas/ProductUpdateRequest'),
    ),
    responses: [
        new OA\Response(
            response: 200,
            description: 'Product updated.',
            content: new OA\JsonContent(
                type: 'object',
                properties: [
                    new OA\Property(property: 'data', ref: '#/components/schemas/Product'),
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
            description: 'Product not found.',
            content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse'),
        ),
        new OA\Response(
            response: 422,
            description: 'The request body is invalid.',
            content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse'),
        ),
    ],
)]
#[OA\Patch(
    path: '/api/products/{id}',
    operationId: 'patchProduct',
    summary: 'Partially update a product',
    security: [['bearerAuth' => []]],
    tags: ['Products'],
    parameters: [
        new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer', example: 1)),
    ],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(ref: '#/components/schemas/ProductUpdateRequest'),
    ),
    responses: [
        new OA\Response(
            response: 200,
            description: 'Product updated.',
            content: new OA\JsonContent(
                type: 'object',
                properties: [
                    new OA\Property(property: 'data', ref: '#/components/schemas/Product'),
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
            description: 'Product not found.',
            content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse'),
        ),
        new OA\Response(
            response: 422,
            description: 'The request body is invalid.',
            content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse'),
        ),
    ],
)]
#[OA\Delete(
    path: '/api/products/{id}',
    operationId: 'deleteProduct',
    summary: 'Delete a product',
    security: [['bearerAuth' => []]],
    tags: ['Products'],
    parameters: [
        new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer', example: 1)),
    ],
    responses: [
        new OA\Response(response: 204, description: 'Product deleted.'),
        new OA\Response(
            response: 401,
            description: 'Unauthenticated.',
            content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse'),
        ),
        new OA\Response(
            response: 404,
            description: 'Product not found.',
            content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse'),
        ),
    ],
)]
final class ProductPaths
{
}
