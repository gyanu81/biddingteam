@extends('layouts.master')
@section('title')
company
@endsection
@section('page-css')
<link rel="stylesheet" href="{{ asset('css/sweetalert2.min.css') }}">
<style>
    .form {
        text-transform: uppercase;
        /* For display purposes */
    }
</style>
<style>
   
     /* Adjust the position of the search box to the right */
     .dataTables_filter {
        float: right;
    }

    /* Flexbox styles to align items horizontally */
    .dataTables_wrapper .top {
        display: flex;
        justify-content: space-between; /* Align items to opposite ends */
        align-items: center;
    }

    /* Adjust the margin between elements */
    .dataTables_filter,
    .dataTables_length {
        margin-left: 10px; /* Add some space between the search box and the "Show entries" dropdown */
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
                    <h3 class="card-title mb-0">Company List</h3>
                    <a href="#" class="btn btn-info" id="addLeads" data-toggle="modal" data-target="#addLeadModal">
                        Add Company <i class="side-menu__icon fe fe-plus"></i>
                    </a>




                </div>
                </br>



                <!-- Add Lead Modal -->
                <div class="modal fade" id="addLeadModal" tabindex="-1" role="dialog" aria-labelledby="addLeadModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="addLeadModalLabel">Add Company</h5>
                                <button type="button" class="btn btn-danger" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <form id="addLeadForm" method="POST" action="{{route('add_company_post')}}">
                                @csrf
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col s12 m6">
                                            <!-- Contact Name -->
                                            <div class="form-group">
                                                <label for="company_name">Company Name</label>
                                                <input type="text" class="form-control toUpperCase" id="company_name" name="company_name" required>
                                            </div>
                                        </div>
                                        <!-- Owner -->
                                        {{-- <div class="col s12 m6">
                                            <div class="form-group">
                                                <label for="gst_number">GST Number</label>
                                                <input type="text" class="form-control" id="gst_number" name="gst_number" required>
                                                </select>
                                            </div>
                                        </div> --}}
                                    </div>
                                    <!-- Country, Mobile No, Email -->
                                    {{-- <div class="row">

                                        <div class="col s12 m6">
                                            <div class="form-group">
                                                <label for="Phone">Mobile No</label>
                                                <input type="text" class="form-control" id="Phone" name="Phone" required>
                                            </div>
                                        </div>
                                        <div class="col s12 m6">
                                            <div class="form-group">
                                                <label for="Email">Email</label>
                                                <input type="email" class="form-control" id="Email" name="Email">
                                            </div>
                                        </div>
                                    </div>
                                <div class="row">
                                    <div class="col-6">


                                            <label class="font-weight-bold">State</label> <span
                                            class="text-danger"></span>
                                        <select id="state" name="state" class="form-control"
                                            value="{{ old('state') }}">
                                            <option value="">Select your State</option>
                                            @foreach ($state as $list)
                                                <option value="{{ $list->state }}">
                                                    {{ $list->state }}</option>
                                            @endforeach
                                        </select>
                                        @error('district')
                                            <span style="color:red";>{{ $message }}</span><br>
                                        @enderror
                                            &nbsp;

                                        </div>

                                        <div class="col-6">
                                            <label class="font-weight-bold">District</label> <span
                                                class="text-danger"></span>
                                            <select id="District_Name" name="district" class="form-control"
                                                value="{{ old('district') }}">
                                                <option value="">Select your District</option>
                                                @foreach ($District_Name as $list)
                                                    <option value="{{ $list->District_Name }}">
                                                        {{ $list->District_Name }}</option>
                                                @endforeach
                                            </select>
                                            @error('district')
                                                <span style="color:red";>{{ $message }}</span><br>
                                            @enderror
                                        </div>
                                    
                                </div> --}}
                                    <!-- Lead Priority, Select Branch, Select Source -->

                                    <!-- Select Status, Next Meeting Date, Meeting Time -->

                                    {{-- <div class="col s12 m6">
                                        <div class="form-group">
                                            <label for="Address">Address</label>
                                            <input type="text" class="form-control" id="Address" name="Address" required>
                                        </div>
                                    </div> --}}
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary">Add Company</button>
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
                                            Company Name</th>

                                        {{-- <th style="color: white;" class="bg-transparent border-bottom-0">
                                            GST Number</th>

                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                            Phone </th>


                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                            Email</th>

                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                            state</th>

                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                            district</th>

                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                            Address</th>--}}


                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                            Status</th> 
                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                            Actions </th>


                                    </tr>


                                </thead>
                                <tbody>
                                    @if (count($company ?? []) > 0)
                                    @foreach ($company as $lead)
                                    <tr>


                                        </td>
                                        <td> {{ $loop->iteration}}</td>
                                        <td> {{ $lead->company_name ?? '' }}</td>
                                        {{-- <td> {{ $lead->gst_number  ?? '' }}</td>
                                        <td> {{ $lead->Phone ?? '' }}</td>
                                        <td> {{ $lead->Email ?? '' }}</td>
                                        <td> {{ $lead->state ?? '' }}</td>
                                        <td> {{ $lead->district ?? '' }}</td>
                                        <td>{{ $lead->Address ?? '' }}</td> --}}

                                        <td>{{ $lead->status ?? '' }}</td>
                                        <td>
                                            <div class="g-2">


                                              

                                           <a href="{{route('edit_Company', [$lead->id])}}" class="btn btn-sm btn-icon float-left btn-primary ml-2" data-bs-toggle="tooltip" data-bs-original-title="Edit"><span class="i-edit fs-14"></span>Edit</a>
                                                &nbsp; &nbsp;
                                                <a href="#" class="btn btn-sm btn-icon btn-danger deleteclick" onclick="deletedata('delete-form-{{$lead->id}}')" data-id="delete-form-{{$lead->id}}" data-toggle="tooltip" data-placement="top" title="Want To Delete !!!">

                                                    <span class="fe fe-trash-2 fs-14">Delete</span>
                                                    <form method="post" action="{{route('deleteCompany',$lead->id)}}" id="delete-form-{{$lead->id}}">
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
    
    $(document).ready(function() {
            // Apply the uppercase transformation to all inputs with class 'uppercase-input'
            $('.toUpperCase').on('input', function() {
                this.value = this.value.toUpperCase();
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
    var table = $('#ul-contact-list').DataTable({
        "sDom": 'Rfrtlip'
    });
    var buttons = new $.fn.dataTable.Buttons(table, {
        buttons: [
            'excelHtml5',
        ]
    }).container().appendTo($('#buttons'));


    

</script>
@endsection