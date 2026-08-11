<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Comment Reply Notification</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f7f7f7;
            padding: 20px;
        }

        .email-container {
            background: #ffffff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            max-width: 600px;
            margin: auto;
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

        h2 {
            color: #333333;
        }

        p {
            font-size: 16px;
            color: #555555;
            line-height: 1.6;
        }

        blockquote {
            background: #f1f1f1;
            border-left: 4px solid #ccc;
            padding: 10px 15px;
            margin: 15px 0;
            font-style: italic;
            color: #333;
        }

        .footer {
            font-size: 12px;
            color: #999;
            text-align: center;
            margin-top: 40px;
        }
    </style>
</head>

<body>
    <div class="email-container">
        <div class="header">
            <!-- Replace with your logo's URL -->
            <img src="{{ asset('viewly_assets/dist/img/AdminLTELogo.png') }}" alt="Bwagen">
            <h1>Hi {{ $originalComment->name }},</h1>
        </div>

        <p>Someone has replied to your comment on our blog.</p>

        <p>Your original comment:</p>
        <blockquote>{{ $originalComment->content }}</blockquote>

        <p><strong>{{ $reply->name }}</strong> replied:</p>
        <blockquote>{{ $reply->content }}</blockquote>

        <p>Feel free to check back and continue the conversation!</p>

        <a href="{{ url('blog/details/' . $originalComment->blog_id . '#main-comment-' . $originalComment->id) }}"
            style="
                display: inline-block;
                padding: 12px 24px;
                margin-top: 20px;
                font-size: 16px;
                font-weight: bold;
                color: #ffffff;
                background-color: #000;
                text-decoration: none;
                border-radius: 6px;
                box-shadow: 0 4px 6px rgba(0, 123, 255, 0.2);
                margin-left: 25%;
        ">View Comment</a>

        <div class="footer">
            &copy; {{ date('Y') }} Bwagen. All rights reserved.
        </div>
    </div>
</body>

</html>
