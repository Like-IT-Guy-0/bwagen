@extends('layouts.web.app')

@push('page-styles')
    <style>
        p,
        li {
            color: #5a5858 !important;
        }

        h1,
        h2,
        h3,
        h4,
        h5 {
            margin-top: 5px !important;
            margin-bottom: 1px !important;
        }
    </style>
@endpush

@section('content')
    <div id="fraud-page" class="container mt-30">
        <h1 class="text-center">Fraud Awareness</h1>
        <p>At Bwagen.com, we prioritize transparency and security in all transactions. This Fraud Awareness Policy aims to
            educate customers about potential risks in the Japanese used car trading industry and how to safely conduct
            business with Bwagen.</p>

        <hr>

        <br>
        <h4><strong>1. COMMON FRAUD SCHEMES IN USED CAR TRADING</strong></h4>
        <p>As the global demand for Japanese vehicles increases, fraudulent activities have become more prevalent. Buyers
            should be aware of the following common scams:</p>
        <ul>
            <li><strong>Fake Dealerships:</strong> Fraudsters create counterfeit websites posing as reputable Japanese car
                exporters.</li>
            <li><strong>Non-Existent Vehicles:</strong> Some scammers advertise vehicles they do not own to collect payments
                fraudulently.</li>
            <li><strong>Tampered Vehicle Histories:</strong> Certain sellers manipulate mileage, hide accident reports, or
                misrepresent vehicle conditions.</li>
            <li><strong>Advance Payment Fraud:</strong> Some illegitimate dealers demand full payment upfront but fail to
                deliver the vehicle.</li>
        </ul>

        <hr>

        <br>
        <h4><strong>2. HOW BWAGEN ENSURES SAFE TRANSACTIONS</strong></h4>
        <p>To protect our customers, Bwagen implements strict fraud prevention measures:</p>
        <h4>A. Verified Dealership & Licensing</h4>
        <ul>
            <li>Bwagen is a legally registered company in Japan with compliance to all export regulations.</li>
            <li>All vehicle listings are backed by official documentation and verified condition reports.</li>
        </ul>
        <h4>B. Secure Payment System</h4>
        <ul>
            <li>We use trusted payment gateways to process transactions securely.</li>
            <li>Bwagen never requests direct bank transfers to personal accounts or third-party payment providers.</li>
        </ul>
        <h4>C. Complete Transparency</h4>
        <ul>
            <li>Every vehicle listing includes high-resolution images, accurate descriptions, and vehicle inspection
                reports.</li>
            <li>Customers receive official export certificates and necessary paperwork to verify authenticity.</li>
        </ul>
        <h4>D. Dedicated Customer Support</h4>
        <ul>
            <li>Our support team assists buyers throughout the purchasing process to prevent fraud.</li>
            <li>Customers can contact us for verification of any suspicious communication claiming to be from Bwagen.</li>
        </ul>

        <hr>

        <br>
        <h4><strong>3. CUSTOMER RESPONSIBILITIES TO AVOID FRAUD</strong></h4>
        <p>To ensure a safe purchasing experience, we recommend that buyers:</p>
        <ul>
            <li><strong>Verify Dealer Information:</strong> Check company registration details and customer reviews.</li>
            <li><strong>Be Cautious of Unrealistic Deals:</strong> Prices that are significantly lower than market value may
                indicate fraud.</li>
            <li><strong>Use Secure Payment Methods:</strong> Avoid sending funds via Western Union, MoneyGram, or other
                untraceable methods.</li>
            <li><strong>Confirm Vehicle Details:</strong> Cross-check chassis numbers and history reports with third-party
                services.</li>
            <li><strong>Avoid Unverified Communications:</strong> If you receive an email or message that seems suspicious,
                contact Bwagen directly before making any payment.</li>
        </ul>

        <hr>

        <br>
        <h4><strong>4. REPORTING FRAUD OR SUSPICIOUS ACTIVITY</strong></h4>
        <p>If you encounter any suspicious activities related to Bwagen or have concerns about a transaction, please report
            it to our team immediately:</p>
        <ul>
            <li>📧 Email: <a href="mailto:support@bwagen.com">support@bwagen.com</a></li>
            <li>📍 Address: Tokyo, Japan</li>
        </ul>
        <p>Bwagen is committed to maintaining a safe and secure marketplace for all customers. By staying informed and
            following our guidelines, you can confidently purchase your next vehicle with us.</p>
            <br>
            <a href="{{ url('contact-us') }}" class="KI-btn text-center">📞 Contact Us</a>
            <br>
    </div>
@endsection

@push('page-scripts')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const element = document.querySelector("#fraud-page");
        if (element) {
            element.scrollIntoView({ behavior: "smooth" });
        }
    });
</script>
@endpush
