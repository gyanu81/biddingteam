@extends('admin.layouts.master')
@section('title')
Add Crop
@endsection
@section('main-content')
    <div class="main-container container-fluid">
                <!-- PAGE-HEADER -->
                <div class="page-header">
                    <h1 class="page-title">Add Crop</h1>
                    <div>
                        <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page"><a class="text-primary" href="">Crop</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Add Crop</a></li>
                          </ol>
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm-12 col-md-12 col-lg-12 col-xl-12">
                 <div class="card">
                            <div class="card-header">
                                <h3 class="card-title mb-0">Add Crop</h3>
                            </div>
                            <div class="card-body pt-4">
                                <div class="grid-margin">
                                    <div class="">
                                        <div class="panel panel-primary">
                                            <div class="panel-body tabs-menu-body border-0 pt-0">
                                                <div class="tab-content">
                                                    <div class="tab-pane active" id="tab5">
                                                        <div class="table-responsive">
                                                          <form action="" method="post" enctype="multipart/form-data">
                                                            @csrf
                                                            <div class="form-row">
                                                              <div class="form-group col-md-6">
                                                                <label for="inputEmail4">Crop Name</label>
                                                                <input type="text" name="Crop Name" id="cap1" onblur="mycapitalized()" class="form-control" id="inputEmail4" placeholder="Crop Name">
                                                              </div>
                                                              <div class="form-group col-md-6">
                                                                <label for="inputPassword4">Image.</label>
                                                                <input type="file" name="image" id="cap2" onblur="mycapitalized()" class="form-control" id="inputPassword4" placeholder="Image">
                                                              </div>
                                                             
                                                            </div>
                                                          
                                                            
                                                              <div class="form-row">
                                                            
                                                            <div class="form-group col-md-12">
                                                                <label for="inputPassword4">Description of Crop</label>
                                                                <input type="textarea" name="crop_desc" id="cap4" onblur="mycapitalized()" class="form-control" id="inputPassword4" placeholder="Description of Crop">
                                                              </div>
                                                            </div>
                                                          
                                                            <button type="submit" class="btn btn-primary">Submit</button>
                                                          </form>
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

@section('page-js')
<script>
   $(document).ready(function(){
    $(".form_control").chosen({ height: "100px",width: "100%"});
   });
    </script>
@endsection 

@section('bottom-js')


<script>
function mycapitalized()
{
  var x = document.getElementById("cap1");
  x.value=x.value.toUpperCase();
  var y = document.getElementById("cap2");
  y.value=y.value.toUpperCase();
  var x = document.getElementById("cap3");
  x.value=x.value.toLowerCase();
  var y = document.getElementById("cap4");
  y.value=y.value.toUpperCase();
  var x = document.getElementById("cap5");
  x.value=x.value.toUpperCase();
  var y = document.getElementById("cap6");
  y.value=y.value.toUpperCase();
  var x = document.getElementById("cap7");
  x.value=x.value.toUpperCase();
  var y = document.getElementById("cap8");
  y.value=y.value.toUpperCase();
 
}


          
            </script>
@endsection