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
    <div id="privacy-page" class="container mt-30">
        <h1 class="text-center">Privacy Policy</h1>
        <p class="text-center"><strong>Effective Date:</strong> 3/3/2025 | <strong>Last Updated:</strong> 3/3/2025</p><br>
        <p>Welcome to Bwagen.com ("Bwagen," "we," "us," or "our"). This Privacy Policy explains how we collect, use,
            disclose, and protect your personal information when you access our website and services. By using our website,
            you consent to the practices described in this policy.</p>

        <br>
        <div class="panel panel-default">
            <div class="panel-heading">
                <h3 class="panel-title">1. Information We Collect</h3>
            </div>
            <br>
            <div class="panel-body">
                <h4>A. Personal Information</h4>
                <ul>
                    <li>Name</li>
                    <li>Email address</li>
                    <li>Phone number</li>
                    <li>Shipping/billing address</li>
                    <li>Payment details (processed securely via third-party payment providers)</li>
                    <li>Government-issued ID (if required for transactions)</li>
                </ul>
                <h4>B. Non-Personal Information</h4>
                <ul>
                    <li>IP address</li>
                    <li>Browser type</li>
                    <li>Device type</li>
                    <li>Website usage patterns</li>
                    <li>Referring website</li>
                </ul>
                <h4>C. Cookies and Tracking Technologies</h4>
                <p>Bwagen.com uses cookies and similar tracking technologies to enhance user experience, improve security,
                    and provide targeted advertising.</p>
                <ul>
                    <li>Session cookies</li>
                    <li>Persistent cookies</li>
                    <li>Analytics and marketing cookies</li>
                    <li>Third-party cookies</li>
                </ul>
            </div>
        </div>

        <div class="panel panel-default">
            <div class="panel-heading">
                <h3 class="panel-title">2. How We Use Your Information</h3>
            </div>
            <div class="panel-body">
                <ul>
                    <li>Processing transactions and fulfilling orders</li>
                    <li>Enhancing website performance and navigation</li>
                    <li>Sending promotions and targeted advertisements</li>
                    <li>Detecting and preventing fraudulent activities</li>
                    <li>Meeting regulatory requirements</li>
                </ul>
            </div>
        </div>

        <div class="panel panel-default">
            <div class="panel-heading">
                <h3 class="panel-title">3. Sharing Your Information</h3>
            </div>
            <div class="panel-body">
                <p>We do not sell, rent, or trade your personal information. However, we may share data in the following
                    cases:</p>
                <ul>
                    <li>With payment processors and shipping companies</li>
                    <li>When required by law or government agencies</li>
                    <li>During mergers, acquisitions, or asset transfers</li>
                    <li>With third-party advertising partners</li>
                </ul>
            </div>
        </div>

        <div class="panel panel-default">
            <div class="panel-heading">
                <h3 class="panel-title">4. Do Not Sell My Personal Information</h3>
            </div>
            <div class="panel-body">
                <p>If applicable, you may opt out of data sales by contacting <a
                        href="mailto:support@bwagen.com">support@bwagen.com</a>.</p>
            </div>
        </div>

        <div class="panel panel-default">
            <div class="panel-heading">
                <h3 class="panel-title">5. Data Security</h3>
            </div>
            <div class="panel-body">
                <p>We use industry-standard security measures to protect your personal data.</p>
            </div>
        </div>

        <div class="panel panel-default">
            <div class="panel-heading">
                <h3 class="panel-title">6. Your Rights and Choices</h3>
            </div>
            <div class="panel-body">
                <ul>
                    <li>Accessing your data</li>
                    <li>Requesting correction or deletion</li>
                    <li>Opting out of marketing communications</li>
                    <li>Managing cookie preferences</li>
                </ul>
            </div>
        </div>

        <div class="panel panel-default">
            <div class="panel-heading">
                <h3 class="panel-title">7. Cookies Policy</h3>
            </div>
            <div class="panel-body">
                <p>Users can modify cookie settings in their browser preferences.</p>
            </div>
        </div>
        <br>
        <div class="panel panel-default">
            <div class="panel-heading">
                <h3 class="panel-title">8. International Data Transfers</h3>
            </div>
            <div class="panel-body">
                <p>We comply with applicable data protection laws.</p>
            </div>
        </div>
        <br>
        <div class="panel panel-default">
            <div class="panel-heading">
                <h3 class="panel-title">9. Third-Party Links</h3>
            </div>
            <div class="panel-body">
                <p>We are not responsible for the privacy practices of external sites.</p>
            </div>
        </div>
        <br>
        <div class="panel panel-default">
            <div class="panel-heading">
                <h3 class="panel-title">10. Children's Privacy</h3>
            </div>
            <div class="panel-body">
                <p>We do not knowingly collect data from individuals under 18.</p>
            </div>
        </div>
        <br>
        <div class="panel panel-default">
            <div class="panel-heading">
                <h3 class="panel-title">11. Changes to This Privacy Policy</h3>
            </div>
            <div class="panel-body">
                <p>We may update this policy periodically.</p>
            </div>
        </div>
        <br>
        <div class="panel panel-default">
            <div class="panel-heading">
                <h3 class="panel-title">12. Contact Us</h3>
            </div>
            <div class="panel-body">
                <p>Email: <a href="mailto:support@bwagen.com">support@bwagen.com</a></p>
                <p>Address: Tokyo, Japan</p>
                <br>
                <a href="{{ url('contact-us') }}" class="KI-btn text-center">📞 Contact Us</a>
                <br>
            </div>
        </div>
    </div>
@endsection

@push('page-scripts')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const element = document.querySelector("#privacy-page");
        if (element) {
            element.scrollIntoView({ behavior: "smooth" });
        }
    });
</script>
@endpush
