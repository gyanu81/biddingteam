@extends('layouts.master')

@section('title')
    Tender List
@endsection

@section('main-content')
    <div class="main-container container-fluid">
        <div class="page-header">
            <h1 class="page-title">Tender List</h1>
            <div>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Tender</li>
                </ol>
            </div>
        </div>

        <div id="responseMessage" class="alert d-none" role="alert"></div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3 class="card-title mb-0">Tender List</h3>
                        <a href="#" class="btn btn-info" data-toggle="modal" data-target="#addModal">
                            Add Tender <i class="side-menu__icon fe fe-plus"></i>
                        </a>
                    </div>
                    <div class="card-body pt-4">

                        <!-- Add Modal -->
                        <div class="modal fade" id="addModal" tabindex="-1" role="dialog">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Add Tender</h5>
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                    </div>
                                    <form id="addForm" method="POST" action="{{ route('tenderes.store') }}"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <div class="modal-body row">

                                            <div class="form-group col-md-6">
                                                <label for="tender_title">Title</label>
                                                <input type="text" class="form-control" name="tender_title" required>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="reference_no">Bid No/RFP/GEM</label>
                                                <input type="text" class="form-control" name="reference_no" required>
                                            </div>

                                            <div class="form-group col-md-6">
                                                <label>Scope</label>
                                                <input type="text" class="form-control" name="scope">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="department">Department <span
                                                        class="text-danger">*</span></label>
                                                <select id="department" name="department" class="form-control" required>
                                                    <option value="">Select your Department</option>
                                                    @foreach ($department as $list)
                                                        <option value="{{ $list->name }}">
                                                            {{ $list->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('department')
                                                    <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="form-group col-md-6">
                                                <label for="State">State <span class="text-danger">*</span></label>
                                                <select id="State" name="state" class="form-control" required>
                                                    <option value="">Select your State</option>
                                                    @foreach ($State_Name as $list)
                                                        <option value="{{ $list->State_Name }}">
                                                            {{ $list->State_Name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('state')
                                                    <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="District_Name">District <span
                                                        class="text-danger">*</span></label>
                                                <select id="District_Name" name="district" class="form-control" required>
                                                    <option value="">Select your District</option>
                                                </select>
                                                @error('district')
                                                    <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="form-group col-md-6">
                                                <label>Start Date</label>
                                                <input type="date" class="form-control" name="start_date">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label>End Date</label>
                                                <input type="date" class="form-control" name="tender_end_date">
                                            </div>

                                            <div class="form-group col-md-6">
                                                <label>Tender Fee</label>
                                                <input type="number" class="form-control" name="tender_fee">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label>EMD</label>
                                                <input type="number" class="form-control" name="emd">
                                            </div>

                                            <div class="form-group col-md-6">
                                                <label>PBG</label>
                                                <input type="number" class="form-control" name="pbg">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label>Price</label>
                                                <input type="number" class="form-control" name="price">
                                            </div>

                                            <div class="form-group col-md-6">
                                                <label>PDF</label>
                                                <input type="file" class="form-control" name="pdf"
                                                    accept="application/pdf">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label>Image</label>
                                                <input type="file" class="form-control" name="image"
                                                    accept="image/*">
                                            </div>

                                            <div class="form-group col-md-12">
                                                <label>Important URL</label>
                                                <input type="url" class="form-control" name="important_url">
                                            </div>
                                            <div class="form-group col-md-12">
                                                <label>Remark</label>
                                                <textarea class="form-control" name="remark"></textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-dismiss="modal">Close</button>
                                            <button type="submit" class="btn btn-primary">Add</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <!-- Edit Modal -->
                        <div class="modal fade" id="editModal" tabindex="-1" role="dialog">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Edit Tender</h5>
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                    </div>
                                    <form id="editForm" method="POST" action="{{ route('tenderes.update', 'id') }}"
                                        enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-body row">
                                            <input type="hidden" name="id" id="edit_id">

                                            <!-- Repeat same fields as Add Modal, with `edit_` ids -->
                                            <div class="form-group col-md-6">
                                                <label for="edit_tender_title">Title</label>
                                                <input type="text" class="form-control" id="edit_tender_title"
                                                    name="tender_title" required>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="edit_reference_no">Bid No/RFP/GEM</label>
                                                <input type="text" class="form-control" id="edit_reference_no"
                                                    name="reference_no" required>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="edit_scope">Scope</label>
                                                <input type="text" class="form-control" id="edit_scope"
                                                    name="scope">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="edit_department">Department <span
                                                        class="text-danger">*</span></label>
                                                <select id="edit_department" name="department" class="form-control"
                                                    required>
                                                    <option value="">Select your Department</option>
                                                    @foreach ($department as $list)
                                                        <option value="{{ $list->name }}">
                                                            {{ $list->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('department')
                                                    <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="edit_state">State <span class="text-danger">*</span></label>
                                                <select id="edit_state" name="state" class="form-control" required>
                                                    <option value="">Select your State</option>
                                                    @foreach ($State_Name as $list)
                                                        <option value="{{ $list->State_Name }}">
                                                            {{ $list->State_Name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('state')
                                                    <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="edit_district">District <span
                                                        class="text-danger">*</span></label>
                                                <select id="edit_district" name="district" class="form-control" required>
                                                    <option value="">Select your District</option>
                                                </select>
                                                @error('district')
                                                    <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="edit_start_date">Start Date</label>
                                                <input type="date" class="form-control" id="edit_start_date"
                                                    name="start_date">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="edit_tender_end_date">End Date</label>
                                                <input type="date" class="form-control" id="edit_tender_end_date"
                                                    name="tender_end_date">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="edit_tender_fee">Tender Fee</label>
                                                <input type="number" class="form-control" id="edit_tender_fee"
                                                    name="tender_fee">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="edit_emd">EMD</label>
                                                <input type="number" class="form-control" id="edit_emd"
                                                    name="emd">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="edit_pbg">PBG</label>
                                                <input type="number" class="form-control" id="edit_pbg"
                                                    name="pbg">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="edit_price">Price</label>
                                                <input type="number" class="form-control" id="edit_price"
                                                    name="price">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="edit_pdf">PDF</label>
                                                <input type="file" class="form-control" id="edit_pdf"
                                                    name="pdf">
                                                <a href="" id="currentPdfLink" target="_blank">View Current
                                                    PDF</a>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="edit_image">Image</label>
                                                <input type="file" class="form-control" id="edit_image"
                                                    name="image">
                                                <img id="currentImage" src="" width="80" class="mt-2" />
                                            </div>
                                            <div class="form-group col-md-12">
                                                <label for="edit_important_url">Important URL</label>
                                                <input type="url" class="form-control" id="edit_important_url"
                                                    name="important_url">
                                            </div>
                                            <div class="form-group col-md-12">
                                                <label for="edit_remark">Remark</label>
                                                <textarea class="form-control" id="edit_remark" name="remark"></textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-dismiss="modal">Close</button>
                                            <button type="submit" class="btn btn-primary">Update</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <!-- View Modal -->
                        <div class="modal fade" id="viewModal" tabindex="-1" role="dialog">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">View Tender</h5>
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                    </div>
                                    <div class="modal-body" id="viewBody">
                                        <!-- Dynamic content loads here -->
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Data Table -->
                        <div class="table-responsive">
                            <table id="data-table" class="table table-bordered text-nowrap mb-0">
                                <thead class="border-top">
                                    <tr style="background-color:#438fd6;">
                                        <th style="color: white; width: 25px !important;">Sl No.</th>

                                        <th style="color: white;">Reference No.</th>
                                        <th style="color: white;">Tender Title</th>
                                        <th style="color: white;">Department</th>
                                        <th style="color: white;">state</th>
                                        <th style="color: white;">district</th>
                                        <th style="color: white;">start_date</th>
                                        <th style="color: white;">Closing Date</th>
                                        <th style="color: white;">tender_fee</th>
                                        <th style="color: white;">emd</th>
                                        <th style="color: white;">pbg</th>
                                        <th style="color: white;">view_price</th>
                                        <th style="color: white;">remark</th>
                                        <th style="color: white;">important_url</th>
                                        <th style="color: white;">image</th>


                                        <th style="color: white;">PDF</th>
                                        <th style="color: white;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($tender as $tenderes)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $tenderes->reference_no }}</td>
                                            <td>{{ $tenderes->tender_title }}</td>
                                            <td>{{ $tenderes->department }}</td>
                                            <td>{{ $tenderes->state }}</td>
                                            <td>{{ $tenderes->district }}</td>
                                            <td>{{ $tenderes->start_date }}</td>
                                            <td>{{ $tenderes->tender_end_date }}</td>
                                            <td>{{ $tenderes->tender_fee }}</td>
                                            <td>{{ $tenderes->emd }}</td>
                                            <td>{{ $tenderes->pbg }}</td>
                                            <td>{{ $tenderes->view_price }}</td>
                                            <td>{{ $tenderes->remark }}</td>

                                            <td>
                                                @if ($tenderes->important_url)
                                                    <a href="{{ $tenderes->important_url }}" target="_blank">Link</a>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($tenderes->image)
                                                    <img src="{{ asset('storage/app/public/' . $tenderes->image) }}"
                                                        alt="Tender Image" width="50">
                                                @endif
                                            </td>
                                            <td>
                                                @if ($tenderes->pdf)
                                                    <a href="{{ asset('storage/app/public/' . $tenderes->pdf) }}"
                                                        target="_blank">View PDF</a>
                                                @else
                                                    N/A
                                                @endif
                                            </td>
                                            <td>
                                                <div class="d-flex">
                                                    <a href="#" class="btn btn-sm btn-primary mx-1 viewbtn"
                                                        data-all="{{ htmlspecialchars(json_encode($tenderes), ENT_QUOTES, 'UTF-8') }}">
                                                        View
                                                    </a>
                                                    <a href="#" class="btn btn-sm btn-warning mx-1 editbtn"
                                                        data-id="{{ $tenderes->id }}"
                                                        data-all="{{ htmlspecialchars(json_encode($tenderes), ENT_QUOTES, 'UTF-8') }}">
                                                        Edit
                                                    </a>
                                                    <a href="#" class="btn btn-sm btn-icon btn-danger deleteclick"
                                                        onclick="deletedata('delete-form-{{ $tenderes->id }}')"
                                                        data-id="delete-form-{{ $tenderes->id }}">
                                                        <span class="fe fe-trash-2 fs-14">Delete</span>
                                                        <form method="post"
                                                            action="{{ route('tenderes.destroy', $tenderes->id) }}"
                                                            id="delete-form-{{ $tenderes->id }}">
                                                            @csrf
                                                            @method('DELETE')
                                                        </form>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="17" class="text-center">No record found</td>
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

            // Initialize DataTable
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

            // ==========================
            // Add Modal - Load Districts
            // ==========================
            $('#State').change(function() {
                let d_name = $(this).val();
                $('#District_Name').html('<option>Loading...</option>');

                $.post("{{ route('getAll_District') }}", {
                    d_name: d_name,
                    _token: '{{ csrf_token() }}'
                }, function(result) {
                    $('#District_Name').html(result);
                });
            });

            // ==========================
            // Edit Modal - Load Districts
            // ==========================
            $('#edit_state').change(function() {
                let d_name = $(this).val();
                $('#edit_district').html('<option>Loading...</option>');

                $.post("{{ route('getAll_District') }}", {
                    d_name: d_name,
                    _token: '{{ csrf_token() }}'
                }, function(result) {
                    $('#edit_district').html(result);
                });
            });

            // ==========================
            // Edit Button - Open Modal
            $(document).on('click', '.editbtn', function() {
                var data = $(this).data('all');

                // If data is a string (due to htmlspecialchars), parse it
                if (typeof data === 'string') {
                    data = JSON.parse(data.replace(/&quot;/g, '"'));
                }

                $('#edit_id').val(data.id);
                $('#edit_tender_title').val(data.tender_title);
                $('#edit_reference_no').val(data.reference_no);
                $('#edit_scope').val(data.scope);
                $('#edit_department').val(data.department);

                // Set state and trigger change to load districts dynamically
                $('#edit_state').val(data.state).trigger("change");

                // Wait for AJAX districts to load, then select the correct district
                setTimeout(() => {
                    $('#edit_district').val(data.district);
                }, 500); // adjust time if needed

                $('#edit_start_date').val(data.start_date);
                $('#edit_tender_end_date').val(data.tender_end_date);
                $('#edit_tender_fee').val(data.tender_fee);
                $('#edit_emd').val(data.emd);
                $('#edit_pbg').val(data.pbg);
                $('#edit_price').val(data.price);
                $('#edit_important_url').val(data.important_url);
                $('#edit_remark').val(data.remark);

                if (data.pdf) {
                    $('#currentPdfLink')
                        .attr('href', '/storage/app/public/' + data.pdf)
                        .text('View Current PDF');
                }

                if (data.image) {
                    $('#currentImage').attr('src', '/storage/app/public/' + data.image).show();
                } else {
                    $('#currentImage').hide();
                }

                $('#editModal').modal('show');
            });

            // ==========================
            // View Button - Open Modal
            // ==========================
            $(document).on('click', '.viewbtn', function() {
                var data = $(this).data('all');

                // Parse string if needed
                if (typeof data === 'string') {
                    data = JSON.parse(data.replace(/&quot;/g, '"'));
                }

                var html = `
        <div class="row">
            <div class="col-md-6"><b>Title:</b> ${data.tender_title}</div>
            <div class="col-md-6"><b>Bid No/RFP/GEM:</b> ${data.reference_no}</div>
            <div class="col-md-6"><b>Scope:</b> ${data.scope ?? ''}</div>
            <div class="col-md-6"><b>Department:</b> ${data.department ?? ''}</div>
            <div class="col-md-6"><b>State:</b> ${data.state ?? ''}</div>
            <div class="col-md-6"><b>District:</b> ${data.district ?? ''}</div>
            <div class="col-md-6"><b>Start Date:</b> ${data.start_date ?? ''}</div>
            <div class="col-md-6"><b>End Date:</b> ${data.tender_end_date ?? ''}</div>
            <div class="col-md-6"><b>Tender Fee:</b> ${data.tender_fee ?? ''}</div>
            <div class="col-md-6"><b>EMD:</b> ${data.emd ?? ''}</div>
            <div class="col-md-6"><b>PBG:</b> ${data.pbg ?? ''}</div>
            <div class="col-md-6"><b>Price:</b> ${data.price ?? ''}</div>
            <div class="col-md-6"><b>Remark:</b> ${data.remark ?? ''}</div>
            <div class="col-md-6"><b>Important URL:</b> <a href="${data.important_url}" target="_blank">${data.important_url}</a></div>
            <div class="col-md-6">
                ${data.pdf ? `<b>PDF:</b> <a href="/storage/app/public/${data.pdf}" target="_blank">View</a>` : ''}
            </div>
            <div class="col-md-6">
                ${data.image ? `<b>Image:</b> <img src="/storage/app/public/${data.image}" width="100"/>` : ''}
            </div>
        </div>
    `;

                $('#viewBody').html(html);
                $('#viewModal').modal('show');
            });

        });
    </script>
@endsection
