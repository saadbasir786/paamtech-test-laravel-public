<?php

return [
    'release' => 'v1',
    'test_api_secret_configured' => ! empty(env('TEST_API_SECRET')),
];
