<?php

return [
    // Primary provider (any OpenAI-compatible endpoint).
    // Defaults to OpenRouter; can be pointed at Groq/Mistral/Cerebras/NVIDIA via .env.
    'api_key' => env('OPENROUTER_API_KEY', ''),
    'base_url' => env('OPENROUTER_BASE_URL', 'https://openrouter.ai/api/v1'),
    // Default to a non-reasoning instruct model. Reasoning models can answer with
    // "content": null plus a truncated "reasoning" field, which the service used to
    // treat as an outage and downgrade the whole provider for.
    'model' => env('OPENROUTER_MODEL', 'google/gemma-4-31b-it:free'),
    'temperature' => (float) env('OPENROUTER_TEMPERATURE', 0.3),
    // Attribution referer. Left empty on purpose: OpenRouterService falls back to
    // config('app.url') so local and production hosts report themselves correctly.
    'http_referer' => env('OPENROUTER_HTTP_REFERER', ''),
    'title' => env('OPENROUTER_TITLE', 'Bwagen Vehicle AI'),

    // Reliability knobs. timeout is the per-provider HTTP ceiling; retries is how
    // many extra attempts a transient failure (connection error or HTTP 5xx) gets,
    // with backoff_ms between them; deadline caps the whole chat() call across every
    // provider and retry so a page never waits on AI indefinitely.
    'timeout' => (int) env('OPENROUTER_TIMEOUT', 20),
    'retries' => (int) env('OPENROUTER_RETRIES', 1),
    'backoff_ms' => (int) env('OPENROUTER_BACKOFF_MS', 400),
    'deadline' => (int) env('OPENROUTER_DEADLINE', 40),
    // Log a warning once the site makes this many AI calls in a day (free tiers are
    // capped per day). Set to 0 to silence the warning.
    'daily_call_warning' => (int) env('OPENROUTER_DAILY_CALL_WARNING', 300),

    /*
     |--------------------------------------------------------------------------
     | Grounded web lookup (site guide fallback path)
     |--------------------------------------------------------------------------
     |
     | The site guide first tries Gemini with Google Search grounding (same
     | GEMINI_API_KEY, no extra charge). If that key cannot use grounding it falls
     | back to OpenRouter's "web" plugin on the same OPENROUTER_API_KEY. OpenRouter
     | bills web searches separately (about $4 per 1,000 searches), so this is
     | capped: web_daily_limit lookups per day, each cached for web_cache_hours.
     | Set web_model to '' to disable the OpenRouter leg, or web_daily_limit to 0
     | to stop it spending without turning the prompt path off.
     |
     */
    'web_model' => env('OPENROUTER_WEB_MODEL', 'openai/gpt-4o-mini:online'),
    'web_max_results' => (int) env('OPENROUTER_WEB_MAX_RESULTS', 3),
    'web_daily_limit' => (int) env('AI_WEB_DAILY_LIMIT', 40),
    'web_cache_hours' => (int) env('AI_WEB_CACHE_HOURS', 24),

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
