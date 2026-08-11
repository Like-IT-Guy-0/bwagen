<!-- jQuery -->
<script src="{{ asset('assets/plugins/jquery/jquery-3.6.0.min.js') }}"></script>

<!-- jQuery -->
{{-- <script src="{{asset('assets/js/jquery.min.js')}}"></script> --}}

<!-- Axios  -->
<script src="{{ asset('assets/plugins/axios/dist/axios.min.js') }}"></script>

<!-- Bootstrap -->
<script src="{{ asset('viewly_assets/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

<!-- overlayScrollbars -->
<script src="{{ asset('viewly_assets/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js') }}"></script>

<!-- AdminLTE App -->
<script src="{{ asset('viewly_assets/dist/js/adminlte.js') }}"></script>

<!-- PAGE PLUGINS -->
<!-- jQuery Mapael -->
<script src="{{ asset('viewly_assets/plugins/jquery-mousewheel/jquery.mousewheel.js') }}"></script>
<script src="{{ asset('viewly_assets/plugins/raphael/raphael.min.js') }}"></script>
<script src="{{ asset('viewly_assets/plugins/jquery-mapael/jquery.mapael.min.js') }}"></script>
<script src="{{ asset('viewly_assets/plugins/jquery-mapael/maps/usa_states.min.js') }}"></script>

<!-- SweetAlert2 js -->
<script src="{{ asset('assets/js/sweetalert2.min.js') }}"></script>

<!-- ChartJS -->
<script src="{{ asset('viewly_assets/plugins/chart.js/Chart.min.js') }}"></script>

<!-- AdminLTE for demo purposes -->
<script src="{{ asset('viewly_assets/dist/js/demo.js') }}"></script>

<!-- jQuery validations -->
<script src="{{ asset('viewly_assets/plugins/jquery-validation/jquery.validate.min.js') }}"></script>

<!-- DatePicker -->
<script src="{{ asset('assets/plugins/datepicker/datepicker.min.js') }}" type="text/javascript"></script>
<script type="text/javascript" src="{{ asset('viewly_assets/dist/js/moment.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('viewly_assets/dist/js/daterangepicker.min.js') }}"></script>
<!-- Select 2 -->
<script src="{{ asset('assets/plugins/select2/dist/js/select2.min.js') }}"></script>

{{-- <script src="{{asset('assets/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css')}}"></script> --}}
<!-- Masking -->
<script src="{{ asset('assets/plugins/imask/imask.js') }}"></script>

<!-- Tinymce -->
<script src="{{ asset('assets/plugins/tinymce/tinymce.min.js') }}" referrerpolicy="origin"></script>

<!-- Summer Note -->
<script src="{{ asset('viewly_assets/plugins/summernote/summernote-bs4.min.js') }}" referrerpolicy="origin"></script>

<!-- CodeMirror -->
<script src="{{ asset('viewly_assets/plugins/codemirror/codemirror.js') }}"></script>
<script src="{{ asset('viewly_assets/plugins/codemirror/mode/css/css.js') }}"></script>
<script src="{{ asset('viewly_assets/plugins/codemirror/mode/xml/xml.js') }}"></script>
<script src="{{ asset('viewly_assets/plugins/codemirror/mode/htmlmixed/htmlmixed.js') }}"></script>

<!-- dropzone js -->
<script src="{{ asset('viewly_assets/plugins/dropzone/dropzone.min.js') }}"></script>

<!-- general functions js -->
<script src="{{ asset('js/functions.js') }}"></script>

<!-- datatable -->
<script type="text/javascript" language="javascript"
    src="{{ asset('viewly_assets/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script type="text/javascript" language="javascript"
    src="{{ asset('viewly_assets/plugins/datatables/dataTables.bootstrap4.min.js') }}"></script>
<script type="text/javascript" language="javascript"
    src="{{ asset('viewly_assets/plugins/datatables/dataTables.buttons.min.js') }}"></script>
<script type="text/javascript" language="javascript"
    src="{{ asset('viewly_assets/plugins/datatables/buttons.bootstrap4.min.js') }}"></script>
<script type="text/javascript" language="javascript"
    src="{{ asset('viewly_assets/plugins/datatables/jszip.min.js') }}"></script>
<script type="text/javascript" language="javascript"
    src="{{ asset('viewly_assets/plugins/datatables/pdfmake.min.js') }}"></script>
<script type="text/javascript" language="javascript"
    src="{{ asset('viewly_assets/plugins/datatables/vfs_fonts.js') }}"></script>
<script type="text/javascript" language="javascript"
    src="{{ asset('viewly_assets/plugins/datatables/buttons.html5.min.js') }}"></script>
<script type="text/javascript" language="javascript"
    src="{{ asset('viewly_assets/plugins/datatables/buttons.print.min.js') }}"></script>
<script type="text/javascript" language="javascript"
    src="{{ asset('viewly_assets/plugins/datatables/buttons.colVis.min.js') }}"></script>
@stack('page-scripts')
