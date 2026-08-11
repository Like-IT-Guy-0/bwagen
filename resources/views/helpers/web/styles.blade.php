{{-- Favicon --}}
<link rel="shortcut icon" href='{{ asset('favicon.png') }}'>
<link rel="shortcut icon" type="image/png" href="{{ asset('favicon.png') }}" />

{{-- Google fonts - witch you want to use - (rest you can just remove) --}}
<link
    href='http://fonts.googleapis.com/css?family=Open+Sans:300,300italic,400,400italic,600,600italic,700,700italic,800,800italic'
    rel='stylesheet' type='text/css'>
<link href='http://fonts.googleapis.com/css?family=Droid+Serif:400,400italic,700,700italic' rel='stylesheet'
    type='text/css'>
<link href='http://fonts.googleapis.com/css?family=Roboto:100,200,300,400,500,700,800' rel='stylesheet' type='text/css'>

<link rel="stylesheet" href='{{ asset('web/css/reset.css') }}' type="text/css" />
<link rel="stylesheet" href='{{ asset('web/css/style.css') }}' type="text/css" />
{{-- <link rel="stylesheet" href='{{ asset('web/css/font-awesome/css/font-awesome.min.css') }}'> --}}
<!-- Font Awesome -->
<link rel="stylesheet" href="{{ asset('web/font-awesome/css/font-awesome.min.css') }}">

{{-- responsive devices styles --}}
<link rel="stylesheet" media="screen" href='{{ asset('web/css/responsive-leyouts.css') }}' type="text/css" />
<link href='{{ asset('web/js/mainmenu/bootstrap.min.css') }}' rel="stylesheet">
<link href='{{ asset('web/js/mainmenu/menu.css') }}' rel="stylesheet">
<link rel="stylesheet" media="screen" href='{{ asset('web/css/custom.css') }}' type="text/css" />
<link href="{{ asset('web/css/jquery-ui.css') }}" rel="Stylesheet" type="text/css" />
<link href="{{ asset('web/dark-tooltip/darktooltip.css') }}" rel="Stylesheet" type="text/css" />

<!-- intlTelInput -->
<link rel="stylesheet" href="{{ asset('assets/plugins/intl-tel-input/css/intlTelInput.min.css') }}">

<!-- SweetAlert2 css -->
<link rel="stylesheet" href="{{ asset('assets/css/sweetalert2.min.css') }}">

{{-- addtional css --}}
@stack('page-style')
