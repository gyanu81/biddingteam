@extends('layouts.master')

@section('page-css')
<link rel="stylesheet" href="{{asset('assets/styles/vendor/datatables.min.css')}}">
<link rel="stylesheet" href="{{asset('assets/styles/vendor/select2.min.css')}}">
<link href="{{asset('css/daterangepicker.css')}}" rel="stylesheet">
<link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-daterangepicker/3.0.5/daterangepicker.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-daterangepicker/3.0.5/daterangepicker.min.js"></script>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
<style>
body {
    font-family: Arial, sans-serif;
}

.header {
    text-align: center;
    background-color: #f0f0f0;
    padding: 10px;
    font-size: 30px;
    font-weight: bold;
    margin: 10px 0;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin: 20px 0;
    font-size: 16px;
    text-align: left;
}

thead tr {
    background-color: #009879;
    color: #ffffff;
    text-align: left;
}

th, td {
    padding: 10px 12px;
    border: 1px solid #dddddd;
}

tbody tr:nth-child(even) {
    background-color: #f3f3f3;
}

tbody tr:nth-child(odd) {
    background-color: #ffffff;
}

input[type="text"] {
    width: 100%;
    border: none;
    background: transparent;
    padding: 10px;
}

button {
    display: block;
    width: 100%;
    padding: 10px;
    background-color: #009879;
    color: #ffffff;
    border: none;
    font-size: 18px;
    cursor: pointer;
    margin-top: 20px;
}

button:hover {
    background-color: #007f65;
}

</style>
@endsection
@section('main-content')
<div class="row">
  
</div>
<div class="breadcrumb">
   

</div>
</div>


<div class="separator-breadcrumb border-top"></div>
<div class="row">
    <div class="col-sm-12 col-md-12 col-lg-12 col-xl-12">
        <div class="card">
            <br>
            <div class="tab-content">
                <div class="tab-pane active" id="tab5">
                    <div class="table-responsive">
                        {{-- <form id="addLeadForm"> --}}
                            <p class="header">आज का भाव <br>     {{$rateupdate ->created_at->format('d-m-Y h:i A')}}</p>
                            
                            <table id="truckRateTable">
                                <thead>
                                    <tr>
                                        {{-- <th>Sl No.</th> --}}
                                        <th>Pipe</th>
                                        <th>Rate</th>
                                        <th>Structural</th>
                                        <th>Rate</th>
                                        <th>TMT</th>
                                        <th>Rate</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        {{-- Pipe --}}
                                        <td><strong>{{$truckRateInfo['rpipec']}}</strong></td>
                                        <td><strong>{{$truckRateInfo['rpipecmin']}}</td>
                                        {{-- structural --}}
                                        <td><strong>{{$truckRateInfo['rstrl']}}</td>
                                        <td><strong>{{$truckRateInfo['rstrlmin']}}</td>
                                        {{-- Tmt --}}
                                        <td><strong>{{$truckRateInfo['zaratmt']}}</td>
                                        <td><strong>{{$truckRateInfo['zaratmtmin']}}</td>
                                    </tr>
                                    <tr>
                                        {{-- Pipe --}}
                                        <td><strong>{{$truckRateInfo['rpipeo']}}</td>
                                        <td><strong>{{$truckRateInfo['rpipeomin']}}</td>
                                        {{-- structural --}}
                                        <td><strong>{{$truckRateInfo['rstrh']}}</td>
                                        <td><strong>{{$truckRateInfo['rstrhmin']}}</td>
                                        {{-- Tmt --}}
                                        <td><strong>{{$truckRateInfo['zeecontmt']}}</td>
                                        <td><strong>{{$truckRateInfo['zeecontmtmin']}}</td>
                                    </tr>
                                    <tr>
                                        {{-- Pipe --}}
                                        <td><strong>{{$truckRateInfo['gpipe']}}</td>
                                        <td><strong>{{$truckRateInfo['gpipemin']}}</td>
                                        {{-- structural --}}
                                        <td><strong>{{$truckRateInfo['rstrsubh']}}</td>
                                        <td><strong>{{$truckRateInfo['rstrsubhmin']}}</td>
                                        {{-- Tmt --}}
                                        <td><strong>{{$truckRateInfo['startmt']}}</td>
                                        <td><strong>{{$truckRateInfo['startmtmin']}}</td>
                                    </tr>
                                    <tr>
                                        {{-- Pipe --}}
                                        <td><strong>{{$truckRateInfo['jdspipe']}}</td>
                                        <td><strong>{{$truckRateInfo['jdspipemin']}}</td>
                                        {{-- structural --}}
                                        <td><strong>{{$truckRateInfo['rstrbhagwati']}}</td>
                                        <td><strong>{{$truckRateInfo['rstrbhagwatimin']}}</td>
                                        {{-- Tmt --}}
                                        <td><strong>{{$truckRateInfo['gopaltmt']}}</td>
                                        <td><strong>{{$truckRateInfo['gopaltmtmin']}}</td>
                                    </tr>
                                    <tr>
                                        {{-- Pipe --}}
                                        <td><strong>{{$truckRateInfo['spipe']}}</td>
                                        <td><strong>{{$truckRateInfo['spipemin']}}</td>
                                        {{-- structural --}}
                                        <td><strong>{{$truckRateInfo['rstrh7']}}</td>
                                        <td><strong>{{$truckRateInfo['rstrh7min']}}</td>
                                        {{-- Tmt --}}
                                        <td><strong>{{$truckRateInfo['ohpltmt']}}</td>
                                        <td><strong>{{$truckRateInfo['ohpltmtmin']}}</td>
                                    </tr>
                                    <tr>
                                        {{-- Pipe --}}
                                        <td><strong>{{$truckRateInfo['bstlpipe']}}</td>
                                        <td><strong>{{$truckRateInfo['bstlpipemin']}}</td>
                                        {{-- structural --}}
                                        <td><strong>{{$truckRateInfo['gstr']}}</td>
                                        <td><strong>{{$truckRateInfo['gstrmin']}}</td>
                                        {{-- Tmt --}}
                                        <td><strong>{{$truckRateInfo['sangle']}}</td>
                                        <td><strong>{{$truckRateInfo['sanglemin']}}</td>
                                    </tr>
                                    <tr>
                                        {{-- Pipe --}}
                                        <td></td>
                                        <td></td>
                                        {{-- structural --}}
                                        <td><strong>{{$truckRateInfo['dstr']}}</td>
                                        <td><strong>{{$truckRateInfo['dstrmin']}}</td>
                                        {{-- Tmt --}}
                                        <td></td>
                                        <td></td>
                                    </tr>

                                    <tr>
                                        {{-- Pipe --}}
                                        <td></td>
                                        <td></td>
                                        {{-- structural --}}
                                        <td><strong>{{$truckRateInfo['tstr']}}</td>
                                        <td><strong>{{$truckRateInfo['tstrmin']}}</td>
                                        {{-- Tmt --}}
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        {{-- Pipe --}}
                                        <td></td>
                                        <td></td>
                                        {{-- structural --}}
                                        <td><strong>{{$truckRateInfo['rstr']}}</td>
                                        <td><strong>{{$truckRateInfo['rstrmin']}}</td>
                                        {{-- Tmt --}}
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        {{-- Pipe --}}
                                        <td></td>
                                        <td></td>
                                        {{-- structural --}}
                                        <td><strong>{{$truckRateInfo['jdsstr']}}</td>
                                        <td><strong>{{$truckRateInfo['jdsstrmin']}}</td>
                                        {{-- Tmt --}}
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        {{-- Pipe --}}
                                        <td></td>
                                        <td></td>
                                        {{-- structural --}}
                                        <td><strong>{{$truckRateInfo['geplstr']}}</td>
                                        <td><strong>{{$truckRateInfo['geplstrmin']}}</td>
                                        {{-- Tmt --}}
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        {{-- Pipe --}}
                                        <td></td>
                                        <td></td>
                                        {{-- structural --}}
                                        <td><strong>{{$truckRateInfo['rstrl']}}</td>
                                        <td><strong>{{$truckRateInfo['rstrlmin']}}</td>
                                        {{-- Tmt --}}
                                        <td></td>
                                        <td></td>
                                    </tr>
                                </tbody>
                            </table>

                            <p class="header">GODOWN BASIC</p>
                            <table id="godownRateTable">
                                <thead>
                                    <tr>
                                        <th>ITEM</th>
                                        <th>RATE</th>
                                        <th>ITEM</th>
                                        <th>RATE</th>
                                        <th>ITEM</th>
                                        <th>RATE</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><strong>{{$godownRateInfo['pipe']}}</td>
                                        <td><strong>{{$godownRateInfo['piperate']}}</td>

                                        <td><strong>{{$godownRateInfo['angle']}}</td>
                                        <td><strong>{{$godownRateInfo['anglerate']}}</td>

                                        <td><strong>{{$godownRateInfo['supper']}}</td>
                                        <td><strong>{{$godownRateInfo['supperrate']}}</td>
                                        
                                    </tr>
                                    <tr>
                                        <td><strong>{{$godownRateInfo['heavy']}}</td>
                                        <td><strong>{{$godownRateInfo['heavyrate']}}</td>

                                        <td><strong>{{$godownRateInfo['giprofile']}}</td>
                                        <td><strong>{{$godownRateInfo['giprofilerate']}}</td>

                                        <td><strong>{{$godownRateInfo['braket']}}</td>
                                        <td><strong>{{$godownRateInfo['braketrate']}}</td>
                                        
                                    </tr>
                                    <tr>
                                        <td><strong>{{$godownRateInfo['gibracket']}}</td>
                                        <td><strong>{{$godownRateInfo['gibracketrate']}}</td>

                                        <td><strong>{{$godownRateInfo['gilockplate']}}</td>
                                        <td><strong>{{$godownRateInfo['gilockplaterate']}}</td>

                                        <td><strong>{{$godownRateInfo['spring']}}</td>
                                        <td><strong>{{$godownRateInfo['springrate']}}</td>
                                        
                                    </tr>
                                    <tr>
                                        <td><strong>{{$godownRateInfo['std']}}</td>
                                        <td><strong>{{$godownRateInfo['stdrate']}}</td>

                                        <td></td>
                                        <td></td>

                                        <td></td>
                                        <td></td>
                                        
                                    </tr>

                                </tbody>
                            </table>

                    </div>
                </div>
            </div>
        </div>
    </div>
   
   
</div>
</div>
<!-- end of row-->
@endsection

@section('page-js')
<script src="{{asset('assets/js/vendor/echarts.min.js')}}"></script>
<script src="{{asset('assets/js/es5/echart.options.min.js')}}"></script>
<script src="{{asset('assets/js/vendor/datatables.min.js')}}"></script>
<script src="{{asset('assets/js/vendor/select2.min.js')}}"></script>

<script src="{{asset('assets/js/es5/dashboard.v2.script.js')}}"></script>

<script src="{{asset('js/moment.min.js')}}"></script>

<script src="{{asset('js/daterangepicker.min.js')}}"></script>
@endsection