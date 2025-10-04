@extends('admin.layouts.master')
@section('title')
    Cordinator List
@endsection

@section('page-css')
    <link rel="stylesheet" href="{{ asset('css/sweetalert2.min.css') }}">
    <link rel="stylesheet" href="{{asset('css/datatables.min.css')}}">
    <style>
         /* @media print {
            table td{
                padding: 0;
                font-weight: bolder;
            }
            h4{
                padding: 6px 10px !important;
                background-color: #1E89EB !important;
            }
            table th{
                padding: 0 !important;
                background-color: #1E89EB !important;
            }
        }
        @media print {
            html, body {
                height:100vh;
                margin: 0 !important;
                padding: 0 !important;
                overflow: hidden;
            }
            span{
                font-weight: lighter;
                font-size: 16px;
                font-weight: 400;
            }
        } */
        </style>
        
@endsection

@section('main-content')
<div class="main-container container-fluid">
    <!-- PAGE-HEADER -->
    <div class="page-header">
        <h1 class="page-title"></h1>
        <div>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page"><a class="text-primary" href="{{route('members')}}">Cordinator List</a></li>
            </ol>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12 col-md-12 col-lg-12 col-xl-12">
            <div class="card">
                <div class="card-header justify-content-between">
                    <h3 class="card-title mb-0">Cordinator List</h3>
                    <div id="excel">
                        

                    </div>
{{--                    <a href="{{route('add_member')}}" class="btn btn-info">Add Application <i class="side-menu__icon fe fe-plus"></i></a>--}}
                </div>
                <div class="card-body pt-4">
                    <div class="grid-margin">
                        <div class="">
                            <div class="panel panel-primary">
                                <div class="panel-body tabs-menu-body border-0 pt-0">
                                    <div class="tab-content">
                                        <div class="tab-pane active" id="tab5">
                                            <div class="table-responsive">
                                                <table id="data-table" class="table table-bordered text-nowrap mb-0">
                                                    <thead class="border-top">
                                                        <tr style="background-color:#438fd6;">
                                                            <th style="color: white;width: 25px !important;" class="bg-transparent border-bottom-0">Sl No.</th>
                                                            <th style="color: white;" class="bg-transparent border-bottom-0">Name</th>
                                                            <th style="color: white;" class="bg-transparent border-bottom-0">Mobile</th>
                                                            <th style="color: white;" class="bg-transparent border-bottom-0">Type</th>
                                                            <th style="color: white;" class="bg-transparent border-bottom-0">Allotment</th>
                                                            <th style="color: white;" class="bg-transparent border-bottom-0">Designation</th>
                                                            <th style="color: white;" class="bg-transparent border-bottom-0">Referral Code</th>
                                                            <th style="color: white;" class="bg-transparent border-bottom-0">Status</th>
                                                            <th style="color: white;" class="bg-transparent border-bottom-0">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                    @if(count($members??[]) > 0)
                                                        @foreach($members as $member)
                                                        <tr>
                                                            <td>{{$loop->iteration}}</td>
                                                            <td> <a href="{{route('memberview',[$member->id])}}" class="btn btn-sm bg-info-transparent">{{$member->name}} <i class=""></i></a></td>
                                                            <td>{{$member->mobileno}}</td>
                                                            <td>{{$member->type}}</td>
                                                            <td>@if($member->apply_for == "District Co-ordinator")
                                                                {{ $member->alloted_district[0]??""}}
                                                                @endif

                                                                   @if($member->apply_for == "Block Co-ordinator")
                                                                    @foreach ($member->alloted_block??[] as $block)
                                                                    {{$block}} <br>
                                                                    @endforeach
                                                                    @endif 

                                                                    @if($member->apply_for == "Panchayat Co-ordinator")
                                                                     @foreach($member->alloted_panchayat??[] as $panchyat)
                                                                     {{$panchyat}}
                                                                     @endforeach
                                                                     @endif
                                                            </td>
                                                            <td>{{$member->apply_for}}
                                                            <td>{{$member->getuser->referral_code??""}}</td>
                                                            <td><span class="badge @if($member->status=="Approved") badge-success @else badge-warning text-white @endif">{{$member->status??""}}</span></td>
                                                            <td>
                                                                <div class="g-2">
                                                                    <a href="{{route('memberview',[$member->id])}}" class="btn btn-sm btn-icon bg-success text-light" data-bs-toggle="tooltip" data-bs-original-title="View"><span class="fe fe-eye fs-14"></span></a>
                                                                    <a href="{{route('edit_member', [$member->id])}}" class="btn btn-sm btn-icon btn-primary ml-2" data-bs-toggle="tooltip" data-bs-original-title="Edit"><span class="fe fe-edit fs-14"></span></a>
                                                                    <a href="#" class="btn btn-sm btn-icon btn-danger deleteclick" onclick="deletedata('delete-form-{{$member->id}}')" data-id="delete-form-{{$member->id}}" data-toggle="tooltip" data-placement="top" title="Want To Delete !!!">
                                                                        <span class="fe fe-trash-2 fs-14"></span>
                                                                        <form method="post" action="{{route('delete_member',$member->id)}}" id="delete-form-{{$member->id}}">
                                                                            @csrf
                                                                        </form>
                                                                    </a>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        @endforeach
                                                        @else
                                                                <tr>
                                                                    <td colspan="8" class="text-center">No record found </td>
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
                </div>
            </div>
        </div>
        <!-- COL END -->

        <!-- COL END -->
    </div>
    <!-- ROW-2 END -->
    </div>
</div>
@endsection

@section('bottom-js')
<script>
    $(document).ready(function() {
       var table = $('#data-table').DataTable({
        // dom: 'Bfrtip',
            buttons: [
                    
                    {
                        extend: 'pdf',
                        text: '<i class="i-File-Excel"></i> Export PDF',
                        className: 'btn text-white btn-blue',
                        exportOptions: {
                            columns: [ 0,1,2,3,4,5,6,7]
                        }},
                ]
        });
        table.buttons().container().appendTo($('#excel'));

    });
</script>
<script src="{{ asset('js/sweetalert2.min.js') }}"></script>
<script src="{{asset('js/datatables.min.js')}}"></script>
<script>
    function deletedata(A)
    {
        $id='#'+A;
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
        }).then(function () {
            $($id).submit();
        }, function (dismiss) {
            if (dismiss === 'cancel') {

            }
        })
    }
</script>
{{-- <script>

    function printpage()
    {
        var printButton = document.getElementById("print");
        var header = document.getElementById("header");
        header.style.display = 'none';
        printButton.style.display = 'none';
        window.print();
        header.style.display = 'block';
        printButton.style.display = 'block';
    }
    </script> --}}
@endsection
