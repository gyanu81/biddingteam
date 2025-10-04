@extends('layouts.master')
@section('title')
    Master
@endsection
@section('page-css')
@endsection
@section('main-content')
    <div class="container">
        <div class="card">
            <div class="card-header d-flex flex-row align-items-center justify-content-between">
                <ol class="breadcrumb m-0 p-0">


                </ol>
            </div>

            <div class="card-body">
                <h3>Create Table and Generate CRUD</h3>
                <form action="{{ route('generate.crud') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="table_name">Table Name:</label>
                        <input type="text" id="table_name" name="table_name" class="form-control"
                            placeholder="Enter table name" required>

                        <div class="form-group col">
                            <label for="role_id">Role</label> <span class="text-danger">*</span>
                            <select id="role_id" name="role" class="form-control custom-select" required>
                                <option value="">--Select Role--</option>
                                @foreach ($roles as $role)
                                    <option value="{{ $role->name }}" @if ($role->name == old('role')) selected @endif>
                                        {{ $role->name }}</option>
                                @endforeach
                            </select>
                            @if ($errors->has('role'))
                                <div class="text-danger">
                                    {{ $errors->first('role') }}
                                </div>
                            @endif
                        </div>
                        <button type="submit" class="btn btn-primary mt-2">Generate CRUD</button>
                </form>
            </div>
        </div>
    </div>
@endsection
