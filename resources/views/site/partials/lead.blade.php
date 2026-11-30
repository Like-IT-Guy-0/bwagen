<section id="divDetails" class="bwq-section" aria-labelledby="quote-title">
    <div class="bwq-card">
        <header class="bwq-header">
            <span class="bwq-icon" aria-hidden="true"><i class="fa fa-file-text-o"></i></span>
            <div class="bwq-heading">
                <span class="bwq-eyebrow">Vehicle enquiry</span>
                <h2 id="quote-title">Get a quote now</h2>
                <p>Share your delivery details and our team will prepare a quotation for this vehicle.</p>
            </div>
            <span class="bwq-badge"><i class="fa fa-shield" aria-hidden="true"></i> No obligation</span>
        </header>

        <form id="requestForm" class="bwq-form" novalidate>
            @csrf
            <div class="bwq-grid">
                <div class="bwq-field bwq-field--third">
                    <label for="quote-name">Full name<span class="bwq-required" aria-hidden="true">*</span></label>
                    <input id="quote-name" name="name" type="text" autocomplete="name" maxlength="50" placeholder="Your full name" class="form-control-KI" required>
                </div>

                <div class="bwq-field bwq-field--third">
                    <label for="quote-email">Email address<span class="bwq-required" aria-hidden="true">*</span></label>
                    <input id="quote-email" name="email" type="email" inputmode="email" autocomplete="email" maxlength="50" placeholder="you@example.com" class="form-control-KI" required>
                </div>

                <div class="bwq-field bwq-field--third bwq-phone">
                    <label for="quote-phone">Phone number<span class="bwq-required" aria-hidden="true">*</span></label>
                    <input id="quote-phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" maxlength="25" placeholder="Your phone number" class="form-control-KI" required>
                </div>

                <div class="bwq-field bwq-field--wide">
                    <label id="destination-country-label" for="destination_country">Destination country<span class="bwq-required" aria-hidden="true">*</span></label>
                    <select id="destination_country" name="destination_country" class="form-control-KI" required>
                        <option value="">Select a country</option>
                        @foreach (config('global.countries') as $country)
                            <option value="{{ $country }}">{{ $country }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="bwq-field bwq-field--third">
                    <label for="quote-port">Destination port<span class="bwq-required" aria-hidden="true">*</span></label>
                    <input id="quote-port" name="destination_port" type="text" maxlength="50" placeholder="Port or terminal" class="form-control-KI" required>
                </div>

                <div class="bwq-field bwq-field--wide">
                    <label for="quote-address">Delivery address<span class="bwq-required" aria-hidden="true">*</span></label>
                    <input id="quote-address" name="address" type="text" autocomplete="street-address" maxlength="255" placeholder="Street address and building details" class="form-control-KI" required>
                </div>

                <div class="bwq-field bwq-field--third">
                    <label for="quote-city">City<span class="bwq-required" aria-hidden="true">*</span></label>
                    <input id="quote-city" name="city" type="text" autocomplete="address-level2" maxlength="30" placeholder="City" class="form-control-KI" required>
                </div>

                <div class="bwq-field bwq-field--full">
                    <label for="quote-comments">Additional comments<span class="bwq-required" aria-hidden="true">*</span></label>
                    <textarea id="quote-comments" name="comments" rows="5" maxlength="500" placeholder="Tell us about your preferred schedule, vehicle condition, or any questions." class="form-control-KI" required></textarea>
                </div>
            </div>

            <div class="bwq-captcha">
                {!! NoCaptcha::renderJs() !!}
                {!! NoCaptcha::display() !!}
            </div>

            <div class="bwq-form-footer">
                <div class="bwq-form-meta">
                    <p class="bwq-required-note"><span aria-hidden="true">*</span> All fields are required.</p>
                    <p id="quote-form-status" class="bwq-form-status" role="status" aria-live="polite"></p>
                </div>
                <button class="KI-btn bwq-submit" type="submit">
                    <i class="fa fa-paper-plane" aria-hidden="true"></i>
                    <span>Get a free quote</span>
                </button>
            </div>
        </form>
    </div>
</section>

@push('page-scripts')
    <script>
        $(document).ready(function () {
            const form = document.getElementById('requestForm');
            if (!form) {
                return;
            }

            const jq = window.BWJQ;
            const phoneInput = document.getElementById('quote-phone');
            const submitButton = form.querySelector('button[type="submit"]');
            const statusMessage = document.getElementById('quote-form-status');
            const iti = window.intlTelInput(phoneInput, {
                initialCountry: 'us',
                separateDialCode: true,
                utilsScript: "{{ asset('assets/plugins/intl-tel-input/js/utils.js') }}"
            });

            if (jq && jq.fn && jq.fn.select2) {
                const countrySelect = jq('#destination_country');

                if (!countrySelect.hasClass('select2-hidden-accessible')) {
                    countrySelect.select2({
                        width: '100%',
                        containerCssClass: 'bwq-select2',
                        dropdownCssClass: 'bwq-select2-drop',
                        minimumResultsForSearch: 8
                    });

                    const instance = countrySelect.data('select2');
                    const label = document.getElementById('destination-country-label');
                    const renderedId = instance.$selection.find('.select2-selection__rendered').attr('id');

                    if (label && renderedId) {
                        instance.$selection.attr('aria-labelledby', label.id + ' ' + renderedId);
                    }
                    instance.$selection.attr('aria-required', 'true');
                }
            }

            function phoneDigits(value) {
                return value.replace(/\D/g, '');
            }

            function resetCaptcha() {
                if (window.grecaptcha && typeof window.grecaptcha.reset === 'function') {
                    window.grecaptcha.reset();
                }
            }

            function firstErrorMessage(errors) {
                const firstKey = errors && Object.keys(errors)[0];
                return firstKey && errors[firstKey][0] ? errors[firstKey][0] : 'Please check your details and try again.';
            }

            $.validator.addMethod('validPhone', function (value) {
                const fullNumber = iti.getNumber() || value;
                return phoneDigits(fullNumber).length >= 6 && iti.isValidNumber();
            }, 'Please enter a valid phone number.');

            function finishSubmission(message) {
                $('#processing-spinner').hide();
                submitButton.disabled = false;
                submitButton.removeAttribute('aria-busy');
                statusMessage.textContent = message || '';
            }

            $(form).validate({
                ignore: ':hidden:not(#destination_country)',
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
                        validPhone: true
                    },
                    destination_country: {
                        required: true
                    },
                    destination_port: {
                        required: true,
                        maxlength: 50
                    },
                    address: {
                        required: true,
                        maxlength: 255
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
                        required: 'Please enter your name.',
                        maxlength: 'Name cannot exceed 50 characters.'
                    },
                    email: {
                        required: 'Please enter your email address.',
                        email: 'Please enter a valid email address.',
                        maxlength: 'Email cannot exceed 50 characters.'
                    },
                    phone: {
                        required: 'Please enter your phone number.',
                        validPhone: 'Please enter a valid phone number.'
                    },
                    destination_country: {
                        required: 'Please select a destination country.'
                    },
                    destination_port: {
                        required: 'Please enter the destination port.',
                        maxlength: 'Destination port cannot exceed 50 characters.'
                    },
                    address: {
                        required: 'Please enter your delivery address.',
                        maxlength: 'Address cannot exceed 255 characters.'
                    },
                    city: {
                        required: 'Please enter your city.',
                        maxlength: 'City cannot exceed 30 characters.'
                    },
                    comments: {
                        required: 'Please add your comments or questions.',
                        maxlength: 'Comments cannot exceed 500 characters.'
                    }
                },
                errorElement: 'div',
                errorClass: 'bwq-error',
                errorPlacement: function (error, element) {
                    const input = jq(element);
                    const field = input.closest('.bwq-field');
                    const isSelect2 = input.hasClass('select2-hidden-accessible');
                    const target = isSelect2 ? input.next('.select2-container') : input;
                    const describedTarget = isSelect2 ? target.find('.select2-selection--single') : input;
                    const errorId = input.attr('name') + '-error';
                    const describedBy = describedTarget.attr('aria-describedby');

                    error.attr('id', errorId).insertAfter(target);
                    input.attr('aria-invalid', 'true');
                    describedTarget.attr('aria-invalid', 'true');
                    describedTarget.attr('aria-describedby', describedBy ? describedBy + ' ' + errorId : errorId);
                },
                success: function (label, element) {
                    const input = jq(element);
                    const isSelect2 = input.hasClass('select2-hidden-accessible');
                    const target = isSelect2 ? input.next('.select2-container') : input;
                    const describedTarget = isSelect2 ? target.find('.select2-selection--single') : input;
                    const errorId = label.attr('id');
                    const describedBy = (describedTarget.attr('aria-describedby') || '')
                        .split(' ')
                        .filter(function (id) { return id && id !== errorId; })
                        .join(' ');

                    input.removeAttr('aria-invalid');
                    describedTarget.removeAttr('aria-invalid');
                    if (describedBy) {
                        describedTarget.attr('aria-describedby', describedBy);
                    } else {
                        describedTarget.removeAttr('aria-describedby');
                    }
                    label.remove();
                },
                highlight: function (element) {
                    const input = jq(element);
                    input.addClass('is-invalid');
                    if (input.hasClass('select2-hidden-accessible')) {
                        input.next('.select2-container').find('.select2-selection--single').addClass('is-invalid');
                    }
                },
                unhighlight: function (element) {
                    const input = jq(element);
                    input.removeClass('is-invalid');
                    if (input.hasClass('select2-hidden-accessible')) {
                        input.next('.select2-container').find('.select2-selection--single').removeClass('is-invalid');
                    }
                },
                submitHandler: function () {
                    const dialCode = form.querySelector('.iti__selected-dial-code')?.textContent.trim() || '';
                    const rawPhone = phoneInput.value.trim();
                    const nationalNumber = phoneDigits(rawPhone);
                    const fullNumber = iti.getNumber() || (dialCode + nationalNumber);
                    const formData = new FormData(form);
                    formData.set('phone', fullNumber);

                    submitButton.disabled = true;
                    submitButton.setAttribute('aria-busy', 'true');
                    statusMessage.textContent = 'Sending your quote request…';
                    $('#processing-spinner').show();

                    axios.post('{{ url('quote_requests') }}', formData)
                        .then(function (response) {
                            const result = response.data;
                            $('#processing-spinner').hide();

                            if (result.success) {
                                statusMessage.textContent = 'Request sent. Taking you to the confirmation page…';
                                successSweetAlert(result.message);
                                resetCaptcha();
                                setTimeout(function () {
                                    window.location.href = '{{ url('thankyou') }}';
                                }, 1000);
                                return;
                            }

                            finishSubmission('Please review your details and try again.');
                            resetCaptcha();
                            if (result.errors && result.errors['g-recaptcha-response']) {
                                WrongSweetAlert('Verification failed. Please complete the CAPTCHA again.');
                            } else {
                                somethingWentWrongSweetAlert(result.message || 'Please try again.');
                            }
                        })
                        .catch(function (error) {
                            const errors = error.response && error.response.data && error.response.data.errors;
                            finishSubmission('Please review your details and try again.');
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
