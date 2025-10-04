@extends('admin.layouts.master')
@section('title')
C.M. Verification
@endsection
@section('main-content')
<div class="main-container container-fluid">
    <!-- PAGE-HEADER -->
    <div class="page-header">
        <h1 class="page-title"></h1>
        <div>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page"><a class="text-primary" href="{{route('cm_verify')}}">C.M. Verification</a></li>
            </ol>
        </div>
    </div>


    <!-- ROW-2 -->
    <!-- <a href="{{route('add_cm_verify')}}" class="btn btn-info">Add C.M. Verification<i class="side-menu__icon fe fe-plus"></i></a> -->

    <div class="row">
        <div class="col-sm-12 col-md-12 col-lg-12 col-xl-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title mb-0">C.M. Verification</h3>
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

                                                            <th  style="color: white;
                                                            class="bg-transparent border-bottom-0">
                                                                Sl No.</th>

                                                            <th style="color: white;
                                                             class="bg-transparent border-bottom-0">
                                                                Name</th>

                                                            <th style="color: white; 
                                                            class="bg-transparent border-bottom-0">
                                                                Crops</th>

                                                            <th style="color: white;
                                                             class="bg-transparent border-bottom-0">
                                                                Crops </br>Type</th>

                                                            <th style="color: white;
                                                             class="bg-transparent border-bottom-0">
                                                                Profit/Loss</th>

                                                            <th  style="color: white;
                                                            class="bg-transparent border-bottom-0">
                                                                CRP</th>

                                                            <th style="color: white; 
                                                            class="bg-transparent border-bottom-0">
                                                                C.M.</br> Verification</th>

                                                            {{-- <th style="color: white;
                                                             class="bg-transparent border-bottom-0">
                                                                Actions</th> --}}
                                                        </tr>
                                                    </thead>
                                                    <tbody>

                                                        <tr>

                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>

                                                            <td></td>
                                                            <td>
                                                                <form action="" method="POST">
                                                                    @csrf


                                                                    <select name="status" id="status" id="status-select" class="form-control">

                                                                        <option>Pending</option>
                                                                        <option>Approved</option>
                                                                        <option>Rejected</option>
                                                                    </select>
                                                                    <input type="hidden" name="id" value="">
                                                                    <button type="submit" class="btn btn-success">Update Status</button>
                                                                </form>
                                                            </td>


{{-- 

                                                            <td>
                                                                <div class="g-2">
                                                                     <a href="" class="btn btn-sm btn-icon float-left btn-primary ml-2" data-bs-toggle="tooltip" data-bs-original-title="Edit"><span class="fe fe-edit fs-14"></span></a>
                                                                    <a href="" class="btn btn-sm btn-icon btn-danger" data-bs-toggle="tooltip" data-bs-original-title="Delete"><span class="fe fe-trash-2 fs-14"></span></a> 
                                                                     </br><a href="{{route('productionview')}}" class="btn btn-info">View Farmer Details<i class="side-menu__icon fe "></i></a> 
                                                                </div>
                                                            </td> --}}
                                                        </tr>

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
        $('#data-table').DataTable();
    });
</script>
@endsection