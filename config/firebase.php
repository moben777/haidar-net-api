<?php

return [

    'credentials' => [
        'file' => storage_path('app/firebase.json'),
    ],

    'database' => [
        'url' => env('FIREBASE_DATABASE_URL'),
    ],

    'default_authentication_token_verifier_cache' => 'file',

    'project_id' => env('FIREBASE_PROJECT_ID'),
];
