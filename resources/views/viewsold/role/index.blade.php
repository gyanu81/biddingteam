@extends('layouts.master')
@section('title')
Role
@endsection
@section('page-css')
<link rel="stylesheet" href="{{asset('assets/styles/vendor/datatables.min.css')}}">
<link rel="stylesheet" href="{{asset('assets/styles/vendor/toastr.min.css')}}">
<style>
.custom-badge {
    background-color: blue;
    color: white;
}
</style>

@endsection
@section('main-content')
<div class="breadcrumb page-header">
    <h1 class="page-title text-dark">Role</h1>
</div>
<div class="separator-breadcrumb border-top"></div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between w-100">
                    <h4>{{__('Role List')}}</h4>
                    <a href="#" data-url="{{ route('roles.create') }}" class="btn btn-icon icon-left btn-primary" data-toggle="modal" data-target="#create_role">
                        <i class="fe fe-plus"></i> {{__('Create')}}
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="display table table-striped table-bordered  mb-0" id="dataTable">
                        <thead>
                            <tr style="background-color:#438fd6;">
                                <th style="color: white;">{{__('Role')}}</th>
                                <th style="color: white;">{{__('Permissions')}}</th>
                                <th style="color: white;" class="text-right" width="200px">{{__('Action')}}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($roles as $role)
                            <tr>
                                <td>{{ $role->name }}</td>
                                <td>
                                    @foreach($role->permissions as $key => $value)
                                    <h6 class="float-left mr-1">
                                        <div class="badge badge-primary p-1 custom-badge">{{ get_permission_name($key) }}</div>
                                    </h6>
                                    @endforeach


                                </td>
                                <td class="text-right">
                                    @can('Edit Role')
                                    <a href="{{route('roles.edit',[$role->id]) }}" class="btn btn-outline-primary btn-sm mr-1" data-toggle="tooltip" data-original-title="{{__('Edit')}}"><i class="fe fe-edit"></i> <span>{{__('Edit')}}</span></a>
                                    @endcan

                                    @can('Delete Role')
                                    <a href="#" class="btn btn-outline-danger btn-sm" data-toggle="tooltip" data-original-title="{{__('Delete')}}" onclick="document.getElementById('delete-form-{{$role->id}}').submit();"><i class="fe fe-trash"></i> <span>{{__('Delete')}}</span></a>
                                    {!! Form::open(['method' => 'POST', 'route' => ['roles.destroy', $role->id],'id'=>'delete-form-'.$role->id]) !!}
                                    {!! Form::close() !!}
                                    @endcan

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

<div class="modal fade" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" id="create_role" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{route('roles.store')}}" method="post">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="Title">Create New Role</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12">
                            <div class="form-group">
                                <label>Name</label>
                                <input type="text" class="form-control" name="name" placeholder="Enter Role Name" required>
                            </div>
                            @error('name')
                            <span class="invalid-name" role="alert">
                                <strong class="text-danger">{{ $message }}</strong>
                            </span>
                            @enderror
                            <div class="form-group">
                                @if(!empty($permissions))
                                <h6>{{__('Assign Permission to Roles')}} </h6>
                                <table class="table table-striped mb-0 table-bordered" id="dataTable-1">
                                    <thead>
                                        <tr>
                                            <th>{{__('Module')}} </th>
                                            <th>{{__('Permissions')}} </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                        $modules=getpermissions();

                                        @endphp
                                        @foreach($modules as $module)
                                        <tr>
                                            <td>{{ ucfirst($module) }}</td>
                                            <td>
                                                <div class="row ">
                                                    @if(in_array('View '.$module,(array) $permissions))
                                                    @if($key = array_search('View '.$module,$permissions))
                                                    <div class="col-md-3 custom-control custom-checkbox">
                                                        {{Form::checkbox('permissions[]',$key,false, ['class'=>'custom-control-input','id' =>'permission'.$key])}}
                                                        {{Form::label('permission'.$key,'View',['class'=>'custom-control-label'])}}<br>
                                                    </div>
                                                    @endif
                                                    @endif
                                                    @if(in_array('Create '.$module,(array) $permissions))
                                                    @if($key = array_search('Create '.$module,$permissions))
                                                    <div class="col-md-3 custom-control custom-checkbox">
                                                        {{Form::checkbox('permissions[]',$key,false, ['class'=>'custom-control-input','id' =>'permission'.$key])}}
                                                        {{Form::label('permission'.$key,'Create',['class'=>'custom-control-label'])}}<br>
                                                    </div>
                                                    @endif
                                                    @endif
                                                    @if(in_array('Edit '.$module,(array) $permissions))
                                                    @if($key = array_search('Edit '.$module,$permissions))
                                                    <div class="col-md-3 custom-control custom-checkbox">
                                                        {{Form::checkbox('permissions[]',$key,false, ['class'=>'custom-control-input','id' =>'permission'.$key])}}
                                                        {{Form::label('permission'.$key,'Edit',['class'=>'custom-control-label'])}}<br>
                                                    </div>
                                                    @endif
                                                    @endif
                                                    @if(in_array('Delete '.$module,(array) $permissions))
                                                    @if($key = array_search('Delete '.$module,$permissions))
                                                    <div class="col-md-3 custom-control custom-checkbox">
                                                        {{Form::checkbox('permissions[]',$key,false, ['class'=>'custom-control-input','id' =>'permission'.$key])}}
                                                        {{Form::label('permission'.$key,'Delete',['class'=>'custom-control-label'])}}<br>
                                                    </div>
                                                    @endif
                                                    @endif
                                                    @if($module=="Dashboard")
                                                    @php
                                                    $results = array_filter((array) $permissions, function ($item) use ($module) {
                                                    if (stripos($item, $module) !== false) {
                                                    return true;
                                                    }
                                                    return false;
                                                    });
                                                    //var_dump($result);
                                                    @endphp
                                                    @foreach($results as $key=>$result)
                                                    <div class="col-md-3 custom-control custom-checkbox">
                                                        @php $return = array_key_exists($key,$role->permissions); @endphp
                                                        {{Form::checkbox('permissions[]',$key,$return, ['class'=>'custom-control-input','id' =>'permission'.$key])}}
                                                        {{Form::label('permission'.$key,$result,['class'=>'custom-control-label'])}}<br>
                                                    </div>
                                                    @endforeach
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button id="update" class="btn btn-primary">Create</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('page-js')
<script src="{{asset('assets/js/vendor/echarts.min.js')}}"></script>
<script src="{{asset('assets/js/es5/echart.options.min.js')}}"></script>
<script src="{{asset('assets/js/es5/dashboard.v1.script.min.js')}}"></script>
<script src="{{asset('assets/js/vendor/datatables.min.js')}}"></script>
<script src="{{asset('assets/js/toastr.min.js')}}"></script>
<script src="{{asset('assets/js/tooltip.script.js')}}"></script>
@endsection
@section('bottom-js')

@endsection