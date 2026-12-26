<?php

return [
    'seed_user_password' => env('SEED_USER_PASSWORD', 'sehatisejiwa'),
    'server_seed_password' => env('SERVER_SEED_PASSWORD', 'sehatisejiwa'),
    'instrument_version' => env('SEHATI_INSTRUMENT_VERSION', 'lismidiati-2022-v1'),
    'tts_hint_limit' => (int) env('SEHATI_TTS_HINT_LIMIT', 3),
    'tts_module_duration_seconds' => (int) env('SEHATI_TTS_MODULE_DURATION_SECONDS', 180),
    'institution' => 'Universitas Muhammadiyah PKU Surakarta',
    'institution_logo_url' => '/storage/images/Logo%20Keperawatan%20UMPKU.png',
    'researcher' => [
        'name' => 'Nadia Anjilni Putri',
        'nim' => '1202306048',
    ],
    'examiners' => [
        [
            'role' => 'Penguji 1',
            'name' => 'Ns. Nurul Istiqomah, S.Kep., M.Kep',
        ],
        [
            'role' => 'Penguji 2',
            'name' => 'Ns. Heni Purwaningsih, S.Kep., M.Kep',
        ],
        [
            'role' => 'Penguji 3',
            'name' => 'Dr. Ns. Sri Mintarsih, M.Kes',
        ],
    ],
];
