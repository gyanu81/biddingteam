@extends('layouts.master')
@section('title')
    Edit Role
@endsection
@section('page-css')
    <link rel="stylesheet" href="{{asset('assets/styles/vendor/datatables.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/styles/vendor/toastr.min.css')}}">

    <style>
        .custom-control-label::after {
            border: 1px solid #d7d6d6c9;
            border-radius: 2px;
        }
    </style>
@endsection
@section('main-content')
    <div class="breadcrumb page-header">
        <h1 class="page-title text-dark">Edit Role</h1>
    </div>
    <div class="separator-breadcrumb border-top"></div>

            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between w-100">
                        <h4>{{__('Role List')}}</h4>
                    </div>
                </div>
            <div class="card-body">
    {{Form::model($role,array('route' => array('roles.update', $role->id), 'method' => 'POST')) }}
    <div class="row">
        <div class="col-md-12">
            <div class="form-group">
                {{Form::label('name',__('Name'))}}
                @if($role->name == 'employee')
                    <p class="form-control">{{ $role->name }}</p>
                @else
                    {{Form::text('name',null,array('class'=>'form-control','placeholder'=>__('Enter Role Name')))}}
                @endif
                @error('name')
                <span class="invalid-name" role="alert">
                    <strong class="text-danger">{{ $message }}</strong>
                </span>
                @enderror
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="form-group">
                @if(!empty($permissions))
                    <h5>{{__('Assign Permission to Roles')}} </h5>
                    <table class="table table-striped mb-0" id="dataTable-1">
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
                                <td>{{ $module }}</td>
                                <td>
                                    <div class="row">
                                        @if(in_array('Manage '.$module,(array) $permissions))
                                            @if($key = array_search('Manage '.$module,$permissions))
                                                <div class="col-md-3 custom-control custom-checkbox">
                                                    @php $return = array_key_exists($key,$role->permissions); @endphp
                                                    {{Form::checkbox('permissions[]',$key,$return, ['class'=>'custom-control-input','id' =>'permission'.$key])}}
                                                    {{Form::label('permission'.$key,'Manage',['class'=>'custom-control-label'])}}<br>
                                                </div>
                                            @endif
                                        @endif
                                        @if(in_array('Add '.$module,(array) $permissions))
                                            @if($key = array_search('Add '.$module,$permissions))
                                                <div class="col-md-3 custom-control custom-checkbox">
                                                    @php $return = array_key_exists($key,$role->permissions); @endphp
                                                    {{Form::checkbox('permissions[]',$key,$return, ['class'=>'custom-control-input','id' =>'permission'.$key])}}
                                                    {{Form::label('permission'.$key,'Add',['class'=>'custom-control-label'])}}<br>
                                                </div>
                                            @endif
                                        @endif
                                        @if(in_array('Create '.$module,(array) $permissions))
                                            @if($key = array_search('Create '.$module,$permissions))
                                                <div class="col-md-3 custom-control custom-checkbox">
                                                    @php $return = array_key_exists($key,$role->permissions); @endphp
                                                    {{Form::checkbox('permissions[]',$key,$return, ['class'=>'custom-control-input','id' =>'permission'.$key])}}
                                                    {{Form::label('permission'.$key,'Create',['class'=>'custom-control-label'])}}<br>
                                                </div>
                                            @endif
                                        @endif

                                        @if(in_array('Edit '.$module,(array) $permissions))
                                            @if($key = array_search('Edit '.$module,$permissions))
                                                <div class="col-md-3 custom-control custom-checkbox">
                                                    @php $return = array_key_exists($key,$role->permissions); @endphp
                                                    {{Form::checkbox('permissions[]',$key,$return, ['class'=>'custom-control-input','id' =>'permission'.$key])}}
                                                    {{Form::label('permission'.$key,'Edit',['class'=>'custom-control-label'])}}<br>
                                                </div>
                                            @endif
                                        @endif
                                        @if(in_array('Delete '.$module,(array) $permissions))
                                            @if($key = array_search('Delete '.$module,$permissions))
                                                <div class="col-md-3 custom-control custom-checkbox">
                                                    @php $return = array_key_exists($key,$role->permissions); @endphp
                                                    {{Form::checkbox('permissions[]',$key,$return, ['class'=>'custom-control-input','id' =>'permission'.$key])}}
                                                    {{Form::label('permission'.$key,'Delete',['class'=>'custom-control-label'])}}<br>
                                                </div>
                                            @endif
                                        @endif
                                        @if(in_array('Show '.$module,(array) $permissions))
                                            @if($key = array_search('Show '.$module,$permissions))
                                                <div class="col-md-3 custom-control custom-checkbox">
                                                    @php $return = array_key_exists($key,$role->permissions); @endphp
                                                    {{Form::checkbox('permissions[]',$key,$return, ['class'=>'custom-control-input','id' =>'permission'.$key])}}
                                                    {{Form::label('permission'.$key,'Show',['class'=>'custom-control-label'])}}<br>
                                                </div>
                                            @endif
                                        @endif
                                        @if(in_array('View '.$module,(array) $permissions))
                                            @if($key = array_search('View '.$module,$permissions))
                                                <div class="col-md-3 custom-control custom-checkbox">
                                                    @php $return = array_key_exists($key,$role->permissions); @endphp
                                                    {{Form::checkbox('permissions[]',$key,$return, ['class'=>'custom-control-input','id' =>'permission'.$key])}}
                                                    {{Form::label('permission'.$key,'View',['class'=>'custom-control-label'])}}<br>
                                                </div>
                                            @endif
                                        @endif
                                       @if(in_array('Approve '.$module,(array) $permissions))
                                            @if($key = array_search('Approve '.$module,$permissions))
                                                <div class="col-md-3 custom-control custom-checkbox">
                                                    @php $return = array_key_exists($key,$role->permissions); @endphp
                                                    {{Form::checkbox('permissions[]',$key,$return, ['class'=>'custom-control-input','id' =>'permission'.$key])}}
                                                    {{Form::label('permission'.$key,'Approve',['class'=>'custom-control-label'])}}<br>
                                                </div>
                                            @endif
                                        @endif
                                      @if(in_array('Cancel '.$module,(array) $permissions))
                                            @if($key = array_search('Cancel '.$module,$permissions))
                                                <div class="col-md-3 custom-control custom-checkbox">
                                                    @php $return = array_key_exists($key,$role->permissions); @endphp
                                                    {{Form::checkbox('permissions[]',$key,$return, ['class'=>'custom-control-input','id' =>'permission'.$key])}}
                                                    {{Form::label('permission'.$key,'Cancel',['class'=>'custom-control-label'])}}<br>
                                                </div>
                                            @endif
                                        @endif
                                     @if(in_array('Old '.$module,(array) $permissions))
                                            @if($key = array_search('Old '.$module,$permissions))
                                                <div class="col-md-3 custom-control custom-checkbox">
                                                    @php $return = array_key_exists($key,$role->permissions); @endphp
                                                    {{Form::checkbox('permissions[]',$key,$return, ['class'=>'custom-control-input','id' =>'permission'.$key])}}
                                                    {{Form::label('permission'.$key,'Old',['class'=>'custom-control-label'])}}<br>
                                                </div>
                                            @endif
                                        @endif
                                            @if(in_array('Import '.$module,(array) $permissions))
                                                @if($key = array_search('Import '.$module,$permissions))
                                                    <div class="col-md-3 custom-control custom-checkbox">
                                                        @php $return = array_key_exists($key,$role->permissions); @endphp
                                                        {{Form::checkbox('permissions[]',$key,$return, ['class'=>'custom-control-input','id' =>'permission'.$key])}}
                                                        {{Form::label('permission'.$key,'Import',['class'=>'custom-control-label'])}}<br>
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

                                            @if($module=="Report")
                                                @php
                                                    $results = array_filter((array) $permissions, function ($item) use ($module) {
                                                                if (stripos($item, $module) !== false) {
                                                                    return true;
                                                                }
                                                                return false;
                                                    });
                                                @endphp
                                                @foreach($results as $key=>$result)
                                                    <div class="col-md-3 custom-control custom-checkbox">
                                                        @php $return = array_key_exists($key,$role->permissions); @endphp
                                                        {{Form::checkbox('permissions[]',$key,$return, ['class'=>'custom-control-input','id' =>'permission'.$key])}}
                                                        {{Form::label('permission'.$key,$result,['class'=>'custom-control-label'])}}<br>
                                                    </div>
                                                @endforeach
                                            @endif
                                            @if($module=="Stock")
                                                @php
                                                    $results = array_filter((array) $permissions, function ($item) use ($module) {
                                                                if (stripos($item, 'Requisition') !== false) {
                                                                    return true;
                                                                }
                                                                return false;
                                                    });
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
    <button type="button" class="btn dark btn-outline" data-dismiss="modal">{{__('Cancel')}}</button>
    {{Form::submit(__('Update'),array('class'=>'btn btn-primary'))}}
</div>
{{Form::close()}}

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
    @if(Session::has('success'))
        <script type="text/javascript">
            toastr.success("{{ Session::get('success') }}", {
                timeOut: "50000",
            })
        </script>
    @endif

@endsection
