<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ Str::limit(strip_tags($data->content), 160) }}">
    <meta name="keywords" content="{{ $data->category->name }}, {{ $data->title }}, blog, bwagen">
    <link rel="canonical" href="{{ url()->current() }}" />
    <meta property="og:title" content="{{ $data->title }}" />
    <meta property="og:description" content="{{ Str::limit(strip_tags($data->content), 160) }}" />
    <meta property="og:image" content="{{ asset('uploads/blog/images/' . $data->image) }}" />
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:type" content="article" />
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $data->title }}">
    <meta name="twitter:description" content="{{ Str::limit(strip_tags($data->content), 160) }}">
    <meta name="twitter:image" content="{{ asset('uploads/blog/images/' . $data->image) }}">

    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->

    <title>{{ ucwords($data->title) }}</title>

    <!-- SEO -->
    <script type="application/ld+json">
        {
            "@@context": "https://schema.org",
            "@type": "BlogPosting",
            "headline": "{{ $data->title }}",
            "image": "{{ asset('uploads/blog/images/'.$data->image) }}",
            "editor": "Bwagen",
            "genre": "{{ $data->category->name }}",
            "url": "{{ url()->current() }}",
            "datePublished": "{{ $data->created_at->toIso8601String() }}",
            "description": "{{ Str::limit(strip_tags($data->content), 160) }}",
            "author": {
                "@type": "Person",
                "name": "Bwagen"
            },
            "publisher": {
                "@type": "Organization",
                "name": "Bwagen",
                "logo": {
                    "@type": "ImageObject",
                    "url": "{{ asset('viewly_assets/dist/img/AdminLTELogo.png') }}"
                }
            }
        }
    </script>

    <!-- Google font -->
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700%7CMuli:400,700" rel="stylesheet">

    <!-- Bootstrap -->
    <link href='{{ asset('web/js/mainmenu/bootstrap.min.css') }}' rel="stylesheet">

    <!-- CSS -->
    <link href='{{ asset('web/css/blog.min.css') }}' rel="stylesheet">

    <!-- Font Awesome Icon -->
    <link rel="stylesheet" href="{{ asset('web/font-awesome/css/font-awesome.min.css') }}">

    <!-- Custom Style -->
    <style>
        .text-danger {
            color: #bd081c !important;
        }

        .text-info {
            color: #1da1f2 !important;
        }

        .custom-modal-overlay {
            display: none;
            position: fixed;
            z-index: 9999;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
        }

        .custom-modal-box {
            background: #fff;
            border-radius: 6px;
            width: 90%;
            max-width: 500px;
            margin: 80px auto;
            box-shadow: 0 0 25px rgba(0, 0, 0, 0.4);
            animation: fadeIn 0.3s ease-out;
        }

        .custom-modal-header,
        .custom-modal-footer {
            padding: 15px;
            border-bottom: 1px solid #eee;
        }

        .custom-modal-footer {
            border-top: 1px solid #eee;
            border-bottom: none;
            text-align: right;
        }

        .custom-modal-body {
            padding: 15px;
        }

        .custom-modal-title {
            margin: 0;
            font-size: 18px;
        }

        .custom-modal-close {
            float: right;
            font-size: 24px;
            font-weight: bold;
            color: #aaa;
            cursor: pointer;
        }

        .custom-modal-close:hover {
            color: #000;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                margin-top: -30px;
            }

            to {
                opacity: 1;
                margin-top: 80px;
            }
        }

        .highlighted-comment {
            animation: highlight 2s ease;
        }

        @keyframes highlight {
            0% { background-color: #ffffcc; }
            100% { background-color: transparent; }
        }

    </style>
</head>

<body>
    <!-- HEADER -->
    @include('site.partials.blog_header')
    <header class="container-fluid">
        <!-- PAGE HEADER -->
        <div id="post-header" class="page-header">
            <div class="page-header-bg"
                style="background-image: url('{{ asset('uploads/blog/images/' . $data->image) }}');background-position: bottom;background-size: cover;">
            </div>
            <div class="container">
                <div class="row">
                    <div class="col-md-10">
                        <div class="post-category">
                            <a href="{{ url('blog/category/' . $data->category->id) }}"
                                style="color: #a4c52d;font-weight: 800;font-size: x-large;">{{ $data->category->name }}</a>
                        </div>
                        <h1>{{ ucwords($data->title) }}</h1>
                        <ul class="post-meta">
                            <li><a href="{{ url('blogs_author') }}">Bwagen</a></li>
                            <li>{{ $data->created_at->format('d-M-Y') }}</li>
                            <li><i class="fa fa-comments"></i> {{ count($data->comments) }}</li>
                            <li><i class="fa fa-eye"></i> {{ $data->views }}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <!-- /PAGE HEADER -->
    </header>
    <!-- HEADER -->

    @php
        $url = urlencode(url()->current());
        $title = urlencode($data->title);
        $image = asset('uploads/blog/images/' . $data->image);
        $furl = urlencode(url()->current());
    @endphp
    <!-- SECTION -->
    <div class="section">
        <!-- container -->
        <div class="container">
            <!-- row -->
            <div class="row">
                <div class="col-md-8">
                    <!-- post share -->
                    <div class="section-row">
                        <div class="post-share">
                            <!-- Facebook -->
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ $furl }}" target="_blank"
                                style="background: #3b5998; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px;">
                                <i class="fa fa-facebook"></i> SHARE
                            </a>

                            <!-- Twitter -->
                            <a href="https://twitter.com/intent/tweet?url={{ $url }}&text={{ $title }}"
                                target="_blank"
                                style="background: #1da1f2; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px;">
                                <i class="fa fa-twitter"></i> TWEET
                            </a>

                            <!-- Pinterest -->
                            <a href="https://pinterest.com/pin/create/button/?url={{ $url }}&media={{ $image }}&description={{ $title }}"
                                target="_blank"
                                style="background: #bd081c; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px;">
                                <i class="fa fa-pinterest"></i> PIN
                            </a>

                            <!-- Email -->
                            <a href="mailto:?subject={{ $title }}&body=Check out this article: {{ $url }}"
                                target="_blank"
                                style="background: #7f8c8d; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px;">
                                <i class="fa fa-envelope"></i> EMAIL
                            </a>
                        </div>
                    </div>
                    <!-- /post share -->

                    <!-- post content -->
                    <div class="section-row">
                        {!! $data->content !!}
                    </div>
                    <!-- /post content -->

                    <hr>

                    <!-- post author -->
                    <div class="section-row">
                        <div class="section-title">
                            <h3 class="title">About <a href="#">Bwagen</a></h3>
                        </div>
                        <div class="author media">
                            <div class="media-left">
                                <a href="#">
                                    <img class="author-img media-object"
                                        src="{{ asset('viewly_assets/dist/img/AdminLTELogo.png') }}" alt="Logo">
                                </a>
                            </div>
                            <div class="media-body">
                                <p>Bwagen began its humble journey in Tokyo, Japan, with a vision to revolutionize the
                                    automobile trading
                                    industry. With a commitment to excellence and integrity, we have carved out a niche
                                    as one of the leading
                                    automobile trading companies globally. Since our inception, we have navigated the
                                    complexities of the
                                    automobile market with innovative ideas and unparalleled dedication.</p>
                                <ul class="author-social">
                                    <li><a href="#"><i class="fa fa-facebook"></i></a></li>
                                    <li><a href="#"><i class="fa fa-twitter"></i></a></li>
                                    <li><a href="#"><i class="fa fa-google-plus"></i></a></li>
                                    <li><a href="#"><i class="fa fa-instagram"></i></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <!-- /post author -->

                    <!-- /related post -->
                    <div>
                        <div class="section-title">
                            <h3 class="title">Related Posts</h3>
                        </div>

                        <div class="row">
                            @foreach ($related as $key => $value)
                                <div class="col-md-4">
                                    <div class="post post-sm">
                                        <a class="post-img" href="{{ url('blog/details/' . $value->id) }}">
                                            <img src="{{ asset('uploads/blog/images/' . $value->image) }}"
                                                alt="{{ $value->image }}" style="height: 160px !important;" />
                                        </a>
                                        <div class="post-body">
                                            <div class="post-category">
                                                <a
                                                    href="{{ url('blog/category/' . $value->category->id) }}">{{ ucwords($value->category->name) }}</a>
                                            </div>
                                            <h3 class="post-title title-sm">
                                                <a
                                                    href="{{ url('blog/details/' . $value->id) }}">{{ $value->title }}</a>
                                            </h3>
                                            <ul class="post-meta">
                                                <li><a href="{{ url('blogs_author') }}">Bwagen</a></li>
                                                <li>{{ $value->created_at->format('d-M-Y') }}</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <!-- /related post -->

                    <!-- post comments -->
                    <div class="section-row">
                        <div class="section-title">
                            <h3 class="title">Comments ({{ count($data->comments) }})</h3>
                        </div>
                        <div class="post-comments">
                            @foreach ($data->comments as $key => $value)
                                <!-- comment -->
                                <div  id="main-comment-{{ $value->id }}" class="media">
                                    <div class="media-left">
                                        <img class="media-object" src="{{ asset('web/blog-img/avatar-2.jpg') }}"
                                            alt="{{ $value->name }}">
                                    </div>
                                    <div class="media-body">
                                        <div class="media-heading">
                                            <h4>{{ $value->name }}</h4>
                                            <span class="time">{{ timeAgo($value->created_at) }}</span>
                                        </div>
                                        <p>{!! $value->content !!}</p>
                                        <a href="#" data-name-id="{{$value->name}}" data-message-id="{{ $value->id }}" class="reply open-reply-modal">Reply</a>

                                        @foreach ($value->comments as $i => $reply)
                                            <div class="media media-author" style="margin-left: 4%;border-left: 2px solid #ee4263;padding-left: 2%;">
                                                <div class="media-left">
                                                    <img class="media-object" src="{{ asset('web/blog-img/avatar-3.jpg') }}"
                                                    alt="{{ $reply->name }}">
                                                </div>
                                                <div class="media-body">
                                                    <div class="media-heading">
                                                        <h4 style="color: #ee4263">{{ $reply->name }}</h4>
                                                        <span class="time">{{ timeAgo($reply->created_at) }}</span>
                                                    </div>
                                                    <p>{!! $reply->content !!}</p>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                                <!-- /comment -->
                            @endforeach
                        </div>
                    </div>
                    <!-- /post comments -->

                    <!-- post reply -->
                    <div class="section-row">
                        <div class="section-title">
                            <h3 class="title">Leave a reply</h3>
                        </div>
                        <form id="comment_post" class="post-reply">
                            <input type="hidden" name="blog_id" id="blog_id" value={{ $id }}>
                            <div class="row">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <span class="text-danger">Required *</span>
                                            <textarea class="input" name="content" id="content" placeholder="Type Comment Here..."></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <span class="text-danger">Required *</span>
                                            <input class="input" type="text" name="name" placeholder="Full Name">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <span class="text-info">(Optional)</span>
                                            <input class="input" type="email" name="email" placeholder="Email">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <span class="text-info">(Optional)</span>
                                            <input class="input" type="text" name="website" placeholder="Website">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <button class="primary-button">Submit</button>
                                </div>
                            </div>
                        </form>
                    </div>
                    <!-- /post reply -->
                </div>

                <!-- Reply Modal -->
                <div id="customModal" class="custom-modal-overlay">
                    <div class="custom-modal-box">
                        <div class="custom-modal-header">
                            <h4 class="custom-modal-title">Leave Reply to <span id="r_name" style="color: #f0566c;"></span> comment</h4>
                            <span class="custom-modal-close" id="customModalClose">&times;</span>
                        </div>
                        <form id="reply-comment">
                            <div class="custom-modal-body">
                                <input type="hidden" name="comment_id" id="comment_id">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <span class="text-danger">Required *</span>
                                            <textarea class="input" name="content" id="content" placeholder="Type Comment Here..."></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <span class="text-danger">Required *</span>
                                            <input class="input" type="text" name="name" placeholder="Full Name">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <span class="text-info">(Optional)</span>
                                            <input class="input" type="email" name="email" placeholder="Email">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <span class="text-info">(Optional)</span>
                                            <input class="input" type="text" name="website" placeholder="Website">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="custom-modal-footer">
                                <button type="button" class="btn btn-default" id="customModalCancel">Cancel</button>
                                <button type="submit" class="btn btn-primary">Send Reply</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="col-md-4">
                    <!-- ad widget -->
                    <div class="aside-widget text-center">
                        <a href="#" style="display: inline-block;margin: auto;">
                            <img class="img-responsive" src="{{ asset('web/blog-img/ad-3.jpg') }}" alt="">
                        </a>
                    </div>
                    <!-- /ad widget -->

                    <!-- social widget -->
                    <div class="aside-widget">
                        <div class="section-title">
                            <h2 class="title">Social Media</h2>
                        </div>
                        <div class="social-widget">
                            <ul>
                                <li>
                                    <a href="#" class="social-facebook">
                                        <i class="fa fa-facebook"></i>
                                        <span>21.2K<br>Followers</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" class="social-twitter">
                                        <i class="fa fa-twitter"></i>
                                        <span>10.2K<br>Followers</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" class="social-google-plus">
                                        <i class="fa fa-google-plus"></i>
                                        <span>5K<br>Followers</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <!-- /social widget -->

                    <!-- category widget -->
                    <div class="aside-widget">
                        <div class="section-title">
                            <h2 class="title">Categories</h2>
                        </div>
                        <div class="category-widget">
                            <ul>
                                @foreach ($categories as $category)
                                    <li><a href="{{ url('blog/category/' . $category->id) }}">{{ ucwords($category->name) }}
                                            <span>{{ count($category->blogs) }}</span></a></li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <!-- /category widget -->

                    <!-- newsletter widget -->
                    <div class="aside-widget">
                        <div class="section-title">
                            <h2 class="title">Newsletter</h2>
                        </div>
                        <div class="newsletter-widget">
                            <form id="news_post">
                                <p>Stay updated with the latest deals and offers.</p>
                                <input class="input" id="email" name="email" type="email"
                                    placeholder="Enter Your Email" />
                                <button type="submit" class="primary-button">Subscribe</button>
                            </form>
                        </div>
                    </div>
                    <!-- /newsletter widget -->

                    <!-- post widget -->
                    <div class="aside-widget">
                        <div class="aside-widget">
                            <div class="section-title">
                                <h2 class="title">Popular Posts</h2>
                            </div>

                            @foreach ($popular as $key => $value)
                                <div class="post post-widget">
                                    <a class="post-img" href="{{ url('blog/details/' . $value->id) }}">
                                        <img src="{{ asset('uploads/blog/images/' . $value->image) }}"
                                            alt="{{ $value->image }}" />
                                    </a>
                                    <div class="post-body">
                                        <div class="post-category">
                                            <a
                                                href="{{ url('blog/category/' . $value->category->id) }}">{{ ucwords($value->category->name) }}</a>
                                        </div>
                                        <h3 class="post-title">
                                            <a href="{{ url('blog/details/' . $value->id) }}">{{ $value->title }}</a>
                                        </h3>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <!-- /post widget -->

                    <!-- galery widget -->
                    <div class="aside-widget">
                        <div class="section-title">
                            <h2 class="title">Instagram</h2>
                        </div>
                        <div class="galery-widget">
                            <ul>
                                <li><a href="#"><img src="{{ asset('web/blog-img/galery-1.jpg') }}"
                                            alt=""></a></li>
                                <li><a href="#"><img src="{{ asset('web/blog-img/galery-2.jpg') }}"
                                            alt=""></a></li>
                                <li><a href="#"><img src="{{ asset('web/blog-img/galery-3.jpg') }}"
                                            alt=""></a></li>
                                <li><a href="#"><img src="{{ asset('web/blog-img/galery-4.jpg') }}"
                                            alt=""></a></li>
                                <li><a href="#"><img src="{{ asset('web/blog-img/galery-5.jpg') }}"
                                            alt=""></a></li>
                                <li><a href="#"><img src="{{ asset('web/blog-img/galery-6.jpg') }}"
                                            alt=""></a></li>
                            </ul>
                        </div>
                    </div>
                    <!-- /galery widget -->

                    <!-- Ad widget -->
                    <div class="aside-widget text-center">
                        <a href="#" style="display: inline-block;margin: auto;">
                            <img class="img-responsive" src="{{ asset('web/blog-img/ad-1.jpg') }}" alt="">
                        </a>
                    </div>
                    <!-- /Ad widget -->
                </div>
            </div>
            <!-- /row -->
        </div>
        <!-- /container -->
    </div>
    <!-- /SECTION -->

    <!-- FOOTER -->
    @include('site.partials.blog_footer')
    <!-- /FOOTER -->

    <script>
        $(function() {
            // Open modal
            $(document).on('click', '.open-reply-modal', function(e) {
                e.preventDefault();
                var messageId = $(this).data('message-id');
                var name = $(this).data('name-id');
                $('#comment_id').val(messageId);
                if(name) {
                    $('#r_name').html(name.charAt(0).toUpperCase() + name.slice(1));
                }
                $('#customModal').fadeIn();
            });

            // Close modal
            $('#customModalClose, #customModalCancel').on('click', function() {
                $('#customModal').fadeOut();
            });

            // Optional: Close modal on ESC or background click
            $(document).on('keyup', function(e) {
                if (e.key === "Escape") $('#customModal').fadeOut();
            });

            $(document).on('click', function(e) {
                if ($(e.target).is('#customModal')) $('#customModal').fadeOut();
            });

            axios.post(
                "{{ url('blog/add_views/' . $id) }}"
            ).then(function(response) {})
            .catch(function(error) {
                $('#processing-spinner').hide();
                console.log(error);
                somethingWentWrongSweetAlert(JSON.stringify(error.response.data.message));
            });
        });
    </script>
</body>

</html>
