<?php

return [
    // Primary provider (any OpenAI-compatible endpoint).
    // Defaults to OpenRouter; can be pointed at Groq/Mistral/Cerebras/NVIDIA via .env.
    'api_key' => env('OPENROUTER_API_KEY', ''),
    'base_url' => env('OPENROUTER_BASE_URL', 'https://openrouter.ai/api/v1'),
    'model' => env('OPENROUTER_MODEL', 'openrouter/free'),
    'temperature' => (float) env('OPENROUTER_TEMPERATURE', 0.3),
    'http_referer' => env('OPENROUTER_HTTP_REFERER', 'https://bwagen.com'),
    'title' => env('OPENROUTER_TITLE', 'Bwagen Vehicle AI'),

    /*
     |--------------------------------------------------------------------------
     | Fallback providers
     |--------------------------------------------------------------------------
     |
     | The primary provider above is always tried first. If it fails (rate
     | limit, outage, empty response), each configured fallback is tried in
     | order. Only providers with a key present in .env are enabled, so this
     | list is safe to ship empty. All endpoints must be OpenAI-compatible
     | (/chat/completions).
     |
     | Example .env to enable Groq as a fallback:
     |   GROQ_API_KEY=your_key
     |   GROQ_MODEL=llama-3.3-70b-versatile
     |
     */
    'fallbacks' => array_values(array_filter([
        filled(env('GROQ_API_KEY')) ? [
            'name' => 'groq',
            'base_url' => env('GROQ_BASE_URL', 'https://api.groq.com/openai/v1'),
            'api_key' => env('GROQ_API_KEY'),
            'model' => env('GROQ_MODEL', 'qwen/qwen3.8-27b'),
        ] : null,
        filled(env('MISTRAL_API_KEY')) ? [
            'name' => 'mistral',
            'base_url' => env('MISTRAL_BASE_URL', 'https://api.mistral.ai/v1'),
            'api_key' => env('MISTRAL_API_KEY'),
            'model' => env('MISTRAL_MODEL', 'mistral-small-latest'),
        ] : null,
        filled(env('CEREBRAS_API_KEY')) ? [
            'name' => 'cerebras',
            'base_url' => env('CEREBRAS_BASE_URL', 'https://api.cerebras.ai/v1'),
            'api_key' => env('CEREBRAS_API_KEY'),
            'model' => env('CEREBRAS_MODEL', 'llama-3.3-70b'),
        ] : null,
        filled(env('NVIDIA_API_KEY')) ? [
            'name' => 'nvidia',
            'base_url' => env('NVIDIA_BASE_URL', 'https://integrate.api.nvidia.com/v1'),
            'api_key' => env('NVIDIA_API_KEY'),
            'model' => env('NVIDIA_MODEL', 'meta/llama-3.3-70b-instruct'),
        ] : null,
    ])),
];
