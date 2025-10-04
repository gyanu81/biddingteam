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
    font-size: 20px;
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
    padding: 12px 15px;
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
.btn-primary:hover {
    background: #009879;
    box-shadow: 0 8px 25px -8px #663399;
    border-color: #663399;
    box-align:inherit;
}
button {
    display: block;
    width: 10%;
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
<style>
    table {
        width: 100%;
        border-collapse: collapse;
    }
    th, td {
        border: 1px solid transparent;
        padding: 8px;
        text-align: left;
    }
    input[type="text"] {
        width: 100%;
        border: 1px solid #122d2a;
        padding: 5px;
        border-radius: 10px;
        /* background-color:#122d2a; */
        text-emphasis-color: #122d2a;
    }
</style>
@endsection
@section('main-content')

<div class="row">
    <div class="col-sm-12 col-md-12 col-lg-12 col-xl-12" style="width: 100%;">
        <div class="card" >
            <br>
            <div class="tab-content">
                <div class="tab-pane active" id="tab5">
                    <div class="table-responsive">
                        {{-- <form id="addLeadForm"> --}}
                        <form id="addLeadForm" method="POST" action="{{route('editUpdate',[$rateupdate->id])}}" class="form">
                            @csrf
                            <p class="header">BASIC FULL TRUCK RATE</p>
                            <table id="truckRateTable">
                                <thead>
                                    <tr>
                                        <th>Sl No.</th>
                                        <th>Plant</th>
                                        {{-- <th>Max Ex Plant Rate</th> --}}
                                        <th>Rate</th>
                                        <th>Remark</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td><input type="text" name="rpipec" value="{{$truckRateInfo['rpipec']}}"></td>
                                        {{-- <td><input type="text" name="rpipecmix" value="max"></td> --}}
                                        <td><input type="text" name="rpipecmin" value="{{$truckRateInfo['rpipecmin']}}" placeholder="Enter Rate"></td>
                                        <td><input type="text" name="rpipecremark" value="{{$truckRateInfo['rpipecremark']}}" placeholder="Enter Remark"></td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td><input type="text" name="rpipeo" value="{{$truckRateInfo['rpipeo']}}"></td>
                                        {{-- <td><input type="text" name="rpipeomix" value="max"></td> --}}
                                        <td><input type="text" name="rpipeomin" value="{{$truckRateInfo['rpipeomin']}}" placeholder="Enter Rate"></td>
                                        <td><input type="text" name="rpipeoremark" value="{{$truckRateInfo['rpipeoremark']}}" placeholder="Enter Remark"></td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td><input type="text" name="rstrl" value="{{$truckRateInfo['rstrl']}}"></td>
                                        {{-- <td><input type="text" name="rstrlmix" value="max"></td> --}}
                                        <td><input type="text" name="rstrlmin" value="{{$truckRateInfo['rstrlmin']}}" placeholder="Enter Rate"></td>
                                        <td><input type="text" name="rstrlremark" value="{{$truckRateInfo['rstrlremark']}}" placeholder="Enter Remark"></td>
                                    </tr>
                                    <tr>
                                        <td>4</td>
                                        <td><input type="text" name="rstrh" value="{{$truckRateInfo['rstrh']}}"></td>
                                        {{-- <td><input type="text" name="rstrhmix" value="max"></td> --}}
                                        <td><input type="text" name="rstrhmin" value="{{$truckRateInfo['rstrhmin']}}" placeholder="Enter Rate"></td>
                                        <td><input type="text" name="rstrhremark" value="{{$truckRateInfo['rstrhremark']}}" placeholder="Enter Remark"></td>
                                    </tr>
                                    <tr>
                                        <td>5</td>
                                        <td><input type="text" name="rstrsubh" value="{{$truckRateInfo['rstrsubh']}}"></td>
                                        {{-- <td><input type="text" name="rstrsubhmix" value="max"></td> --}}
                                        <td><input type="text" name="rstrsubhmin" value="{{$truckRateInfo['rstrsubhmin']}}" placeholder="Enter Rate"></td>
                                        <td><input type="text" name="rstrsubhremark" value="{{$truckRateInfo['rstrsubhremark']}}" placeholder="Enter Remark"></td>
                                    </tr>
                                    <tr>
                                        <td>6</td>
                                        <td><input type="text" name="rstrbhagwati" value="{{$truckRateInfo['rstrbhagwati']}}"></td>
                                        {{-- <td><input type="text" name="rstrbhagwatimix" value="max"></td> --}}
                                        <td><input type="text" name="rstrbhagwatimin" value="{{$truckRateInfo['rstrbhagwatimin']}}" placeholder="Enter Rate"></td>
                                        <td><input type="text" name="rstrbhagwatiremark" value="{{$truckRateInfo['rstrbhagwatiremark']}}"placeholder="Enter Remark"></td>
                                    </tr>
                                    <tr>
                                        <td>7</td>
                                        <td><input type="text" name="rstrh7" value="{{$truckRateInfo['rstrh7']}}"></td>
                                        {{-- <td><input type="text" name="rstrh7mix" value="max"></td> --}}
                                        <td><input type="text" name="rstrh7min" value="{{$truckRateInfo['rstrh7min']}}" placeholder="Enter Rate"></td>
                                        <td><input type="text" name="rstrh7remark" value="{{$truckRateInfo['rstrh7remark']}}" placeholder="Enter Remark"></td>
                                    </tr>
                                    <tr>
                                        <td>8</td>
                                        <td><input type="text" name="tstso" value="{{$truckRateInfo['tstso']}}"></td>
                                        {{-- <td><input type="text" name="tstsomix" value="max"></td> --}}
                                        <td><input type="text" name="tstsomin" value="{{$truckRateInfo['tstsomin']}}" placeholder="Enter Rate"></td>
                                        <td><input type="text" name="tstsoremark" value="{{$truckRateInfo['tstsoremark']}}" placeholder="Enter Remark"></td>
                                    </tr>
                                    <tr>
                                        <td>9</td>
                                        <td><input type="text" name="tstsasw" value="{{$truckRateInfo['tstsasw']}}"></td>
                                        {{-- <td><input type="text" name="tstsaswmix" value="max"></td> --}}
                                        <td><input type="text" name="tstsaswmin" value="{{$truckRateInfo['tstsaswmin']}}" placeholder="Enter Rate"></td>
                                        <td><input type="text" name="tstsaswremark" value="{{$truckRateInfo['tstsaswremark']}}" placeholder="Enter Remark"></td>
                                    </tr>
                                    <tr>
                                        <td>10</td>
                                        <td><input type="text" name="gstr" value="{{$truckRateInfo['gstr']}}"></td>
                                        {{-- <td><input type="text" name="gstrmix" value="max"></td> --}}
                                        <td><input type="text" name="gstrmin" value="{{$truckRateInfo['gstrmin']}}" placeholder="Enter Rate"></td>
                                        <td><input type="text" name="gstrremark" value="{{$truckRateInfo['gstrremark']}}" placeholder="Enter Remark"></td>
                                    </tr>
                                    <tr>
                                        <td>11</td>
                                        <td><input type="text" name="dstr" value="{{$truckRateInfo['dstr']}}"></td>
                                        {{-- <td><input type="text" name="dstrmix" value="max"></td> --}}
                                        <td><input type="text" name="dstrmin" value="{{$truckRateInfo['dstrmin']}}" placeholder="Enter Rate"></td>
                                        <td><input type="text" name="dstrremark" value="{{$truckRateInfo['dstrremark']}}" placeholder="Enter Remark"></td>
                                    </tr>
                                    <tr>
                                        <td>12</td>
                                        <td><input type="text" name="tstr" value="{{$truckRateInfo['tstr']}}"></td>
                                        {{-- <td><input type="text" name="tstrmix" value="max"></td> --}}
                                        <td><input type="text" name="tstrmin" value="{{$truckRateInfo['tstrmin']}}" placeholder="Enter Rate"></td>
                                        <td><input type="text" name="tstrremark" value="{{$truckRateInfo['tstrremark']}}" placeholder="Enter Remark"></td>
                                    </tr>
                                    <tr>
                                        <td>13</td>
                                        <td><input type="text" name="gpipe" value="{{$truckRateInfo['gpipe']}}"></td>
                                        {{-- <td><input type="text" name="gpipemix" value="max"></td> --}}
                                        <td><input type="text" name="gpipemin" value="{{$truckRateInfo['gpipemin']}}" placeholder="Enter Rate"></td>
                                        <td><input type="text" name="gpiperemark" value="{{$truckRateInfo['gpiperemark']}}" placeholder="Enter Remark"></td>
                                    </tr>
                                    <tr>
                                        <td>14</td>
                                        <td><input type="text" name="rstr" value="{{$truckRateInfo['rstr']}}"></td>
                                        {{-- <td><input type="text" name="rstrmix" value="max"></td> --}}
                                        <td><input type="text" name="rstrmin" value="{{$truckRateInfo['rstrmin']}}" placeholder="Enter Rate"></td>
                                        <td><input type="text" name="rstrremark" value="{{$truckRateInfo['rstrremark']}}" placeholder="Enter Remark"></td>
                                    </tr>
                                    <tr>
                                        <td>15</td>
                                        <td><input type="text" name="jdspipe" value="{{$truckRateInfo['jdspipe']}}"></td>
                                        {{-- <td><input type="text" name="jdspipemix" value="max"></td> --}}
                                        <td><input type="text" name="jdspipemin" value="{{$truckRateInfo['jdspipemin']}}" placeholder="Enter Rate"></td>
                                        <td><input type="text" name="jdspiperemark" value="{{$truckRateInfo['jdspiperemark']}}" placeholder="Enter Remark"></td>
                                    </tr>
                                    <tr>
                                        <td>16</td>
                                        <td><input type="text" name="jdsstr" value="{{$truckRateInfo['jdsstr']}}"></td>
                                        {{-- <td><input type="text" name="jdsstrmix" value="max"></td> --}}
                                        <td><input type="text" name="jdsstrmin" value="{{$truckRateInfo['jdsstrmin']}}" placeholder="Enter Rate"></td>
                                        <td><input type="text" name="jdsstrremark" value="{{$truckRateInfo['jdsstrremark']}}" placeholder="Enter Remark"></td>
                                    </tr>
                                    <tr>
                                        <td>17</td>
                                        <td><input type="text" name="sangle" value="{{$truckRateInfo['sangle']}}"></td>
                                        {{-- <td><input type="text" name="sanglemix" value="max"></td> --}}
                                        <td><input type="text" name="sanglemin" value="{{$truckRateInfo['sanglemin']}}" placeholder="Enter Rate"></td>
                                        <td><input type="text" name="sangleremark" value="{{$truckRateInfo['sangleremark']}}" placeholder="Enter Remark"></td>
                                    </tr>
                                    <tr>
                                        <td>18</td>
                                        <td><input type="text" name="spipe" value="{{$truckRateInfo['spipe']}}"></td>
                                        {{-- <td><input type="text" name="spipemix" value="max"></td> --}}
                                        <td><input type="text" name="spipemin" value="{{$truckRateInfo['spipemin']}}" placeholder="Enter Rate"></td>
                                        <td><input type="text" name="spiperemark" value="{{$truckRateInfo['spiperemark']}}" placeholder="Enter Remark"></td>
                                    </tr>
                                    <tr>
                                        <td>19</td>
                                        <td><input type="text" name="geplstr" value="{{$truckRateInfo['geplstr']}}"></td>
                                        {{-- <td><input type="text" name="geplstrmix" value="max"></td> --}}
                                        <td><input type="text" name="geplstrmin" value="{{$truckRateInfo['geplstrmin']}}" placeholder="Enter Rate"></td>
                                        <td><input type="text" name="geplstrremark" value="{{$truckRateInfo['geplstrremark']}}" placeholder="Enter Remark"></td>
                                    </tr>
                                    <tr>
                                        <td>20</td>
                                        <td><input type="text" name="rstrl" value="{{$truckRateInfo['rstrl']}}"></td>
                                        {{-- <td><input type="text" name="rstrlmix" value="max"></td> --}}
                                        <td><input type="text" name="rstrlmin" value="{{$truckRateInfo['rstrlmin']}}" placeholder="Enter Rate"></td>
                                        <td><input type="text" name="rstrlremark" value="{{$truckRateInfo['rstrlremark']}}" placeholder="Enter Remark"></td>
                                    </tr><tr>
                                        <td>21</td>
                                        <td><input type="text" name="bstlpipe" value="{{$truckRateInfo['bstlpipe']}}"></td>
                                        {{-- <td><input type="text" name="bstlpipemix" value="max"></td> --}}
                                        <td><input type="text" name="bstlpipemin" value="{{$truckRateInfo['bstlpipemin']}}" placeholder="Enter Rate"></td>
                                        <td><input type="text" name="bstlpiperemark" value="{{$truckRateInfo['bstlpiperemark']}}" placeholder="Enter Remark"></td>
                                    </tr>
                                    <tr>
                                        <td>22</td>
                                        <td><input type="text" name="msppipe" value="{{$truckRateInfo['msppipe']}}"></td>
                                        {{-- <td><input type="text" name="msppipemix" value="max"></td> --}}
                                        <td><input type="text" name="msppipemin" value="{{$truckRateInfo['msppipemin']}}" placeholder="Enter Rate"></td>
                                        <td><input type="text" name="msppiperemark" value="{{$truckRateInfo['msppiperemark']}}" placeholder="Enter Remark"></td>
                                    </tr>

                                    <tr>
                                        <td>23</td>
                                        <td><input type="text" name="manbhum" value="{{$truckRateInfo['manbhum']}}"></td>
                                        {{-- <td><input type="text" name="manbhummix" value="max"></td> --}}
                                        <td><input type="text" name="manbhummin" value="{{$truckRateInfo['manbhummin']}}" placeholder="Enter Rate"></td>
                                        <td><input type="text" name="manbhumremark" value="{{$truckRateInfo['manbhumremark']}}" placeholder="Enter Remark"></td>
                                    </tr>
                                    <tr>
                                        <td>24</td>
                                        <td><input type="text" name="zaratmt" value="{{$truckRateInfo['zaratmt']}}"></td>
                                        {{-- <td><input type="text" name="zaratmtmix" value="max"></td> --}}
                                        <td><input type="text" name="zaratmtmin" value="{{$truckRateInfo['zaratmtmin']}}" placeholder="Enter Rate"></td>
                                        <td><input type="text" name="zaratmtremark" value="{{$truckRateInfo['zaratmtremark']}}" placeholder="Enter Remark"></td>
                                    </tr>
                                    <tr>
                                        <td>25</td>
                                        <td><input type="text" name="zeecontmt" value="{{$truckRateInfo['zeecontmt']}}"></td>
                                        {{-- <td><input type="text" name="zeecontmtmix" value="max"></td> --}}
                                        <td><input type="text" name="zeecontmtmin" value="{{$truckRateInfo['zeecontmtmin']}}" placeholder="Enter Rate"></td>
                                        <td><input type="text" name="zeecontmtremark" value="{{$truckRateInfo['zeecontmtremark']}}" placeholder="Enter Remark"></td>
                                    </tr>
                                    <tr>
                                        <td>26</td>
                                        <td><input type="text" name="startmt" value="{{$truckRateInfo['startmt']}}"></td>
                                        {{-- <td><input type="text" name="startmtmix" value="max"></td> --}}
                                        <td><input type="text" name="startmtmin" value="{{$truckRateInfo['startmtmin']}}" placeholder="Enter Rate"></td>
                                        <td><input type="text" name="startmtremark" value="{{$truckRateInfo['startmtremark']}}" placeholder="Enter Remark"></td>
                                    </tr>
                                    <tr>
                                        <td>27</td>
                                        <td><input type="text" name="gopaltmt" value="{{$truckRateInfo['gopaltmt']}}"></td>
                                        {{-- <td><input type="text" name="gopaltmtmix" value="max"></td> --}}
                                        <td><input type="text" name="gopaltmtmin" value="{{$truckRateInfo['gopaltmtmin']}}" placeholder="Enter Rate"></td>
                                        <td><input type="text" name="gopaltmtremark" value="{{$truckRateInfo['gopaltmtremark']}}" placeholder="Enter Remark"></td>
                                    </tr>
                                    <tr>
                                        <td>28</td>
                                        <td><input type="text" name="ohpltmt" value="{{$truckRateInfo['ohpltmt']}}"></td>
                                        {{-- <td><input type="text" name="ohpltmtmix" value="max"></td> --}}
                                        <td><input type="text" name="ohpltmtmin" value="{{$truckRateInfo['ohpltmtmin']}}" placeholder="Enter Rate"></td>
                                        <td><input type="text" name="ohpltmtremark" value="{{$truckRateInfo['ohpltmtremark']}}" placeholder="Enter Remark"></td>
                                    </tr>

                                </tbody>
                            </table>

                            <p class="header">GODOWN BASIC</p>
                            <table id="godownRateTable">
                                <thead>
                                    <tr>
                                        <th>Sl No.</th>
                                        <th>ITEM</th>
                                        <th>RATE</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td><input type="text" name="pipe" value="{{$godownRateInfo['pipe']}}"></td>
                                        <td><input type="text" name="piperate" value="{{$godownRateInfo['piperate']}}" placeholder="Enter Rate"></td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td><input type="text" name="angle" value="{{$godownRateInfo['angle']}}"></td>
                                        <td><input type="text" name="anglerate" value="{{$godownRateInfo['anglerate']}}" placeholder="Enter Rate"></td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td><input type="text" name="supper" value="{{$godownRateInfo['supper']}}"></td>
                                        <td><input type="text" name="supperrate" value="{{$godownRateInfo['supperrate']}}" placeholder="Enter Rate"></td>
                                    </tr>
                                    <tr>
                                        <td>4</td>
                                        <td><input type="text" name="heavy" value="{{$godownRateInfo['heavy']}}"></td>
                                        <td><input type="text" name="heavyrate" value="{{$godownRateInfo['heavyrate']}}" placeholder="Enter Rate"></td>
                                    </tr>
                                    <tr>
                                        <td>5</td>
                                        <td><input type="text" name="giprofile" value="{{$godownRateInfo['giprofile']}}"></td>
                                        <td><input type="text" name="giprofilerate" value="{{$godownRateInfo['giprofilerate']}}" placeholder="Enter Rate"></td>
                                    </tr>
                                    <tr>
                                        <td>6</td>
                                        <td><input type="text" name="braket" value="{{$godownRateInfo['braket']}}"></td>
                                        <td><input type="text" name="braketrate" value="{{$godownRateInfo['braketrate']}}" placeholder="Enter Rate"></td>
                                    </tr>
                                    <tr>
                                        <td>7</td>
                                        <td><input type="text" name="gibracket" value="{{$godownRateInfo['gibracket']}}"></td>
                                        <td><input type="text" name="gibracketrate" value="{{$godownRateInfo['gibracketrate']}}" placeholder="Enter Rate"></td>
                                    </tr>
                                    <tr>
                                        <td>8</td>
                                        <td><input type="text" name="gilockplate" value="{{$godownRateInfo['gilockplate']}}"></td>
                                        <td><input type="text" name="gilockplaterate" value="{{$godownRateInfo['gilockplaterate']}}" placeholder="Enter Rate"></td>
                                    </tr>
                                    <tr>
                                        <td>9</td>
                                        <td><input type="text" name="spring" value="{{$godownRateInfo['spring']}}"></td>
                                        <td><input type="text" name="springrate" value="{{$godownRateInfo['springrate']}}" placeholder="Enter Rate"></td>
                                    </tr>
                                    <tr>
                                        <td>10</td>
                                        <td><input type="text" name="std" value="{{$godownRateInfo['std']}}"></td>
                                        <td><input type="text" name="stdrate" value="{{$godownRateInfo['stdrate']}}" placeholder="Enter Rate"></td>
                                    </tr>

                                </tbody>
                            </table>

                            <button type="submit" class="btn-primary:hover">Update</button>
                        </form>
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