<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Quote Request From {{ ucwords($contactFormData['name']) ?? '-' }}</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
            color: #333;
        }
        .email-container {
            max-width: 650px;
            margin: 40px auto;
            background-color: #fff;
            border: 1px solid #ddd;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.06);
        }
        .header {
            background-color: #df5a5a;
            color: #fff;
            padding: 20px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        .header p {
            margin: 5px 0 0;
            font-size: 14px;
            opacity: 0.8;
        }
        .content {
            padding: 20px 30px;
        }
        .content p {
            margin: 10px 0;
            line-height: 1.6;
        }
        .content p strong {
            color: #007BFF;
        }
        .content .details {
            background-color: #f9f9f9;
            border-left: 4px solid #007BFF;
            padding: 10px 15px;
            margin: 15px 0;
            border-radius: 5px;
        }
        .content .details p {
            margin: 8px 0;
            font-size: 14px;
        }
        .footer {
            background-color: #f1f1f1;
            padding: 15px;
            text-align: center;
            font-size: 13px;
            color: #666;
            border-top: 1px solid #ddd;
        }
        .footer a {
            color: #007BFF;
            text-decoration: none;
        }
        .footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <img src="{{ asset('viewly_assets/dist/img/AdminLTELogo.png') }}" alt="Bwagen">
            <h1>New Quote Request</h1>
            <p>From: {{ ucwords($contactFormData['name']) ?? '-' }}</p>
        </div>
        <div class="content">
            <p><strong>Name:</strong> {{ ucwords($contactFormData['name']) ?? '-' }}</p>
            <p><strong>Email:</strong> {{ $contactFormData['email'] ?? '-' }}</p>
            <p><strong>Phone:</strong> {{ $contactFormData['phone'] ?? '-' }}</p>
            <p><strong>Destination Country:</strong> {{ ucwords($contactFormData['destination_country']) ?? '-' }}</p>
            <p><strong>Destination Port:</strong> {{ ucwords($contactFormData['destination_port']) ?? '-' }}</p>
            <div class="details">
                <p><strong>Address:</strong> {{ $contactFormData['address'] ?? '-' }}</p>
                <p><strong>City:</strong> {{ ucwords($contactFormData['city']) ?? '-' }}</p>
                <p><strong>Comments:</strong></p>
                <p>{{ $contactFormData['comments'] ?? '-' }}</p>
            </div>
        </div>
        <div class="footer">
            <p>&copy; {{ date('Y') }} <a href="{{url('/')}}" target="_blank">Bwagen</a>. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
