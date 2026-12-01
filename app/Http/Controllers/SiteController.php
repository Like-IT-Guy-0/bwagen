<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\{
    Stock,
    Section,
    FieldSlug,
    Make,
    Package,
    VModel,
    ContactForm,
    Lead,
    User,
    Role,
    BlogCategory,
    Blog,
    BlogComments,
    CommentsReply,
    Newsletter,
};
use Hash, File, Auth, DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use App\Mail\ContactRequestMail;
use App\Mail\LeadRequestMail;
use App\Mail\CommentReplyNotification;
use Twilio\Rest\Client;
use Illuminate\Support\Facades\Mail;

class SiteController extends Controller
{
    public function home()
    {
        $pageName = request()->segment(count(request()->segments()));
        $new_deals = Section::where('slug', 'new_deals')->first();
        $best_deals = Section::where('slug', 'best_deals')->first();
        $discounts = Section::where('slug', 'discounts')->first();
        $new_arrivals = Section::where('slug', 'new_arrivals')->first();
        $makes = Make::select('id', 'name', 'logo')->orderBy('created_at', 'desc')->get();
        $models = VModel::select('id', 'name')->orderBy('created_at', 'desc')->get();
        $bodies = DB::table('stocks')
                    ->join('field_slugs as fs', 'fs.id', '=', 'stocks.body') // Join the field_slugs table
                    ->select('fs.value as body') // Select the descriptive value for the body
                    ->selectRaw('COUNT(stocks.id) as count') // Count the number of stocks per body
                    ->selectRaw('MAX(fs.id) as id') // Use MAX(fs.id) to get the maximum id from field_slugs
                    ->groupBy('fs.value') // Group by the descriptive value of the body
                    ->get();
        // Body values are free text, so map them onto the artwork the theme actually ships.
        $bodyArt = [
            'hatchback' => 'WagonHatchback',
            'wagon' => 'WagonHatchback',
            'station wagon' => 'WagonHatchback',
            'minivan' => 'MinivanVan',
            'van' => 'MinivanVan',
            'mpv / van' => 'MinivanVan',
            'pickup' => 'vehicle-pickuptruck',
            'pickup truck' => 'vehicle-pickuptruck',
            'truck' => 'truck',
            'convertible' => 'vehicle-convertible',
            'sports car' => 'Sports Car',
            'luxury car' => 'Luxury Car',
        ];
        foreach ($bodies as $body) {
            $file = $bodyArt[strtolower(trim($body->body))] ?? str_replace('/', '', $body->body);
            $body->image = is_file(public_path('web/img/bodies/' . $file . '.jpg')) ? $file : 'Crossover';
        }
        $popularStocks = Stock::whereIn('id', [
            '70e53b71-7018-4faf-bc2e-6a3a263e3aeb',
            'd76df8f0-5360-4969-8ff6-6990b2a6af1f',
            '526759d6-ba48-46a2-92c3-9cb23e0446df',
            'f164d205-9cad-426d-a398-c8c29e86d71a',
            '64b1a3f5-b3a1-45b2-9388-59afcd755775',
            '5c291178-98f8-426e-823a-74bfc91cd1ff',
        ])->get();

        return view('site.home', compact('makes', 'models', 'new_deals', 'best_deals', 'discounts', 'new_arrivals', 'bodies', 'popularStocks', 'pageName'));
    }

    public function about_us()
    {
        $pageName = request()->segment(count(request()->segments()));
        return view('site.aboutus', compact('pageName'));
    }

    public function sitemap()
    {
        $pageName = request()->segment(count(request()->segments()));
        return view('site.sitemap', compact('pageName'));
    }

    public function privacy_policy()
    {
        $pageName = request()->segment(count(request()->segments()));
        return view('site.privacy_policy', compact('pageName'));
    }

    public function terms()
    {
        $pageName = request()->segment(count(request()->segments()));
        return view('site.terms', compact('pageName'));
    }

    public function blogs()
    {
        $pageName = request()->segment(count(request()->segments()));
        $columns = ['id', 'views', 'image', 'category_id', 'title', 'content', 'created_at'];
        $featuredIds = Blog::orderByDesc('views')->take(3)->pluck('id');

        $topThree = Blog::with('category')
                    ->select($columns)
                    ->orderByDesc('views')
                    ->take(3)
                    ->get();
        $recent = Blog::with('category')
                    ->select($columns)
                    ->whereNotIn('id', $featuredIds)
                    ->orderByDesc('created_at')
                    ->take(6)
                    ->get();
        $categories = BlogCategory::withCount('blogs')->orderByDesc('created_at')->get();
        $popular = Blog::with('category')
                    ->select($columns)
                    ->whereNotIn('id', $featuredIds)
                    ->orderByDesc('views')
                    ->take(4)
                    ->get();

        return view('site.blogs', compact('pageName', 'topThree', 'recent', 'categories', 'popular'));
    }

    public function blog_details($id)
    {
        $pageName = request()->segment(count(request()->segments()));
        $data = Blog::select('id', 'image', 'category_id', 'views', 'title', 'image', 'content', 'created_at')
                    ->findOrFail($id);
        $related = Blog::select('id', 'image', 'category_id', 'title', 'image', 'content', 'created_at')
                    ->inRandomOrder()
                    ->take(3)
                    ->get();
        $categories = BlogCategory::with('blogs')->orderByDesc('created_at')->get();
        $popular = Blog::select('id', 'image', 'category_id', 'title', 'image', 'content', 'created_at')
                    ->orderByDesc('views')
                    ->take(4)
                    ->get();

        return view('site.blog_details', compact('pageName', 'data', 'related', 'categories', 'popular', 'id'));
    }

    public function blog_category($id)
    {
        $pageName = request()->segment(count(request()->segments()));
        $data = BlogCategory::findOrFail($id);

        $blogs = $data->blogs()
              ->where('category_id', $data->id)
              ->orderBy('created_at', 'desc')
              ->paginate(10);

        return view('site.category_details', compact('pageName', 'data', 'blogs', 'id'));
    }

    public function blogs_author(Request $request)
    {
        $pageName = request()->segment(count(request()->segments()));
        return view('site.blogs_author', compact('pageName'));
    }

    public function blogs_search(Request $request)
    {
        $pageName = request()->segment(count(request()->segments()));
        $blogs = Blog::where(DB::raw('LOWER(title)'), 'like', '%' . strtolower($request->search) . '%')
             ->orwhere(DB::raw('LOWER(content)'), 'like', '%' . strtolower($request->search) . '%')
             ->orderBy('created_at', 'desc')
             ->paginate(10);
        return view('site.blogs_search', compact('pageName', 'blogs'));
    }

    public function blog_add_views($id)
    {
        $data = Blog::findOrFail($id);
        $data->views = ($data->views + 1);
        $data->save();

        return response()->json(
            [
                'success' => true,
                'data' => ['id' => $id],
                'message' => 'View added.',
            ],
            200,
        );
    }

    public function blog_add_comment(Request $request) {
        $id = '';
        $blog = '';

        try {
            $blog = new BlogComments();
            $blog->id = $id;
            $blog->status = 1;
            $blog->created_by = isset(Auth::user()->id) ? Auth::user()->id : '';
            $blog->blog_id = $request->blog_id;
            $blog->name = $request->name;
            $blog->email = $request->email;
            $blog->website = $request->website;
            $blog->content = $request->content;

            if ($blog->save()) {
                return response()->json(
                    [
                        'success' => true,
                        'data' => ['id' => $id],
                        'message' => 'Comment added.',
                    ],
                    200,
                );
            }
        } catch (Exception $err) {
            return response()->json(
                [
                    'success' => false,
                    'data' => [],
                    'message' => $err->getMessage(),
                ],
                404,
            );
        }
    }

    public function blog_add_comment_reply(Request $request) {
        $id = '';
        $reply = '';

        try {
            $reply = new CommentsReply();
            $reply->id = $id;
            $reply->status = 1;
            $reply->created_by = isset(Auth::user()->id) ? Auth::user()->id : '';
            $reply->comment_id = $request->comment_id;
            $reply->name = $request->name;
            $reply->email = $request->email;
            $reply->website = $request->website;
            $reply->content = $request->content;

            if ($reply->save()) {
                // Get the original comment to notify its author
                $originalComment = BlogComments::find($request->comment_id);
                if ($originalComment && !empty($originalComment->email)) {
                    Mail::to($originalComment->email)->queue(new CommentReplyNotification($reply, $originalComment));
                }

                return response()->json(
                    [
                        'success' => true,
                        'data' => ['id' => $id],
                        'message' => 'Comment Reply added.',
                    ],
                    200,
                );
            }
        } catch (Exception $err) {
            return response()->json(
                [
                    'success' => false,
                    'data' => [],
                    'message' => $err->getMessage(),
                ],
                404,
            );
        }
    }

    public function subscribe_newsletter(Request $request) {
        $id = '';
        $news = '';

        // Validate unique email
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|unique:newsletters,email',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => true,
                'data' => [],
                'message' => $validator->errors()->first('email'),
            ], 422);
        }

        try {
            $news = new Newsletter();
            $news->id = $id;
            $news->status = 1;
            $news->created_by = Auth::check() ? Auth::id() : null;
            $news->email = $request->email;

            if ($news->save()) {
                return response()->json([
                    'success' => true,
                    'data' => ['id' => $news->id],
                    'message' => 'Newsletter subscribed.',
                ], 200);
            }
        } catch (Exception $err) {
            return response()->json([
                'success' => true,
                'data' => [],
                'message' => $err->getMessage(),
            ], 500);
        }
    }

    public function fraud()
    {
        $pageName = request()->segment(count(request()->segments()));
        return view('site.fraud', compact('pageName'));
    }

    public function contact_us()
    {
        $pageName = request()->segment(count(request()->segments()));
        return view('site.contactus', compact('pageName'));
    }

    public function thankyou()
    {
        $pageName = request()->segment(count(request()->segments()));
        return view('site.thankyou', compact('pageName'));
    }

    public function faq()
    {
        $pageName = request()->segment(count(request()->segments()));
        return view('site.faq', compact('pageName'));
    }

    public function how_to_buy()
    {
        $pageName = request()->segment(count(request()->segments()));
        return view('site.how_to_buy', compact('pageName'));
    }

    public function auction()
    {
        $pageName = request()->segment(count(request()->segments()));
        return view('site.auction', compact('pageName'));
    }

    public function listings(Request $request)
    {
        $stocksIds = array();
        $pageName = request()->segment(count(request()->segments()));
        $stocks = Stock::with([
            'make', 'model', 'fcountry', 'ffuel', 'ftransmission', 'fstock_action',
        ]);

        if(isset($request->slug) && $request->slug) {
            $deals = Section::where('slug', $request->slug)->first();
            $stocksIds = explode(",", $deals->stocks);
            $stocks = $stocks->whereIn('id', $stocksIds);
        }

        if(isset($request->make) && $request->make) {
            $stocks = $stocks->where('make_id', $request->make);
        }

        if(isset($request->model) && $request->model) {
            $stocks = $stocks->where('model_id', $request->model);
        }

        if (isset($request->yearfrom) && isset($request->yearto)) {
            $stocks = $stocks->whereBetween('manufacture_year', [$request->yearfrom, $request->yearto]);
        }

        if(isset($request->steering) && $request->steering) {
            $stocks = $stocks->where('steering', $request->steering);
        }

        if(isset($request->body) && $request->body) {
            $stocks = $stocks->where('body', $request->body);
        }

        if (isset($request->min_mileage) && isset($request->max_mileage)) {
            $stocks = $stocks->whereBetween('mileage', [$request->min_mileage, $request->max_mileage]);
        } elseif (isset($request->max_mileage)) {
            $stocks = $stocks->where('mileage', '<=', $request->max_mileage);
        } elseif (isset($request->min_mileage)) {
            $stocks = $stocks->where('mileage', '>=', $request->min_mileage);
        }

        // Price filters come from the UI in USD; the stock table stores prices in
        // the configured base currency, so convert before comparing.
        $minPriceUsd = $request->filled('min_price') ? (float) $request->min_price : null;
        $maxPriceUsd = $request->filled('max_price') ? (float) $request->max_price : null;
        if ($minPriceUsd !== null || $maxPriceUsd !== null) {
            $usdRate = getUsdExchangeRate();
            $minPriceBase = $minPriceUsd !== null ? $minPriceUsd * $usdRate : null;
            $maxPriceBase = $maxPriceUsd !== null ? $maxPriceUsd * $usdRate : null;

            if ($minPriceBase !== null && $maxPriceBase !== null) {
                $stocks = $stocks->whereBetween('price', [$minPriceBase, $maxPriceBase]);
            } elseif ($maxPriceBase !== null) {
                $stocks = $stocks->where('price', '<=', $maxPriceBase);
            } else {
                $stocks = $stocks->where('price', '>=', $minPriceBase);
            }
        }

        if (isset($request->keywords) && $request->keywords) {
            $keywords = $request->keywords;
            $stocks = $stocks->where(function($query) use ($keywords) {
                $query->orWhere('transmission', 'like', "%{$keywords}%")
                      ->orWhere('drive', 'like', "%{$keywords}%")
                      ->orWhere('chassis_number', 'like', "%{$keywords}%")
                      ->orWhere('engine_stock', 'like', "%{$keywords}%")
                      ->orWhere('price', 'like', "%{$keywords}%") // You might want to cast this to string if searching for non-string fields
                      ->orWhere('mileage', 'like', "%{$keywords}%")
                      ->orWhere('weight', 'like', "%{$keywords}%")
                      ->orWhere('seats', 'like', "%{$keywords}%")
                      ->orWhere('doors', 'like', "%{$keywords}%");
            });
        }

        $totalCount = $stocks->count();
        $stocks = $stocks->orderBy('created_at', 'desc')->orderBy('id', 'desc')->paginate(10);
        // $stocks = $stocks->orderBy('created_at', 'desc')->get();
        return view('site.listings', compact('stocks', 'pageName', 'totalCount'));
    }

    public function details($id)
    {
        $pageName = request()->segment(count(request()->segments()));
        $data = Stock::with([
            'make', 'model', 'package', 'fcountry', 'fcolor',
            'ffuel', 'fsteering', 'ftransmission', 'fdrive', 'fstock_action',
        ])->findorfail($id);
        $standard_features = isset($data->standard_features) ? json_decode($data->standard_features) : [];
        return view('site.details', compact('data', 'standard_features', 'pageName'));
    }

    public function submit_request(Request $request) {
         // Validate the incoming request
         $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:40',
            'email' => 'required|string|email|max:40',
            'phone' => 'required|string|max:25|regex:/^\+?[0-9]{6,25}$/',
            'make' => 'nullable|string|max:70',
            'model' => 'nullable|string|max:70',
            'package' => 'nullable|string|max:70',
            'message' => 'required|string|max:500',
            'g-recaptcha-response' => 'required|captcha',
        ], [
            'phone.regex' => 'Please enter a valid phone number.',
            'g-recaptcha-response.required' => 'Please complete the CAPTCHA.',
            'g-recaptcha-response.captcha' => 'Invalid CAPTCHA response. Try again.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

         // Create a new instance of the model
        $contactForm = new ContactForm();

        // Set the values for the attributes
        $contactForm->name = $request->input('name');
        $contactForm->email = $request->input('email');
        $contactForm->phone = $request->input('phone');
        $contactForm->make_id = $request->input('make');
        $contactForm->model_id = $request->input('model');
        $contactForm->package_id = $request->input('package');
        $contactForm->message = $request->input('message');

        // Save the data to the database
        if($contactForm->save()) {
            // 1. Send Email
            $mails = $features = config('global.contact_mails');

            foreach ($mails as $mail) {
                Mail::to($mail)->send(new ContactRequestMail($contactForm->toArray()));
            }

            // 2. Send WhatsApp messages to multiple numbers
            $sid = env('TWILIO_SID');
            $token = env('TWILIO_AUTH_TOKEN');
            $twilio = new Client($sid, $token);

            $from = env('TWILIO_WHATSAPP_FROM');
            $toNumbers = explode(',', env('WHATSAPP_TO_NUMBERS'));

            $message = "🟢 *New Contact Request " . date('d-M-Y H:i:s') . "*\n\n"
                            . "*Name:* {$request->input('name')}\n"
                            . "*Email:* {$request->input('email')}\n"
                            . "*Phone#:* {$request->input('phone')}\n"
                            . "*Make:* {$request->input('make')}\n"
                            . "*Model:* {$request->input('model')}\n"
                            . "*Package:* {$request->input('package')}\n"
                            . "*Message:* {$request->input('message')}";

            foreach ($toNumbers as $to) {
                // $twilio->messages->create(trim($to), [
                //     "from" => $from,
                //     "body" => $message
                // ]);
                $twilio->messages->create(
                    trim($to),
                    [
                        "from" => $from,
                        "contentSid" => "HX3e09cf9a056d1d72ce2de474efa5f68f", // After approval, you'll get this or use content variables
                        "contentVariables" => json_encode([
                            "1" => date('d-M-Y H:i:s'),
                            "2" => $request->input('name'),
                            "3" => $request->input('email'),
                            "4" => $request->input('phone'),
                            "5" => $request->input('make'),
                            "6" => $request->input('model'),
                            "7" => $request->input('package'),
                            "8" => $request->input('message'),
                        ]),
                    ]
                );
            }

            return response()->json([
                'success' => true,
                'message' => 'Request submitted successfully!',
                'data' => $contactForm,
            ], 200);
        }

        return response()->json([
            'success' => false,
            'message' => 'Request not submitted!',
            'data' => $contactForm,
        ], 400);
    }

    public function quote_requests(Request $request) {
        // Validate the incoming request
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:50',
            'email' => 'required|string|email|max:50',
            'phone' => 'required|string|max:25|regex:/^\+?[0-9]{6,25}$/',
            'destination_country' => ['required', 'string', Rule::in(config('global.countries', []))],
            'destination_port' => 'required|string|max:50',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:30',
            'comments' => 'required|string|max:500',
            'g-recaptcha-response' => 'required|captcha',
        ], [
            'phone.regex' => 'Please enter a valid phone number.',
            'destination_country.in' => 'Please select a valid destination country.',
            'g-recaptcha-response.required' => 'Please complete the CAPTCHA.',
            'g-recaptcha-response.captcha' => 'Invalid CAPTCHA response. Try again.',
        ]);

       if ($validator->fails()) {
            return response()->json([
               'success' => false,
               'errors' => $validator->errors(),
           ], 422);
       }

        // Create a new instance of the model
       $contactForm = new Lead();

       // Set the values for the attributes
       $contactForm->name = $request->input('name');
       $contactForm->email = $request->input('email');
       $contactForm->phone = $request->input('phone');
       $contactForm->destination_country = $request->input('destination_country');
       $contactForm->destination_port = $request->input('destination_port');
       $contactForm->address = $request->input('address');
       $contactForm->city = $request->input('city');
       $contactForm->comments = $request->input('comments');

       // Save the data to the database
       if($contactForm->save()) {
           // 1. Send Email
           $mails = $features = config('global.lead_mails');

            foreach ($mails as $mail) {
                Mail::to($mail)->send(new LeadRequestMail($contactForm->toArray()));
            }

            // 2. Send WhatsApp messages to multiple numbers
            $sid = env('TWILIO_SID');
            $token = env('TWILIO_AUTH_TOKEN');
            $twilio = new Client($sid, $token);

            $from = env('TWILIO_WHATSAPP_FROM');
            $toNumbers = explode(',', env('WHATSAPP_TO_NUMBERS'));

            $message = "🟢 *New Lead Request " . date('d-M-Y H:i:s') . "*\n\n"
                            . "*Name:* {$request->input('name')}\n"
                            . "*Email:* {$request->input('email')}\n"
                            . "*Phone#:* {$request->input('phone')}\n"
                            . "*Destination_country:* {$request->input('destination_country')}\n"
                            . "*Destination_port:* {$request->input('destination_port')}\n"
                            . "*Address:* {$request->input('address')}\n"
                            . "*City:* {$request->input('city')}\n"
                            . "*Message:* {$request->input('comments')}";

            foreach ($toNumbers as $to) {
                // $twilio->messages->create(trim($to), [
                //     "from" => $from,
                //     "body" => $message
                // ]);
                $twilio->messages->create(
                    trim($to),
                    [
                        'from' => $from,
                        'contentSid' => 'HXcef99281a289f2d7d84b93fa9e19afdd', // Found in Twilio Console after template is approved
                        'contentVariables' => json_encode([
                            "1" => date('d-M-Y H:i:s'),
                            "2" => $request->input('name'),
                            "3" => $request->input('email'),
                            "4" => $request->input('phone'),
                            "5" => $request->input('destination_country'),
                            "6" => $request->input('destination_port'),
                            "7" => $request->input('address'),
                            "8" => $request->input('city'),
                            "9" => $request->input('comments'),
                        ]),
                    ]
                );
            }

            return response()->json([
               'success' => true,
               'message' => 'Request submitted successfully!',
               'data' => $contactForm,
           ], 200);
       }

       return response()->json([
           'success' => false,
           'message' => 'Request not submitted!',
           'data' => $contactForm,
       ], 400);
   }
}
