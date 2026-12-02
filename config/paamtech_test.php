<?php

return [
    'release' => 'v2',
    'test_api_secret_configured' => ! empty(env('TEST_API_SECRET')),
];
