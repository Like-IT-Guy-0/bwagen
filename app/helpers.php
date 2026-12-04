<?php
use App\Models\{
    Make,
    VModel,
    Package,
    FieldSlug,
    User,
};
use Carbon\Carbon;

function generateUniqueCodeNumber($model, $column)
{
    $number = mt_rand(1000000, 9999999); // better than rand()

    // call the same function if the barcode exists already
    if (barcodeNumberExists($model, $column, $number)) {
        return generateUniqueCodeNumber($model, $column);
    }

    // otherwise, it's valid and can be used
    return $number;
}

function barcodeNumberExists($model, $column, $number)
{
    return $model::where($column, $number)->exists();
}

function test()
{
    return dd("I am helper test function");
}

function changeDateFormate($date, $dateFormat)
{
    return \Carbon\Carbon::createFromFormat('Y-m-d', $date)->format($dateFormat);
}

function productImagePath($imageName)
{
    return public_path('images/products/'.$imageName);
}

function makesList() {
    $data = Make::select('id', 'name')->withCount('stocks')->where('status', 1)->orderBy('name', 'asc')->get()->toArray();
    return json_decode(json_encode($data));
}

function footerMakesList() {
    return Make::select('id', 'name', 'logo')
        ->withCount('stocks')
        ->where('status', 1)->orderBy('name', 'asc')
        ->get();
}

function footerModelsList() {
    return VModel::select('id', 'name')
        ->withCount('stocks')
        ->where('status', 1)->orderBy('name', 'asc')
        ->get();
}

function modelList() {
    $data = VModel::select('id', 'name')->withCount('stocks')->where('status', 1)->orderBy('name', 'asc')->get()->toArray();
    return json_decode(json_encode($data));
}

function fieldList($field) {
    $data = FieldSlug::select('id', 'value')
    ->where(DB::raw('LOWER(field)'), strtolower($field))
    ->get()
    ->toArray();
    return json_decode(json_encode($data));
}

function packageList() {
    $data = Package::select('id', 'name')->where('status', 1)->orderBy('name', 'asc')->get()->toArray();
    return json_decode(json_encode($data));
}

function getUserName($id) {
    if($id) {
        $data = User::select('id', 'name')->where('id', $id)->first();
        return isset($data->name) ? $data->name : "-";
    }
    return "-";
}

function getFeature($feature) {
    $features = config('global.features');
    return isset($features[trim($feature)]) ? $features[trim($feature)] : $feature;
}

function welcome_msg() {
    $hour = Carbon::now()->hour; // Get the current hour
    $greet = '';

    if ($hour < 12) {
        $greet = '<i class="text-warning fas fa-sun"></i> Good Morning';
    } elseif ($hour < 17) {
        $greet = '<i class="text-warning fas fa-cloud-sun"></i> Good Afternoon';
    } elseif ($hour < 19) {
        $greet = '<i class="text-warning fas fa-cloud-moon"></i> Good Evening';
    } else {
        $greet = '<i class="text-warning fas fa-moon"></i> Good Night';
    }

    return $greet;
}

function clean_string($str) {
    $cleaned = str_replace(['[', ']', '\\', '&quot;'], '', $str);
    $cleaned2 = preg_replace('/[\[\]\\&quot;]/', '', $cleaned);
    // $cleaned2 = str_replace(' ', '', $cleaned);
    return str_replace('"', '', trim($cleaned2));
}

function clean_img_string($str) {
    $cleaned = str_replace(['[', ']', '\\', '&quot;'], '', $str);
    $cleaned2 = preg_replace('/[\[\]\\&quot;]/', '', $cleaned);
    $cleaned3 = str_replace(' ', '', $cleaned2);
    return str_replace('"', '', trim($cleaned3));
}

function php_crypt($string) {
    // Store the cipher method
    $ciphering = "AES-128-CTR";

    // Use OpenSSl Encryption method
    $iv_length = openssl_cipher_iv_length($ciphering);
    $options = 0;

    // Non-NULL Initialization Vector for encryption
    $encryption_iv = '1234567891011121';

    // Store the encryption key
    $encryption_key = "bwagenop";

    // Use openssl_encrypt() function to encrypt the data
    $encryption = openssl_encrypt($string, $ciphering, $encryption_key, $options, $encryption_iv);

    // Make the output filename-safe by encoding it
    $filename_safe = preg_replace('/[^A-Za-z0-9]/', '', base64_encode($encryption));

    return $filename_safe;
}

function php_dcrypt($string) {
    // Store the cipher method
    $ciphering = "AES-128-CTR";

    // Use OpenSSl Encryption method
    $iv_length = openssl_cipher_iv_length($ciphering);
    $options = 0;

    // Non-NULL Initialization Vector for encryption
    $decryption_iv = '1234567891011121';

    // Store the encryption key
    $decryption_key = "bwagenop";

    // Use openssl_decrypt() function to decrypt the data
    $decryption = openssl_decrypt ($string, $ciphering, $decryption_key, $options, $decryption_iv);

    return $decryption;
}

function getCountryFromIP($ip) {
    return json_decode(file_get_contents("http://ip-api.com/json/{$ip}?fields=country"), true)['country'] ?? null;
}

function timeAgo($timestamp) {
    $time = time() - strtotime($timestamp); // time difference in seconds

    if ($time < 60) {
        return $time . ' second' . ($time !== 1 ? 's' : '') . ' ago';
    } elseif ($time < 3600) {
        $minutes = floor($time / 60);
        return $minutes . ' minute' . ($minutes !== 1 ? 's' : '') . ' ago';
    } elseif ($time < 86400) {
        $hours = floor($time / 3600);
        return $hours . ' hour' . ($hours !== 1 ? 's' : '') . ' ago';
    } else {
        $days = floor($time / 86400);
        return $days . ' day' . ($days !== 1 ? 's' : '') . ' ago';
    }
}

/**
 * Get units of configured amount_currency per 1 USD (e.g. ~278 PKR per 1 USD).
 * Uses a cached live FX lookup with a configurable fallback.
 */
if (!function_exists('getUsdExchangeRate')) {
    function getUsdExchangeRate(): float {
        $currency = strtoupper((string) config('global.amount_currency', 'USD'));
        if ($currency === 'USD' || $currency === '') {
            return 1.0;
        }

        $fallback = (float) config('global.usd_exchange_rate', 278.0);
        if ($fallback <= 0) {
            $fallback = 278.0;
        }

        $cacheKey = 'fx_usd_rate_' . $currency;
        $cached = \Illuminate\Support\Facades\Cache::get($cacheKey);
        if (is_numeric($cached) && (float) $cached > 0) {
            return (float) $cached;
        }

        try {
            $res = \Illuminate\Support\Facades\Http::timeout(3)
                ->acceptJson()
                ->get('https://open.er-api.com/v6/latest/USD');

            if ($res->successful()) {
                $rate = $res->json('rates.' . $currency);
                if (is_numeric($rate) && (float) $rate > 0) {
                    $rate = (float) $rate;
                    \Illuminate\Support\Facades\Cache::put($cacheKey, $rate, now()->addHours(12));
                    return $rate;
                }
            }
        } catch (\Throwable $e) {
            // Fall back quietly and cache briefly so offline environments don't stall repeated page loads.
        }

        \Illuminate\Support\Facades\Cache::put($cacheKey, $fallback, now()->addMinutes(15));
        return $fallback;
    }
}

/**
 * Convert a stock price from config('global.amount_currency') into USD.
 */
if (!function_exists('convertPriceToUsd')) {
    function convertPriceToUsd($amount): float {
        $numeric = (float) $amount;
        if ($numeric <= 0) {
            return 0.0;
        }
        $rate = getUsdExchangeRate();
        return round($numeric / $rate, 2);
    }
}

/**
 * Strip credentials from any text before it is written to a log.
 *
 * Provider exception messages contain the full request URL, which used to carry
 * the Google API key in the query string. Keep this defensive even though the
 * key now travels in a header, so a future regression cannot leak it.
 */
if (!function_exists('redact_ai_secrets')) {
    function redact_ai_secrets($text): string {
        $text = (string) $text;

        // Query-string credentials: ?key=... &api_key=... &access_token=...
        $text = preg_replace('/([?&](?:key|api_key|access_token|token)=)[^&\s"\'<]*/i', '$1<redacted>', $text);
        // Known provider key formats.
        $text = preg_replace('/\b(AIza[0-9A-Za-z_\-]{8,}|sk-[0-9A-Za-z_\-]{8,}|gsk_[0-9A-Za-z_\-]{6,}|nvapi-[0-9A-Za-z_\-]{6,})\b/', '<redacted>', $text);
        // Authorization / api-key headers.
        $text = preg_replace('/((?:x-goog-api-key|authorization)["\s:=>]+)[^,"\s}&<]+/i', '$1<redacted>', $text);

        return $text;
    }
}

/**
 * Canonical map of the pages the AI site guide may link to.
 *
 * config/ai_links.php is the single source of truth for both sides of that contract: the
 * system prompt (OpenRouterService::siteGuideChat) and the chat widget's link allowlist
 * (_site-ai-assistant.blade.php). The declared pages are filtered against the live route
 * table, so a page can only be linked when its public GET route really exists - anything
 * behind a login, a write route, or a typo is dropped rather than becoming a dead link.
 *
 * @return array<string, array{path: string, label: string, aliases: array<int, string>}>
 */
if (!function_exists('ai_page_links')) {
    function ai_page_links(): array {
        static $links = null;
        if ($links !== null) {
            return $links;
        }

        $links = [];
        $pages = (array) config('ai_links.pages', []);
        if ($pages === []) {
            return $links;
        }

        try {
            $routes = app('router')->getRoutes();
        } catch (\Throwable $e) {
            return $links;
        }

        $public = [];
        foreach ($routes as $route) {
            $methods = $route->methods();

            // GET only, and never a Route::any() endpoint: those are form handlers.
            if (!in_array('GET', $methods, true) || count($methods) > 2) {
                continue;
            }

            $blocked = ['auth', 'verified', 'permission', 'role', 'can', 'guest'];
            $private = false;
            foreach ((array) $route->gatherMiddleware() as $middleware) {
                if (!is_string($middleware)) {
                    continue;
                }
                $name = explode(':', $middleware)[0];
                if (in_array($name, $blocked, true) || str_starts_with($name, 'auth.')) {
                    $private = true;
                    break;
                }
            }
            if ($private) {
                continue;
            }

            // A route URI has no leading slash; the root route's URI is an empty string.
            $public['/' . trim((string) $route->uri(), '/')] = true;
        }

        foreach ($pages as $key => $page) {
            if (!is_array($page)) {
                continue;
            }
            $path = (string) ($page['path'] ?? '');
            if ($path === '' || !isset($public[$path])) {
                continue;
            }

            $aliases = [];
            foreach ((array) ($page['aliases'] ?? []) as $alias) {
                $alias = mb_strtolower(trim((string) $alias));
                if ($alias !== '') {
                    $aliases[] = $alias;
                }
            }

            $links[(string) $key] = [
                'path' => $path,
                'label' => (string) ($page['label'] ?? $path),
                'aliases' => $aliases,
            ];
        }

        return $links;
    }
}

/**
 * The same map keyed by path, which is the shape the browser allowlist needs.
 *
 * @return array<string, string> path => link label
 */
if (!function_exists('ai_page_lookup')) {
    function ai_page_lookup(): array {
        $lookup = [];
        foreach (ai_page_links() as $page) {
            $lookup[$page['path']] = $page['label'];
        }

        return $lookup;
    }
}
