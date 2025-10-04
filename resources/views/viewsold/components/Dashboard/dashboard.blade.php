@extends('admin.layouts.master')
@section('main-content')
    <div class="main-container container-fluid">
                <div class="main-content" style="min-height: 517px;">
                <section class="section">
                @if(Session::get('success'))

<div class="alert alert-success" role="alert">

    {{Session::get('success')}}

</div>

@endif
                

<div class="page-header">
                    

<h1 class="page-title"></h1>


<div>

    <ol class="breadcrumb">
    <li class=" hidecheck ">
        
    <li   <h4><a href="{{route('add_visitors')}}" class="btn btn-info">Add Visitors  <i
                              class="side-menu__icon fe fe-plus"></i></a></h4></li>

                           <li class="breadcrumb-item active" aria-current="page">&nbsp&nbsp&nbsp&nbsp&nbsp</li>
                           <li    <h4><a href="{{route('add_goods')}}" class="btn btn-info">Add Goods  <i
                              class="side-menu__icon fe fe-plus"></i></a></h4></li>

                           <li class="breadcrumb-item active" aria-current="page">&nbsp&nbsp&nbsp&nbsp&nbsp</li>

                         <form action="{{route('edit_checkin_post')}}" method="post">
                         @csrf
                         <input type="hidden" name="Status" value="check_in" class="form-control" id="inputPassword4" placeholder="">
                      <div class="d-flex form-group  " style="margin-bottom: -24px;margin-left:auto">
                  
                    <input class="form-control inputid" style="margin-right: 5px;" type="text" name="gatepass_id" placeholder="Enter Gatepass ID">
                    <button class="btn  d-flex inputbtn align-items-center" type="submit"><i class="fas fa-4x fa-sign-out-alt"></i>Check-in</button>
                    @if(Session::get('error'))

<div class="alert alert-success" class="alert alert-danger" role="alert">


    {{Session::get('error')}}

</div>

@endif
                
                </div>
            </form>
        </li>
               

        <!-- <li class="breadcrumb-item"><a href="javascript:void(0)">Home</a></li>

        <li class="breadcrumb-item active" aria-current="page">Dashboard</li> -->

    </ol>

</div>

</div>



   

        <div class="row">
        <div class="col-lg-4 col-md-6 col-sm-6 col-12">
            <a href="{{route('checkin')}}">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-danger">
                        <i class="fe fe-user-plus"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Today Total Visitors In</h4>
                        </div>
                        <div class="card-body">
                            {{$today1}}
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-lg-4 col-md-6 col-sm-6 col-12">
            <a href="{{route('checkout')}}">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-success">
                        <i class="fe fe-user-minus"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Today Total Visitors Out</h4>
                        </div>
                        <div class="card-body">
                        {{$today2}}
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-lg-4 col-md-6 col-sm-6 col-12">
            <a href="{{route('goods')}}">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-danger">
                        <i class="fe fe-truck"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Today Total Goods In</h4>
                        </div>
                        <div class="card-body">
                            5
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-lg-4 col-md-6 col-sm-6 col-12">
            <a href="{{route('goods')}}">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-danger">
                        <i class="fe fe-truck"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Today Total Goods Out</h4>
                        </div>
                        <div class="card-body">
                            5
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-lg-4 col-md-6 col-sm-6 col-12">
            <a href="{{route('preregistres')}}">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-warning">
                        <i class="fe fe-user"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Total Pre Registers</h4>
                        </div>
                        <div class="card-body">
                            {{$regi}}
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-lg-4 col-md-6 col-sm-6 col-12">
            <a href="">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-warning">
                        <i class="fe fe-user-check"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <!-- <h4><a href="{{route('add_visitors')}}" class="btn btn-info">Add Visitors  <i
                              class="side-menu__icon fe fe-plus"></i></a></h4>
                              <h4><a href="{{route('add_goods')}}" class="btn btn-info">Add Goods  <i
                              class="side-menu__icon fe fe-plus"></i></a></h4> -->
                        </div>
                        <div class="card-body">
                            
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Visitors <span class="badge badge-primary">12</span></h4>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive table-invoice">
                        <table class="table table-striped">
                            <tbody><tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Visitor ID</th>
                                <th>Employee</th>
                                <th>Checkin</th>
                                <th>Action</th>
                            </tr>
                            @foreach($visitros as $vists)                                                                         
                                 <tr>
                                <td>{{$vists->fname}} {{$vists->lname}}</td>
                                <td>{{$vists->email}}</td>
                                <td>{{$vists->id }}</td>
                                <td> {{$vists->Employee}}</td>
                                <td>{{$vists->created_at}}</td>
                                <td>
                                    <a href="{{route('view_visitors', [$vists->id])}}"  class="btn btn-sm btn-icon btn-primary"
                                    data-bs-toggle="tooltip"
                                data-bs-original-title="View"><i class="fe fe-eye"></i></a>
                                </td>
                            </tr>
                               
                            @endforeach
                        
                        </tbody>
                    </table>
                    </div>
                </div>
            </div>
        </div>



        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Goods <span class="badge badge-primary">12</span></h4>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive table-invoice">
                        <table class="table table-striped">
                            <tbody><tr>
                                 <th>ID</th>
                                <th>Name of store</th>
                                <th>Requisition No</th>
                                <th>Issued To</th>
                                <th>Through</th>
                                <th>Checkin</th>
                                <th>Action</th>
                            </tr>
                            @foreach($goods as $gods)                                                
                             <tr>
                                <td>{{$gods->id}}</td>
                                <td>{{$gods->store_name}}</td>
                                <td>{{$gods->requisition_no}}</td>
                               
                                <td>{{$gods->issued_to}}</td>
                                <td>{{$gods->through}}</td>
                                <td>{{$gods->created_at}}</td>
                              
                                <td>
                                    <a href="" class="btn btn-sm btn-icon btn-primary"
                                    data-bs-toggle="tooltip"
                                data-bs-original-title="View"><i class="fe fe-eye"></i></a>
                                </td>
                            </tr>
                            @endforeach 
                                                                                                            </tbody></table>
                    </div>
                </div>
            </div>
        </div>
       
       
            </div>
        </div>
    </div>
</section>
<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Clock in - <span class="clock-span"><i class="fas fa-4x fa-clock"></i> 5:30 AM</span></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <form action="" method="POST">
                <input type="hidden" name="_token" value="CrXmNc0nwvDgd4VUf44z8oDfjN1noGFWwLqy7Mwb">                <div class="modal-body">
                    <div class="form-group">
                        <label>Working From</label>
                        <input type="text" name="title" class="form-control " value="" placeholder="e.g. Office, Home, etc.">
                                            </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Clock in</button>
                </div>
            </form>
        </div>
    </div>
</div>
            </div>




                <div class="row">
                    <div class="col-12 col-sm-12">
                        
                    </div>
                </div>
            </div>
@endsection
