<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->

    <title>Bwagen :: Blog</title>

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
        /* .post-category a {
            color: #ffffff !important;
        } */
    </style>
</head>

<body>
    <!-- HEADER -->
    @include('site.partials.blog_header')
    <!-- HEADER -->

    <!-- HOT SECTION -->
    <div class="section">
        <div class="container">
            <div id="hot-post" class="row hot-post">
                @isset($topThree[0]->id)
                    <div class="col-md-8 hot-post-left" style="height: 495px !important;">
                        <div class="post post-thumb" style="height: 495px !important;">
                            <a class="post-img" href="{{url('blog/details/'.$topThree[0]->id)}}" style="height: 495px !important;">
                                <img src="{{ asset('uploads/blog/images/'.$topThree[0]->image) }}" alt="{{$topThree[0]->image}}"></a>
                            <div class="post-body">
                                <div class="post-category">
                                    <a style="color: #a4c52d;font-weight: 800;font-size: large;" href="{{url('blog/category/'.$topThree[0]->category->id)}}">{{ucwords($topThree[0]->category->name)}}</a>
                                </div>
                                <h3 class="post-title title-lg">
                                    <a href="{{url('blog/details/'.$topThree[0]->id)}}">{{ $topThree[0]->title }}</a>
                                </h3>
                                <ul class="post-meta">
                                    <li><a href="{{url('blogs_author')}}">Bwagen</a></li>
                                    <li>{{$topThree[0]->created_at->format('d-M-Y')}}</li>
                                    <li><i class="fa fa-eye"></i> {{$topThree[0]->views}}</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                @endisset

                @isset($topThree[1]->id)
                    <div class="col-md-4 hot-post-right" style="height: 244px !important;">
                        <div class="post post-thumb" style="height: 244px !important;">
                            <a class="post-img" href="{{url('blog/details/'.$topThree[1]->id)}}" style="height: 244px !important;">
                                <img src="{{ asset('uploads/blog/images/'.$topThree[1]->image) }}" alt="{{$topThree[1]->image}}"></a>
                            <div class="post-body">
                                <div class="post-category">
                                    <a style="color: #a4c52d;font-weight: 800;font-size: large;" href="{{url('blog/category/'.$topThree[1]->category->id)}}">{{ucwords($topThree[1]->category->name)}}</a>
                                </div>
                                <h3 class="post-title title-lg">
                                    <a href="{{url('blog/details/'.$topThree[1]->id)}}">{{ $topThree[1]->title }}</a>
                                </h3>
                                <ul class="post-meta">
                                    <li><a href="{{url('blogs_author')}}">Bwagen</a></li>
                                    <li>{{$topThree[1]->created_at->format('d-M-Y')}}</li>
                                    <li><i class="fa fa-eye"></i> {{$topThree[1]->views}}</li>
                                </ul>
                            </div>
                        </div>

                        @isset($topThree[2]->id)
                            <div class="post post-thumb" style="height: 244px !important;">
                                <a class="post-img" href="{{url('blog/details/'.$topThree[2]->id)}}" style="height: 244px !important;">
                                    <img src="{{ asset('uploads/blog/images/'.$topThree[2]->image) }}" alt="{{$topThree[2]->image}}" style="height: 244px !important;"/>
                                </a>
                                <div class="post-body">
                                    <div class="post-category">
                                        <a style="color: #a4c52d;font-weight: 800;font-size: large;" href="{{url('blog/category/'.$topThree[2]->category->id)}}">{{ucwords($topThree[2]->category->name)}}</a>
                                    </div>
                                    <h3 class="post-title title-lg">
                                        <a href="{{url('blog/details/'.$topThree[2]->id)}}">{{ $topThree[2]->title }}</a>
                                    </h3>
                                    <ul class="post-meta">
                                        <li><a href="{{url('blogs_author')}}">Bwagen</a></li>
                                        <li>{{$topThree[2]->created_at->format('d-M-Y')}}</li>
                                        <li><i class="fa fa-eye"></i> {{$topThree[2]->views}}</li>
                                    </ul>
                                </div>
                            </div>
                        @endisset
                    </div>
                @endisset
            </div>
        </div>
    </div>
    <!-- HOT SECTION -->

    <!-- SECTION -->
    <div class="section">
        <div class="container">
            <div class="row">
                <div class="col-md-8">

                    <div class="row">
                        <div class="col-md-12">
                            <div class="section-title">
                                <h2 class="title">Recent posts</h2>
                            </div>
                        </div>

                        @foreach ($recent as $key => $value)
                            <div class="col-md-6">
                                <div class="post">
                                    <a class="post-img" href="{{url('blog/details/'.$value->id)}}">
                                        <img src="{{ asset('uploads/blog/images/'.$value->image) }}" alt="{{$value->image}}" style="height: 280px !important;"/>
                                    </a>
                                    <div class="post-body">
                                        <div class="post-category">
                                            <a style="color: #a4c52d;font-weight: 800;font-size: large;" href="{{url('blog/category/'.$value->category->id)}}">{{ucwords($value->category->name)}}</a>
                                        </div>
                                        <h3 class="post-title">
                                            <a href="{{url('blog/details/'.$value->id)}}">{{ $value->title }}</a>
                                        </h3>
                                        <ul class="post-meta">
                                            <li><a href="{{url('blogs_author')}}">Bwagen</a></li>
                                            <li>{{$value->created_at->format('d-M-Y')}}</li>
                                            <li><i class="fa fa-eye"></i> {{$value->views}}</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- By Categories -->
                    @foreach ($categories as $category)
                        @if(count($category->blogs) > 0)
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="section-title">
                                        <h2 class="title">{{ strtoupper($category->name) }}</h2>
                                    </div>
                                </div>

                                @foreach ($category->blogs as $value)
                                    <div class="col-md-4">
                                        <div class="post post-sm">
                                            <a class="post-img" href="{{url('blog/details/'.$value->id)}}">
                                                <img src="{{ asset('uploads/blog/images/'.$value->image) }}" alt="{{$value->image}}" style="height: 135px !important;"/>
                                            </a>
                                            <div class="post-body">
                                                <div class="post-category">
                                                    <a style="color: #a4c52d;font-weight: 800;font-size: large;" href="{{url('blog/category/'.$value->category->id)}}">{{ucwords($value->category->name)}}</a>
                                                </div>
                                                <h3 class="post-title title-sm">
                                                    <a href="{{url('blog/details/'.$value->id)}}">{{ $value->title }}</a>
                                                </h3>
                                                <ul class="post-meta">
                                                    <li><a href="{{url('blogs_author')}}">Bwagen</a></li>
                                                    <li>{{$value->created_at->format('d-M-Y')}}</li>
                                                    <li><i class="fa fa-eye"></i> {{$value->views}}</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    @endforeach
                </div>

                <div class="col-md-4">
                    <!-- ad widget-->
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
                                    <li><a style="color: #a4c52d;font-weight: 800;font-size: large;" href="{{url('blog/category/'.$category->id)}}">{{ ucwords($category->name) }} <span>{{count($category->blogs)}}</span></a></li>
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
                                <input class="input" id="email" name="email" type="email" placeholder="Enter Your Email"/>
                                <button type="submit" class="primary-button">Subscribe</button>
                            </form>
                        </div>
                    </div>
                    <!-- /newsletter widget -->

                    <!-- post widget -->
                    <div class="aside-widget">
                        <div class="section-title">
                            <h2 class="title">Popular Posts</h2>
                        </div>

                        @foreach ($popular as $key => $value)
                            <div class="post post-widget">
                                <a class="post-img" href="{{url('blog/details/'.$value->id)}}">
                                    <img src="{{ asset('uploads/blog/images/'.$value->image) }}" alt="{{$value->image}}"/>
                                </a>
                                <div class="post-body">
                                    <div class="post-category">
                                        <a style="color: #a4c52d;font-weight: 800;font-size: large;" href="{{url('blog/category/'.$value->category->id)}}">{{ucwords($value->category->name)}}</a>
                                    </div>
                                    <h3 class="post-title">
                                        <a href="{{url('blog/details/'.$value->id)}}">{{ $value->title }}</a>
                                    </h3>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <!-- /post widget -->
                </div>
            </div>
        </div>
    </div>
    <!-- /SECTION -->

    <!-- SECTION -->
    <div class="section">
        <div class="container">
            <div class="row">
                <!-- ad -->
                <div class="col-md-12 section-row text-center">
                    <a href="#" style="display: inline-block;margin: auto;width: 100%;">
                        <img class="img-responsive" src="{{ asset('web/blog-img/ad-2.jpg') }}" style="width: 100%;" alt="ad">
                    </a>
                </div>
                <!-- /ad -->
            </div>
        </div>
    </div>
    <!-- /SECTION -->

    <!-- SECTION -->
    <div class="section">
        <div class="container">
            <div class="row">
                @foreach ($categories as $category)
                    @isset($category->blogs[0])
                        <div class="col-md-4">
                            <div class="section-title">
                                <h2 class="title">{{ ucwords($category->name) }}</h2>
                            </div>

                            <div class="post">
                                <a class="post-img" href="{{url('blog/details/'.$category->blogs[0]->id)}}">
                                    <img src="{{ asset('uploads/blog/images/'.$category->blogs[0]->image) }}" alt="{{$category->blogs[0]->image}}" style="height: 135px !important;"/>
                                </a>
                                <div class="post-body">
                                    <div class="post-category">
                                        <a style="color: #a4c52d;font-weight: 800;font-size: large;" href="{{url('blog/category/'.$category->blogs[0]->category->id)}}">{{ucwords($category->blogs[0]->category->name)}}</a>
                                    </div>
                                    <h3 class="post-title">
                                        <a href="{{url('blog/details/'.$category->blogs[0]->id)}}">{{ $category->blogs[0]->title }}</a>
                                    </h3>
                                    <ul class="post-meta">
                                        <li><a href="{{url('blogs_author')}}">Bwagen</a></li>
                                        <li>{{$category->blogs[0]->created_at->format('d-M-Y')}}</li>
                                        <li><i class="fa fa-eye"></i> {{$category->blogs[0]->views}}</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endisset
                @endforeach
            </div>


            <div class="row" style="display: inline !important;">
                @foreach ($random as $group)
                    <div class="row">
                        @foreach ($group as $blog)
                            <div class="col-md-4">
                                <div class="post post-widget">
                                    <a class="post-img" href="{{ url('blog/details/' . $blog->id) }}">
                                        <img src="{{ asset('uploads/blog/images/' . $blog->image) }}" alt="{{ $blog->image }}"/>
                                    </a>
                                    <div class="post-body">
                                        <div class="post-category">
                                            <a href="{{ url('blog/category/' . $blog->category->id) }}">
                                                {{ ucwords($blog->category->name) }}
                                            </a>
                                        </div>
                                        <h3 class="post-title">
                                            <a href="{{ url('blog/details/' . $blog->id) }}">
                                                {{ $blog->title }}
                                            </a>
                                        </h3>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <!-- /SECTION -->

    <!-- SECTION -->
    <div class="section">

        <div class="container">

            <div class="row">
                <div class="col-md-8">
                    @foreach ($randomLast as $key => $value)
                        <div class="post post-row">
                            <a class="post-img" href="{{url('blog/details/'.$value->id)}}">
                                <img src="{{ asset('uploads/blog/images/'.$value->image) }}" alt="{{$value->image}}"/>
                            </a>
                            <div class="post-body">
                                <div class="post-category">
                                    <a style="color: #a4c52d;font-weight: 800;font-size: large;" href="{{url('blog/category/'.$value->category->id)}}">{{ucwords($value->category->name)}}</a>
                                </div>
                                <h3 class="post-title">
                                    <a href="{{url('blog/details/'.$value->id)}}">{{ $value->title }}</a>
                                </h3>
                                <ul class="post-meta">
                                    <li><a href="{{url('blogs_author')}}">Bwagen</a></li>
                                    <li>{{$value->created_at->format('d-M-Y')}}</li>
                                    <li><i class="fa fa-eye"></i> {{$value->views}}</li>
                                </ul>
                                <p>{!! Str::limit(strip_tags($value->content), 30) !!}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="col-md-4">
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

        </div>

    </div>
    <!-- /SECTION -->

    <!-- FOOTER -->
    @include('site.partials.blog_footer')
    <!-- /FOOTER -->
</body>

</html>
