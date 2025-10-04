@extends('layouts.master')

@section('page-css')
    <link rel="stylesheet" href="{{ asset('assets/styles/vendor/datatables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/styles/vendor/select2.min.css') }}">
    <link href="{{ asset('css/daterangepicker.css') }}" rel="stylesheet">
    <style>
        .container {
            max-width: 600px;
            margin: 0 auto;
        }

        .form-row {
            margin-bottom: 20px;
        }

        .form-row label {
            display: inline-block;
            width: 150px;
            font-weight: bold;
        }

        .form-row select,
        .form-row input[type="text"] {
            width: 300px;
            padding: 5px;
        }

        .submit-btn {
            margin-top: 20px;
        }

        /* Card hover effect */
        .card:hover .card-body {
            background-color: #e6e6e6;
            /* Change the background color on hover */
        }

        #excel {

            position: relative;

            right: 0;

        }

        .checkbox-container {
            display: flex;
            flex-wrap: wrap;
        }

        .checkbox-item {
            margin-right: 20px;
            margin-bottom: 10px;
            cursor: pointer;
        }
    </style>
    <style>
        .form {
            text-transform: uppercase;
            /* For display purposes */
        }
    </style>
    <style>
        .wider-input {
            width: 100%;
            /* Ensures the input takes the full width of the column */
        }
    </style>
@endsection
@section('main-content')
    <div class="row">







        <div class="separator-breadcrumb border-top"></div>

        <div class="row">
            <div class="col-lg-12 col-md-12">

                <div class="row">
                    <div class="col-lg-12 col-md-12">
                        <!-- CARD ICON -->


                        </br>









                        </br>


















                        @can('admin_count_dashboard')
                            <!-- CARD ICON -->
                            <div class="row">

                                <div class="col-lg-2 col-md-6 col-sm-6">
                                    <a href="">
                                        <div class="card card-icon mb-2"
                                            style="background: linear-gradient(135deg, #FFDB58 0%, #FFD700 100%); box-shadow: 0px 0px 20px 5px rgba(99, 205, 218, 0.5);">
                                            <div class="card-body text-center">
                                                <i class="i-Data-Upload card-text-white"></i>
                                                <p class="text-muted mt-2 mb-2 card-text-white">Total Registration</p>
                                                <p class="text-primary text-24 line-height-1 m-0 card-text-white"></p>
                                            </div>
                                        </div>
                                    </a>
                                </div>

                                <div class="col-lg-2 col-md-6 col-sm-6">
                                    <a href="">
                                        <div class="card card-icon mb-2"
                                            style="background: linear-gradient(135deg, #ffffff 0%, #ffffff 100%); box-shadow: 0px 0px 20px 5px rgba(99, 205, 218, 0.5);">
                                            <div class="card-body text-center">
                                                <i class="i-Data-Upload card-text-white"></i>
                                                <p class="text-muted mt-2 mb-2 card-text-white">test</p>
                                                <p class="text-primary text-24 line-height-1 m-0 card-text-white"></p>
                                            </div>
                                        </div>
                                    </a>
                                </div>

                                <div class="col-lg-2 col-md-6 col-sm-6">
                                    <a href="">
                                        <div class="card card-icon mb-2"
                                            style="background: #39cbbc; box-shadow: 0px 0px 20px 5px rgba(0, 0, 255, 0.5);">
                                            <div class="card-body text-center">
                                                <i class="i-Data-Upload"></i>
                                                <p class="text-muted mt-2 mb-2">test</p>
                                                <p class="text-primary text-24 line-height-1 m-0"></p>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                                   <div class="col-lg-2 col-md-6 col-sm-6">
                                    <a href="">
                                        <div class="card card-icon mb-2"
                                            style="background: #ff6666; box-shadow: 0px 0px 20px 5px rgba(0, 0, 255, 0.5);">
                                            <div class="card-body text-center">
                                                <i class="i-Data-Upload"></i>
                                                <p class="text-muted mt-2 mb-2">test</p>
                                                <p class="text-primary text-24 line-height-1 m-0"></p>
                                            </div>
                                        </div>
                                    </a>
                                </div>

                                <div class="col-lg-2 col-md-6 col-sm-6">
                                    <a href="">
                                        <div class="card card-icon mb-2"
                                            style="background: linear-gradient(135deg, #63cdda 0%, #a2c7e5 100%); box-shadow: 0px 0px 20px 5px rgba(99, 205, 218, 0.5);">
                                            <div class="card-body text-center">
                                                <i class="i-Data-Upload"></i>
                                                <p class="text-muted mt-2 mb-2">test</p>
                                                <p class="text-primary text-24 line-height-1 m-0"></p>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-lg-2 col-md-6 col-sm-6">
                                    <a href="">
                                        <div class="card card-icon mb-2"
                                            style="background: linear-gradient(135deg, #C1E1D3 0%, #BDE8CD 100%); box-shadow: 0px 0px 20px 5px rgba(99, 205, 218, 0.5);">
                                            <div class="card-body text-center">
                                                <i class="i-Data-Upload card-text-white"></i>
                                                <p class="text-muted mt-2 mb-2 card-text-white">test</p>
                                                <p class="text-primary text-24 line-height-1 m-0 card-text-white"></p>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            </div>




                            <div class="row">
                             
                            @endcan



<!-- Admin User Table Section -->
<div class="row mt-4">
    <div class="col-lg-12">
        <div class="card mb-4">
            <div class="card-header bg-light text-dark"  style="background: linear-gradient(to right, #fbb1bd, #ffe4e9);" >
                <strong>Recent User </strong>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="datatable" class="display table table-striped table-bordered" style="width:100%">
                        <thead>
                            <tr>
                                <th>User ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th>Registered Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- Loop user data here --}}
                            @foreach($users as $user)
                                <tr>
                                    <td>{{ $user->id }}</td>
                                    <td>{{ $user->fname }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ ucfirst($user->role) }}</td>
                                    <td>
                                        @if($user->is_active)
                                            <span class="badge badge-success">Active</span>
                                        @else
                                            <span class="badge badge-danger">Inactive</span>
                                        @endif
                                    </td>
                                    <td>{{ $user->created_at->format('d M Y') }}</td>
                                    <td>
                                        <a href="" class="btn btn-sm btn-primary">Edit</a>
                                        <form method="POST" action="" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('Delete this user?')" class="btn btn-sm btn-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div id="excel" class="mt-3"></div>
                </div>
            </div>
        </div>
    </div>
</div>




                           

                            <!--fectort add popup-->







                        </div>

                    </div>
                </div>







            </div>

            <!-- end of row-->
        @endsection

        @section('page-js')
            <script src="{{ asset('assets/js/vendor/echarts.min.js') }}"></script>
            <script src="{{ asset('assets/js/es5/echart.options.min.js') }}"></script>
            <script src="{{ asset('assets/js/vendor/datatables.min.js') }}"></script>
            <script src="{{ asset('assets/js/vendor/select2.min.js') }}"></script>

            <script src="{{ asset('assets/js/es5/dashboard.v2.script.js') }}"></script>

            <script src="{{ asset('js/moment.min.js') }}"></script>

            <script src="{{ asset('js/daterangepicker.min.js') }}"></script>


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

                            'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1,
                                'month').endOf('month')]

                        }

                    }, cb);

                    cb(start, end);

                });
            </script>
        @endsection
