<?php

namespace App\Swagger;

use OpenApi\Attributes as OA;

class Pdf
{
    #[OA\Get(
        path: '/api/pdf/check',
        operationId: 'pdfCheck',
        tags: ['PDF'],
        summary: 'Verificar si un PDF existe y devolverlo',
        parameters: [
            new OA\Parameter(
                name: 'file',
                in: 'query',
                required: true,
                description: 'Nombre del archivo PDF generado',
                schema: new OA\Schema(type: 'string'),
                example: 'reporte-pdf-20260703_120000.pdf'
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Archivo PDF devuelto correctamente',
                content: new OA\MediaType(
                    mediaType: 'application/pdf',
                    schema: new OA\Schema(type: 'string', format: 'binary')
                )
            ),
            new OA\Response(response: 404, description: 'PDF no encontrado')
        ]
    )]
    public function check() {}

    #[OA\Post(
        path: '/api/pdf/generate',
        operationId: 'pdfGenerate',
        tags: ['PDF'],
        summary: 'Generar un PDF y devolver su URL pública',
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['register_id'],
                properties: [
                    new OA\Property(
                        property: 'register_id',
                        type: 'integer',
                        example: 1
                    ),
                    new OA\Property(
                        property: 'title',
                        type: 'string',
                        nullable: true,
                        example: 'Reporte PDF'
                    ),
                    new OA\Property(
                        property: 'content',
                        type: 'string',
                        nullable: true,
                        example: 'Este es un PDF generado correctamente.'
                    ),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'PDF generado correctamente y guardado en storage',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'letter_id',
                            type: 'integer',
                            example: 15
                        ),
                        new OA\Property(
                            property: 'register_id',
                            type: 'integer',
                            example: 1
                        ),
                        new OA\Property(
                            property: 'url',
                            type: 'string',
                            example: 'http://localhost/api/pdf/check?file=register-1-reporte-pdf-20260703_120000.pdf'
                        )
                    ]
                )
            ),
            new OA\Response(response: 422, description: 'Error de validación')
        ]
    )]
    public function generate() {}
}
