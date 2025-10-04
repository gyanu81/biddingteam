@extends('layouts.master')

@section('title')
    Department List
@endsection

@section('page-css')
   
@endsection

@section('main-content')
<div class="main-container container-fluid">
    <div class="page-header">
        <h1 class="page-title">Department List</h1>
        <div>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Department</li>
            </ol>
        </div>
    </div>

    <div id="responseMessage" class="alert d-none" role="alert"></div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Department List</h3>
                    <a href="#" class="btn btn-info" data-toggle="modal" data-target="#addModal">
                        Add Department <i class="side-menu__icon fe fe-plus"></i>
                    </a>
                </div>
                <div class="card-body pt-4">
                    <!-- Add Modal -->
                    <div class="modal fade" id="addModal" tabindex="-1" role="dialog" aria-labelledby="addModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="addModalLabel">Add Department</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <form id="addForm" method="POST" action="{{ route('departmentes.store') }}" enctype="multipart/form-data">
                                    @csrf
                                    <div class="modal-body">
                                        <div class="form-group">
                                            <label for="name">Name</label>
                                            <input type="text" class="form-control" id="name" name="name" required>
                                        </div>
                                    
                                        <div class="form-group">
                                            <label for="status">Status</label>
                                            <select id="status" class="form-control" name="status" required>
                                                <option value="">Select Status</option>
                                                <option value="Active">Active</option>
                                                <option value="Deactive">Deactive</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                        <button type="submit" class="btn btn-primary">Add</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Edit Modal -->
                    <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="editModalLabel">Edit Department</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <form id="editForm" method="POST" action="{{ route('departmentes.update', 'id') }}" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-body">
                                        <div class="form-group">
                                            <label for="edit_name">Name</label>
                                            <input type="text" class="form-control" id="edit_name" name="name" required>
                                        </div>
                                   
                                        <div class="form-group">
                                            <label for="edit_status">Status</label>
                                            <select id="edit_status" class="form-control" name="status" required>
                                                <option value="">Select Status</option>
                                                <option value="Active">Active</option>
                                                <option value="Deactive">Deactive</option>
                                            </select>
                                        </div>
                                        <input type="hidden" name="id" id="edit_id">
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                        <button type="submit" class="btn btn-primary">Update</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Data Table -->
                    <div class="table-responsive">
                        <table id="data-table" class="table table-bordered text-nowrap mb-0">
                            <thead class="border-top">
                                <tr style="background-color:#438fd6;">
                                    <th style="color: white; width: 25px !important;">Sl No.</th>
                                    <th style="color: white;">Name</th>
                               
                                    <th style="color: white;">Status</th>
                                    <th style="color: white;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($department as $departmentes)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $departmentes->name }}</td>
                                    
                                        <td>{{ $departmentes->status }}</td>
                                        <td>
                                            <div class="d-flex">
                                                <a href="#" class="btn btn-sm btn-icon btn-primary mx-1 editbtn"
                                                    data-id="{{ $departmentes->id }}"
                                                    data-name="{{ $departmentes->name }}"
                                                    
                                                    data-status="{{ $departmentes->status }}">
                                                    <span class="fe fe-edit fs-14">Edit</span>
                                                </a>
                                                <a href="#" class="btn btn-sm btn-icon btn-danger deleteclick"
                                                    onclick="deletedata('delete-form-{{ $departmentes->id }}')"
                                                    data-id="delete-form-{{ $departmentes->id }}" data-toggle="tooltip"
                                                    data-placement="top" title="Want To Delete !!!">
                                                    <span class="fe fe-trash-2 fs-14">Delete</span>
                                                    <form method="post"
                                                        action="{{ route('departmentes.destroy', $departmentes->id) }}"
                                                        id="delete-form-{{ $departmentes->id }}">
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