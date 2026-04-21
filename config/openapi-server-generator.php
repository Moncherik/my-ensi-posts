<?php

return [
    'sources' => [
        'default' => [
            'openapi_path' => base_path('public/api-docs/v1/index.yaml'),
            'entities' => [
                'controllers' => [
                    'directory' => app_path('Http/Controllers/Api'),
                    'namespace' => 'App\Http\Controllers\Api',
                ],
                'requests' => [
                    'directory' => app_path('Http/Requests/Api'),
                    'namespace' => 'App\Http\Requests\Api',
                ],
            ],
        ],
    ],
];
