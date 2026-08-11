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
    <div id="term-page" class="container" class="mt-30">

        <br><h1 class="text-center">Terms and Conditions of Use</h1>
        <h4><strong>1. INTRODUCTION AND AGREEMENT</strong></h4>
        <p>Thank you for visiting Bwagen.com (the "Site") ("Bwagen" "Us" or "We"). This Site includes any version optimized
            for mobile devices and applications owned or operated by Us. These Terms and Conditions of Use ("Terms and
            Conditions") govern access to and use of the Site and services provided by Bwagen ("Services").</p>
        <p>By accessing and using this Site, you acknowledge that you have read, understood, and agree to be bound by these
            Terms and Conditions and to comply with all applicable laws and regulations. If you do not agree to these Terms,

        <br>    do not access or use the Site.</p>
        <b class="text-center"><strong>BY USING THIS SITE, YOU CONFIRM THAT YOU ARE AT LEAST EIGHTEEN (18) YEARS OLD AND CONSENT TO OUR PRIVACY
                POLICY.</strong></b>

        <hr>

        <br>
        <h4><strong>2. USE OF INFORMATION</strong></h4>
        <p>We may collect both Non-Personal and Personal Information when you interact with our Site and Services.</p>
        <ul>
            <li><strong>Non-Personal Information:</strong> General data that does not identify you personally (e.g., site
                usage patterns).</li>
            <li><strong>Personal Information:</strong> Data that can identify you, such as your name, contact details, or
                payment information.</li>
        </ul>
        <p>We use this data to enhance our services, support transactions, and provide a better user experience. Full
            details can be found in our Privacy Policy.</p>

        <hr>

        <br>
        <h4><strong>3. SERVICES AND TRANSACTIONS</strong></h4>
        <p>Bwagen operates as a global automobile exporter, facilitating vehicle and auto part sales. We do not directly
            sell vehicles on behalf of third parties but provide a platform for listings and purchases.</p>
        <p>Bwagen is not responsible for:</p>
        <ul>
            <li>The accuracy of vehicle listings.</li>
            <li>Payment processing or title transfers.</li>
            <li>Shipping logistics unless specified otherwise.</li>
        </ul>
        <p>For transaction security, buyers and sellers are advised to conduct due diligence before finalizing any purchase.
        </p>

        <hr>

        <br>
        <h4><strong>4. SITE ACCESS AND RESTRICTIONS</strong></h4>
        <ul>
            <li>We reserve the right to modify, suspend, or terminate access to the Site for maintenance, technical updates,
                or security reasons.</li>
            <li>Unauthorized access, scraping, data mining, or tampering with the Site is strictly prohibited.</li>
            <li>Any content, trademarks, or intellectual property on the Site belong to Bwagen and cannot be used without
                prior written permission.</li>
        </ul>

        <hr>

        <br>
        <h4><strong>5. USER SUBMISSIONS AND CONTENT</strong></h4>
        <p>By submitting any information (including ads, reviews, or inquiries), you grant Bwagen a non-exclusive,
            royalty-free, perpetual license to use, modify, and distribute such content.</p>
        <p>You confirm that:</p>
        <ul>
            <li>You own or have rights to any submitted content.</li>
            <li>Your content is accurate and does not violate third-party rights.</li>
            <li>You will not submit misleading or fraudulent content.</li>
        </ul>
        <p>Bwagen reserves the right to remove any user-generated content at our discretion.</p>

        <hr>

        <br>
        <h4><strong>6. FRAUD AWARENESS</strong></h4>
        <ul>
            <li>Bwagen takes fraud prevention seriously and advises all users to:</li>
            <ul>
                <li>Verify vehicle details before making payments.</li>
                <li>Avoid sharing personal or financial details with unknown parties.</li>
                <li>Report any suspicious activity to support@bwagen.com.</li>
            </ul>
            <li>Bwagen is not responsible for losses due to fraudulent transactions between users.</li>
        </ul>

        <hr>

        <br>
        <h4><strong>7. DISCLAIMER OF WARRANTIES</strong></h4>
        <p>ALL SERVICES AND CONTENT ON THE SITE ARE PROVIDED "AS IS" WITHOUT WARRANTIES OF ANY KIND. Bwagen does not
            guarantee:</p>
        <ul>
            <li>The accuracy or reliability of vehicle listings.</li>
            <li>The availability or quality of listed products.</li>
            <li>Uninterrupted or error-free operation of the Site.</li>
        </ul>
        <p>Your use of this Site is at your own risk.</p>

        <hr>

        <br>
        <h4><strong>8. LIMITATION OF LIABILITY</strong></h4>
        <p>To the maximum extent permitted by law, Bwagen shall not be liable for any:</p>
        <ul>
            <li>Direct, indirect, incidental, or consequential damages.</li>
            <li>Losses resulting from transactions conducted through the Site.</li>
            <li>Issues arising from third-party services linked to Bwagen.</li>
        </ul>

        <hr>

        <br>
        <h4><strong>9. THIRD-PARTY SERVICES AND LINKS</strong></h4>
        <p>This Site may contain links to third-party websites. Bwagen does not endorse or control these external sites and
            is not responsible for their content, policies, or transactions.</p>

        <hr>

        <br>
        <h4><strong>10. GOVERNING LAW AND DISPUTE RESOLUTION</strong></h4>
        <p>These Terms and Conditions shall be governed by and construed under the laws of Japan. Any disputes shall be
            resolved through arbitration in Tokyo, Japan, unless otherwise required by local laws.</p>

        <hr>

        <br>
        <h4><strong>11. CHANGES TO TERMS</strong></h4>
        <p>Bwagen reserves the right to update these Terms at any time. Continued use of the Site after modifications
            constitutes acceptance of the revised Terms.</p>

        <hr>

        <br>
        <h4><strong>12. CONTACT INFORMATION</strong></h4>
        <p>For questions or concerns, please contact us at:</p>
        <ul>
            <li>📧 support@bwagen.com</li>
            <li>📍 Headquarters: Tokyo, Japan</li>
        </ul>
        <br>
        <a href="{{ url('contact-us') }}" class="KI-btn text-center">📞 Contact Us</a>
        <br>
    </div>
@endsection

@push('page-scripts')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const element = document.querySelector("#term-page");
        if (element) {
            element.scrollIntoView({ behavior: "smooth" });
        }
    });
</script>
@endpush
