@extends('layouts.master')

@section('title')
    Year User
@endsection

@section('page-css')
   
@endsection

@section('main-content')
<div class="main-container container-fluid">
    <div class="page-header">
        <h1 class="page-title">Year User</h1>
        <div>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">User</li>
            </ol>
        </div>
    </div>

    <div id="responseMessage" class="alert d-none" role="alert"></div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Year List</h3>
                    <a href="{{route('add_users')}}" class="btn btn-info"><i class="side-menu__icon fe fe-plus"></i> Add User</a>
                </div>
                <div class="card-body pt-4">
                  
                    <!-- Data Table -->
                    <div class="table-responsive">
                        <table id="data-table" class="table table-bordered text-nowrap mb-0">
                            <thead class="border-top">
                                <tr style="background-color:#438fd6;">
                                    <th style="color: white; width: 25px !important;">Sl No.</th>
                                    <th style="color: white;">Name</th>
                                    <th style="color: white;">Department</th>
                                    <th style="color: white;">Email</th>
                                    <th style="color: white;">Phone</th>
                                    <th style="color: white;">role</th>
                                    <th style="color: white;">Status</th>
                                    <th style="color: white;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($users as $use)
                                <tr role="row" class="odd">
                                    <td>{{$loop->iteration}}</td>
                                    <td>{{$use->fname}}  {{$use->lname}}</td>
                                    <td>{{$use->department}}</td>
                                    <td>{{$use->email}}</td>
                                    <td>{{$use->phone}}</td>
                                    <td>{{$use->type}}</td>
                                    <td>{{$use->status}}</td>
                                        <td>
                                            <div class="d-flex">
                                                <a href="{{route('view_users', [$use->id])}}" class="btn btn-sm btn-icon float-left btn-info"
                                                   >
                                                    <span class="fe fe-eye fs-14">View</span>
                                                </a>
                                                <a href="{{route('edit_users', [$use->id])}}" class="btn btn-sm btn-icon btn-primary mx-1 "
                                                    >
                                                     <span class="fe fe-edit fs-14">Edit</span>
                                                 </a>
                                                <a href="#" class="btn btn-sm btn-icon btn-danger deleteclick"
                                                    onclick="deletedata('delete-form-{{ $use->id }}')"
                                                    data-id="delete-form-{{ $use->id }}" data-toggle="tooltip"
                                                    data-placement="top" title="Want To Delete !!!">
                                                    <span class="fe fe-trash-2 fs-14">Delete</span>
                                                    <form method="post"
                                                        action="{{route('delete_users', [$use->id])}}"
                                                        id="delete-form-{{ $use->id }}">
                                                        @csrf
                                                        @method('DELETE')
                                                    </form>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center">No record found</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('bottom-js')

<script>
    $(document).ready(function() {
        $('#data-table').DataTable();

        window.deletedata = function(id) {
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
                $('#' + id).submit();
            }, function(dismiss) {
                if (dismiss === 'cancel') {
                    swal('Cancelled', 'Your record is safe :)', 'error');
                }
            });
        };

        $(document).on('click', '.editbtn', function() {
            var id = $(this).data('id');
            var name = $(this).data('name');
           
            var status = $(this).data('status');

            $('#edit_id').val(id);
            $('#edit_name').val(name);
            $('#edit_status').val(status);
          
            $('#editModal').modal('show');
        });
    });
</script>
@endsection