<?php

return [
    'telegram' => [
        'enabled' => env('TG_LOG_ENABLED', false),
        'mode' => env('TG_LOG_MODE', 'prod'), // verify | prod
        'group_whitelist' => array_map(
            'intval',
            explode(',', env('TG_LOG_GROUPS', ''))
        ),
        'chat_id' => env('TG_CHAT_ID'),
        'token' => env('TG_BOT_TOKEN'),
    ],
];
