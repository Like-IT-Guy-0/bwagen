<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Stock;
use App\Models\FieldSlug;
use App\Models\Make;
use App\Models\Package;
use App\Models\VModel;
use App\Models\Section;
use App\Models\User;
use App\Http\Requests\StockRequest;
use App\Models\Role;
use Hash, File, Auth;
use Intervention\Image\Facades\Image;

class StockController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:stock-list', ['only' => ['index']]);
        $this->middleware('permission:stock-show', ['only' => ['show']]);
        $this->middleware('permission:stock-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:stock-edit', ['only' => ['edit']]);
        $this->middleware('permission:stock-delete', ['only' => ['destroy']]);
    }

    protected function year() {
        $years = [];
        for ($year = 1980; $year <= 2099; $year++) {
            $years[] = (string) $year;
        }

        return $years;
    }

    public function index()
    {
        $data = Stock::OrderBy('created_at', 'DESC')->get();
        $categories = Section::select('id', 'name')->get();
        $stock_actions = FieldSlug::select('id', 'field', 'value')->where('field', 'stock_action')->get();
        return view('stock.index', compact('data', 'categories', 'stock_actions'))->with('i', (request()->input('page', 1) - 1) * 5);
    }

    public function create()
    {
        $years = $this->year();
        $countries = FieldSlug::select('id', 'field', 'value')->where('field', 'country')->get();
        // $categories = FieldSlug::select('id', 'field', 'value')->where('field', 'category')->get();
        $categories = Section::select('id', 'name')->get();
        $colors = FieldSlug::select('id', 'field', 'value')->where('field', 'color')->get();
        $steerings = FieldSlug::select('id', 'field', 'value')->where('field', 'steering')->get();
        $transmissions = FieldSlug::select('id', 'field', 'value')->where('field', 'transmission')->get();
        $drives = FieldSlug::select('id', 'field', 'value')->where('field', 'drive')->get();
        $fuels = FieldSlug::select('id', 'field', 'value')->where('field', 'fuel')->get();
        $bodies = FieldSlug::select('id', 'field', 'value')->where('field', 'body')->get();
        $stock_actions = FieldSlug::select('id', 'field', 'value')->where('field', 'stock_action')->get();
        $makes = Make::select('id', 'name')->get();
        return view('stock.create', compact('years', 'countries', 'categories', 'makes','bodies',
        'colors', 'steerings', 'transmissions', 'drives', 'stock_actions', 'fuels'));
    }

    public function imageUpload(Request $request)
    {
        if ($request->hasFile('file')) {
            $image = $request->file('file');

            // Generate filename using the custom php_crypt() helper
            $extension = $image->getClientOriginalExtension();
            $filename = php_crypt($image) . '.' . $extension;

            // Ensure the directory exists
            $directoryPath = public_path('uploads/stock/images/');
            if (!file_exists($directoryPath)) {
                mkdir($directoryPath, 0755, true);
            }

            // Compress and save the image
            try {
                $imagePath = str_replace('\\', '/', $directoryPath . $filename);
                $img = Image::make($image->getRealPath());
                $img->resize(680, null, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                })->save($imagePath, 65); // Save with 65% quality

                return response()->json(['fileName' => $filename], 200);
            } catch (\Exception $e) {
                return response()->json(['error' => 'Error processing image: ' . $e->getMessage()], 500);
            }
        }

        return response()->json(['error' => 'No file provided.'], 400);
    }

    public function store(StockRequest $request)
    {
        $id = '';
        $client = '';

        try {
            if ($request->id != '') {
                $client = Stock::findorFail($request->id);
                $id = $client->id;
                $client->updated_by = Auth::user()->id;
            } else {
                $client = new Stock();
                $client->id = $id;
                $client->status = 1;
                $client->created_by = Auth::user()->id;
            }
            // Extracting variables from the request
            $country = $request->country;
            $category = $request->category;
            $make_id = $request->make_id;
            $model_id = $request->model_id;
            $package_id = $request->package_id;
            $color = $request->color;
            $fuel = $request->fuel;
            $registration_month = $request->registration_month;
            $registration_year = $request->registration_year;
            $manufacture_month = $request->manufacture_month;
            $manufacture_year = $request->manufacture_year;
            $steering = $request->steering;
            $transmission = $request->transmission;
            $drive = $request->drive;
            $chassis_number = $request->chassis_number;
            $body = $request->body;
            $price = $request->price;
            $mileage = $request->mileage;
            $engine_stock = $request->engine_stock;
            $weight = $request->weight;
            $seats = $request->seats;
            $doors = $request->doors;
            $stock_action = $request->stock_action;
            $standard_features = isset($request->standard_features) ? json_encode($request->standard_features) : "";

            // Assigning variables to the $client object
            $client->country = $country;
            $client->category = $request->category ? is_string($category) ? $category : implode(",", $request->category) : "";
            $client->make_id = $make_id;
            $client->model_id = $model_id;
            $client->package_id = $package_id;
            $client->color = $color;
            $client->fuel = $fuel;
            $client->registration_month = $registration_month;
            $client->registration_year = $registration_year;
            $client->manufacture_month = $manufacture_month;
            $client->manufacture_year = $manufacture_year;
            $client->steering = $steering;
            $client->transmission = $transmission;
            $client->drive = $drive;
            $client->chassis_number = $chassis_number;
            $client->price = $price;
            $client->mileage = $mileage;
            $client->engine_stock = $engine_stock;
            $client->weight = $weight;
            $client->seats = $seats;
            $client->doors = $doors;
            $client->stock_action = $stock_action;
            $client->standard_features = $standard_features;
            $client->body = $body;

            if ($request->has('images')) {
                // Retrieve the 'images' field from the request
                $images = $request->input('images');

                if (is_string($images)) {
                    $images = explode(',', $images);
                }

                // Process the images
                $images = array_map(function ($image) {
                    $image = str_replace('"','',$image);
                    $image = str_replace('[','',$image);
                    $image = str_replace(']','',$image);
                    $filename = $image;

                    return trim($filename, ' "'); // Trim spaces and double quotes
                }, $images);

                // Save the processed images as JSON
                $client->images = json_encode($images);
            }

            if ($request->hasFile('title_image')) {
                $image = $request->file('title_image');
                $filename = 'title_' . time() . '_' . rand(6,6) . '_' . preg_replace('/[^A-Za-z0-9_\-\.]/', '_', trim($image->getClientOriginalName()));

                // Compress and save the image
                $imagePath = public_path('uploads/stock/images/' . $filename);
                $img = Image::make($image->getRealPath());
                $img->resize(680, null, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                })->save($imagePath, 65); // Save with 65% quality
                $client->title_image = $filename;
            }

            if ($client->save()) {
                if($request->category) {
                    foreach ($request->category as $key => $value) {
                        $sec = Section::where('id', $value)->first();
                        if($sec->stocks && $client->id) {
                            if (strpos($sec->stocks, $client->id) === false) {
                                $sec->stocks = $sec->stocks . ",".$client->id;
                            }
                        } else {
                            if($client->id) {
                                $sec->stocks = $client->id;
                            }
                        }
                        $sec->save();
                    }
                }
                $request->category = $request->category ? $request->category : ["5c3fee53-c994-4bc1-b6be-738f5c000000","5c3fee53-c994-4bc1-b6be-738f5c000000"];
                $clients = Section::whereNotIn('id', $request->category)->get();
                foreach ($clients as $key => $value) {
                    $client = Section::where('id', $value->id)->first();
                    $tmp = str_replace(",".$id, "", $client->stocks);
                    $tmp = str_replace($id.",", "", $tmp);
                    $tmp = str_replace($id, "", $tmp);
                    $client->stocks = $tmp;
                    $client->save();
                }

                return response()->json(
                    [
                        'success' => true,
                        'data' => ['id' => $id],
                        'message' => 'Stock saved.',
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

    public function show(Request $request)
    {
        $data = Stock::findorFail($request->id);
        if($data->standard_features) {
            $data->standard_features = json_decode($data->standard_features);
        } else {
            $data->standard_features = [];
        }

        $years = $this->year();
        $countries = FieldSlug::select('id', 'field', 'value')->where('field', 'country')->get();
        // $categories = FieldSlug::select('id', 'field', 'value')->where('field', 'category')->get();
        $categories = Section::select('id', 'name')->get();
        $colors = FieldSlug::select('id', 'field', 'value')->where('field', 'color')->get();
        $steerings = FieldSlug::select('id', 'field', 'value')->where('field', 'steering')->get();
        $transmissions = FieldSlug::select('id', 'field', 'value')->where('field', 'transmission')->get();
        $drives = FieldSlug::select('id', 'field', 'value')->where('field', 'drive')->get();
        $fuels = FieldSlug::select('id', 'field', 'value')->where('field', 'fuel')->get();
        $stock_actions = FieldSlug::select('id', 'field', 'value')->where('field', 'stock_action')->get();
        $makes = Make::select('id', 'name')->get();
        $packages = Package::select('id', 'model_id', 'name')->get();
        $models = VModel::select('id', 'make_id', 'name')->get();
        $bodies = FieldSlug::select('id', 'field', 'value')->where('field', 'body')->get();

        return view('stock.show', compact('years', 'countries', 'categories', 'makes','bodies',
        'colors', 'steerings', 'transmissions', 'drives', 'stock_actions', 'fuels', 'data', 'packages', 'models'));
    }

    public function edit(Request $request)
    {
        $data = Stock::findorFail($request->id);
        if($data->standard_features) {
            $data->standard_features = json_decode($data->standard_features);
        } else {
            $data->standard_features = [];
        }

        $years = $this->year();
        $countries = FieldSlug::select('id', 'field', 'value')->where('field', 'country')->get();
        // $categories = FieldSlug::select('id', 'field', 'value')->where('field', 'category')->get();
        $categories = Section::select('id', 'name')->get();
        $colors = FieldSlug::select('id', 'field', 'value')->where('field', 'color')->get();
        $steerings = FieldSlug::select('id', 'field', 'value')->where('field', 'steering')->get();
        $transmissions = FieldSlug::select('id', 'field', 'value')->where('field', 'transmission')->get();
        $drives = FieldSlug::select('id', 'field', 'value')->where('field', 'drive')->get();
        $fuels = FieldSlug::select('id', 'field', 'value')->where('field', 'fuel')->get();
        $stock_actions = FieldSlug::select('id', 'field', 'value')->where('field', 'stock_action')->get();
        $bodies = FieldSlug::select('id', 'field', 'value')->where('field', 'body')->get();
        $makes = Make::select('id', 'name')->get();
        $packages = Package::select('id', 'model_id', 'name')->get();
        $models = VModel::select('id', 'make_id', 'name')->get();

        return view('stock.create', compact('years', 'countries', 'categories', 'makes', 'bodies',
        'colors', 'steerings', 'transmissions', 'drives', 'stock_actions', 'fuels', 'data', 'packages', 'models'));
    }

    function removeImage(Request $request)
    {
        // Validate the request
        $request->validate([
            'fileName' => 'required|string',
            'id' => 'required|string|exists:stocks,id',
        ]);

        // Fetch the stock record
        $data = Stock::findOrFail($request->id);

        // Split images and clean each element
        $images = explode(",", $data->images);
        $images = array_map(function ($item) {
            $item = str_replace('"','',$item);
            $item = str_replace('[','',$item);
            $item = str_replace(']','',$item);
            return trim($item, ' "'); // Trim spaces and double quotes
        }, $images);

        $fileName = $request->fileName;

        // Check if the file exists in the array
        if (in_array($fileName, $images)) {
            $filePath = public_path('uploads/stock/images/' . $fileName);

            // Check and delete the file
            if (file_exists($filePath)) {
                unlink($filePath); // Delete the file
            }

            // Remove the file name from the images array
            $key = array_search($fileName, $images);
            if ($key !== false) {
                unset($images[$key]);

                // Ensure array is cleaned and re-indexed
                $cleanedImages = array_values($images);

                // Update the database as a valid JSON string
                $data->images = json_encode($cleanedImages); // Save as valid JSON
                $data->save();

                return response()->json(['success' => true]);
            }
        }

        // File not found or already removed
        return response()->json(['success' => false, 'message' => 'File not found in stock images.']);
    }

    public function destroy($id)
    {
        $data = Stock::findorFail($id);
        $images = explode(",", $data->images);
        $title_image = $data->title_image;

        if ($data->delete()) {
            foreach($images as $fileName) {
                $fileName = clean_string($fileName);
                $filePath = public_path('uploads/stock/images/'.$fileName); // or any path to the file
                // if (file_exists($filePath)) {
                //     unlink($filePath); // Delete the file
                // }
                if (!empty($filePath) && file_exists($filePath)) {
                    unlink($filePath); // Delete the file
                }
            }

            $filePath = public_path('uploads/stock/images/'.$title_image); // or any path to the file
            // if (file_exists($filePath)) {
            //     unlink($filePath); // Delete the file
            // }
            if (!empty($filePath) && file_exists($filePath)) {
                unlink($filePath); // Delete the file
            }

            return response()->json(
                [
                    'success' => true,
                    'message' => 'Stock Deleted Successfully',
                ],
                200,
            );
        }

        return response()->json(
            [
                'success' => false,
                'data' => [],
                'message' => 'Opps! something went wrong try again.',
            ],
            404,
        );
    }

    public function updateCategories(Request $request) {
        try {
            $id = $request->id;
            $client = Stock::findorFail($request->id);
            $client->category = $request->categories ? is_string($request->categories) ? $request->categories : implode(",", $request->categories) : "";
            $client->stock_action = $request->stock_action ? $request->stock_action : "";

            if ($client->save()) {
                if($request->categories) {
                    foreach ($request->categories as $key => $value) {
                        $client = Section::where('id', $value)->first();

                        if($client->stocks) {
                            if (strpos($client->stocks, $id) === false) {
                                $client->stocks = $client->stocks . ",".$id;
                            }
                        } else {
                            $client->stocks = $id;
                        }
                        $client->save();
                    }
                }
                $request->categories = $request->categories ? $request->categories : ["5c3fee53-c994-4bc1-b6be-738f5c000000"];

                $clients = Section::whereNotIn('id', $request->categories)->get();
                foreach ($clients as $key => $value) {
                    $client = Section::where('id', $value->id)->first();
                    $tmp = str_replace(",".$id, "", $client->stocks);
                    $tmp = str_replace($id.",", "", $tmp);
                    $tmp = str_replace($id, "", $tmp);
                    $client->stocks = $tmp;
                    $client->save();
                }

                return response()->json(
                    [
                        'success' => true,
                        'data' => ['id' => $id],
                        'message' => 'Categories saved.',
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
}
