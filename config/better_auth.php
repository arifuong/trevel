<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Better Auth sidecar
    |--------------------------------------------------------------------------
    | Better Auth runs as a small Node service that shares the MySQL database.
    | Laravel talks to it over HTTP; the browser never sees its credentials.
    */

    'url' => rtrim((string) env('BETTER_AUTH_URL', 'http://localhost:3001'), '/'),

    'timeout' => (int) env('BETTER_AUTH_TIMEOUT', 10),

    /*
    | Shared secret sent by Laravel on every server-to-server request. The
    | sidecar rejects credential/identity endpoints without it, so they cannot
    | be abused directly even if the Node port is reachable.
    */
    'internal_secret' => env('BETTER_AUTH_INTERNAL_SECRET', ''),

    /*
    | Path used by the Google button. Must match GOOGLE_REDIRECT_URI on the
    | auth service (see auth-server/.env.example).
    */
    'google_callback_path' => '/api/auth/callback/google',
];
