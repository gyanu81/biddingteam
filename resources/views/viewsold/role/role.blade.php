@extends('layouts.master')
@section('page-css')
@endsection

@section('main-content')

<div class="main-container container-fluid">
                <!-- PAGE-HEADER -->
                <div class="page-header">
                    <h1 class="page-title">Roles</h1>
                    <div>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="javascript:void(0)">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
                        </ol>
                    </div>
                </div>
                @if(Session::get('success'))
                <div class="alert alert-success" role="alert">
                    {{Session::get('success')}}
                </div>
                @endif
                <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        
              <div class="card-header">
                <a href="{{route('add_role')}}" class="btn btn-icon icon-left btn-primary"><i class="fas fa-plus"></i> Add Role</a>
                 </div>
                        
                     <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                    @foreach($roles as $role)  
                                        <tr style="background-color:#438fd6;">
                                            <th>ID</th>
                                            <th>Name</th>
                                      <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                      <tr>
                                    <td>{{$loop->iteration}}</td>
                                   <td>{{$role->name}} </td>
                                              
                                     <td>
                                   <a href="" class="btn btn-sm btn-icon float-left btn-success" data-bs-toggle="tooltip" data-placement="top"   data-bs-original-title="Permission"><i class="fe fe-plus"></i></a>
                                                            
                                       <a href="" class="btn btn-sm btn-icon float-left btn-primary ml-2" data-bs-toggle="tooltip" data-placement="top"   data-bs-original-title="Edit"><i class="fe fe-edit"></i></a>
                                                            
                                            </td>
                                              </tr>
                                                <tr>
                                                   
                                                @endforeach
                              </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


                <div class="row">
                    <div class="col-12 col-sm-12">
                        
                    </div>
                </div>
            </div>
@endsection
