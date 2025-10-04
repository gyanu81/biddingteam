@extends('layouts.master')

@section('title', 'Add Sub-Categories ')

@section('page-css')
<link rel="stylesheet" href="{{ asset('css/sweetalert2.min.css') }}">
<style>
    /* Add your custom styles here */
</style>
<style>
    /* Adjust the position of the search box to the right */
    .dataTables_filter {
        float: right;
    }

    /* Flexbox styles to align items horizontally */
    .dataTables_wrapper .top {
        display: flex;
        justify-content: space-between;
        /* Align items to opposite ends */
        align-items: center;
    }

    /* Adjust the margin between elements */
    .dataTables_filter,
    .dataTables_length {
        margin-left: 10px;
        /* Add some space between the search box and the "Show entries" dropdown */
    }
</style>
@endsection

@section('main-content')

<div class="main-container container-fluid">
    <div id="responseMessage" class="alert d-none" role="alert"></div>
    <h2 class="bg-gray-300 text-center" scope="col">Add Sub-Categories </h2>
    <div class="row">
        <div class="col-sm-12 col-md-12 col-lg-12 col-xl-12">
            <!-- Add Company Form -->
            <form id="addCompanyForm" method="POST" action="{{ route('add_subcategories_dashboard_post') }}">
                @csrf
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col s12 m6">
                                <!-- Contact Name -->
                                <div class="form-group col">
                                    <label for="category_name">Category Name</label> <span class="text-danger"></span>
                                    <select id="category_name" name="category_name" class="form-control" required>
                                        <option value="">Select your Category</option>
                                        @foreach($category as $list)
                                        <option value="{{ $list->id }}|{{ $list->Categories_name }}">{{ $list->Categories_name }}</option>
                                        @endforeach
                                    </select>
                                    @if($errors->has('category_name'))
                                    <div class="text-danger">
                                        {{ $errors->first('category_name') }}
                                    </div>
                                    @endif
                                </div>
                                <div class="form-group">
                                    <label for="sub_categoryName">Sub-Categories Name</label>
                                    <input type="text" class="form-control" id="sub_categoryName" name="sub_categoryName" required>
                                </div>
                            </div>


                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">Add Sub-Categories </button>

                    </div>
                </div>
            </form>
        </div>
    </div>

</div>

@endsection

@section('bottom-js')
<script>
    $(document).ready(function() {
        // Initialize DataTables with custom search box position
        $('#data-table').DataTable({
            "dom": '<"top"lfr>t<"bottom"ip>'
        });
    });
</script>

<script src="{{ asset('assets/js/vendor/datatables.min.js') }}"></script>
<!-- Other scripts can be added here if needed -->

@endsection