<?php

return [
    'provider' => 'ollama',

    'ollama' => [
        'base_url' => env('OLLAMA_BASE_URL', 'http://127.0.0.1:11434'),
        'model' => env('OLLAMA_MODEL', 'tutora-phi35'),
        'timeout' => (int) env('OLLAMA_TIMEOUT', 120),
        'connect_timeout' => (int) env('OLLAMA_CONNECT_TIMEOUT', 5),
        'keep_alive' => env('OLLAMA_KEEP_ALIVE', '10m'),
    ],

    'exam' => [
        'max_question_count' => 10,
        'default_question_count' => 5,
        'default_question_type' => 'mcq',
        'default_difficulty' => 'medium',

        'temperature' => 0.2,
        'top_p' => 0.9,
        'repeat_penalty' => 1.1,
        'num_predict' => 500,
    ],
];