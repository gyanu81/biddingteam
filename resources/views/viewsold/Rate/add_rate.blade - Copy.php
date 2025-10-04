@extends('layouts.master')
@section('page-css')
<link rel="stylesheet" href="{{ asset('assets/styles/vendor/pickadate/classic.css') }}">
<link rel="stylesheet" href="{{ asset('assets/styles/vendor/pickadate/classic.date.css') }}">
<style>
    /* Your custom CSS styles */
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
                    <input type="text" name="plant[category_custom][]" class="form-control mt-2 d-none" placeholder="Enter custom category">
                </td>
                <td>
                    <select name="plant[plant_item][]" class="form-control" onchange="handleOtherOption(this)">
                        <option value="">Select item</option>
                    </select>
                    <input type="text" name="plant[plant_item_custom][]" class="form-control mt-2 d-none" placeholder="Enter custom plant item">
                </td>
                <td><input type="number" name="plant[rate][]" class="form-control" placeholder="Rate" value="0"></td>
                <td><input type="text" name="plant[remarks][]" class="form-control" placeholder="Remark"></td>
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
            var itemSelect = select.closest('tr').querySelector('[name="plant[plant_item][]"]');
            var customCategoryInput = select.closest('tr').querySelector('[name="plant[category_custom][]"]');

            if (category === 'Other') {
                customCategoryInput.classList.remove('d-none');
            } else {
                customCategoryInput.classList.add('d-none');
                customCategoryInput.value = '';
            }

            var options = '<option value="">Select item</option>';
            if (plantCategories[category]) {
                for (var item of plantCategories[category]) {
                    options += `<option value="${item}">${item}</option>`;
                }
            }
            options += '<option value="Other">Other</option>';
            itemSelect.innerHTML = options;
        }

        function addGodownItem() {
            var table = document.getElementById('godownItemTable').getElementsByTagName('tbody')[0];
            var newRow = table.insertRow();

            var newRowHTML = `
                <th scope="row">${table.rows.length + 1}</th>
                <td><input type="text" name="godown[item][]" class="form-control" placeholder="Item Name"></td>
                <td><input type="number" name="godown[rate][]" class="form-control" placeholder="Rate" value="0"></td>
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

        window.handleOtherOption = function(select) {
            var input = select.nextElementSibling;
            if (select.value === 'Other') {
                input.classList.remove('d-none');
            } else {
                input.classList.add('d-none');
            }
        }
    });
</script>
@endsection
