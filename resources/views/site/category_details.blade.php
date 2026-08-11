<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->

    <title>{{ ucwords($data->name) }}</title>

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
        .pagination {
            display: flex;
            padding-left: 0;
            list-style: none;
            border-radius: 0.25rem;
        }

        .page-link {
            position: relative;
            display: block;
            padding: 0.5rem 0.75rem;
            margin-left: -1px;
            line-height: 1.25;
            color: #3490dc;
            background-color: #fff;
            border: 1px solid #dee2e6;
        }

        .page-link:hover {
            z-index: 2;
            color: #1d68a7;
            text-decoration: none;
            background-color: #e9ecef;
            border-color: #dee2e6;
        }

        .page-link:focus {
            z-index: 3;
            outline: 0;
            box-shadow: 0 0 0 0.2rem rgba(52, 144, 220, 0.25);
        }

        .page-item:first-child .page-link {
            margin-left: 0;
            border-top-left-radius: 0.25rem;
            border-bottom-left-radius: 0.25rem;
        }

        .page-item:last-child .page-link {
            border-top-right-radius: 0.25rem;
            border-bottom-right-radius: 0.25rem;
        }

        .page-item.active .page-link {
            z-index: 3;
            color: #fff;
            background-color: #3490dc;
            border-color: #3490dc;
        }

        .page-item.disabled .page-link {
            color: #6c757d;
            pointer-events: none;
            cursor: auto;
            background-color: #fff;
            border-color: #dee2e6;
        }

        .pagination-lg .page-link {
            padding: 0.75rem 1.5rem;
            font-size: 1.125rem;
            line-height: 1.5;
        }

        .pagination-lg .page-item:first-child .page-link {
            border-top-left-radius: 0.3rem;
            border-bottom-left-radius: 0.3rem;
        }

        .pagination-lg .page-item:last-child .page-link {
            border-top-right-radius: 0.3rem;
            border-bottom-right-radius: 0.3rem;
        }

        .pagination > li {
            margin-left: 1%;
        }

        .pagination > li>a:hover {
            background-color: #3490dc;
        }

        .myactive {
            background-color: #34dc6f !important;
        }

        .pagination > li > a {
            padding: 10px;
            background-color: #000;
            border-radius: 100px;
            color: white;
        }

        .pagination-sm .page-link {
            padding: 0.25rem 0.5rem;
            font-size: 0.7875rem;
            line-height: 1.5;
        }

        .pagination-sm .page-item:first-child .page-link {
            border-top-left-radius: 0.2rem;
            border-bottom-left-radius: 0.2rem;
        }

        .pagination-sm .page-item:last-child .page-link {
            border-top-right-radius: 0.2rem;
            border-bottom-right-radius: 0.2rem;
        }
    </style>
</head>

<body>
    <!-- HEADER -->
    @include('site.partials.blog_header')
        <!-- PAGE HEADER -->
		<div id="post-header" class="page-header">
			<div class="page-header-bg" style="background-image: url('{{ asset('web/images/cat_bg.jpg') }}');background-position: center;background-size: cover;" ></div>
			<div class="container">
				<div class="row">
					<div class="col-md-12" style="text-align: center;">
						<h1>{{$data->name}}</h1>
					</div>
				</div>
			</div>
		</div>
		<!-- /PAGE HEADER -->
    <!-- HEADER -->

    <!-- SECTION -->
    <div class="section">
        <!-- container -->
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-8">
                    @if(count($blogs) == 0)
                        <h1 style="text-align: center;margin: 5%;">Found Nothing</h1>
                    @endif
                    @foreach ($blogs as $key => $value)
                        <div class="post post-row">
                            <a class="post-img" href="{{ url('blog/details/' . $value->id) }}">
                                <img src="{{ asset('uploads/blog/images/' . $value->image) }}"
                                    alt="{{ $value->image }}" />
                            </a>
                            <div class="post-body">
                                <div class="post-category">
                                    <a style="color: #a4c52d; font-weight: 800; font-size: large;"
                                        href="{{ url('blog/category/' . $value->category->id) }}">
                                        {{ ucwords($value->category->name) }}
                                    </a>
                                </div>
                                <h3 class="post-title">
                                    <a href="{{ url('blog/details/' . $value->id) }}">{{ $value->title }}</a>
                                </h3>
                                <ul class="post-meta">
                                    <li><a href="{{url('blogs_author')}}">Bwagen</a></li>
                                    <li>{{ $value->created_at->format('d-M-Y') }}</li>
                                </ul>
                                <p>{!! Str::limit(strip_tags($value->content), 30) !!}</p>
                            </div>
                        </div>
                        <hr>
                    @endforeach

                    {{-- Pagination Links --}}
                    <div class="col-md-12 content-right">
                        <br>
                        <div class="pagination content-right" style="display: block;width: 100%;">
                            @if ($blogs->hasPages())
                                <ul class="pagination content-right" style="display: content;width: 100%;float: right;">
                                    {{-- Previous Page Link --}}
                                    @if ($blogs->onFirstPage())
                                        <li><a href="#" rel="prev">«</a></li>
                                    @else
                                        <li><a href="{{ $blogs->previousPageUrl() . '&' . http_build_query(request()->except('page')) }}"
                                                rel="prev">«</a></li>
                                    @endif

                                    {{-- Pagination Elements --}}
                                    @foreach ($blogs->getUrlRange(1, $blogs->lastPage()) as $page => $url)
                                        @if ($page == $blogs->currentPage())
                                            <li class=""><a class="myactive KI-btn text-white"
                                                    href="{{ $url . '&' . http_build_query(request()->except('page')) }}">{{ $page }}</a>
                                            </li>
                                        @else
                                            <li><a
                                                    href="{{ $url . '&' . http_build_query(request()->except('page')) }}">{{ $page }}</a>
                                            </li>
                                        @endif
                                    @endforeach

                                    {{-- Next Page Link --}}
                                    @if ($blogs->hasMorePages())
                                        <li><a href="{{ $blogs->nextPageUrl() . '&' . http_build_query(request()->except('page')) }}"
                                                rel="next">»</a></li>
                                    @else
                                        <li><a href="#">»</a></li>
                                    @endif
                                </ul>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /container -->
    </div>
    <!-- /SECTION -->

    <!-- FOOTER -->
    @include('site.partials.blog_footer')
    <!-- /FOOTER -->
</body>

</html>
