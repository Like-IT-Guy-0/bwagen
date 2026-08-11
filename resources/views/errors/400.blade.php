<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>400</title>
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background-color: #f8f9fa;
            font-family: Arial, sans-serif;
        }
        .error-container {
            text-align: center;
        }
        .error-container img {
            max-width: 100%;
            height: auto;
        }
        .error-message {
            margin-top: 20px;
            font-size: 18px;
            color: #6c757d;
        }
    </style>
</head>
<body>
    <div class="error-container">
        <img src="{{ asset('status_images/codes/400.jpg') }}" alt="400" >
        {{-- <div class="error-message">Oops! The page you're looking for can't be found.</div> --}}
    </div>
</body>
</html>
