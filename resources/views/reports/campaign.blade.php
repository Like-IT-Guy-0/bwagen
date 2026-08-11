@extends('layouts.app')

@section('content')
    <section class="content-header p-0">
        <div class="container-fluid p-0">
            <div class="row mb-5">
                <div class="col-sm-12">
                    <h1 class="breadcrumb-title">Campaign</h1>
                </div>

                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item">Report</li>
                        <li class="breadcrumb-item active">Campaign</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <form method="get">
        <div class="row mb-3">
            <div class="col-lg-5 col-md-5 col-sm-5">
                <div class="form group">
                    <label for="dates">Filter By Dates</label>
                    <input type="text" name="dates" id="dates" placeholder="Filter By Dates" class="form-control w-100" value="{{app('request')->input('dates')}}" autocomplete="off">
                </div>
            </div>

            <div class="col-lg-5 col-md-5 col-sm-5">
                <div class="form group">
                    <label for="dates">Available Campaign</label>
                    <select name="campaign_id" id="campaign_id" class="form-control w-100 select2bs4">
                        <option value="">Select</option>
                        @if (isset($campaignList[0]))
                            @foreach ($campaignList as $row)
                                <option value="{{ $row->id }}"
                                {{ $row->id == app('request')->input('campaign_id') ? "selected" : ""}}>{{ $row->compaign_name }}</option>
                            @endforeach
                        @endif
                    </select>
                </div>
            </div>

            <div class="col-lg-2 col-md-2 col-sm-2">
                <div class="form group">
                    <label for="btn-sub">-</label><br>
                    <a href="{{url('report/campaign')}}" id="btn-sub" class="btn btn-info">Reset</a>
                    <button type="submit" id="btn-sub" class="btn btn-danger">Apply Filter</button>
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
                            <th>Sr#</th>
                            <th>Campaign ID</th>
                            <th>Campaign Name</th>
                            <th>Campaign Details</th>
                            <th>Client ID</th>
                            <th>Date Added</th>
                            <th>Status</th>
                            <th width="280px">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($campaigns as $key => $campaign)
                            @if(isset($campaign->compaignAdditionalField[0]))
                                <tr id="row_{{ $key }}">
                                    <td>{{ ++$i }}</td>
                                    <td>{{ $campaign->compaign_id }}</td>
                                    <td>{{ $campaign->compaign_name }}</td>
                                    <td>@if(isset($campaign->compaignAdditionalField[0])) <span class="badge bg-green">completed</span> @else <span class="badge bg-red">uncompleted</span> @endif</td>
                                    <td>{{ $campaign->client->client_id }}</td>
                                    <td>{{ $campaign->date_added }}</td>
                                    <td>{{ $campaign->deleted_at??'Active' }}</td>
                                    <td>
                                        <ul class="list-inline">
                                            @can('compaign-edit')
                                                <li class="list-inline-item">
                                                    <a href="{{ url('compaigns/edit', $campaign->id) }}">
                                                        <img src="{{ asset('viewly_assets/dist/img/pencil.png') }}" />
                                                    </a>
                                                </li>
                                            @endcan

                                            @can('compaign-show')
                                                <li class="list-inline-item">
                                                    <a href="{{ url('compaigns/show', $campaign->id) }}">
                                                        <img src="{{ asset('viewly_assets/dist/img/eye.png') }}" />
                                                    </a>
                                                </li>
                                            @endcan

                                            @can('compaign-delete')
                                                @php
                                                    $deleteBtn = url('compaigns/destroy', $campaign->id);
                                                @endphp
                                                <li class="list-inline-item">
                                                    <a href="#"
                                                        onclick="deleteByAxios('row_{{ $key }}', '{{ $deleteBtn }}')">
                                                        <img src="{{ asset('viewly_assets/dist/img/trash.png') }}" />
                                                    </a>
                                                </li>
                                            @endcan
                                        </ul>
                                    </td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>Sr#</th>
                            <th>Campaign ID</th>
                            <th>Campaign Name</th>
                            <th>Campaign Details</th>
                            <th>Client ID</th>
                            <th>Date Added</th>
                            <th>Status</th>
                            <th width="280px">Action</th>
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
