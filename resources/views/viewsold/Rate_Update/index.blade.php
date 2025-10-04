@extends('layouts.master')

@section('page-css')

<link rel="stylesheet" href="{{asset('assets/styles/vendor/datatables.min.css')}}">
<link rel="stylesheet" href="{{asset('assets/styles/vendor/select2.min.css')}}">
<link href="{{asset('css/daterangepicker.css')}}" rel="stylesheet">
<link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-daterangepicker/3.0.5/daterangepicker.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-daterangepicker/3.0.5/daterangepicker.min.js"></script>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
<style>
/* body {
    font-family: Arial, sans-serif;
} */

table {
    width: 100%;
    border-collapse: collapse;
    margin: 20px 0;
    font-size: 18px;
    text-align: left;
}

thead tr {
    background-color: #009879;
    color: #ffffff;
    text-align: left;
}

th, td {
    padding: 12px 15px;
    border: 1px solid #dddddd;
}

tbody tr:nth-child(even) {
    background-color: #f3f3f3;
}

tbody tr:nth-child(odd) {
    background-color: #ffffff;
}
.button {
    display: block;
    /* width: 10%; */
    padding: 5px;
    background-color: #009879;
    color: #ffffff;
    border: none;
    font-size: 18px;
    cursor: pointer;
    margin-top: 0px;
}
</style>
@endsection
@section('main-content')
<div class="row">
    <div class="breadcrumb">
        <ul>

            <li>

                <form method="get" action="{{route('Rate_Update')}}" id="dateForm">

                    <div style="display: flex;width: fit-content;align-items: center;">

                        <span style="white-space: nowrap;font-weight:bolder">Select Date</span> &nbsp;&nbsp;

                        <input type="text" id="reportrange" class="form-control" style="width: 235px !important;" name="reportrange">
                        &nbsp;&nbsp;

                        <button class="btn btn-sm btn-success w-30">Submit</button>

                        &nbsp;&nbsp;
                </form>
                <script>
                    $(function() {
                        function submitForm() {
                            $('#dateForm').submit();
                        }

                        $('#reportrange').daterangepicker({
                            opens: 'left'
                        }, function(start, end, label) {
                            submitForm();
                        });
                    });
                </script>

    </div>
    </li>
    </ul>
        
</div>
<div class="separator-breadcrumb border-top"></div>
<div class="row">
    <div class="col-sm-12 col-md-12 col-lg-12 col-xl-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">Rate List</h3>
                <a href="{{route('Rate_Updateget')}}" class="button" data-bs-toggle="tooltip" data-bs-original-title="Edit"><span class="i-edit fs-14"></span>Rate Update</a>
            </div>
            </br>
            <div class="tab-content">
                <div class="tab-pane active" id="tab5">
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>Sl No.</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if (count($rateupdate ?? []) > 0)
                                @foreach ($rateupdate as $lead)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $lead ->created_at->format('d-m-Y h:i A')}}</td>
                                    <td>
                                        @php
                                        $currentDate =  Carbon\Carbon::now()->toDateString(); // Get the current date in 'Y-m-d' format
                                        $leadCreatedAt = Carbon\Carbon::parse($lead->created_at)->toDateString(); // Parse and format the created_at date
                                    @endphp
                                    
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('RateScreen', [$lead->id]) }}" class="btn btn-primary" data-bs-toggle="tooltip" data-bs-original-title="View">
                                            <span class="i-edit fs-14"></span> View
                                        </a>
                                        @if($leadCreatedAt == $currentDate)
                                            <a href="{{ route('editScreen', [$lead->id]) }}" class="btn btn-secondary" data-bs-toggle="tooltip" data-bs-original-title="Edit">
                                                <span class="i-edit fs-14"></span> Edit Rate
                                            </a>
                                        @else
                                            <a href="javascript:void(0);" class="btn btn-secondary disabled" data-bs-toggle="tooltip" data-bs-original-title="Edit (Disabled)">
                                                <span class="i-edit fs-14"></span> Edit Rate
                                            </a>
                                        @endif
                                    </div>
                                        {{-- <div class="d-flex gap-2">
                                            <a href="{{route('RateScreen', [$lead->id])}}" class="button" data-bs-toggle="tooltip" data-bs-original-title="View">
                                                <span class="i-edit fs-14"></span> View
                                            </a>
                                            <a href="{{route('editScreen', [$lead->id])}}" class="button" data-bs-toggle="tooltip" data-bs-original-title="Edit">
                                                <span class="i-edit fs-14"></span> Edit Rate
                                            </a>
                                        </div> --}}
                                        
                                       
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
</div>
</div>
<!-- end of row-->
@endsection

@section('page-js')
<script src="{{asset('assets/js/vendor/echarts.min.js')}}"></script>
<script src="{{asset('assets/js/es5/echart.options.min.js')}}"></script>
<script src="{{asset('assets/js/vendor/datatables.min.js')}}"></script>
<script src="{{asset('assets/js/vendor/select2.min.js')}}"></script>

<script src="{{asset('assets/js/es5/dashboard.v2.script.js')}}"></script>

<script src="{{asset('js/moment.min.js')}}"></script>

<script src="{{asset('js/daterangepicker.min.js')}}"></script>


<script>
    $(document).ready(function() {

        var table = $('#datatable').DataTable({

            "paging": true,

            "ordering": true,

            "destroy": true,

            dom: 'Bfrtip',

            buttons: [

                //'colvis',

                {

                    extend: 'excel',

                    text: '<i class="i-File-Excel"></i> Export Excel',

                    className: 'btn text-white btn-success',

                    exportOptions: {



                    }
                },

            ]

        });

        table.buttons().container().appendTo($('#excel'));

    });
</script>



<script type="text/javascript">
    $(function() {

        var start = moment().subtract(29, 'days');

        var end = moment();

        function cb(start, end) {

            $('#reportrange span').html(start.format('D MMMM, YYYY') + ' - ' + end.format('D MMMM, YYYY'));

        }

        $('#reportrange').daterangepicker({

            startDate: start,

            endDate: end,

            "minYear": 2021,

            ranges: {

                'Today': [moment(), moment()],

                'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],

                'Last 7 Days': [moment().subtract(6, 'days'), moment()],

                'Last 30 Days': [moment().subtract(29, 'days'), moment()],

                'This Month': [moment().startOf('month'), moment().endOf('month')],

                'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]

            }

        }, cb);

        cb(start, end);

    });
</script>



<script>
    $(document).ready(function() {
        // Initialize DataTable
        var table = $('#data-table').DataTable({
            "paging": true,
            "pageLength": 5 // Show 5 rows per page
        });
    });
</script>


<script>
    $(document).ready(function() {
        // Initialize DataTable
        var table = $('#data-table2').DataTable({
            "paging": true,
            "pageLength": 5 // Show 5 rows per page
        });
    });
</script>

</script>


@endsection