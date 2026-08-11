<head>
    <style>
        .iti{
            width: 100% !important;
        }
        .error {
            color: #e1ee07 !important;
            font-weight: 600 !important;
        }
    </style>
</head>
<div id="divDetails" class="row">
    <div class="col-md-12">
        <div id="MainContent_valSummary" class="failureNotification" style="display:none;">
        </div>

        <form id="requestForm">
            @csrf
            <div id="MainContent_upUpdatePanel1">
                <div class="quote-box">
                    <div class="heading-quotebox center-text"
                        style="line-height: 35px !important; margin-bottom: 30px !important; font-style: normal !important;">
                        Get A Quote Now
                    </div>

                    <div class="col-md-12 ">
                        <div class="col-md-3">
                            <span class="text-warning" style="font-weight: bolder;color: yellow;">*</span>
                            <input name="name" type="text" placeholder="Name" maxlength="40" id="name"
                                class="form-control-KI" />
                        </div>

                        <div class="col-md-3">
                            <span class="text-warning" style="font-weight: bolder;color: yellow;">*</span>
                            <input name="email" type="email" placeholder="Email" maxlength="40" id="email"
                                class="form-control-KI" />
                        </div>

                        <div class="col-md-6">
                            <span class="text-warning" style="font-weight: bolder;color: yellow;">*</span>
                            <input id="phone" type="tel" name="phone" maxlength="16" class="form-control-KI"
                                placeholder="Phone" />
                        </div>

                        <div class="col-md-9">
                            <span class="text-warning" style="font-weight: bolder;color: yellow;">*</span>
                            <select name="destination_country" id="destination_country" class="form-control-KI">
                                <option selected="selected" value="">Destination Country</option>
                                @foreach (config('global.countries') as $key => $country)
                                    <option value="{{ $country }}">{{ $country }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            <span class="text-warning" style="font-weight: bolder;color: yellow;">*</span>
                            <input name="destination_port" type="text" placeholder="Destination Port" maxlength="50"
                                id="destination_port" class="form-control-KI" />
                        </div>

                        <div class="col-md-9">
                            <span class="text-warning" style="font-weight: bolder;color: yellow;">*</span>
                            <input name="address" type="text" placeholder="Address" maxlength="500" id="address"
                                class="form-control-KI" />
                        </div>

                        <div class="col-md-3">
                            <span class="text-warning" style="font-weight: bolder;color: yellow;">*</span>
                            <input name="city" type="text" placeholder="City" maxlength="30" id="city"
                                class="form-control-KI" />
                        </div>

                        <div class="col-md-12">
                            <span class="text-warning" style="font-weight: bolder;color: yellow;">*</span>
                            <textarea name="comments" rows="2" cols="20" id="comments" maxlength="500" class="form-control-KI"
                                placeholder="Enter your comments here..."></textarea>
                        </div>

                        <div class="col-md-12" style="position: relative; display: inline-block;">
                            {!! NoCaptcha::renderJs() !!}
                            {!! NoCaptcha::display() !!}
                        </div>

                        <div class="col-md-12 center-text">
                            <button type="submit" class="KI-btn" style="background-color: #e31e25 !important;">Get A
                                Free
                                Quote</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>

        <div id="MainContent_UpdateProgress1" style="display:none;">
            <div class="ajaxmodal">
                <div class="ajaxcenter">
                    <img alt="loader" src="{{ asset('web/images/loading.gif') }}" />
                </div>
            </div>
        </div>
    </div>
</div>


@push('page-scripts')
    <script>
        $(document).ready(function () {
            const input = document.querySelector("#phone");

            const iti = window.intlTelInput(input, {
                initialCountry: "us", // Set the default country
                separateDialCode: true, // Show dial code separately
                utilsScript: "{{ asset('assets/plugins/intl-tel-input/js/utils.js') }}" // Load utility functions
            });

            // Initialize jQuery Validation
            $("#requestForm").validate({
                rules: {
                    name: {
                        required: true,
                        maxlength: 50
                    },
                    email: {
                        required: true,
                        email: true,
                        maxlength: 50
                    },
                    phone: {
                        required: true,
                        digits: true,
                        maxlength: 25
                    },
                    destination_country: {
                        required: true
                    },
                    destination_port: {
                        required: true,
                        maxlength: 60
                    },
                    address: {
                        required: true,
                        maxlength: 500
                    },
                    city: {
                        required: true,
                        maxlength: 30
                    },
                    comments: {
                        required: true,
                        maxlength: 500
                    }
                },
                messages: {
                    name: {
                        required: "Please enter your name",
                        maxlength: "Name cannot exceed 50 characters"
                    },
                    email: {
                        required: "Please enter your email",
                        email: "Please enter a valid email address",
                        maxlength: "Email cannot exceed 50 characters"
                    },
                    phone: {
                        required: "Please enter your phone number",
                        digits: "Please enter only numbers",
                        maxlength: "Phone number cannot exceed 25 digits"
                    },
                    destination_country: {
                        required: "Please select a destination country"
                    },
                    destination_port: {
                        required: "Please enter the destination port",
                        maxlength: "Destination port cannot exceed 60 characters"
                    },
                    address: {
                        required: "Please enter your address",
                        maxlength: "Address cannot exceed 500 characters"
                    },
                    city: {
                        required: "Please enter your city",
                        maxlength: "City cannot exceed 30 characters"
                    },
                    comments: {
                        required: "Please enter your comments",
                        maxlength: "Comments cannot exceed 500 characters"
                    }
                },
                errorElement: "div",
                errorPlacement: function (error, element) {
                    error.addClass("text-warning");
                    error.insertAfter(element);
                },
                highlight: function (element, errorClass, validClass) {
                    $(element).addClass("is-invalid").removeClass("is-valid");
                },
                unhighlight: function (element, errorClass, validClass) {
                    $(element).removeClass("is-invalid").addClass("is-valid");
                },
                submitHandler: function (form) {
                    const fullNumber = $(".iti__selected-dial-code").html() + $("#phone").val(); // Get the full number including country code
                    $("#phone").val(fullNumber);

                    // Prevent default behavior and show the spinner
                    $('#processing-spinner').show();

                    var form_id = "requestForm";
                    var form_data = new FormData(document.getElementById(form_id)); // Serialize form data
                    form_data.append("id", $("#id").val());

                    axios.post(
                        "{{ url('quote_requests') }}",
                        form_data
                    )
                    .then(function (response) {
                        const obj = response.data;
                        $('#processing-spinner').hide(); // Hide spinner on success
                        if (obj.success) {
                            successSweetAlert(obj.message);
                            $("#id").val(obj.data.id);
                            setTimeout(function () {
                                window.location.href = "{{ url('thankyou') }}";
                            }, 1000);
                        } else {
                            if (obj.errors && obj.errors['g-recaptcha-response']) {
                                WrongSweetAlert("Verification failed. Check the checkbox again.")
                            } else {
                                somethingWentWrongSweetAlert(obj.message);
                            }
                        }
                    })
                    .catch(function (error) {
                        $('#processing-spinner').hide(); // Hide spinner on error
                        console.log(error);
                        if (error.response.data.errors && error.response.data.errors['g-recaptcha-response']) {
                            WrongSweetAlert("Verification failed. Check the checkbox again.")
                        } else {
                            somethingWentWrongSweetAlert(JSON.stringify(error.response.data.errors));
                        }
                    });
                }
            });
        });
    </script>
@endpush
