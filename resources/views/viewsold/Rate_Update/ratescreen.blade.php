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
                                        <td>{{$truckRateInfo['rpipec']}}</td>
                                        <td>{{$truckRateInfo['rpipecmin']}}</td>
                                        {{-- structural --}}
                                        <td>{{$truckRateInfo['rstrl']}}</td>
                                        <td>{{$truckRateInfo['rstrlmin']}}</td>
                                        {{-- Tmt --}}
                                        <td>{{$truckRateInfo['zaratmt']}}</td>
                                        <td>{{$truckRateInfo['zaratmtmin']}}</td>
                                    </tr>
                                    <tr>
                                        {{-- Pipe --}}
                                        <td>{{$truckRateInfo['rpipeo']}}</td>
                                        <td>{{$truckRateInfo['rpipeomin']}}</td>
                                        {{-- structural --}}
                                        <td>{{$truckRateInfo['rstrh']}}</td>
                                        <td>{{$truckRateInfo['rstrhmin']}}</td>
                                        {{-- Tmt --}}
                                        <td>{{$truckRateInfo['zeecontmt']}}</td>
                                        <td>{{$truckRateInfo['zeecontmtmin']}}</td>
                                    </tr>
                                    <tr>
                                        {{-- Pipe --}}
                                        <td>{{$truckRateInfo['gpipe']}}</td>
                                        <td>{{$truckRateInfo['gpipemin']}}</td>
                                        {{-- structural --}}
                                        <td>{{$truckRateInfo['rstrsubh']}}</td>
                                        <td>{{$truckRateInfo['rstrsubhmin']}}</td>
                                        {{-- Tmt --}}
                                        <td>{{$truckRateInfo['startmt']}}</td>
                                        <td>{{$truckRateInfo['startmtmin']}}</td>
                                    </tr>
                                    <tr>
                                        {{-- Pipe --}}
                                        <td>{{$truckRateInfo['jdspipe']}}</td>
                                        <td>{{$truckRateInfo['jdspipemin']}}</td>
                                        {{-- structural --}}
                                        <td>{{$truckRateInfo['rstrbhagwati']}}</td>
                                        <td>{{$truckRateInfo['rstrbhagwatimin']}}</td>
                                        {{-- Tmt --}}
                                        <td>{{$truckRateInfo['gopaltmt']}}</td>
                                        <td>{{$truckRateInfo['gopaltmtmin']}}</td>
                                    </tr>
                                    <tr>
                                        {{-- Pipe --}}
                                        <td>{{$truckRateInfo['spipe']}}</td>
                                        <td>{{$truckRateInfo['spipemin']}}</td>
                                        {{-- structural --}}
                                        <td>{{$truckRateInfo['rstrh7']}}</td>
                                        <td>{{$truckRateInfo['rstrh7min']}}</td>
                                        {{-- Tmt --}}
                                        <td>{{$truckRateInfo['ohpltmt']}}</td>
                                        <td>{{$truckRateInfo['ohpltmtmin']}}</td>
                                    </tr>
                                    <tr>
                                        {{-- Pipe --}}
                                        <td>{{$truckRateInfo['bstlpipe']}}</td>
                                        <td>{{$truckRateInfo['bstlpipemin']}}</td>
                                        {{-- structural --}}
                                        <td>{{$truckRateInfo['gstr']}}</td>
                                        <td>{{$truckRateInfo['gstrmin']}}</td>
                                        {{-- Tmt --}}
                                        <td>{{$truckRateInfo['sangle']}}</td>
                                        <td>{{$truckRateInfo['sanglemin']}}</td>
                                    </tr>
                                    <tr>
                                        {{-- Pipe --}}
                                        <td></td>
                                        <td></td>
                                        {{-- structural --}}
                                        <td>{{$truckRateInfo['dstr']}}</td>
                                        <td>{{$truckRateInfo['dstrmin']}}</td>
                                        {{-- Tmt --}}
                                        <td></td>
                                        <td></td>
                                    </tr>

                                    <tr>
                                        {{-- Pipe --}}
                                        <td></td>
                                        <td></td>
                                        {{-- structural --}}
                                        <td>{{$truckRateInfo['tstr']}}</td>
                                        <td>{{$truckRateInfo['tstrmin']}}</td>
                                        {{-- Tmt --}}
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        {{-- Pipe --}}
                                        <td></td>
                                        <td></td>
                                        {{-- structural --}}
                                        <td>{{$truckRateInfo['rstr']}}</td>
                                        <td>{{$truckRateInfo['rstrmin']}}</td>
                                        {{-- Tmt --}}
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        {{-- Pipe --}}
                                        <td></td>
                                        <td></td>
                                        {{-- structural --}}
                                        <td>{{$truckRateInfo['jdsstr']}}</td>
                                        <td>{{$truckRateInfo['jdsstrmin']}}</td>
                                        {{-- Tmt --}}
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        {{-- Pipe --}}
                                        <td></td>
                                        <td></td>
                                        {{-- structural --}}
                                        <td>{{$truckRateInfo['geplstr']}}</td>
                                        <td>{{$truckRateInfo['geplstrmin']}}</td>
                                        {{-- Tmt --}}
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        {{-- Pipe --}}
                                        <td></td>
                                        <td></td>
                                        {{-- structural --}}
                                        <td>{{$truckRateInfo['rstrl']}}</td>
                                        <td>{{$truckRateInfo['rstrlmin']}}</td>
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
                                        <td>{{$godownRateInfo['pipe']}}</td>
                                        <td>{{$godownRateInfo['piperate']}}</td>

                                        <td>{{$godownRateInfo['angle']}}</td>
                                        <td>{{$godownRateInfo['anglerate']}}</td>

                                        <td>{{$godownRateInfo['supper']}}</td>
                                        <td>{{$godownRateInfo['supperrate']}}</td>
                                        
                                    </tr>
                                    <tr>
                                        <td>{{$godownRateInfo['heavy']}}</td>
                                        <td>{{$godownRateInfo['heavyrate']}}</td>

                                        <td>{{$godownRateInfo['giprofile']}}</td>
                                        <td>{{$godownRateInfo['giprofilerate']}}</td>

                                        <td>{{$godownRateInfo['braket']}}</td>
                                        <td>{{$godownRateInfo['braketrate']}}</td>
                                        
                                    </tr>
                                    <tr>
                                        <td>{{$godownRateInfo['gibracket']}}</td>
                                        <td>{{$godownRateInfo['gibracketrate']}}</td>

                                        <td>{{$godownRateInfo['gilockplate']}}</td>
                                        <td>{{$godownRateInfo['gilockplaterate']}}</td>

                                        <td>{{$godownRateInfo['spring']}}</td>
                                        <td>{{$godownRateInfo['springrate']}}</td>
                                        
                                    </tr>
                                    <tr>
                                        <td>{{$godownRateInfo['std']}}</td>
                                        <td>{{$godownRateInfo['stdrate']}}</td>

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