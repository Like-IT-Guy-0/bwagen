@extends('layouts.app')

<head>
    <style>
        .select2-selection__choice__remove {
            background: red !important;
            position: absolute !important;
            left: -11px !important;
        }
    </style>
</head>

@section('content')
    <section class="content-header p-0">
        <div class="container-fluid p-0">
            <div class="row mb-5">
                <div class="col-sm-8">
                    <h1 class="breadcrumb-title">Stock</h1>
                </div>

                <div class="col-4 pull-right text-right">
                    @can('stock-create')
                        <a class="btn btn-danger" href="{{ url('stock/create') }}">
                            <i class="fas fa-plus mr-2"></i>
                            Create
                        </a>
                    @endcan
                </div>

                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item">Stock Listing</li>
                        <li class="breadcrumb-item active">Stock</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover datatable_listing">
                    <thead>
                        <tr>
                            <th>Sr#</th>
                            <th>Image</th>
                            <th width="200px;">Quick Edit</th>
                            <th>Make</th>
                            <th>Model</th>
                            <th>Package</th>
                            <th>Year</th>
                            <th>Engine</th>
                            <th>Mileage</th>
                            <th>Steering/Trans</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th>Created By</th>
                            <th width="280px;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $key => $value)
                            <tr id="row_{{ $key }}">
                                <td>{{ ++$i }}</td>
                                <td>
                                    @if(isset($value->title_image) && $value->title_image)
                                        <img src="{{asset('uploads/stock/images/'.$value->title_image)}}" width="50px" alt="{{$value->title_image}}">
                                    @endif
                                </td>
                                <td>
                                    <ul class="list-inline">
                                        @can('stock-edit')
                                            <li class="list-inline-item">
                                                <button type="button" class="btn btn-link p-0" data-toggle="modal" data-target="#modal-{{ $value->id }}" onclick="initSelect('category-{{ $value->id }}')">
                                                    <img src="{{ asset('viewly_assets/dist/img/pencil.png') }}" alt="Quick Edit" />
                                                </button>
                                            </li>
                                        @endcan
                                    </ul>
                                </td>
                                <td>
                                    {{ optional($value->make)->name ?? '-' }}
                                </td>
                                <td>{{ optional($value->model)->name ?? '-' }}</td>
                                <td>{{ optional($value->package)->name ?? '-' }}</td>
                                <td>{{ isset($value->registration_year, $value->registration_month) ? $value->registration_year . '/' . $value->registration_month : '-' }}
                                </td>
                                <td>{{ $value->engine_stock ?? '-' }}</td>
                                <td>{{ $value->mileage ?? '-' }}</td>
                                <td>{{ optional($value->fsteering)->value . ' / ' . optional($value->ftransmission)->value ?? '-' }}
                                </td>
                                <td>{{ $value->price ?? '-' }}</td>
                                <td>{{ $value->deleted_at ?? 'Active' }}</td>
                                <td>{{ optional($value->user)->name ?? '-' }}</td>
                                <td>
                                        @can('stock-edit')
                                            <li class="list-inline-item">
                                                <a href="{{ url('stock/edit', $value->id) }}">
                                                    <img src="{{ asset('viewly_assets/dist/img/pencil.png') }}" />
                                                </a>
                                            </li>
                                        @endcan

                                        @can('stock-show')
                                            <li class="list-inline-item">
                                                <a href="{{ url('stock/show', $value->id) }}">
                                                    <img src="{{ asset('viewly_assets/dist/img/eye.png') }}" />
                                                </a>
                                            </li>
                                        @endcan

                                        @can('stock-delete')
                                            @php
                                                $deleteBtn = url('stock/destroy', $value->id);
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
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>Sr#</th>
                            <th>Image</th>
                            <th width="200px;">Quick Edit</th>
                            <th>Make</th>
                            <th>Model</th>
                            <th>Package</th>
                            <th>Year</th>
                            <th>Engine</th>
                            <th>Mileage</th>
                            <th>Steering/Trans</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th>Created By</th>
                            <th width="280px;">Action</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    @foreach ($data as $key => $value)
        <!-- Modal -->
        <div class="modal fade" id="modal-{{ $value->id }}" tabindex="-1" role="dialog" aria-labelledby="modalLabel-{{ $value->id }}" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalLabel-{{ $value->id }}">Change Categories of {{ optional($value->make)->name ?? '-' }} {{ optional($value->model)->name ?? '-' }} {{ optional($value->package)->name ?? '-' }}</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12 mt-3">
                                <div class="form-group">
                                    <strong for="category" class="form-label">Category</strong>
                                    <select id="category-{{ $value->id }}" name="category[]" class="form-control"
                                        style="width: 100%;" multiple>
                                        <option value="">Select</option>
                                        @foreach ($categories as $cat)
                                            <option value="{{ $cat->id }}"
                                                {{ isset($value->category) ? (str_contains($value->category, $cat->id) === true ? 'selected' : '') : '' }}>
                                                {{ ucwords($cat->name) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group">
                                    <strong for="stock_action">Stock Action</strong>
                                    <select id="stock_action-{{ $value->id }}" name="stock_action" class="form-select select2bs4"
                                        style="width: 100%;">
                                        <option value="">Select</option>
                                        @foreach ($stock_actions as $sto)
                                            <option value="{{ $sto->id }}"
                                                {{ isset($value->stock_action) ? ($value->stock_action == $sto->id ? 'selected' : '') : '' }}>
                                                {{ ucwords($sto->value) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-success save-category" data-id="{{ $value->id }}">Save changes</button>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
@endsection

@push('page-scripts')
    <script>
        function initSelect(id) {
            $('#'+id).select2();
        }

        $(document).ready(function () {
            // Handle Save Changes button click
            $('.save-category').on('click', function () {
                let id = $(this).data('id'); // Get the ID from the button
                let selectedCategories = $(`#category-${id}`).val(); // Get selected categories
                let stock_action = $(`#stock_action-${id}`).val(); // Get selected categories
                let url = '/save-category'; // Update with your server endpoint

                // AJAX POST Request
                $.ajax({
                    url: "{{ url('stock/updateCategories') }}",
                    type: 'POST',
                    data: {
                        id: id,
                        categories: selectedCategories,
                        stock_action: stock_action,
                        _token: $('meta[name="csrf-token"]').attr('content'), // Laravel CSRF Token
                    },
                    success: function (response) {
                        if (response.success) {
                            successSweetAlert('Categories updated successfully!');
                            $(`#modal-${id}`).modal('hide'); // Close the modal
                        } else {
                            somethingWentWrongSweetAlert('Failed to update.');
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error('Error:', error);
                        somethingWentWrongSweetAlert('An error occurred while saving data.');
                    },
                });
            });
        });
    </script>
@endpush
