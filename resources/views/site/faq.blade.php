@extends('layouts.web.app')

<head>
    <style>
        .panel-body {
            padding: 15px !important;
            background: aliceblue !important;
            color: black !important;
        }

        .panel-default {
            padding: 15px !important;
            color: #ffffff !important;
            background: rgb(186, 79, 79) !important;
            margin-bottom: 15px !important;
        }

        .panel-default h4 {
            color: #ffffff !important;
        }

        .panel-default h4:hover {
            color: #a0d3f0 !important;
        }

        .error {
            color: #cf5151 !important;
            float: left !important;
            font-weight: 600 !important;
            padding: 2px !important;
            font-family: sans-serif !important;
        }

        .iti{
            width: 100% !important;
        }
    </style>
</head>

@section('content')
    <div id="faq-page" class="container mt-30">
        <h2 class="text-center">Frequently Asked Questions (FAQ)</h2>
        <hr>

        <div class="panel-group" id="faqAccordion" style="width: 100% !important">

            <!-- Question 1 -->
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h4 class="panel-title">
                        <a style="display: list-item;margin-left: 1%;" data-toggle="collapse" data-parent="#faqAccordion" href="#faq1">
                            How do I purchase a vehicle from Bwagen?
                        </a>
                    </h4>
                </div>
                <div id="faq1" class="panel-collapse collapse in">
                    <div class="panel-body">
                        <ul>
                            <li><strong>Browse Inventory:</strong> Explore our extensive range of vehicles.</li>
                            <li><strong>Select Vehicle:</strong> Choose your desired car and proceed to checkout.</li>
                            <li><strong>Payment:</strong> Complete the payment using our secure methods.</li>
                            <li><strong>Shipping:</strong> We arrange the shipment to your specified port.</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Question 2 -->
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h4 class="panel-title">
                        <a style="display: list-item;margin-left: 1%;" data-toggle="collapse" data-parent="#faqAccordion" href="#faq2">
                            Are there any membership requirements to buy from Bwagen?
                        </a>
                    </h4>
                </div>
                <div id="faq2" class="panel-collapse collapse">
                    <div class="panel-body">
                        No specific criteria are required. Both individual buyers and automobile dealers can register and
                        purchase vehicles. However, individual buyers should verify their country's import regulations
                        before purchasing.
                    </div>
                </div>
            </div>

            <!-- Question 3 -->
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h4 class="panel-title">
                        <a style="display: list-item;margin-left: 1%;" data-toggle="collapse" data-parent="#faqAccordion" href="#faq3">
                            How many used cars are available in your inventory?
                        </a>
                    </h4>
                </div>
                <div id="faq3" class="panel-collapse collapse">
                    <div class="panel-body">
                        Bwagen typically has a vast selection of vehicles in our regular inventory. Additionally, we provide
                        access to numerous cars available at various online auctions.
                    </div>
                </div>
            </div>

            <!-- Question 4 -->
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h4 class="panel-title">
                        <a style="display: list-item;margin-left: 1%;" data-toggle="collapse" data-parent="#faqAccordion" href="#faq4">
                            What payment methods do you accept?
                        </a>
                    </h4>
                </div>
                <div id="faq4" class="panel-collapse collapse">
                    <div class="panel-body">
                        We offer several payment options for your convenience:
                        <ul>
                            <li><strong>Bank Transfer:</strong> Secure telegraphic transfers.</li>
                            <li><strong>Credit/Debit Cards:</strong> We accept major cards, including Visa, Mastercard, and
                                American Express.</li>
                            <li><strong>PayPal:</strong> Fast and secure transactions.</li>
                        </ul>
                        <p>Please note that handling fees may apply depending on the chosen payment method.</p>
                    </div>
                </div>
            </div>

            <!-- Question 5 -->
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h4 class="panel-title">
                        <a style="display: list-item;margin-left: 1%;" data-toggle="collapse" data-parent="#faqAccordion" href="#faq5">
                            How can I track my shipment?
                        </a>
                    </h4>
                </div>
                <div id="faq5" class="panel-collapse collapse">
                    <div class="panel-body">
                        After your vehicle is shipped, you can track its status through your Bwagen account. We'll provide
                        updates on the shipment's progress until it reaches your designated port.
                    </div>
                </div>
            </div>

            <!-- Question 6 -->
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h4 class="panel-title">
                        <a style="display: list-item;margin-left: 1%;" data-toggle="collapse" data-parent="#faqAccordion" href="#faq6">
                            What is the 'Save Search' feature?
                        </a>
                    </h4>
                </div>
                <div id="faq6" class="panel-collapse collapse">
                    <div class="panel-body">
                        'Save Search' is a free email notification service that alerts you when vehicles matching your saved
                        search criteria become available or when their prices drop. To use this feature:
                        <ul>
                            <li>Search for cars using your preferred filters.</li>
                            <li>Click the 'Save Search' button.</li>
                        </ul>
                        <p>You'll receive notifications about relevant vehicles.</p>
                    </div>
                </div>
            </div>

            <!-- Question 7 -->
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h4 class="panel-title">
                        <a style="display: list-item;margin-left: 1%;" data-toggle="collapse" data-parent="#faqAccordion" href="#faq7">
                            How can I contact Bwagen for support?
                        </a>
                    </h4>
                </div>
                <div id="faq7" class="panel-collapse collapse">
                    <div class="panel-body">
                        For any inquiries or assistance:
                        <ul>
                            <li><strong>Email:</strong> <a href="mailto:support@bwagen.com">support@bwagen.com</a></li>
                            <li><strong>Phone:</strong> +81-3-1234-5678</li>
                            <li><strong>Live Chat:</strong> Available on our website during business hours.</li>
                        </ul>
                        <p>Our customer support team is ready to assist you with any questions or concerns.</p>
                    </div>
                </div>
            </div>

        </div>

        <b class="text-center mt-4">If you have further questions, please don't hesitate to reach out to our support team.
            We're here to ensure a seamless car-buying experience.</b>
        <br>
    </div>

    <div class="container mt-30">
        <div class="row">
            <div id="MainContent_upUpdatePanel1">
                <div class="col-md-3">
                    <img src="{{ asset('web/img/banner-vertical.jpg') }}" class="advert-banner-vertical" alt="">
                </div>

                <div class="col-md-9 mt-20" id="vechile-detail-page">
                    <div class="card home-form">
                        <div class="card-header ">
                            <h2 class="heading-main ">Get In Touch With Us</h2>
                            <h3 class="heading-small-red ">Fill Out The Form Below If You Have Any Questions. We'll Get
                                Back To You Within 24 Hours.</h3>
                        </div>

                        <div class="card-body ">
                            <div class="row ">
                                <form id="requestForm" >
                                    @csrf
                                    <div class="col-md-12">
                                        <div class="col-md-6">
                                            <input name="name" type="text" placeholder="Name *" maxlength="40"
                                                class="form-control-KI" />
                                            <b></b>
                                        </div>

                                        <div class="col-md-6">
                                            <input name="email" type="email" placeholder="Email *" maxlength="40"
                                                class="form-control-KI" />
                                            <b></b>
                                        </div>

                                        <div class="col-md-6">
                                            <input id="phone" type="tel" name="phone" placeholder="Enter your contact number" class="form-control-KI" style="padding-left: 67px !important;">
                                            <b></b>
                                        </div>

                                        <div class="col-md-6">
                                            <select name="make" id="MainContent_ddlMake" class="form-control-KI">
                                                <option value="">Make</option>
                                                @foreach (makesList() as $make)
                                                    <option value="{{ $make->name }}">
                                                        {{ strtoupper($make->name) . ' (' . number_format($make->stocks_count) . ')' }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <b></b>
                                        </div>

                                        <div class="col-md-6">
                                            <select name="model" id="MainContent_ddlModel" class="form-control-KI">
                                                <option value="">Model</option>
                                                @foreach (modelList() as $model)
                                                    <option value="{{ $model->name }}">
                                                        {{ strtoupper($model->name) . ' (' . number_format($model->stocks_count) . ')' }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <b></b>
                                        </div>

                                        <div class="col-md-6">
                                            <select name="package" id="MainContent_ddlPackage" class="form-control-KI">
                                                <option value="">Package</option>
                                                @foreach (packageList() as $package)
                                                    <option value="{{ $package->name }}">
                                                        {{ strtoupper($package->name) }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <b></b>
                                        </div>

                                        <div class="col-md-12">
                                            <textarea name="message" rows="2" placeholder="Message *" class="form-control-KI"></textarea>
                                            <b></b>
                                        </div>
                                    </div>

                                    <div class="col-md-12" style="position: relative; display: inline-block;">
                                        {!! NoCaptcha::renderJs() !!}
                                        {!! NoCaptcha::display() !!}
                                    </div>

                                    <div class="col-md-4">
                                        <input type="submit" value="Submit" class="KI-btn float-end" />
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('page-scripts')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const element = document.querySelector("#faq-page");
        if (element) {
            element.scrollIntoView({ behavior: "smooth" });
        }
    });

    $(document).ready(function () {
        document.querySelector("form").addEventListener("submit", function(e) {
            setTimeout(() => {
                grecaptcha.reset();
            }, 500); // Reset after 500ms to avoid shifting
        });
        const input = document.querySelector("#phone");

        const iti = window.intlTelInput(input, {
            initialCountry: "us", // Set the default country
            separateDialCode: true, // Show dial code separately
            utilsScript: "{{ asset('assets/plugins/intl-tel-input/js/utils.js') }}" // Load utility functions
        });

        // Add validation rules
        $("#requestForm").validate({
            rules: {
                name: {
                    required: true,
                    maxlength: 50
                },
                email: {
                    required: true,
                    email: true
                },
                phone: {
                    required: true,
                    digits: true,
                    maxlength: 25
                },
                make: {
                    required: false,

                    maxlength: 70
                },
                model: {
                    required: false,

                    maxlength: 70
                },
                package: {
                    required: false,

                    maxlength: 70
                },
                message: {
                    required: true
                }
            },
            messages: {
                name: {
                    required: "Please enter your name",
                    maxlength: "Name cannot exceed 50 characters"
                },
                email: {
                    required: "Please enter your email",
                    email: "Please enter a valid email address"
                },
                phone: {
                    required: "Please enter your phone number",
                    digits: "Only digits are allowed",
                    maxlength: "Phone number cannot exceed 25 digits"
                },
                make: {
                    required: "Please select a make"
                },
                model: {
                    required: "Please select a model"
                },
                package: {
                    required: "Please select a package"
                },
                message: {
                    required: "Please enter your message"
                }
            },
            errorPlacement: function (error, element) {
                // Place the error message in the b next to the element
                $(element).css("border", "2px solid red");
                document.querySelector("#phone").style.setProperty("padding-left", "67px", "important");
            },
            success: function (label, element) {
                // Clear the error message on successful validation
                $(element).css("border", "");
            },
            submitHandler: function (form) {
                const fullNumber = $(".iti__selected-dial-code").html() + $("#phone").val(); // Get the full number including country code
                $("#phone").val(fullNumber);
                $('#processing-spinner').show();

                var form_id = "requestForm";
                var form_data = new FormData(document.getElementById(form_id)); // Serialize form data
                form_data.append("id", $("#id").val());

                axios.post(
                    "{{ url('submit_requests') }}",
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
