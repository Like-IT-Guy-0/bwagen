<?php

return [

    // Never provide a fallback key here: configuration files are committed.
    'api_key' => env('GEMINI_API_KEY'),

    'model' => 'gemini-2.5-flash',

    'temperature' => 0.7,

    'max_output_tokens' => 1024,

];
