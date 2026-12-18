<?php

return [
    'seed_user_password' => env('SEED_USER_PASSWORD', 'sehatisejiwa'),
    'server_seed_password' => env('SERVER_SEED_PASSWORD', 'sehatisejiwa'),
    'instrument_version' => env('SEHATI_INSTRUMENT_VERSION', 'lismidiati-2022-v1'),
    'tts_hint_limit' => (int) env('SEHATI_TTS_HINT_LIMIT', 3),
];
