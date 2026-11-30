<script src="{{ asset('web/js/1.4.jquery.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('web/js/1.8.jquery-ui.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('web/js/jquery-3.6.4.min.js') }}"></script>
{{-- Select2 must bind while jQuery 3.6.4 is the active global: universal/jquery.js (1.11) and
     Scripts/jquery-1.7.1.min.js below overwrite window.jQuery afterwards, so keep a reference.
     The full build is required: containerCssClass/dropdownCssClass live in select2/compat/*. --}}
<script src="{{ asset('assets/plugins/select2/dist/js/select2.full.min.js') }}"></script>
<script type="text/javascript">window.BWJQ = window.jQuery;</script>

{{-- get jQuery from the google apis --}}
<script type="text/javascript" src="{{ asset('web/js/universal/jquery.js') }}"></script>

{{-- mega menu  --}}
<script src="{{ asset('web/js/mainmenu/bootstrap.min.js') }}"></script>
<script src="{{ asset('web/js/mainmenu/customeUI.js') }}"></script>

{{-- scroll up  --}}
<script src="{{ asset('web/js/scrolltotop/totop.js') }}" type="text/javascript"></script>

{{-- sticky menu  --}}
<script type="text/javascript" src="{{ asset('web/js/mainmenu/sticky.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('web/js/mainmenu/modernizr.custom.75180.min.js') }}"></script>

{{-- data table --}}
{{-- <script type="text/javascript" src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.js"></script> --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-3-typeahead/4.0.1/bootstrap3-typeahead.min.js"></script>

{{-- <script src="{{ asset('web/bundles/MsAjaxJs?v=J4joXQqg80Lks57qbGfUAfRLic3bXKGafmR6wE4CFtc1') }}" type="text/javascript">
</script> --}}
<script src="{{ asset('web/Scripts/jquery-1.7.1.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('web/Scripts/jquery-ui-1.8.20.min.js') }}" type="text/javascript"></script>
{{-- <script src="{{ asset('web/bundles/WebFormsJs?v=q9E9g87bUDaS624mcBuZsBaM8xn2E5zd-f4FCdIk2cA1') }}"
    type="text/javascript"></script> --}}

<!-- owl carousel -->
<script src="{{ asset('web/js/carouselowl/owl.carousel.js') }}"></script>
<script type="text/javascript" src="{{ asset('web/dark-tooltip/jquery.darktooltip.js') }}"></script>
<script type="text/javascript" src="{{ asset('web/js/universal/custom.js') }}"></script>

<!-- Axios  -->
<script src="{{ asset('assets/plugins/axios/dist/axios.min.js') }}"></script>

{{-- <script src="https://cdn.jsdelivr.net/jquery.validation/1.19.5/jquery.validate.min.js"></script> --}}

<!-- jquery validation -->
<script src="{{ asset('viewly_assets/plugins/jquery-validation/jquery.validate.min.js') }}"></script>

<!-- intlTelInput -->
<script src="{{ asset('assets/plugins/intl-tel-input/js/intlTelInput.min.js') }}"></script>

<!-- SweetAlert2 js -->
<script src="{{ asset('assets/js/sweetalert2.min.js') }}"></script>
<script src="{{ asset('js/functions.js') }}"></script>

{{-- addtional js --}}
@stack('page-scripts')
