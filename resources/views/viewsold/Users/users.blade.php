@extends('layouts.master')
@section('title')
    Users List
@endsection
@section('main-content')

<div class="main-container container-fluid">
                <div class="page-header">
                    <h1 class="page-title">Users</h1>
                    <div>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                            <li class="breadcrumb-item" aria-current="page"><a class="text-primary" href="{{route('users')}}">Users</a></li>
                        </ol>
                    </div>
                </div>
                <div class="section-body">
        <div class="row">
            <div class="col-12">
                <div class="card">
                        <div class="card-header">
                        <a href="{{route('add_users')}}" class="btn btn-info"><i class="side-menu__icon fe fe-plus"></i> Add User</a>
                    </div>
                                        <div class="card-body">
                        <div class="table-responsive">
                            <div id="maintable_wrapper" class="dataTables_wrapper dt-bootstrap4 no-footer">
                                <div class="row">
                                    <div class="col-sm-12 col-md-6">
                                        <div class="dataTables_length" id="maintable_length">
                                            <label>Show <select name="maintable_length" aria-controls="maintable" class="custom-select custom-select-sm form-control form-control-sm">
                                                <option value="10">10</option>
                                                <option value="25">25</option>
                                                <option value="50">50</option>
                                                <option value="100">100</option>
                                            </select> entries</label>
                                        </div></div>
                                        <div class="col-sm-12 col-md-6">
                                            <div id="maintable_filter" class="dataTables_filter">
                                            <label>Search:<input type="search" class="form-control form-control-sm" placeholder="" aria-controls="maintable">
                                           </label>
                                      </div></div></div>
                                     <div class="row">
                                        <div class="col-sm-12">
                                        <table class="table table-striped dataTable no-footer" id="maintable" data-url="" data-hidecolumn="1" role="grid" aria-describedby="maintable_info" style="width: 992px;">
                                <thead>
                                    <tr role="row">
                                        <th class="sorting_disabled" rowspan="1" colspan="1" style="width: 10px;">ID</th>
                                    <th class="sorting_disabled" rowspan="1" colspan="1" style="width: 150px;">Name</th>
                                    <th class="sorting_disabled" rowspan="1" colspan="1" style="width: 100px;">Email</th>
                                    <th class="sorting_disabled" rowspan="1" colspan="1" style="width: 100px;">Phone</th>
                                    <th class="sorting_disabled" rowspan="1" colspan="1" style="width: 100px;">Role</th>
                                    <th class="sorting_disabled" rowspan="1" colspan="1">Action</th>
                                </tr>
                                </thead>
                            <tbody>
                            @foreach($users as $use)
                                <tr role="row" class="odd">
                                    <td>{{$loop->iteration}}</td>
                                    <td>{{$use->fname}}  {{$use->lname}}</td>
                                    <td>{{$use->email}}</td>
                                    <td>{{$use->phone}}</td>
                                    <td>{{$use->type}}</td>
                                    <td><a href="{{route('view_users', [$use->id])}}"class="btn btn-sm btn-icon float-left btn-info" data-toggle="tooltip" data-placement="top" title="" data-original-title="View">
                                        <i class="fe fe-eye">View</i></a><a href="{{route('edit_users', [$use->id])}}" class="btn btn-sm btn-icon float-left btn-primary ml-2" data-toggle="tooltip" data-placement="top" title="" data-original-title="Edit">
                                            <i class="fe fe-edit">Edit</i>
                                        </a><form class="float-left pl-2" action="{{route('delete_users', [$use->id])}}" method="get">
                                            <input type="hidden" name="_method" value="DELETE"><input type="hidden" name="_token" value="QDEs4iOPpMKMGxHht1tIupqqmIiQPMI0sAh1YecV">
                                            <button class="btn btn-sm btn-icon btn-danger" onclick="return confirmDelete()" data-toggle="tooltip" data-placement="top" title="" data-original-title="Delete">
                                            <i class="fe fe-trash">Delete</i>
                                        </button>
                                    </form>
                                </td></tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div id="maintable_processing" class="dataTables_processing card" style="display: none;">Processing...
                    </div></div></div>
                    <div class="row"><div class="col-sm-12 col-md-5">
                        <div class="dataTables_info" id="maintable_info" role="status" aria-live="polite">Showing 1 to 2 of 2 entries</div>
                    </div>
                    <div class="col-sm-12 col-md-7">
                        <div class="dataTables_paginate paging_simple_numbers" id="maintable_paginate">
                            <ul class="pagination">
                                <li class="paginate_button page-item previous disabled" id="maintable_previous">
                                    <a href="#" aria-controls="maintable" data-dt-idx="0" tabindex="0" class="page-link">Previous</a></li>
                                    <li class="paginate_button page-item active"><a href="#" aria-controls="maintable" data-dt-idx="1" tabindex="0" class="page-link">1</a></li>
                                    <li class="paginate_button page-item next disabled" id="maintable_next"><a href="#" aria-controls="maintable" data-dt-idx="2" tabindex="0" class="page-link">Next</a>
                                </li></ul></div></div></div></div>
                        </div>
                    </div>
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
