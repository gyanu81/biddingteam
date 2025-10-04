@extends('layouts.master')
@section('title')
company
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
                    <h3 class="card-title mb-0">Rate List</h3>
                    @if(Auth::user()->type == 'super admin')

                    <a href="javascript:void(0);" class="btn btn-sm btn-icon float-left btn-info ml-2" data-bs-toggle="tooltip" data-bs-original-title="Get Rate" data-toggle="modal" data-target="#getRateModal">
                        <span class="i-edit fs-14"></span>Get Rate
                    </a>
                    
                    @endif

                </div>
                </br>




<!-- Get Rate Modal -->
<div class="modal fade" id="getRateModal" tabindex="-1" role="dialog" aria-labelledby="getRateModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="getRateModalLabel">Get Rate</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('request_transport_rate') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="truck_type">Truck Type</label>
                                    <select name="truck_type" class="form-control" id="truck_type" required>
                                        <option value="" disabled selected>Select Truck Type</option>
                                        <option value="Truck">Truck</option>
                                        <option value="Trailer">Trailer</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="from_picode">From Pincode</label>
                                    <input type="number" name="from_picode" class="form-control" id="from_picode" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="from_address">From Address</label>
                                    <input type="text" name="from_address" class="form-control" id="from_address" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="to_picode">To Pincode</label>
                                    <input type="number" name="to_picode" class="form-control" id="to_picode" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="to_address">To Address</label>
                                    <input type="text" name="to_address" class="form-control" id="to_address" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>
            </form>
        </div>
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
                                                Enquiry Person </th>
                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                            From </th>
                                            <th style="color: white;" class="bg-transparent border-bottom-0">
                                                To </th>
                                                <th style="color: white;" class="bg-transparent border-bottom-0">
                                                    Truck Type</th>
                                                <th style="color: white;" class="bg-transparent border-bottom-0">
                                                    Rate </th>
                                                    <th style="color: white;" class="bg-transparent border-bottom-0">
                                                        Update date </th>
            
                                     
                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                            Actions </th>


                                    </tr>


                                </thead>
                                <tbody>
                                    @if (count($TransportRate ?? []) > 0)
                                    @foreach ($TransportRate as $lead)
                                    <tr>


                                        </td>
                                        <td> {{ $loop->iteration}}</td>
                                        <td>
                                            @php 
                                                $person = App\Models\User::where('User_ID', $lead->enquiry_id)->first();
                                                $name = $person ? $person->fname . ' ' . $person->lname : 'N/A';
                                                echo $name;

                                            @endphp
                                        </td>
                                        
                                        <td> {{ $lead->from_picode}}</br>{{ $lead->from_address }}</td>
                                        <td> {{ $lead->to_picode}}</br>{{ $lead->to_address}}</td>
                                        <td> {{ $lead->truck_type	}}</td>
                                        <td> {{ $lead->rate	}}</td>
                                        <td>{{ $lead->updated_at ? \Carbon\Carbon::parse($lead->updated_at)->format('d/m/y h:i A') : '' }}</td>

                                        
                                   
                                        <td>
                                            <div class="g-2">



                                         
                                           @if(Auth::user()->type == 'super admin')
                                           <a href="#" class="btn btn-sm btn-icon btn-danger deleteclick" onclick="deletedata('delete-form-{{$lead->id}}')" data-id="delete-form-{{$lead->id}}" data-toggle="tooltip" data-placement="top" title="Want To Delete !!!">

                                                    <span class="fe fe-trash-2 fs-14">Delete</span>
                                                    <form method="post" action="{{route('Delete_rate',$lead->id)}}" id="delete-form-{{$lead->id}}">
                                                        @csrf
                                                    </form>
                                                </a><br>
                                                @endif 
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


    
@endsection