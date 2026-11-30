@extends('layouts.app')

@push('page-styles')
    <style>
        .section-header {
            font-weight: bold;
            margin-top: 20px;
        }

        .section {
            border: 1px solid #ccc;
            padding: 20px;
            margin-top: 10px;
        }

        .select2-container {
            width: 100% !important
        }
    </style>
@endpush

@section('content')
    <section class="content-header p-0">
        <div class="container-fluid p-0">
            <div class="row mb-5">
                <div class="col-sm-8">
                    <h1 class="breadcrumb-title">Stock Setup</h1>
                </div>

                <div class="col-4 pull-right text-right">
                    <a class="btn btn-danger" href="{{ url('field/create') }}"> Add Fields</a>
                    <a class="btn btn-info" href="{{ url('stock') }}"> Back</a>
                </div>

                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item">{{ isset($data->id) ? 'Edit' : 'Add' }} Stock</li>
                        <li class="breadcrumb-item active">Stock</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <form acti on=""
 class="section_form_css" id="stock_form">
        <input type="hidden" name="id" id="id" value="{{ isset($data->id) ? $data->id : '' }}">
        <div class="container" style="margin: 0;padding: 0;">
            <div class="card">
                <div class="card-header">Basic Information</div>
                <div class="row card-body">
                    <div class="col-md-12">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="row">
                                    <div class="col-md-12 mt-3">
                                        <div class="form-group">
                                            <strong for="country" class="form-label">Country</strong>
                                            <select id="country" name="country" class="form-control select2bs4"
                                                style="width: 100%;">
                                                <option value="">Select Country</option>
                                                @foreach ($countries as $value)
                                                    <option value="{{ $value->id }}"
                                                        {{ isset($data->country) ? ($data->country == $value->id ? 'selected' : '') : '' }}>
                                                        {{ ucwords($value->value) }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-12 mt-3">
                                        <div class="form-group">
                                            <strong for="category" class="form-label">Category</strong>
                                            <select id="category" name="category[]" class="form-control select2bs4"
                                                style="width: 100%;" multiple>
                                                <option value="">Select</option>
                                                @foreach ($categories as $value)
                                                    <option value="{{ $value->id }}"
                                                        {{ isset($data->category) ? (str_contains($data->category, $value->id) === true ? 'selected' : '') : '' }}>
                                                        {{ ucwords($value->name) }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-12 mt-3">
                                        <div class="form-group">
                                            <strong for="make_id" class="form-label">Make</strong>
                                            <select id="make_id" name="make_id" class="form-control select2bs4"
                                                style="width: 100%;">
                                                <option value="">Select</option>
                                                @foreach ($makes as $value)
                                                    <option value="{{ $value->id }}"
                                                        {{ isset($data->make_id) ? ($data->make_id == $value->id ? 'selected' : '') : '' }}>
                                                        {{ ucwords($value->name) }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-12 mt-3">
                                        <div class="form-group">
                                            <strong for="model_id" class="form-label">Model</strong>
                                            <select id="model_id" name="model_id" class="form-control select2bs4"
                                                style="width: 100%;">
                                                <option value="">Select Make First</option>
                                                @isset($data->model_id)
                                                    @isset($models)
                                                        @foreach ($models as $value)
                                                            @if ($data->make_id == $value->make_id)
                                                                <option value="{{ $value->id }}"
                                                                    @isset($data->model_id) {{ $data->model_id == $value->id ? 'selected' : '' }} @endisset>
                                                                    {{ $value->name }}</option>
                                                            @endif
                                                        @endforeach
                                                    @endisset
                                                @endisset
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-12 mt-3">
                                        <div class="form-group">
                                            <strong for="package_id" class="form-label">Package</strong>
                                            <select id="package_id" name="package_id" class="form-control select2bs4"
                                                style="width: 100%;">
                                                <option value="">Select Model First</option>
                                                @isset($data->package_id)
                                                    @isset($packages)
                                                        @foreach ($packages as $value)
                                                            @if ($data->model_id == $value->model_id)
                                                                <option value="{{ $value->id }}"
                                                                    @isset($data->package_id) {{ $data->package_id == $value->id ? 'selected' : '' }} @endisset>
                                                                    {{ $value->name }}</option>
                                                            @endif
                                                        @endforeach
                                                    @endisset
                                                @endisset
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-12 mt-3">
                                        <div class="form-group">
                                            <strong for="color" class="form-label">Color</strong>
                                            <select id="color" name="color" class="form-control select2bs4"
                                                style="width: 100%;">
                                                <option value="">Select</option>
                                                @foreach ($colors as $value)
                                                    <option value="{{ $value->id }}"
                                                        {{ isset($data->color) ? ($data->color == $value->id ? 'selected' : '') : '' }}>
                                                        {{ ucwords($value->value) }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-12 mt-3">
                                        <div class="form-group">
                                            <strong for="fuel" class="form-label">Fuel</strong>
                                            <select id="fuel" name="fuel" class="form-control select2bs4"
                                                style="width: 100%;">
                                                <option value="">Select</option>
                                                @foreach ($fuels as $value)
                                                    <option value="{{ $value->id }}"
                                                        {{ isset($data->fuel) ? ($data->fuel == $value->id ? 'selected' : '') : '' }}>
                                                        {{ ucwords($value->value) }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="row">
                                    <div class="col-md-12 mt-3">
                                        <div class="form-group">
                                            <strong for="registration_month">Registration Month:</strong>
                                            <select id="registration_month" name="registration_month"
                                                class="form-control select2bs4" style="width: 100%;">
                                                <option value="">Select</option>
                                                @foreach (config('global.months') as $month)
                                                    <option value="{{ $month }}"
                                                        {{ isset($data->registration_month) ? (strtolower($data->registration_month) == strtolower($month) ? 'selected' : '') : '' }}>
                                                        {{ $month }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-12 mt-3">
                                        <div class="form-group">
                                            <strong for="registration_year">Registration Year:</strong>
                                            <select id="registration_year" name="registration_year"
                                                class="form-select select2bs4" style="width: 100%; margin-top: 5px;">
                                                <option value="">Select</option>
                                                @foreach ($years as $year)
                                                    <option value="{{ $year }}"
                                                        {{ isset($data->registration_year) ? ($data->registration_year == $year ? 'selected' : '') : '' }}>
                                                        {{ $year }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-12 mt-3">
                                        <div class="form-group">
                                            <strong for="manufacture_month">Manufacture Month:</strong>
                                            <select id="manufacture_month" name="manufacture_month"
                                                class="form-select select2bs4" style="width: 100%;">
                                                <option value="">Select</option>
                                                @foreach (config('global.months') as $month)
                                                    <option value="{{ $month }}"
                                                        {{ isset($data->manufacture_month) ? (strtolower($data->manufacture_month) == strtolower($month) ? 'selected' : '') : '' }}>
                                                        {{ $month }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-12 mt-3">
                                        <div class="form-group">
                                            <strong for="manufacture_year">Manufacture Year:</strong>
                                            <select id="manufacture_year" name="manufacture_year"
                                                class="form-select select2bs4" style="width: 100%; margin-top: 5px;">
                                                <option value="">Select</option>
                                                @foreach ($years as $year)
                                                    <option value="{{ $year }}"
                                                        {{ isset($data->manufacture_year) ? ($data->manufacture_year == $year ? 'selected' : '') : '' }}>
                                                        {{ $year }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-12 mt-3">
                                        <div class="form-group">
                                            <strong for="steering">Steering:</strong>
                                            <select id="steering" name="steering" class="form-select select2bs4"
                                                style="width: 100%;">
                                                <option value="">Select</option>
                                                @foreach ($steerings as $value)
                                                    <option value="{{ $value->id }}"
                                                        {{ isset($data->steering) ? ($data->steering == $value->id ? 'selected' : '') : '' }}>
                                                        {{ ucwords($value->value) }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-12 mt-3">
                                        <div class="form-group">
                                            <strong for="transmission">Transmission:</strong>
                                            <select id="transmission" name="transmission" class="form-select select2bs4"
                                                style="width: 100%;">
                                                <option value="">Select</option>
                                                @foreach ($transmissions as $value)
                                                    <option value="{{ $value->id }}"
                                                        {{ isset($data->transmission) ? ($data->transmission == $value->id ? 'selected' : '') : '' }}>
                                                        {{ ucwords($value->value) }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-12 mt-3">
                                        <div class="form-group">
                                            <strong for="drive">Drive:</strong>
                                            <select id="drive" name="drive" class="form-select select2bs4"
                                                style="width: 100%;">
                                                <option value="">Select</option>
                                                @foreach ($drives as $value)
                                                    <option value="{{ $value->id }}"
                                                        {{ isset($data->drive) ? ($data->drive == $value->id ? 'selected' : '') : '' }}>
                                                        {{ ucwords($value->value) }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Other Information -->
            <div class="card">
                <div class="card-header">Other Information</div>
                <div class="row card-body">
                    <div class="col-md-6">
                        <div class="row mt-3">
                            <div class="col-md-12">
                                <label for="chassis_number" class="form-label">Chassis</label>
                                <input type="text" id="chassis_number" name="chassis_number" class="form-control"
                                    placeholder="Enter Chassis" style="width: 100%;"
                                    value="@isset($data->chassis_number){{ $data->chassis_number }}@endisset"
                                    required>
                            </div>

                            <div class="col-md-12">
                                <label for="price" class="form-label">Price (PKR)</label>
                                <input type="text" id="price" name="price" class="form-control digit-only"
                                    placeholder="Enter Price" style="width: 100%;"
                                    value="@isset($data->price){{ $data->price }}@endisset" required>
                            </div>

                            <div class="col-md-12">
                                <label for="mileage" class="form-label">Mileage (km)</label>
                                <input type="text" id="mileage" name="mileage" class="form-control digit-only"
                                    placeholder="Enter Mileage" style="width: 100%;"
                                    value="@isset($data->mileage){{ $data->mileage }}@endisset" required>
                            </div>

                            <div class="col-md-12">
                                <label for="engine_stock" class="form-label">Engine Size (cc)</label>
                                <input type="text" id="engine_stock" name="engine_stock"
                                    class="form-control digit-only" placeholder="Enter Engine Size" style="width: 100%;"
                                    value="@isset($data->engine_stock){{ $data->engine_stock }}@endisset"
                                    required>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="row mt-3">
                            <div class="col-md-12">
                                <label for="weight" class="form-label">Weight (kg)</label>
                                <input type="text" id="weight" name="weight" class="form-control digit-dot-only"
                                    placeholder="Enter Weight" style="width: 100%;"
                                    value="@isset($data->weight){{ $data->weight }}@endisset" required>
                            </div>

                            <div class="col-md-12">
                                <label for="seats" class="form-label">Seats</label>
                                <input type="text" id="seats" name="seats" class="form-control digit-only"
                                    placeholder="Enter Seats" style="width: 100%;"
                                    value="@isset($data->seats){{ $data->seats }}@endisset" required>
                            </div>

                            <div class="col-md-12">
                                <label for="doors" class="form-label">Doors</label>
                                <input type="text" id="doors" name="doors" class="form-control digit-only"
                                    placeholder="Enter Mileage" style="width: 100%;"
                                    value="@isset($data->doors){{ $data->doors }}@endisset" required>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group">
                                    <strong for="stock_action">Stock Action</strong>
                                    <select id="stock_action" name="stock_action" class="form-select select2bs4"
                                        style="width: 100%;">
                                        <option value="">Select</option>
                                        @foreach ($stock_actions as $value)
                                            <option value="{{ $value->id }}"
                                                {{ isset($data->stock_action) ? ($data->stock_action == $value->id ? 'selected' : '') : '' }}>
                                                {{ ucwords($value->value) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group">
                                    <strong for="body">Body</strong>
                                    <select id="body" name="body" class="form-select select2bs4"
                                        style="width: 100%;">
                                        <option value="">Select</option>
                                        @foreach ($bodies as $value)
                                            <option value="{{ $value->id }}"
                                                {{ isset($data->body) ? ($data->body == $value->id ? 'selected' : '') : '' }}>
                                                {{ ucwords($value->value) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Title Image Uploaded -->
            <div class="card">
                <div class="card-header">Title Image</div>
                <div class="card-body">
                    @if (isset($data->title_image) && $data->title_image)
                        <img src="{{ asset('uploads/stock/images/' . $data->title_image) }}"
                            alt="{{ $data->title_image }}">
                    @endif
                </div>
            </div>

            <!-- Title Image Upload -->
            <div class="card">
                <div class="card-header">Title Image</div>
                <div class="card-body">
                    <input type="file" name="title_image" id="title_image" {{ !isset($data) ? "required" : '' }} >
                    <small>Upload image</small>
                </div>
            </div>

            <!-- Image Upload -->
            <div class="card">
                <div class="card-header">Images</div>
                <div class="card-body">
                    <div id="image-dropzone" class="dropzone"></div>
                    <small>Upload multiple images</small>
                </div>
            </div>

            <!-- Standard Features -->
            <div class="card">
                <div class="card-header">Standard Features</div>

                <div class="row card-body">
                    <div class="col-md-12">
                        <div class="row mb-3">
                            <div class="col-md-12 d-flex">
                                <div class="form-group">
                                    <div class="custom-control custom-switch">
                                        <input type="checkbox" class="custom-control-input" id="checkAll" onClick="mark_all()">
                                        <label class="custom-control-label" for="checkAll">Check All</label>
                                    </div>
                                </div>

                                <div class="form-group ml-3">
                                    <div class="custom-control custom-switch">
                                        <input type="checkbox" class="custom-control-input" id="uncheckAll" onClick="unmark_all()">
                                        <label class="custom-control-label" for="uncheckAll">Uncheck All</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="row">
                            @foreach (config('global.features') as $key => $feature)
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <div
                                            class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                            <input class="custom-control-input" type="checkbox"
                                                id="md_checkbox_<?php echo $key; ?>" value="{{ $key }}"
                                                name="standard_features[]"
                                                {{ isset($data->standard_features) ? (in_array($key, $data->standard_features) ? 'Checked' : '') : '' }}>
                                            <label class="custom-control-label"
                                                for="md_checkbox_<?php echo $key; ?>">{{ $feature }}</label>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="col-xs-12 col-sm-12 col-md-12 text-left">
                <button type="submit" class="btn btn-primary">Submit</button>
            </div>
        </div>
    </form>
@endsection

@push('page-scripts')
    <script>
        function mark_all() {
            $(':checkbox').each(function() {
                if($(this).attr('id') == "uncheckAll") {
                    this.checked = false;
                }
                else {
                    this.checked = true;
                }

            });
        }

        function unmark_all() {
            $(':checkbox').each(function() {
                if($(this).attr('id') == "uncheckAll") {
                    this.checked = true;
                }
                else {
                    this.checked = false;
                }
            });
        }

        function removeFileFromServer(fileName) {
            if ($("#id").val()) {
                // Make an AJAX request to the server to remove the file
                $.ajax({
                    url: "{{ route('image.delete') }}", // Your backend route for deleting the image
                    method: 'POST',
                    data: {
                        id: $("#id").val(),
                        fileName: fileName,
                        _token: "{{ csrf_token() }}" // CSRF token for protection
                    },
                    success: function(response) {
                        successSweetAlert('File removed successfully');
                        console.log('File removed successfully:', response);
                    },
                    error: function(xhr, status, error) {
                        somethingWentWrongSweetAlert('Error removing file');
                        console.error('Error removing file:', error);
                    }
                });
            }
        }

        Dropzone.autoDiscover = false; // Prevent Dropzone from auto-discovering

        // Initialize Dropzone
        var uploadedImages = []; // To store uploaded image names for form submission
        var dropzone = new Dropzone("#image-dropzone", {
            url: "{{ route('image.upload') }}", // Temporary route (backend process explained below)
            paramName: "file", // The name that will be used to transfer the file
            maxFilesize: 30, // Maximum file size in MB
            acceptedFiles: "image/*", // Accept images only
            addRemoveLinks: true,
            autoProcessQueue: false, // Disable auto-upload to control with form submission
            parallelUploads: 30, // Handle multiple uploads
            headers: {
                'X-CSRF-TOKEN': "{{ csrf_token() }}" // CSRF protection
            },
            init: function() {
                var myDropzone = this;

                // If editing, load existing images
                @if (isset($data->images))
                    let existingImages = {!! json_encode($data->images) !!};
                    existingImages = existingImages.replace(/\"/g, "").split(',');
                    existingImages.forEach(image => {
                        if (image && image != "null") {
                            image = image.replace(/[\[\]\\]/g, '');
                            image = image.replace(' ', '');
                            let mockFile = {
                                name: image,
                                size: 1
                            };
                            myDropzone.emit("addedfile", mockFile);
                            myDropzone.emit("thumbnail", mockFile,
                                "{{ asset('uploads/stock/images/') }}/" +
                                image);
                            mockFile.previewElement.classList.add('dz-success', 'dz-complete');
                            uploadedImages.push(image);

                            // Attach a unique identifier for each mock file (for removal purposes)
                            mockFile.previewElement.setAttribute('data-filename', image);

                            // Enable the remove button
                            mockFile.previewElement.querySelector(".dz-remove").onclick = function() {
                                const fileName = mockFile.previewElement.getAttribute(
                                    'data-filename');
                                dropzone.removeFile(mockFile); // Remove from Dropzone UI
                                removeFileFromServer(fileName); // Remove from server
                            };
                        }
                    });
                @endif

                // On image added, push to the uploadedImages array
                this.on("success", function(file, response) {
                    if (response && response.fileName) {
                        uploadedImages.push(response.fileName);
                    } else {
                        console.error("File upload response missing 'fileName':", response);
                    }
                });

                // On image removed
                this.on("removedfile", function(file) {
                    if (file.status === "success") {
                        var index = uploadedImages.indexOf(file.name);
                        if (index !== -1) {
                            uploadedImages.splice(index, 1);
                        }
                    }
                });
            }
        });

        // Helper function to submit form data
        function submitStockForm() {
            var form_id = "stock_form";
            var form_data = new FormData(document.getElementById(form_id));
            form_data.append("images", JSON.stringify(uploadedImages)); // Ensure JSON format
            form_data.append("id", $("#id").val());

            axios.post("{{ url('stock/store') }}", form_data)
                .then(function(response) {
                    const obj = response.data;
                    $('#processing-spinner').hide();

                    if (obj.success) {
                        successSweetAlert(obj.message);
                        $("#id").val(obj.data.id); // Set the new ID
                        setTimeout(() => location.reload(), 1000);
                    } else {
                        somethingWentWrongSweetAlert(obj.message);
                    }
                })
                .catch(function(error) {
                    $('#processing-spinner').hide();
                    console.error("Form submission error:", error.response.data.errors);
                    // Convert all validation errors into a formatted string
                    const errorMessages = Object.values(error.response.data.errors)
                        .flat()
                        .join("\n");
                    somethingWentWrongSweetAlert(errorMessages);
                });
        }
    </script>
@endpush


@push('page-scripts')
    <script>
        $(document).ready(function() {
            $('#make_id').on('change', function() {
                $('#processing-spinner').show();
                var makeId = $(this).val();

                // Clear the model dropdown
                $('#model_id').empty().append('<option value="">Select</option>').trigger('change');

                if (makeId) {
                    // Make AJAX request to fetch models for the selected make
                    $.ajax({
                        url: "{{ route('fetch.models.by.make') }}",
                        type: "POST",
                        data: {
                            make_id: makeId,
                            _token: "{{ csrf_token() }}" // Add CSRF token for security
                        },
                        success: function(response) {
                            // Populate the model dropdown
                            $.each(response, function(key, model) {
                                $('#model_id').append('<option value="' + model.id +
                                    '">' + model.name + '</option>');
                            });

                            // Re-initialize Select2 for model dropdown after updating options
                            $('#model_id').select2({
                                placeholder: 'Select',
                                allowClear: true
                            });
                            $('#processing-spinner').hide();
                        },
                        error: function(xhr) {
                            console.error("An error occurred while fetching models:", xhr);
                            $('#processing-spinner').hide();
                        }
                    });
                }
                $('#processing-spinner').hide();
            });

            $('#model_id').on('change', function() {
                $('#processing-spinner').show();
                var modelId = $(this).val();

                // Clear the model dropdown
                $('#package_id').empty().append('<option value="">Select</option>').trigger('change');

                if (modelId) {
                    // Make AJAX request to fetch models for the selected make
                    $.ajax({
                        url: "{{ route('fetch.packages.by.model') }}",
                        type: "POST",
                        data: {
                            model_id: modelId,
                            _token: "{{ csrf_token() }}" // Add CSRF token for security
                        },
                        success: function(response) {
                            // Populate the model dropdown
                            $.each(response, function(key, model) {
                                $('#package_id').append('<option value="' + model.id +
                                    '">' + model.name + '</option>');
                            });

                            // Re-initialize Select2 for model dropdown after updating options
                            $('#package_id').select2({
                                placeholder: 'Select',
                                allowClear: true
                            });
                            $('#processing-spinner').hide();
                        },
                        error: function(xhr) {
                            console.error("An error occurred while fetching packages:", xhr);
                            $('#processing-spinner').hide();
                        }
                    });
                }
                $('#processing-spinner').hide();
            });
        });

        //Submit Form
        $("#stock_form").validate({
            errorElement: 'span',
            errorClass: 'text-danger',
            rules: {
                country: {
                    required: true
                },
                category: {
                    required: true
                },
                make_id: {
                    required: true
                },
                model_id: {
                    required: true
                },
                package_id: {
                    required: true
                },
                color: {
                    required: true
                },
                fuel: {
                    required: true
                },
                registration_month: {
                    required: true
                },
                registration_year: {
                    required: true
                },
                manufacture_month: {
                    required: true
                },
                manufacture_year: {
                    required: true
                },
                steering: {
                    required: true
                },
                transmission: {
                    required: true
                },
                drive: {
                    required: true
                },
                chassis_number: {
                    required: true,
                    maxlength: 20
                },
                price: {
                    required: true,
                    number: true,
                    min: 1
                },
                mileage: {
                    required: true,
                    number: true,
                    min: 0
                },
                engine_stock: {
                    required: true,
                    number: true,
                    min: 1
                },
                weight: {
                    required: false,
                    number: true,
                    min: 1
                },
                seats: {
                    required: true,
                    number: true,
                    min: 1
                },
                doors: {
                    required: true,
                    number: true,
                    min: 1
                },
                stock_action: {
                    required: true
                },
                "standard_features[]": {
                    required: true
                },
                "standard_features[]": {
                    required: true
                },
            },
            messages: {
                country: "Please select a country",
                category: "Please select a category",
                make_id: "Please select a make",
                model_id: "Please select a model",
                package_id: "Please select a package",
                color: "Please select a color",
                fuel: "Please select a fuel type",
                registration_month: "Please select a registration month",
                registration_year: "Please select a registration year",
                manufacture_month: "Please select a manufacture month",
                manufacture_year: "Please select a manufacture year",
                steering: "Please select a steering type",
                transmission: "Please select a transmission type",
                drive: "Please select a drive type",
                chassis_number: "Please enter a chassis number",
                price: "Please enter a valid price",
                mileage: "Please enter a valid mileage",
                engine_stock: "Please enter the engine size",
                weight: "Please enter the weight",
                seats: "Please enter the number of seats",
                doors: "Please enter the number of doors",
                stock_action: "Please select a stock action",
                "standard_features[]": "Please select a standard_features",
            },
            submitHandler: function(form) {
                $('#processing-spinner').show();

                if (dropzone.getQueuedFiles().length > 0) {
                    dropzone.on("queuecomplete", function() {
                        dropzone.off("queuecomplete"); // Avoid duplicate calls
                        submitStockForm();
                    });
                    dropzone.processQueue(); // Start uploading files
                } else {
                    submitStockForm(); // No files in queue, submit the form directly
                }
            }
        });
    </script>
@endpush
