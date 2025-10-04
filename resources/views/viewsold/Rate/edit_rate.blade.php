@extends('layouts.master')

@section('page-css')
<link rel="stylesheet" href="{{ asset('assets/styles/vendor/pickadate/classic.css') }}">
<link rel="stylesheet" href="{{ asset('assets/styles/vendor/pickadate/classic.date.css') }}">
<style>
    /* Your custom CSS styles */
</style>
<style>
    .form {
        text-transform: uppercase;
        /* For display purposes */
    }
</style>
@endsection

@section('main-content')
<div class="page-header">
    <h1 class="page-title">Update Rate</h1>
    <div>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page"><a class="text-primary" href="">Rate</a></li>
            <li class="breadcrumb-item active" aria-current="page">Update Rate</li>
        </ol>
    </div>
</div>
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <h2 class="bg-gray-300 text-center" style="margin: 0;">BASIC RATE</h2>

                <form method="POST" action="{{ route('updateRate_post', ['id' => $rate->id]) }}">
                    @csrf
                    @method('PUT')

                    <div class="container">
                        <div class="col-md-12 table-responsive">
                            <table id="plantItemTable" class="table table-hover mb-3">
                                <thead class="bg-gray-300">
                                    <tr>
                                        <th scope="col">Sl No.</th>
                                        <th scope="col">Category</th>
                                        <th scope="col">Plant Name</th>
                                        <th scope="col">Rate</th>
                                        <th scope="col">Remark</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($plantData as $index => $item)
                                    <tr>
                                        <th scope="row">{{ $index + 1 }}</th>
                                        <td>
                                            <select name="plant[category][]" class="form-control" >
                                                <option value="Pipe" {{ $item['category'] == 'Pipe' ? 'selected' : '' }}>Pipe</option>
                                                <option value="Structural" {{ $item['category'] == 'Structural' ? 'selected' : '' }}>Structural</option>
                                                <option value="TMT" {{ $item['category'] == 'TMT' ? 'selected' : '' }}>TMT</option>
                                                <option value="Other" {{ $item['category'] == 'Other' ? 'selected' : '' }}>Other</option>
                                            </select>
                                        </td>
                                        <td>
                                            <input type="text" name="plant[plant_item][]" class="form-control toUpperCase" placeholder="Enter plant name" value="{{ $item['plant_item'] }}">
                                        </td>
                                        <td><input type="number" name="plant[rate][]" class="form-control" placeholder="Rate" value="{{ $item['rate'] }}" step="0.01"></td>
                                        <td><input type="text" name="plant[remarks][]" class="form-control toUpperCase" placeholder="Remark" value="{{ $item['remarks'] }}"></td>
                                        <td><button type="button" class="btn btn-danger deleteRowBtn">Delete</button></td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <button id="addPlantItemBtn" class="btn btn-primary float-end mb-4">Add Item</button>
                        </div>
                    </div>

                    <h2 class="bg-gray-300 text-center" style="margin: 0;">GODOWN BASIC</h2>
                    <div class="container">
                        <div class="col-md-12 table-responsive">
                            <table id="godownItemTable" class="table table-hover mb-3">
                                <thead class="bg-gray-300">
                                    <tr>
                                        <th scope="col">Sl No.</th>
                                        <th scope="col">Items</th>
                                        <th scope="col">Rate</th>
                                        <th scope="col">Remark</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($godownData as $index => $item)
                                    <tr>
                                        <th scope="row">{{ $index + 1 }}</th>
                                        <td><input type="text" name="godown[item][]" class="form-control toUpperCase" placeholder="Item Name" value="{{ $item['item'] }}"></td>
                                        <td><input type="number" name="godown[rate][]" class="form-control" placeholder="Rate" value="{{ $item['rate'] }}" step="0.01"></td>
                                        <td><input type="text" name="godown[remarks][]" class="form-control toUpperCase" placeholder="Remark" value="{{ $item['remarks'] }}"></td>
                                        <td><button type="button" class="btn btn-danger deleteRowBtn">Delete</button></td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <button id="addGodownItemBtn" class="btn btn-primary float-end mb-4">Add Item</button>
                        </div>
                    </div>

                    <div class="d-flex mb-5">
                        <span class="m-auto"></span>
                        <button type="submit" class="btn btn-primary">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('page-js')
<script src="{{ asset('assets/js/vendor/datatables.min.js') }}"></script>
<script src="{{ asset('assets/js/vendor/pickadate/picker.js') }}"></script>
<script src="{{ asset('assets/js/vendor/pickadate/picker.date.js') }}"></script>
<script src="{{ asset('assets/js/invoice.script.js') }}"></script>
@endsection

@section('bottom-js')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        document.getElementById("addPlantItemBtn").addEventListener("click", function(event) {
            event.preventDefault();
            addPlantItem();
        });

        document.getElementById("addGodownItemBtn").addEventListener("click", function(event) {
            event.preventDefault();
            addGodownItem();
        });

        function addPlantItem() {
            var table = document.getElementById('plantItemTable').getElementsByTagName('tbody')[0];
            var newRow = table.insertRow();
            var newRowHTML = `
                <th scope="row">${table.rows.length + 1}</th>
                <td>
                    <select name="plant[category][]" class="form-control">
                        <option value="Pipe">Pipe</option>
                        <option value="Structural">Structural</option>
                        <option value="TMT">TMT</option>
                        <option value="Other">Other</option>
                    </select>
                </td>
                <td><input type="text" name="plant[plant_item][]" class="form-control toUpperCase" placeholder="Enter plant name"></td>
                <td><input type="number" name="plant[rate][]" class="form-control" placeholder="Rate" value="0" step="0.01"></td>
                <td><input type="text" name="plant[remarks][]" class="form-control toUpperCase" placeholder="Remark"></td>
                <td><button type="button" class="btn btn-danger deleteRowBtn">Delete</button></td>
            `;
            newRow.innerHTML = newRowHTML;

            newRow.querySelector('.deleteRowBtn').addEventListener('click', function() {
                deleteRow(this);
            });
        }

        function addGodownItem() {
            var table = document.getElementById('godownItemTable').getElementsByTagName('tbody')[0];
            var newRow = table.insertRow();
            var newRowHTML = `
                <th scope="row">${table.rows.length + 1}</th>
                <td><input type="text" name="godown[item][]" class="form-control toUpperCase" placeholder="Item Name"></td>
                <td><input type="number" name="godown[rate][]" class="form-control" placeholder="Rate" value="0" step="0.01"></td>
                <td><input type="text" name="godown[remarks][]" class="form-control toUpperCase" placeholder="Remark"></td>
                <td><button type="button" class="btn btn-danger deleteRowBtn">Delete</button></td>
            `;
            newRow.innerHTML = newRowHTML;

            newRow.querySelector('.deleteRowBtn').addEventListener('click', function() {
                deleteRow(this);
            });
        }

        function deleteRow(btn) {
            var row = btn.parentNode.parentNode;
            row.parentNode.removeChild(row);
            updateRowNumbers(row.parentNode);
        }

        function updateRowNumbers(tbody) {
            var rows = tbody.getElementsByTagName('tr');
            for (var i = 0; i < rows.length; i++) {
                rows[i].querySelector('th').textContent = i + 1;
            }
        }

        document.querySelectorAll('.deleteRowBtn').forEach(btn => {
            btn.addEventListener('click', function() {
                deleteRow(this);
            });
        });
    });
</script>
<script>
        $(document).ready(function() {
            // Apply the uppercase transformation to all inputs with class 'uppercase-input'
            $('.toUpperCase').on('input', function() {
                this.value = this.value.toUpperCase();
            });
        });
    </script>

@endsection
