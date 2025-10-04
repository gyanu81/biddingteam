@extends('layouts.master')

@section('title')
    Tendercheckout List
@endsection

@section('page-css')
   
@endsection

@section('main-content')
<div class="main-container container-fluid">
    <div class="page-header">
        <h1 class="page-title">Tendercheckout List</h1>
        <div>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Tendercheckout</li>
            </ol>
        </div>
    </div>

    <div id="responseMessage" class="alert d-none" role="alert"></div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Tendercheckout List</h3>
                    <a href="#" class="btn btn-info" data-toggle="modal" data-target="#addModal">
                        Add Tendercheckout <i class="side-menu__icon fe fe-plus"></i>
                    </a>
                </div>
                <div class="card-body pt-4">
                    <!-- Add Modal -->
                    <div class="modal fade" id="addModal" tabindex="-1" role="dialog" aria-labelledby="addModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="addModalLabel">Add Tendercheckout</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <form id="addForm" method="POST" action="{{ route('tendercheckouts.store') }}" enctype="multipart/form-data">
                                    @csrf
                                    <div class="modal-body">
                                        <div class="form-group">
                                            <label for="name">Name</label>
                                            <input type="text" class="form-control" id="name" name="name" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="pdf">Upload PDF</label>
                                            <input type="file" class="form-control" id="pdf" name="pdf" accept="application/pdf" required>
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
                                    <h5 class="modal-title" id="editModalLabel">Edit Tendercheckout</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <form id="editForm" method="POST" action="{{ route('tendercheckouts.update', 'id') }}" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-body">
                                        <div class="form-group">
                                            <label for="edit_name">Name</label>
                                            <input type="text" class="form-control" id="edit_name" name="name" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="edit_pdf">Upload PDF</label>
                                            <input type="file" class="form-control" id="edit_pdf" name="pdf" accept="application/pdf">
                                            <small id="currentPdf" class="form-text text-muted">
                                                <a href="" target="_blank" id="currentPdfLink">View current PDF</a>
                                            </small>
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
                                    <th style="color: white;">PDF</th>
                                    <th style="color: white;">Status</th>
                                    <th style="color: white;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($tendercheckout as $tendercheckouts)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $tendercheckouts->name }}</td>
                                        <td>
                                            @if ( $tendercheckouts->pdf)
                                                <a href="{{ asset('storage/app/public/' .$tendercheckouts->pdf) }}" target="_blank">View PDF</a>
                                            @else
                                                N/A
                                            @endif
                                        </td>
                                        <td>{{ $tendercheckouts->status }}</td>
                                        <td>
                                            <div class="d-flex">
                                                <a href="#" class="btn btn-sm btn-icon btn-primary mx-1 editbtn"
                                                    data-id="{{ $tendercheckouts->id }}"
                                                    data-name="{{ $tendercheckouts->name }}"
                                                    data-pdf="{{ asset('storage/app/public/' . $tendercheckouts->pdf) }}"
                                                    data-status="{{ $tendercheckouts->status }}">
                                                    <span class="fe fe-edit fs-14">Edit</span>
                                                </a>
                                                <a href="#" class="btn btn-sm btn-icon btn-danger deleteclick"
                                                    onclick="deletedata('delete-form-{{ $tendercheckouts->id }}')"
                                                    data-id="delete-form-{{ $tendercheckouts->id }}" data-toggle="tooltip"
                                                    data-placement="top" title="Want To Delete !!!">
                                                    <span class="fe fe-trash-2 fs-14">Delete</span>
                                                    <form method="post"
                                                        action="{{ route('tendercheckouts.destroy', $tendercheckouts->id) }}"
                                                        id="delete-form-{{ $tendercheckouts->id }}">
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
            var pdf = $(this).data('pdf');
            var status = $(this).data('status');

            $('#edit_id').val(id);
            $('#edit_name').val(name);
            $('#edit_status').val(status);
            if (pdf) {
                $('#currentPdf').removeClass('d-none');
                $('#currentPdfLink').attr('href', pdf);
            } else {
                $('#currentPdf').addClass('d-none');
            }

            $('#editModal').modal('show');
        });
    });
</script>
@endsection