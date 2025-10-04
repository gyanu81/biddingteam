@extends('layouts.master')
@section('title')
Categories
@endsection
@section('page-css')
<link rel="stylesheet" href="{{ asset('css/sweetalert2.min.css') }}">
<style>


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
    .form {
        text-transform: uppercase;
        /* For display purposes */
    }
</style>
@endsection

@section('main-content')

<div class="main-container container-fluid">
    <div id="responseMessage" class="alert d-none" role="alert"></div>
    <div class="row">
        <div class="col-sm-12 col-md-12 col-lg-12 col-xl-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Categories List</h3>
                    <a href="#" class="btn btn-info" id="addLeads" data-toggle="modal" data-target="#addLeadModal">
                        Add Categories <i class="side-menu__icon fe fe-plus"></i>
                    </a>




                </div>
                </br>



                <!-- Add Lead Modal -->
                <div class="modal fade" id="addLeadModal" tabindex="-1" role="dialog" aria-labelledby="addLeadModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="addLeadModalLabel">Add Categories</h5>
                                <button type="button" class="btn btn-danger" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <form id="addLeadForm" method="POST" action="{{route('add_Categories_post')}}">
                                @csrf
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col s12 m6">
                                            <!-- Contact Name -->
                                            <div class="form-group">
                                                <label for="Categories_name">Categories Name</label>
                                                <input type="text" class="form-control toUpperCase" id="Categories_name" name="Categories_name" required>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="row">

                                      

                                    </div>
                                    <!-- Country, Mobile No, Email -->

                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary">Add Categories</button>
                                </div>
                        </div>

                        </form>
                    </div>
                </div>



                <div class="tab-content">
                    <div class="tab-pane active" id="tab5">
                        <div class="table-responsive">
                            <table id="data-table" class="table table-bordered text-nowrap mb-0">
                                <thead class="border-top">


                                    <tr style="background-color:#438fd6;">

                                        <th width="10" style="color: white;" class="bg-transparent border-bottom-0">
                                            Sl. No</th>
                                        
                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                            Categories Name</th>
                                       
                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                            Status</th>
                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                            Actions </th>


                                    </tr>


                                </thead>
                                <tbody>
                                    @if (count($Categories ?? []) > 0)
                                    @foreach ($Categories as $lead)
                                    <tr>


                                        </td>
                                        <td> {{ $loop->iteration}}</td>
                                      
                                        <td> {{ $lead->Categories_name ?? '' }}</td>
                                      




                                        <td>{{ $lead->Status ?? '' }}</td>
                                        <td>
                                            <div class="g-2">

                                                <a href="{{route('edit_category', [$lead->id])}}" class="btn btn-sm btn-icon float-left btn-primary ml-2" data-bs-toggle="tooltip" data-bs-original-title="Edit"><span class="i-edit fs-14"></span>Edit</a>
                                                &nbsp; &nbsp;
                                                <a href="#" class="btn btn-sm btn-icon btn-danger deleteclick" onclick="deletedata('delete-form-{{$lead->id}}')" data-id="delete-form-{{$lead->id}}" data-toggle="tooltip" data-placement="top" title="Want To Delete !!!">

                                                    <span class="fe fe-trash-2 fs-14">Delete</span>
                                                    <form method="post" action="{{route('deleteCategories',$lead->id)}}" id="delete-form-{{$lead->id}}">
                                                        @csrf
                                                    </form>
                                                </a><br>

                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                    @else
                                    <tr>
                                        <td colspan="8">No record found</td>
                                    </tr>
                                    @endif

                                </tbody>






                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- COL END -->

        <!-- COL END -->
    </div>
    <!-- ROW-2 END -->


    <!-- ROW-3 END -->

    <!-- ROW-4 -->
    <div class="row">
        <div class="col-12 col-sm-12">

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
<script src="{{ asset('js/sweetalert2.min.js') }}"></script>
<script>
    function deletedata(A) {
        $id = '#' + A;
        $('body').removeClass('timer-alert');
        swal({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#0CC27E',
            cancelButtonColor: '#FF586B',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'No, cancel!',
            confirmButtonClass: 'btn btn-success mr-5',
            cancelButtonClass: 'btn btn-danger',
            buttonsStyling: false
        }).then(function() {
            $($id).submit();
        }, function(dismiss) {
            if (dismiss === 'cancel') {

            }
        })
    }
</script>






<script src="{{ asset('assets/js/vendor/datatables.min.js') }}"></script>
<!-- page script -->
<script>
$(document).ready(function() {
            // Apply the uppercase transformation to all inputs with class 'uppercase-input'
            $('.toUpperCase').on('input', function() {
                this.value = this.value.toUpperCase();
            });
        });
        </script>
@endsection