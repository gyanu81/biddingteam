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
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <h2 class="bg-gray-300 text-center" scope="col">BASIC RATE</h2>

                <form method="POST" action="{{ route('Add_Rate_post') }}">
                    @csrf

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
                                    <!-- Empty body for initial setup -->
                                </tbody>
                            </table>
                            <button id="addPlantItemBtn" class="btn btn-primary float-end mb-4">Add Item</button>
                        </div>
                    </div>

                    <h2 class="bg-gray-300 text-center" scope="col">GODOWN BASIC</h2>
                    <div class="container">
                        <div class="col-md-12 table-responsive">
                            <table id="godownItemTable" class="table table-hover mb-3">
                                <thead class="bg-gray-300">
                                    <tr>
                                        <th scope="col">Sl No.</th>
                                        <th scope="col">Items</th>
                                        <th scope="col">Rate</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Empty body for initial setup -->
                                </tbody>
                            </table>
                            <button id="addGodownItemBtn" class="btn btn-primary float-end mb-4">Add Item</button>
                        </div>
                    </div>

                    <div class="d-flex mb-5">
                        <span class="m-auto"></span>
                        <button type="submit" class="btn btn-primary">Save</button>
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
    const plantCategories = {
        'Pipe': ['ROURKELA PIPE-C', 'ROURKELA PIPE-O', 'GIRIDIH PIPE', 'JDS PIPE', 'SUPPER PIPE', 'BSTL PIPE'],
        'Structural': ['ROURKELA STR BAJ L', 'ROURKELA STR BAJ H', 'ROURKELA STR SUBH', 'ROURKELA STR BHAGWATI', 'ROURKELA STR H', 'GIRIDIH STR', 'DHANBAD STR', 'TILAIYA STR', 'RAMGARH STR', 'JDS STR', 'GEPL STR', 'ROURKELA STR BAJ L'],
        'TMT': ['ZARA TMT', 'ZEE CON TMT', 'STAR TMT', 'SHREE GOPAL TMT', 'OHPL TMT', 'SUPPER ANGLE']
    };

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
                    <select name="plant[category][]" class="form-control" onchange="populateItems(this)">
                        <option value="Pipe">Pipe</option>
                        <option value="Structural">Structural</option>
                        <option value="TMT">TMT</option>
                        <option value="Other">Other</option>
                    </select>
                   
                </td>
                <td>
                    <input type="text" name="plant[plant_item][]" class="form-control toUpperCase" placeholder="Enter plant name" required>
                </td>
                <td><input type="number" name="plant[rate][]" class="form-control" placeholder="Rate" value="0" step="0.01"></td>
                <td><input type="text" name="plant[remarks][]" class="form-control toUpperCase" placeholder="Remark"></td>
                <td><button type="button" class="btn btn-danger deleteRowBtn">Delete</button></td>
            `;
            newRow.innerHTML = newRowHTML;

            newRow.querySelector('.deleteRowBtn').addEventListener('click', function() {
                deleteRow(this);
            });

            newRow.querySelector('[name="plant[category][]"]').addEventListener('change', function() {
                populateItems(this);
            });
        }

        function populateItems(select) {
            var category = select.value;
          

            if (category === 'Other') {
             
            } else {
               
            }
        }

        function addGodownItem() {
            var table = document.getElementById('godownItemTable').getElementsByTagName('tbody')[0];
            var newRow = table.insertRow();

            var newRowHTML = `
                <th scope="row">${table.rows.length + 1}</th>
                <td><input type="text" name="godown[item][]" class="form-control toUpperCase" placeholder="Item Name" required></td>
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
