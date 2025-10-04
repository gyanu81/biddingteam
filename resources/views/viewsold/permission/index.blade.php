@extends('layouts.master')
@section('title')
    Permission
@endsection
@section('page-css')

    <link rel="stylesheet" href="{{asset('css/datatables.min.css')}}">
    <link rel="stylesheet" href="{{asset('css/toastr.min.css')}}">
@endsection
@section('main-content')
    <div class="breadcrumb">
        <h1>Permission  new</h1>
    </div>
    <div class="separator-breadcrumb border-top"></div>

    <div class="row">
        <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="d-flex justify-content-between w-100">
                                    <h4> {{__('Manage Permission')}}</h4>

                                    <a href="#" class="create-btn btn btn-primary" data-toggle="modal" data-target="#create_permission">
                                       + {{ __('Create') }}
                                    </a>

                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">

                                            <div class="col-sm-12 card-body">
                                                <div class="table-responsive">
                                                    <table class="display table table-striped table-bordered" id="permissionTable">
                                                        <thead class="">
                                                        <tr>
                                                            <th scope="col" style="width: 40%;">{{__('title')}}</th>
                                                            <th scope="col" style="width: 40%;">{{__('key')}}</th>
                                                            <th scope="col" style="width: 12%;">{{__('Action')}}</th>
                                                        </tr>
                                                        </thead>
                                                        <tbody>
                                                        @foreach ($permissions as $permission)
                                                            <tr role="row">
                                                                <td>{{ $permission->name }}</td>
                                                                <td>{{ $permission->key }}</td>
                                                                <td>
                                                                    <div class="btn-group">
                                                                        <button class="btn btn-outline-success btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                            Action
                                                                        </button>
                                                                        <div class="dropdown-menu">
                                                                            <a href="#" data-url="{{ route('permission.edit',$permission->id) }}" data-size="lg" data-ajax-popup="true" data-title="{{__('Update permission')}}" class="dropdown-item d-none">
                                                                               Edit
                                                                            </a>
                                                                            <a href="#" class="dropdown-item" data-toggle="tooltip" data-confirm-yes="document.getElementById('delete-form-{{$permission->id}}').submit();" data-original-title="{{__('Delete')}}" data-confirm="Are You Sure?|This action can not be undone. Do you want to continue?" data-confirm-yes="document.getElementById('delete-form-{{$permission->id}}').submit();">
                                                                                Delete</a>
                                                                        </div>
                                                                    </div>


                                                                    {!! Form::open(['method' => 'DELETE', 'route' => ['permission.destroy', $permission->id],'id'=>'delete-form-'.$permission->id]) !!}
                                                                    {!! Form::close() !!}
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

    <div class="modal fade" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" id="create_permission" aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <form action="{{route('permission.store')}}" method="post">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="Title">Add Permission</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-12">
                                <div class="form-group">
                                    <label>Name</label>
                                    <input type="text" class="form-control" name="name" placeholder="Enter Permission Name" required>
                                    <input type="hidden" class="form-control" readonly name="key" value="" required>

                                </div>
                                @error('name')
                                <span class="invalid-name" role="alert">
                                <strong class="text-danger">{{ $message }}</strong>
                                </span>
                                @enderror
                                <div class="form-group">
                                    @if(!$roles->isEmpty())
                                        <h5>{{__('Assign Permission to Roles')}}</h5>
                                        @foreach ($roles as $role)
                                            <div class="custom-control custom-checkbox">
                                                {{Form::checkbox('roles[]',$role->id,false, ['class'=>'custom-control-input','id' =>'role'.$role->id])}}
                                                {{Form::label('role'.$role->id, __(ucfirst($role->name)),['class'=>'custom-control-label '])}}
                                            </div>
                                        @endforeach
                                    @endif
                                    @error('roles')
                                    <span class="invalid-roles" role="alert">
                <strong class="text-danger">{{ $message }}</strong>
            </span>
                                    @enderror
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
    <script src="{{asset('js/datatables.min.js')}}"></script>
    <script src="{{asset('js/toastr.min.js')}}"></script>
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

            <script>

                $("input[name=name]").on('keyup',function () {

                    $("input[name=key]").val(unique_code($(this).val()));
                });
                function unique_code($string)
                {
                    $return=$string.replace(/ /g,"_").toLowerCase();
                    return $return;
                }
            </script>
            <script>
                $(document).ready( function () {
                    $('#permissionTable').DataTable();
                } );
            </script>
@endsection
