@extends('layouts.master')

@section('title')
    Basicsitesetting List
@endsection

@section('page-css')
<style>
 
</style>
@endsection

@section('main-content')
<div class="main-container container-fluid">
    <div class="page-header">
        <h1 class="page-title">Basicsite Settings</h1>
        <div>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Basicsite Settings</li>
            </ol>
        </div>
    </div>

    <div id="responseMessage" class="alert d-none" role="alert"></div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Master Site Settings</h3>
                    <a href="#" class="btn btn-info" data-toggle="modal" data-target="#addModal">
                        Add Setting <i class="side-menu__icon fe fe-plus"></i>
                    </a>
                </div>
                <div class="card-body pt-4">
                    
                    <!-- Add Modal -->
                    <div class="modal fade" id="addModal" tabindex="-1" role="dialog" aria-labelledby="addModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="addModalLabel">Add Site Setting</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <form id="addForm" method="POST" action="{{ route('basicsitesettinges.store') }}" enctype="multipart/form-data">
                                    @csrf
                                    <div class="modal-body">

                                        <div class="form-group">
                                            <label for="logo">Logo</label>
                                            <input type="file" class="form-control" id="logo" name="logo" accept="image/*" required>
                                        </div>

                                        <div class="form-group">
                                            <label for="website_name">Website Name</label>
                                            <input type="text" class="form-control" id="website_name" name="website_name" required>
                                        </div>

                                        <div class="form-group">
                                            <label for="contact_no">Contact Number</label>
                                            <input type="text" class="form-control" id="contact_no" name="contact_no" required>
                                        </div>

                                        <div class="form-group">
                                            <label for="email">Email</label>
                                            <input type="email" class="form-control" id="email" name="email" required>
                                        </div>

                                        <div class="form-group">
                                            <label for="about_us">About Us</label>
                                            <textarea class="form-control" id="about_us" name="about_us" rows="3" required></textarea>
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
                                    <h5 class="modal-title" id="editModalLabel">Edit Site Setting</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <form id="editForm" method="POST" action="{{ route('basicsitesettinges.update', 'id') }}" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-body">

                                        <div class="form-group">
                                            <label for="edit_logo">Logo</label>
                                            <input type="file" class="form-control" id="edit_logo" name="logo" accept="image/*">
                                            <small id="currentLogo" class="form-text text-muted">
                                                <img id="currentLogoImg" src="" alt="Logo" style="max-height:50px;">
                                            </small>
                                        </div>

                                        <div class="form-group">
                                            <label for="edit_website_name">Website Name</label>
                                            <input type="text" class="form-control" id="edit_website_name" name="website_name" required>
                                        </div>

                                        <div class="form-group">
                                            <label for="edit_contact_no">Contact Number</label>
                                            <input type="text" class="form-control" id="edit_contact_no" name="contact_no" required>
                                        </div>

                                        <div class="form-group">
                                            <label for="edit_email">Email</label>
                                            <input type="email" class="form-control" id="edit_email" name="email" required>
                                        </div>

                                        <div class="form-group">
                                            <label for="edit_about_us">About Us</label>
                                            <textarea class="form-control" id="edit_about_us" name="about_us" rows="3" required></textarea>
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
                                    <th style="color: white;">Sl No.</th>
                                    <th style="color: white;">Logo</th>
                                    <th style="color: white;">Website Name</th>
                                    <th style="color: white;">Contact</th>
                                    <th style="color: white;">Email</th>
                                    <th style="color: white;">About Us</th>
                                    <th style="color: white;">Status</th>
                                    <th style="color: white;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($basicsitesetting as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            @if ($item->logo)
                                                <img src="{{ asset('storage/app/public/' .$item->logo) }}" alt="Logo" style="max-height:40px;">
                                            @else
                                                N/A
                                            @endif
                                        </td>
                                        <td>{{ $item->website_name }}</td>
                                        <td>{{ $item->contact_no }}</td>
                                        <td>{{ $item->email }}</td>
                                        <td>{{ Str::limit($item->about_us, 30) }}</td>
                                        <td>{{ $item->status }}</td>
                                        <td>
                                            <div class="d-flex">
                                                <a href="#" class="btn btn-sm btn-icon btn-primary mx-1 editbtn"
                                                    data-id="{{ $item->id }}"
                                                    data-logo="{{ asset('storage/app/public/' .$item->logo) }}"
                                                    data-website_name="{{ $item->website_name }}"
                                                    data-contact_no="{{ $item->contact_no }}"
                                                    data-email="{{ $item->email }}"
                                                    data-about_us="{{ $item->about_us }}"
                                                    data-status="{{ $item->status }}">
                                                    <span class="fe fe-edit fs-14">Edit</span>
                                                </a>
                                                <a href="#" class="btn btn-sm btn-icon btn-danger deleteclick"
                                                    onclick="deletedata('delete-form-{{ $item->id }}')"
                                                    data-id="delete-form-{{ $item->id }}">
                                                    <span class="fe fe-trash-2 fs-14">Delete</span>
                                                    <form method="post" action="{{ route('basicsitesettinges.destroy', $item->id) }}" id="delete-form-{{ $item->id }}">
                                                        @csrf
                                                        @method('DELETE')
                                                    </form>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">No record found</td>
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
                text: "This cannot be undone!",
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#0CC27E',
                cancelButtonColor: '#FF586B',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel',
                confirmButtonClass: 'btn btn-success mr-5',
                cancelButtonClass: 'btn btn-danger',
                buttonsStyling: false
            }).then(function() {
                $('#' + id).submit();
            });
        };

        $(document).on('click', '.editbtn', function() {
            $('#edit_id').val($(this).data('id'));
            $('#edit_website_name').val($(this).data('website_name'));
            $('#edit_contact_no').val($(this).data('contact_no'));
            $('#edit_email').val($(this).data('email'));
            $('#edit_about_us').val($(this).data('about_us'));
            $('#edit_status').val($(this).data('status'));

            var logo = $(this).data('logo');
            if (logo) {
                $('#currentLogoImg').attr('src', logo);
                $('#currentLogo').removeClass('d-none');
            } else {
                $('#currentLogo').addClass('d-none');
            }

            $('#editModal').modal('show');
        });
    });
</script>
@endsection
