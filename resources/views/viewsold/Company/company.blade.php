@extends('admin.layouts.master')
@section('title')
Crop
@endsection
@section('main-content')
    <div class="main-container container-fluid">
                <!-- PAGE-HEADER -->
                <div class="page-header">
                    <h1 class="page-title"></h1>
                    <div>
                        <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page"><a class="text-primary" href="{{route('crop')}}">Crop</a></li>
                        </ol>
                    </div>
                </div>

              
                <!-- ROW-2 -->
                <a href="{{route('add_crop')}}" class="btn btn-info">Add Crop <i
                              class="side-menu__icon fe fe-plus"></i></a>

                <div class="row">
                    <div class="col-sm-12 col-md-12 col-lg-12 col-xl-12">
                 <div class="card">
                            <div class="card-header">
                                <h3 class="card-title mb-0">Crop</h3>
                            </div>
                            <div class="card-body pt-4">
                                <div class="grid-margin">
                                    <div class="">
                                        <div class="panel panel-primary">
                                            <div class="panel-body tabs-menu-body border-0 pt-0">
                                                <div class="tab-content">
                                                    <div class="tab-pane active" id="tab5">
                                                        <div class="table-responsive">
                                                            <table id="data-table"
                                                                   class="table table-bordered text-nowrap mb-0">
                                                                <thead class="border-top">
                                                                <tr style="background-color:#438fd6;">
                                                                    
                                                                    <th style="color: white;"
                                                                        class="bg-transparent border-bottom-0">
                                                                        Sl No.</th>
                                                                    <th style="color: white;"
                                                                        class="bg-transparent border-bottom-0">
                                                                        ID</th>
                                                                    <th style="color: white;"
                                                                        class="bg-transparent border-bottom-0">
                                                                        Image</th>
                                                                    <th style="color: white;"
                                                                        class="bg-transparent border-bottom-0">
                                                                        Crop  Name</th>
                                                                    <th style="color: white;"
                                                                        class="bg-transparent border-bottom-0">
                                                                        Types of Crop</th>
                                                                    
                                                                    <th style="color: white;"
                                                                        class="bg-transparent border-bottom-0">
                                                                        Actions</th>
                                                                </tr>
                                                                </thead>
                                                                <tbody>
                                                                @foreach($crops as $crps)
                                                                <tr>
                                                                <td>{{$loop->iteration}}</td>
                                                                    <td>{{$crps->id}}</td>
                                                                    <td><img src="{{ asset('upload/product/'.$crps->image) }}" width="100px" alt="image"></td>
                                                                    <td>{{$crps->crop_name}}</td>
                                      
                                                                    <td>  @foreach($crps->items as $item)
                                                                    </br>{{$item->crop_types}}
                                                                    
                                                                        @endforeach
                                                                    </td>
                                                                  
                                                                
                                                                   
                                                                    <td>
                                                                        <div class="g-2">
                                                                            <a href="{{route('edit_crop', [$crps->id])}}" class="btn btn-sm btn-icon float-left btn-primary ml-2"
                                                                               data-bs-toggle="tooltip"
                                                                               data-bs-original-title="Edit"><span
                                                                                    class="fe fe-edit fs-14"></span></a>
                                                                            <a href="{{route('delete_crop', [$crps->id])}}" class="btn btn-sm btn-icon btn-danger"
                                                                               data-bs-toggle="tooltip"
                                                                               data-bs-original-title="Delete"><span
                                                                                    class="fe fe-trash-2 fs-14"></span></a>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                                @endforeach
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
$(document).ready( function () {
    $('#data-table').DataTable();
} );
</script>
@endsection