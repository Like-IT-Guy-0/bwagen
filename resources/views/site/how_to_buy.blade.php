@extends('layouts.web.app')

<head>
    <style>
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
    <div id="buy-page" class="container mt-30">
        <div class="row mb-30">
            <div class="col-md-12 profoma-steps howto mt-40">
                <div class="how-get-profoma">
                    <h2 class="heading-main center center-box">How Do I Make A Purchase From B-wagan?</h2>

                </div>
                <div class="col-md-4 ">
                    <img src="{{ asset('web/img/searching.png') }}" class="step-img">
                    <div class="heading-step">Step 01</div>
                    <div class="heading-step-number  mb-20">Look for a vehicle</div>

                    <p>Look for the vehicle that you wish to buy. Request an inquiry by pressing the inquiry
                        button and receive a pricing quote for car delivery to your port.</p>
                </div>

                <div class="col-md-4 ">
                    <img src="{{ asset('web/img/payment-method.png') }}" class="step-img">
                    <div class="heading-step">Step 02</div>
                    <div class="heading-step-number mb-20">Make Payment</div>

                    <p>
                        Make the payment that is specified on the invoice. Payment must be made by bank transfer
                        to the following bank account.<br>
                        <br>
                        {{-- For banking information, kindly <a href="BankDetails.aspx" class="btn btn-sm KI-btn">Click Here</a> --}}
                    </p>
                </div>

                <div class="col-md-4">
                    <img src="{{ asset('web/img/shipped.png') }}" class="step-img">
                    <div class="heading-step">Step 03</div>
                    <div class="heading-step-number mb-20">Shipment of Vehicle</div>


                    <p>We will begin shipping your vehicle once we receive payment in our bank account. Your
                        Original Bill of Lading will be sent by DHL or Fedex courier by Sikander Corporation.
                        The details of your vehicle shipment will be communicated to you. You can clear the car
                        after it arrives at your port.</p>
                </div>
            </div>
        </div>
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
                                <form id="requestForm" novalidate>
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
                                            <input id="phone" type="tel" name="phone" maxlength="25" placeholder="Enter your contact number" class="form-control-KI" style="padding-left: 67px !important;">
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
                                            <textarea name="message" rows="2" maxlength="500" placeholder="Message *" class="form-control-KI"></textarea>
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
        const element = document.querySelector("#buy-page");
        if (element) {
            element.scrollIntoView({ behavior: "smooth" });
        }
    });

    $(document).ready(function () {
        const form = document.getElementById('requestForm');
        const submitButton = form.querySelector('input[type="submit"]');
        const input = document.querySelector('#phone');

        const iti = window.intlTelInput(input, {
            initialCountry: 'us',
            separateDialCode: true,
            utilsScript: "{{ asset('assets/plugins/intl-tel-input/js/utils.js') }}"
        });

        function resetCaptcha() {
            if (window.grecaptcha && typeof window.grecaptcha.reset === 'function') {
                window.grecaptcha.reset();
            }
        }

        function firstErrorMessage(errors) {
            const firstKey = errors && Object.keys(errors)[0];
            return firstKey && errors[firstKey][0] ? errors[firstKey][0] : 'Please check your details and try again.';
        }

        function phoneDigits(value) {
            return value.replace(/\D/g, '');
        }

        function errorSlot(element) {
            const field = $(element).parent();
            return field.nextAll('b').first();
        }

        function finishSubmission() {
            $('#processing-spinner').hide();
            submitButton.disabled = false;
            submitButton.removeAttribute('aria-busy');
        }

        $.validator.addMethod('validPhone', function (value) {
            const fullNumber = iti.getNumber() || value;
            return phoneDigits(fullNumber).length >= 6 && iti.isValidNumber();
        }, 'Please enter a valid phone number.');

        $(form).validate({
            rules: {
                name: {
                    required: true,
                    maxlength: 40
                },
                email: {
                    required: true,
                    email: true,
                    maxlength: 40
                },
                phone: {
                    required: true,
                    validPhone: true
                },
                make: {
                    maxlength: 70
                },
                model: {
                    maxlength: 70
                },
                package: {
                    maxlength: 70
                },
                message: {
                    required: true,
                    maxlength: 500
                }
            },
            messages: {
                name: {
                    required: 'Please enter your name',
                    maxlength: 'Name cannot exceed 40 characters'
                },
                email: {
                    required: 'Please enter your email',
                    email: 'Please enter a valid email address',
                    maxlength: 'Email cannot exceed 40 characters'
                },
                phone: {
                    required: 'Please enter your phone number',
                    validPhone: 'Please enter a valid phone number'
                },
                message: {
                    required: 'Please enter your message',
                    maxlength: 'Message cannot exceed 500 characters'
                }
            },
            errorPlacement: function (error, element) {
                $(element).css('border', '2px solid #e31e25');
                errorSlot(element).addClass('field-error').html(error);
                document.querySelector('#phone').style.setProperty('padding-left', '67px', 'important');
            },
            success: function (label, element) {
                $(element).css('border', '');
                errorSlot(element).removeClass('field-error').empty();
            },
            submitHandler: function () {
                const formData = new FormData(form);
                formData.set('phone', iti.getNumber());

                submitButton.disabled = true;
                submitButton.setAttribute('aria-busy', 'true');
                $('#processing-spinner').show();

                axios.post('{{ url('submit_requests') }}', formData)
                    .then(function (response) {
                        const result = response.data;
                        $('#processing-spinner').hide();

                        if (result.success) {
                            successSweetAlert(result.message);
                            resetCaptcha();
                            setTimeout(function () {
                                window.location.href = '{{ url('thankyou') }}';
                            }, 1000);
                            return;
                        }

                        finishSubmission();
                        resetCaptcha();
                        if (result.errors && result.errors['g-recaptcha-response']) {
                            WrongSweetAlert('Verification failed. Please complete the CAPTCHA again.');
                        } else {
                            somethingWentWrongSweetAlert(result.message || 'Please try again.');
                        }
                    })
                    .catch(function (error) {
                        const errors = error.response && error.response.data && error.response.data.errors;
                        finishSubmission();
                        resetCaptcha();

                        if (errors && errors['g-recaptcha-response']) {
                            WrongSweetAlert('Verification failed. Please complete the CAPTCHA again.');
                            return;
                        }

                        somethingWentWrongSweetAlert(firstErrorMessage(errors));
                    });
            }
        });
    });
</script>
@endpush
