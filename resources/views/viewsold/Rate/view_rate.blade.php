@extends('layouts.master')

@section('page-css')
<link rel="stylesheet" href="{{ asset('assets/styles/vendor/pickadate/classic.css') }}">
<link rel="stylesheet" href="{{ asset('assets/styles/vendor/pickadate/classic.date.css') }}">
<style>
    #plantItemTable th,
    #plantItemTable td {
        border: 1px solid #ddd;
        padding: 8px;
        text-align: center;
    }

    #godownItemTable th,
    #godownItemTable td {
        border: 1px solid #ddd;
        padding: 8px;
        text-align: center;
    }

    .bg-gray-300 th,
    .bg-gray-300 td {
        background-color: #e0e0e0;
        border: 1px solid #ddd;
        padding: 8px;
    }

    .bg-gray-300 th {
        color: blue;
    }

    .text-end button.print-invoice:hover {
        background-color: blue;
        color: white;
    }

    @media print {
        /* Apply styles for print */
        #plantItemTable,
        #godownItemTable {
            page-break-inside: avoid;
        }

        /* Decrease font size for print */
        #plantItemTable th,
        #plantItemTable td,
        #godownItemTable th,
        #godownItemTable td {
            font-size: 5px; /* Adjust font size as needed */
        }
    }
</style>
<meta http-equiv="refresh" content="120">
@endsection

@section('main-content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <h2 id="lastUpdate" class="bg-gray-300 text-center" style="color: red;">आज का भाव</h2>
                <h2 class="bg-yellow-300 text-center" style="background-color: yellow; color: red; font-weight: bold;">
                    Last Update: {{ \Carbon\Carbon::parse($rate->update_date)->format('d-m-Y h:i A') }}
                </h2>
                <p class="bg-gray-300 text-center"></p>
                <div class="d-sm-flex mb-5" data-view="print">
                    <span class="m-auto"></span>
                    <div class="text-end">
                        <button class="btn btn-primary mb-sm-0 mb-3 print-invoice">Print Rate</button>
                    </div>
                </div>
                <div id="print-area">
                    <h2 class="bg-gray-300 text-center">BASIC RATE</h2>
                    <div class="container">
                        <div class="col-md-12 table-responsive">
                            <table id="plantItemTable" class="table table-hover mb-3">
                                <thead>
                                    <tr>
                                        <th colspan="3" scope="col" style="background-color: blue; color: white; font-weight: bold;">Pipe</th>
                                        <th colspan="3" scope="col" style="background-color: blue; color: white; font-weight: bold;">Structural</th>
                                        <th colspan="3" scope="col" style="background-color: blue; color: white; font-weight: bold;">Structural</th>
                                        <th colspan="3" scope="col" style="background-color: blue; color: white; font-weight: bold;">TMT</th>
                                        <th colspan="3" scope="col" style="background-color: blue; color: white; font-weight: bold;">Other</th>
                                    </tr>
                                    <tr>
                                        <th style="color: yellow; background-color: green;">Items</th>
                                        <th id="rateHeader1" style="color: yellow; background-color: yellow;">Rate</th>
                                        <th id="rateHeader11" style="color: white; background-color: green;">Remarks</th>
                                        <th style="color: yellow; background-color: green;">Items</th>
                                        <th id="rateHeader2" style="color: yellow; background-color: yellow;">Rate</th>
                                        <th id="rateHeader22" style="color: white; background-color: green;">Remarks</th>
                                        <th style="color: yellow; background-color: green;">Items</th>
                                        <th id="rateHeader3" style="color: yellow; background-color: yellow;">Rate</th>
                                        <th id="rateHeader33" style="color: white; background-color: green;">Remarks</th>
                                        <th style="color: yellow; background-color: green;">Items</th>
                                        <th id="rateHeader4" style="color: yellow; background-color: yellow;">Rate</th>
                                        <th id="rateHeader44" style="color: white; background-color: green;">Remarks</th>
                                        <th style="color: yellow; background-color: green;">Items</th>
                                        <th id="rateHeader5" style="color: yellow; background-color: yellow;">Rate</th>
                                        <th id="rateHeader55" style="color: white; background-color: green;">Remarks</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $data = json_decode($rate->plant_item, true);
                                        $pipe = [];
                                        $structural1 = [];
                                        $structural2 = [];
                                        $tmt = [];
                                        $other = [];

                                        $structuralIndex = 0;
                                        foreach ($data as $item) {
                                            switch ($item['category']) {
                                                case 'Pipe':
                                                    $pipe[] = $item;
                                                    break;
                                                case 'Structural':
                                                    if ($structuralIndex % 2 == 0) {
                                                        $structural1[] = $item;
                                                    } else {
                                                        $structural2[] = $item;
                                                    }
                                                    $structuralIndex++;
                                                    break;
                                                case 'TMT':
                                                    $tmt[] = $item;
                                                    break;
                                                default:
                                                    $other[] = $item;
                                                    break;
                                            }
                                        }
                                    @endphp

                                    @for ($i = 0; $i < max(count($pipe), count($structural1), count($structural2), count($tmt), count($other)); $i++)
                                    <tr>
                                        <td>{{ isset($pipe[$i]) ? $pipe[$i]['plant_item'] : '' }}</td>
                                        <td>{{ isset($pipe[$i]) ? $pipe[$i]['rate'] : '' }}</td>
                                        <td>{{ isset($pipe[$i]) ? $pipe[$i]['remarks'] : '' }}</td>
                                        <td>{{ isset($structural1[$i]) ? $structural1[$i]['plant_item'] : '' }}</td>
                                        <td>{{ isset($structural1[$i]) ? $structural1[$i]['rate'] : '' }}</td>
                                        <td>{{ isset($structural1[$i]) ? $structural1[$i]['remarks'] : '' }}</td>
                                        <td>{{ isset($structural2[$i]) ? $structural2[$i]['plant_item'] : '' }}</td>
                                        <td>{{ isset($structural2[$i]) ? $structural2[$i]['rate'] : '' }}</td>
                                        <td>{{ isset($structural2[$i]) ? $structural2[$i]['remarks'] : '' }}</td>
                                        <td>{{ isset($tmt[$i]) ? $tmt[$i]['plant_item'] : '' }}</td>
                                        <td>{{ isset($tmt[$i]) ? $tmt[$i]['rate'] : '' }}</td>
                                        <td>{{ isset($tmt[$i]) ? $tmt[$i]['remarks'] : '' }}</td>
                                        <td>{{ isset($other[$i]) ? $other[$i]['plant_item'] : '' }}</td>
                                        <td>{{ isset($other[$i]) ? $other[$i]['rate'] : '' }}</td>
                                        <td>{{ isset($other[$i]) ? $other[$i]['remarks'] : '' }}</td>
                                    </tr>
                                    @endfor
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <h2 class="bg-gray-300 text-center">GODOWN BASIC</h2>
<div class="container">
    <div class="row">
        @php
            $godownItems = json_decode($rate->godown_item, true) ?? [];
            $godownRates = json_decode($rate->godown_rate, true) ?? [];
            $godownRemarks = json_decode($rate->godown_remark, true) ?? [];
            $numGodownItems = max(count($godownItems), count($godownRates), count($godownRemarks));
            $itemsPerColumn = ceil($numGodownItems / 3); // Calculate items per column
        @endphp

        @for ($i = 0; $i < 3; $i++)
            <div class="col-md-4"> {{-- Use Bootstrap grid classes to create columns --}}
                <table class="table table-hover mb-3">
                    <thead>
                        <tr>
                            <th colspan="" style="background-color: lightblue; color: red;">Items</th>
                            <th colspan="" style="background-color: lightblue; color: red;">Rate</th>
                            <th colspan="" style="background-color: lightblue; color: red;">Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        @for ($j = $i * $itemsPerColumn; $j < min(($i + 1) * $itemsPerColumn, $numGodownItems); $j++)
                            <tr>
                                <td>{{ isset($godownItems[$j]['item']) ? $godownItems[$j]['item'] : '' }}</td>
                                <td>{{ isset($godownItems[$j]['rate']) ? $godownItems[$j]['rate'] : '' }}</td>
                                <td>{{ isset($godownItems[$j]['remarks']) ? $godownItems[$j]['remarks'] : '' }}</td>
                            </tr>
                        @endfor
                    </tbody>
                </table>
            </div>
        @endfor
    </div>
</div>


                    <div class="d-flex mb-5">
                        <span class="m-auto"></span>
                    </div>
                </div>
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
        function updateRowNumbers(tbody) {
            var rows = tbody.getElementsByTagName('tr');
            for (var i = 0; i < rows.length; i++) {
                rows[i].querySelector("th").textContent = i + 1;
            }
        }
    });
</script>
<script>
    $(document).ready(function() {
        // Initialize DataTables with custom search box position
        $('#data-table').DataTable({
            "dom": '<"top"lfr>t<"bottom"ip>'
        });
    });
</script>
<script>
    setInterval(function() {
        var rateHeader1 = document.getElementById('rateHeader1');
        var rateHeader2 = document.getElementById('rateHeader2');
        var rateHeader3 = document.getElementById('rateHeader3');
        var rateHeader4 = document.getElementById('rateHeader4');
        var rateHeader5 = document.getElementById('rateHeader5');
        rateHeader1.style.color = (rateHeader1.style.color == 'red' ? '' : 'red');
        rateHeader2.style.color = (rateHeader2.style.color == 'red' ? '' : 'red');
        rateHeader3.style.color = (rateHeader3.style.color == 'red' ? '' : 'red');
        rateHeader4.style.color = (rateHeader4.style.color == 'red' ? '' : 'red');
        rateHeader5.style.color = (rateHeader5.style.color == 'red' ? '' : 'red');
    }, 500);
</script>

<script>
    setInterval(function() {
        var lastUpdate = document.getElementById('lastUpdate');
        lastUpdate.style.visibility = (lastUpdate.style.visibility == 'hidden' ? '' : 'hidden');
    }, 1000);
</script>

@endsection
