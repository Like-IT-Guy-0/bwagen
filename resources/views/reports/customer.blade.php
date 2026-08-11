@extends('layouts.app')

@section('content')
    <section class="content-header p-0">
        <div class="container-fluid p-0">
            <div class="row mb-5">
                <div class="col-sm-12">
                    <h1 class="breadcrumb-title">Customer</h1>
                </div>

                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item">Report</li>
                        <li class="breadcrumb-item active">Customer</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <form method="get">
        <div class="row mb-3">

                <div class="col-lg-6 col-md-6 col-sm-6">
                    <div class="form group">
                        <label for="dates">Filter By Dates</label>
                        <input type="text" name="dates" id="dates" placeholder="Filter By Dates" class="form-control w-100" value="{{app('request')->input('dates')}}" autocomplete="off">
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-6">
                    <div class="form group">
                        <label for="btn-sub">-</label><br>
                        <a href="{{url('report/customer')}}" id="btn-sub" class="btn btn-info">Reset</a>
                        <button type="submit" id="btn-sub" class="btn btn-danger">Apply Dates</button>
                    </div>
                </div>

        </div>
    </form>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table id="example" class="table table-striped table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Caller ID</th>
                            <th>Name</th>
                            <th>Campaign</th>
                            <th>Contact</th>
                            <th>Email</th>
                            <th style="width: 5%">Status</th>
                            <th>Notes</th>
                            <th>Script</th>
                            <th style="width: 50%">Fields</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($customers as $key => $customer)
                            <tr id="row_{{ $key }}">
                                <td>{{ $customer->order_id }}</td>
                                <td>{{ $customer->caller_id }}</td>
                                <td>{{ $customer->name }}</td>
                                <td>{{ isset($customer->campaign->compaign_name) ? $customer->campaign->compaign_name : 'none' }}
                                </td>
                                <td>{{ $customer->contact }}</td>
                                <td>{{ $customer->email }}</td>
                                <td>{{ $customer->deleted_at ?? 'Active' }}</td>
                                <td>
                                    <p class="c-show-read-more">{!! $customer->notes !!}</p>
                                </td>
                                <td>
                                    {{-- <p class="c-show-read-more"> --}}
                                    @if (isset($customer->additional_data->data))
                                        @if ($customer->additional_data->data != '')
                                            @foreach (json_decode($customer->additional_data->data) as $key => $value)
                                                @if ($key == 'script')
                                                    @foreach ($value as $index => $option)
                                                        <p class="form-group">
                                                            @if ($index == 'script_description')
                                                                <p class="c-show-read-more">
                                                                    <b>{{ Str::ucfirst(str_replace('_', ' ', $index)) }}:</b>{{ $option }}
                                                                </p>
                                                            @else
                                                                <p><b>{{ Str::ucfirst(str_replace('_', ' ', $index)) }}:</b>{{ $option }}
                                                                </p>
                                                            @endif
                                                        </p>
                                                    @endforeach
                                                @endif
                                            @endforeach
                                        @endif
                                    @endif
                                    {{-- </p> --}}
                                </td>
                                <td>
                                    <p class="c-show-read-more">
                                        @if (isset($customer->additional_data->data))
                                            @if ($customer->additional_data->data != '')
                                                @foreach (json_decode($customer->additional_data->data) as $key => $value)
                                                    @if ($key == 'fields')
                                                        @foreach ($value as $index => $option)
                                                            <div class="form-group">
                                                                <strong>{{ Str::ucfirst(str_replace('_', ' ', $index)) }}:</strong>
                                                                {{ $option ? $option : '-------' }}
                                                            </div>
                                                        @endforeach
                                                    @endif
                                                @endforeach
                                            @endif
                                        @endif
                                    </p>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>Order ID</th>
                            <th>Caller ID</th>
                            <th>Name</th>
                            <th>Campaign</th>
                            <th>Contact</th>
                            <th>Email</th>
                            <th style="width: 5%">Status</th>
                            <th>Notes</th>
                            <th>Script</th>
                            <th style="width: 50%">Fields</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('page-scripts')
    <script>
        $('input[name="dates"]').daterangepicker({
            uiLibrary: 'bootstrap4'
        });

        var old_dates = "{{app('request')->input('dates')}}";
        if(old_dates == "") {
            $('input[name="dates"]').val(null);
        }

        $(document).ready(function() {
            $('#example thead th').each(function() {
                var title = $(this).text();
                // $(this).append('<br><input type="text" placeholder="' + title +
                //     '"  style="width: 80px"/>');
                $(this).append('<br><input type="text" placeholder="Filter" style="width: 80px"/>');
            });

            var table = $('#example').DataTable({
                lengthChange: false,
                "autoWidth": false,
                buttons: ['copy', 'excel', 'colvis'],
                initComplete: function() {
                    // Apply the search
                    this.api()
                        .columns()
                        .every(function() {
                            var that = this;

                            $('input', this.header()).on('keyup change clear', function() {
                                if (that.search() !== this.value) {
                                    that.search(this.value).draw();
                                }
                            });
                        });
                },
            });

            table.buttons().container().appendTo('#example_wrapper .col-md-6:eq(0)');
        });
    </script>
@endpush
