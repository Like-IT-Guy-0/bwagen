<?php

return [

    // Never provide a fallback key here: configuration files are committed.
    'api_key' => env('GEMINI_API_KEY'),

    'model' => 'gemini-2.5-flash',

    'temperature' => 0.7,

    'max_output_tokens' => 1024,

    // Grounded lookup: the site guide asks this model for published facts the site
    // database does not hold (fuel economy, specs, ratings, reviews). Google Search
    // grounding runs on the same GEMINI_API_KEY, so no extra credential is needed.
    'web_model' => env('GEMINI_WEB_MODEL', 'gemini-2.5-flash'),

    'web_timeout' => (int) env('GEMINI_WEB_TIMEOUT', 25),

    'web_max_output_tokens' => (int) env('GEMINI_WEB_MAX_OUTPUT_TOKENS', 900),

];
