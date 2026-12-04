<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\LoginController;

use App\Http\Controllers\{
    HomeController,
    RoleController,
    PermissionController,
    UserController,
    MakeController,
    ModelController,
    PackageController,
    FieldController,
    StockController,
    SiteController,
    SectionController,
    ContactController,
    LeadController,
    BlogController,
    BlogCategoryController,
};

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/clear-cache', function() {
    Artisan::call('optimize:clear');
    return 'Application cache has been cleared';
});

Route::get('/custome', function() {
    Artisan::call('telescope:install');
    return 'Application cache has been cleared';
});

// Canonical auth screens for the web guard: the login screen lives at GET|POST /auth, together
// with /register, POST /logout and the password screens. LoginController/RegisterController keep
// their own guest middleware, and laravel/ui's ThrottlesLogins already locks a key out after 5
// failed attempts for 60 seconds; this route-level limiter only caps page churn.
// Passing login => false stops Auth::routes() from claiming /login and the "login" route name,
// so /auth is the only real screen and every existing route('login') call still resolves to it.
Route::middleware('throttle:60,1')->group(function () {
    Route::get('/auth', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/auth', [LoginController::class, 'login']);

    Auth::routes(['login' => false]);
});

// Retired URLs keep answering with a redirect so bookmarks and old links never 404. No auth or
// guest middleware here, so the hop is identical for signed-out and signed-in visitors; a 307 on
// the POST carries the form body through to the new endpoint.
Route::get('/login', fn () => redirect()->route('login'))->middleware('throttle:60,1');
Route::post('/login', fn () => redirect()->route('login', [], 307))->middleware('throttle:60,1');
Route::get('/home', fn () => redirect()->route('dashboard'))->middleware('throttle:60,1');

Route::group(['middleware' => ['sanitize', 'log.visits', 'throttle:60,1']], function() {
    // Named site.home: the post-login dashboard owns the "dashboard" route name, and this public
    // landing page must never be reachable under a name that auth redirects could resolve to.
    Route::get('/', [SiteController::class, 'home'])->name('site.home');
    Route::get('/about-us', [SiteController::class, 'about_us'])->name('about-us');
    Route::get('/site-map', [SiteController::class, 'sitemap'])->name('site-map');
    Route::get('/privacy_policy', [SiteController::class, 'privacy_policy'])->name('privacy_policy');
    Route::get('/terms', [SiteController::class, 'terms'])->name('terms');
    Route::get('/blogs', [SiteController::class, 'blogs'])->name('blogs');
    Route::get('/blogs_author', [SiteController::class, 'blogs_author'])->name('blogs_author');
    Route::get('/blogs_search', [SiteController::class, 'blogs_search'])->name('blogs_search');
    Route::get('blog/details/{id}', [SiteController::class, 'blog_details'])->name('blog_details');
    Route::get('blog/category/{id}', [SiteController::class, 'blog_category'])->name('blog_category');
    Route::post('blog/add_views/{id}', [SiteController::class, 'blog_add_views'])->name('blog_add_views');
    Route::post('blogs/details/add_comment', [SiteController::class, 'blog_add_comment'])->name('blog_add_comment');
    Route::post('blogs/details/add_comment_reply', [SiteController::class, 'blog_add_comment_reply'])->name('blog_add_comment_reply');
    Route::post('blogs/subscribe_newsletter', [SiteController::class, 'subscribe_newsletter'])->name('subscribe_newsletter');
    Route::get('/fraud', [SiteController::class, 'fraud'])->name('fraud');
    Route::get('/contact-us', [SiteController::class, 'contact_us'])->name('contact-us');
    Route::get('/thankyou', [SiteController::class, 'thankyou'])->name('thankyou');
    Route::get('/faq', [SiteController::class, 'faq'])->name('faq');
    Route::get('/how-to-buy', [SiteController::class, 'how_to_buy'])->name('how-to-buy');
    Route::get('/auction', [SiteController::class, 'auction'])->name('auction');
    Route::get('/listings', [SiteController::class, 'listings'])->name('listings');
    Route::get('/details/{id}', [SiteController::class, 'details'])->name('details');
    Route::any('/submit_requests', [SiteController::class, 'submit_request'])->name('submit_requests');
    Route::any('/quote_requests', [SiteController::class, 'quote_requests'])->name('quote_requests');
    Route::post('/send-email', [HomeController::class, 'test_mail']);
});

Route::post('/details/{id}/ai-ask', [\App\Http\Controllers\VehicleAiController::class, 'ask'])
    ->middleware(['sanitize', 'throttle:20,1'])
    ->name('details.ai.ask');

Route::post('/site-ai/ask', [\App\Http\Controllers\SiteAssistantController::class, 'ask'])
    ->middleware(['sanitize', 'throttle:30,1'])
    ->name('site.ai.ask');

Route::group(['middleware' => ['auth', 'sanitize', 'throttle:60,1', 'verified']], function() {
    // The one dashboard for every authenticated user (HomeController@index renders view('home')).
    // RouteServiceProvider::HOME is the /dashboard path, and auth redirects land on this route.
    Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');
    Route::get('/visitor_dashboard', [HomeController::class, 'visitor_dashboard'])->name('visitor_dashboard');

    // Route::resource('roles', RoleController::class);
    Route::resource('permissions', PermissionController::class);
    Route::resource('users', UserController::class);
    Route::get('audit-report',[UserController::class, 'auditReport']);
    Route::get('audit-details/{id}',[UserController::class, 'auditDetails']);

    //edit Profile controllers
    Route::get('view-profile', [UserController::class, "viewProfile"]);
    Route::get('/edit-profile/{id}', [UserController::class, "editProfile"])->name('edit-profile');
    Route::post('update-profile/{id}', [UserController::class, "updateProfile"])->name('update-profile');
    Route::post('change-password', [UserController::class, "changePassword"]);

    //role routes
    Route::controller(RoleController::class)->group(function () {
        Route::get('roles/', 'index');
        Route::get('roles/create', 'create');
        Route::post('roles/store', 'store');
        Route::post('roles/destroy/{id}','destroy');
        Route::get('roles/edit/{id}','edit');
        Route::get('roles/show/{id}','show');
    });

    //make routes
    Route::controller(MakeController::class)->group(function () {
        Route::get('make/', 'index');
        Route::get('make/create', 'create');
        Route::post('make/store', 'store');
        Route::post('make/destroy/{id}','destroy');
        Route::get('make/edit/{id}','edit');
        Route::get('make/show/{id}','show');
    });

    //section routes
    Route::controller(SectionController::class)->group(function () {
        Route::get('section/', 'index');
        Route::get('section/create', 'create');
        Route::post('section/store', 'store');
        Route::post('section/destroy/{id}','destroy');
        Route::get('section/edit/{id}','edit');
        Route::get('section/show/{id}','show');
    });

    //field routes
    Route::controller(FieldController::class)->group(function () {
        Route::get('field/', 'index');
        Route::get('field/create', 'create');
        Route::post('field/store', 'store');
        Route::post('field/destroy/{id}','destroy');
        Route::get('field/edit/{id}','edit');
        Route::get('field/show/{id}','show');
    });

    //model routes
    Route::controller(ModelController::class)->group(function () {
        Route::get('model/', 'index');
        Route::get('model/create', 'create');
        Route::post('model/store', 'store');
        Route::post('model/destroy/{id}','destroy');
        Route::get('model/edit/{id}','edit');
        Route::get('model/show/{id}','show');
    });

    //package routes
    Route::controller(PackageController::class)->group(function () {
        Route::get('package/', 'index');
        Route::get('package/create', 'create');
        Route::post('package/store', 'store');
        Route::post('package/destroy/{id}','destroy');
        Route::get('package/edit/{id}','edit');
        Route::get('package/show/{id}','show');
        Route::post('package/fetch-models', 'fetchModels')->name('fetch.models.by.make');
        Route::post('package/fetch-packages', 'fetchPackages')->name('fetch.packages.by.model');
    });

    //stock routes
    Route::controller(StockController::class)->group(function () {
        Route::get('stock/', 'index');
        Route::get('stock/create', 'create');
        Route::post('stock/store', 'store');
        Route::post('stock/updateCategories', 'updateCategories');
        Route::post('stock/destroy/{id}','destroy');
        Route::get('stock/edit/{id}','edit');
        Route::get('stock/show/{id}','show');
        Route::post('stock/image-upload', 'imageUpload')->name('image.upload');
        Route::post('stock/image/delete', 'removeImage')->name('image.delete');
        // Route::post('stock/fetch-models', 'fetchModels')->name('fetch.models.by.make');
    });

    //contact routes
    Route::controller(ContactController::class)->group(function () {
        Route::get('contact/', 'index');
        Route::post('contact/destroy/{id}','destroy');
        Route::get('contact/show/{id}','show');
    });

    //lead routes
    Route::controller(LeadController::class)->group(function () {
        Route::get('lead/', 'index');
        Route::post('lead/destroy/{id}','destroy');
        Route::get('lead/show/{id}','show');
    });

    //blog routes
    Route::controller(BlogController::class)->group(function () {
        Route::get('blog/', 'index');
        Route::get('blog/create', 'create');
        Route::post('blog/store', 'store');
        Route::post('blog/destroy/{id}','destroy');
        Route::get('blog/edit/{id}','edit');
        Route::get('blog/show/{id}','show');
    });

    //blog-category routes
    Route::controller(BlogCategoryController::class)->group(function () {
        Route::get('blog-category/', 'index');
        Route::get('blog-category/create', 'create');
        Route::post('blog-category/store', 'store');
        Route::post('blog-category/destroy/{id}','destroy');
        Route::get('blog-category/edit/{id}','edit');
        Route::get('blog-category/show/{id}','show');
    });
});

/// Admin — Import cost management (web session auth)
Route::middleware(['auth', 'sanitize', 'permission:stock-edit'])->group(function () {
    Route::get('admin/import-rates', function () {
        return view('admin.import-rates');
    })->name('admin.import-rates');

    Route::get('admin/import-rates/rates', [\App\Http\Controllers\Api\ImportRateController::class, 'getRates']);
    Route::post('admin/import-rates/rates', [\App\Http\Controllers\Api\ImportRateController::class, 'updateRates']);
    Route::get('admin/import-rates/history', [\App\Http\Controllers\Api\ImportRateController::class, 'getHistory']);
    Route::post('admin/import-rates/history', [\App\Http\Controllers\Api\ImportRateController::class, 'saveToHistory']);
    Route::post('admin/import-rates/suggest', [\App\Http\Controllers\Api\ImportRateController::class, 'suggestRates']);
});
