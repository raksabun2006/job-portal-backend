<?php

return [

    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    'allowed_methods' => ['*'],

    // ដាក់ URL របស់ React (Vite) របស់អ្នក
    'allowed_origins' => array_filter([
        'http://localhost:5173',
        'https://job-portal-kh-v1.vercel.app',
        env('FRONTEND_URL'),
    ]),

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    // សំខាន់បំផុត៖ ត្រូវតែបើក Header ទាំងនេះសម្រាប់ Upload/Download ឯកសារ
    'exposed_headers' => ['Content-Disposition', 'Content-Type', 'Content-Length'],

    'max_age' => 0,

    'supports_credentials' => true,

];