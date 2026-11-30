{{-- Favicon --}}
<link rel="shortcut icon" href='{{ asset('favicon.png') }}'>
<link rel="shortcut icon" type="image/png" href="{{ asset('favicon.png') }}" />

{{-- Brand typography: Barlow Condensed (display) + Barlow (body), Open Sans kept as fallback --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link
    href='https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@500;600;700;800&family=Barlow:wght@400;500;600;700&family=Open+Sans:wght@400;600;700&display=swap'
    rel='stylesheet' type='text/css'>

<link rel="stylesheet" href='{{ asset('web/css/reset.css') }}' type="text/css" />
<link rel="stylesheet" href='{{ asset('web/css/style.css') }}' type="text/css" />
{{-- <link rel="stylesheet" href='{{ asset('web/css/font-awesome/css/font-awesome.min.css') }}'> --}}
<!-- Font Awesome -->
<link rel="stylesheet" href="{{ asset('web/font-awesome/css/font-awesome.min.css') }}">

{{-- responsive devices styles --}}
<link rel="stylesheet" media="screen" href='{{ asset('web/css/responsive-leyouts.css') }}' type="text/css" />
<link href='{{ asset('web/js/mainmenu/bootstrap.min.css') }}' rel="stylesheet">
<link href='{{ asset('web/js/mainmenu/menu.css') }}' rel="stylesheet">
{{-- Select2 (header stock search panel) -- loaded before custom.css so brand overrides win --}}
<link rel="stylesheet" href="{{ asset('assets/plugins/select2/dist/css/select2.min.css') }}">
<link rel="stylesheet" media="screen" href='{{ asset('web/css/custom.css') }}' type="text/css" />
<link href="{{ asset('web/css/jquery-ui.css') }}" rel="Stylesheet" type="text/css" />
<link href="{{ asset('web/dark-tooltip/darktooltip.css') }}" rel="Stylesheet" type="text/css" />

<!-- intlTelInput -->
<link rel="stylesheet" href="{{ asset('assets/plugins/intl-tel-input/css/intlTelInput.min.css') }}">

<!-- SweetAlert2 css -->
<link rel="stylesheet" href="{{ asset('assets/css/sweetalert2.min.css') }}">

{{-- addtional css --}}
@stack('page-style')
