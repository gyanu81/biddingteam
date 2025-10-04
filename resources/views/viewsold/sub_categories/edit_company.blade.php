@extends('admin.layouts.master')
@section('title')
Edit Crop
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
                        <form action="{{route('edit_crop_post')}}" method="POST" enctype="multipart/form-data">
                          @csrf
                          <div class="form-row">
                          <div class="form-group col-md-6">
                              <label for="inputPassword4">Crop Name.</label>
                              <input type="text" name="crop_name" value="{{$crops->crop_name}}" id="cap2" onblur="mycapitalized()" class="form-control" id="inputPassword4" placeholder="Crop Name">
                            </div>
                            <div class="form-group col-md-6">
                              <label for="inputPassword4">Image.</label>
                              <input type="file" name="image" value="{{$crops->image}}" id="cap2" onblur="mycapitalized()" class="form-control" id="inputPassword4" placeholder="Image">
                              <img class="img-thumbnail image-width mt-4 mb-3" id="previewImage" src="{{ asset('upload/product/'.$crops->image) }}" width="100px" alt="image" alt="your image">
                            </div>

                          </div>

                          <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xl-12">
                              <div class="card">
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
                                                    <tr>

                                                      <th class="bg-transparent border-bottom-0">Crops Types</th>
                                                     
                                                      <th></th>

                                                    </tr>

                                                  <tbody>
                                                  @foreach($crops->items as $item)
                                                    <tr>


                                                      <td>  <input type="hidden" name="item_id[]" value="{{$item->id}}"><input type="text"  value="{{$item->crop_types}} "name="crop_types[]" required class="form-control" id="inputEmail4" placeholder="Crops Types"></td>
                                                      
                                                      <td> <a class="btn btn-info addRow">+</a></td>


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
                          </div>

                          
  
                          <input type="hidden" name="id" value="{{$id}}">
                          <input type="submit" id="print" class="btn btn-primary">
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

<!-- @section('bottom-js') -->

<script>
  $('.addRow').on('click', function() {
    addRow();
  });

  function addRow() {
    var tr = '<tr>' +



      '<td><input type="text" name="crop_types[]" required class="form-control" id="inputEmail4" placeholder="Crops Types"></td>' +
     

      '<td><a  class="btn  btn-danger remove">-</a></td>' +


      '</tr>';

    $('tbody').append(tr);

  };
  $('tbody').on('click', '.remove', function() {
    $(this).parent().parent().remove();
  });
</script>
<!-- @endsection -->
@section('page-js')
<script>
  $(document).ready(function() {
    $(".form_control").chosen({
      height: "100px",
      width: "100%"
    });
  });
</script>
@endsection

@section('bottom-js')


<script>
  function mycapitalized() {
    var x = document.getElementById("cap1");
    x.value = x.value.toUpperCase();
    var y = document.getElementById("cap2");
    y.value = y.value.toUpperCase();
    var x = document.getElementById("cap3");
    x.value = x.value.toLowerCase();
  

  }
</script>
@endsection