<?php

return [

    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    'allowed_methods' => ['*'],

    // ដាក់ URL របស់ React (Vite) របស់អ្នក
    'allowed_origins' => ['http://localhost:5173', 'http://127.0.0.1:5173'], 

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    // សំខាន់បំផុត៖ ត្រូវតែបើក Header ទាំងនេះសម្រាប់ Upload/Download ឯកសារ
    'exposed_headers' => ['Content-Disposition', 'Content-Type', 'Content-Length'],

    'max_age' => 0,

    'supports_credentials' => true,

];