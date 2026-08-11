<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Contact Request From {{ ucwords($contactFormData['name']) ?? '-' }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
            margin: 0;
            padding: 0;
            color: #333;
        }
        .email-container {
            max-width: 600px;
            margin: 20px auto;
            background-color: #ffffff;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        .header {
            background-color: #df5a5a;
            padding: 20px;
            text-align: center;
        }
        .header img {
            max-width: 150px;
            margin-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            color: #ffffff;
        }
        .content {
            padding: 20px;
        }
        .content p {
            line-height: 1.6;
            margin: 10px 0;
        }
        .content p strong {
            color: #4CAF50;
        }
        .footer {
            text-align: center;
            padding: 10px;
            font-size: 12px;
            color: #777;
            background-color: #f1f1f1;
            border-top: 1px solid #e0e0e0;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <!-- Replace with your logo's URL -->
            <img src="{{ asset('viewly_assets/dist/img/AdminLTELogo.png') }}" alt="Bwagen">
            <h1>New Contact Request From {{ ucwords($contactFormData['name']) ?? '-' }}</h1>
        </div>
        <div class="content">
            <p><strong>Name:</strong> {{ ucwords($contactFormData['name']) ?? '-' }}</p>
            <p><strong>Email:</strong> {{ ucwords($contactFormData['email']) ?? '-' }}</p>
            <p><strong>Phone:</strong> {{ ($contactFormData['phone']) ?? '-' }}</p>
            <p><strong>Make:</strong> {{ ucwords($contactFormData['make_id']) ?? '-' }}</p>
            <p><strong>Model:</strong> {{ ucwords($contactFormData['model_id']) ?? '-' }}</p>
            <p><strong>Package:</strong> {{ ucwords($contactFormData['package_id']) ?? '-' }}</p>
            <p><strong>Message:</strong></p>
            <p>{{ $contactFormData['message'] ?? '-' }}</p>
        </div>
        <div class="footer">
            <p>&copy; {{ date('Y') }} Bwagen. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
