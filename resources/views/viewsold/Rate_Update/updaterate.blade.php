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
                        <form id="addLeadForm" method="POST" action="{{route('submitTruckRates')}}" class="form">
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
                                        <td><input type="text" name="rpipec" value="ROURKELA PIPE-C"></td>
                                        {{-- <td><input type="text" name="rpipecmix" value="max"></td> --}}
                                        <td><input type="text" name="rpipecmin" value="" placeholder="Enter Rate"></td>
                                        <td><input type="text" name="rpipecremark" value="" placeholder="Enter Remark"></td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td><input type="text" name="rpipeo" value="ROURKELA PIPE-O"></td>
                                        {{-- <td><input type="text" name="rpipeomix" value="max"></td> --}}
                                        <td><input type="text" name="rpipeomin" value="" placeholder="Enter Rate"></td>
                                        <td><input type="text" name="rpipeoremark" value="" placeholder="Enter Remark"></td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td><input type="text" name="rstrl" value="ROURKELA STR BAJ L"></td>
                                        {{-- <td><input type="text" name="rstrlmix" value="max"></td> --}}
                                        <td><input type="text" name="rstrlmin" value="" placeholder="Enter Rate"></td>
                                        <td><input type="text" name="rstrlremark" value="" placeholder="Enter Remark"></td>
                                    </tr>
                                    <tr>
                                        <td>4</td>
                                        <td><input type="text" name="rstrh" value="ROURKELA STR BAJ H"></td>
                                        {{-- <td><input type="text" name="rstrhmix" value="max"></td> --}}
                                        <td><input type="text" name="rstrhmin" value="" placeholder="Enter Rate"></td>
                                        <td><input type="text" name="rstrhremark" value="" placeholder="Enter Remark"></td>
                                    </tr>
                                    <tr>
                                        <td>5</td>
                                        <td><input type="text" name="rstrsubh" value="ROURKELA STR SUBH"></td>
                                        {{-- <td><input type="text" name="rstrsubhmix" value="max"></td> --}}
                                        <td><input type="text" name="rstrsubhmin" value="" placeholder="Enter Rate"></td>
                                        <td><input type="text" name="rstrsubhremark" value="" placeholder="Enter Remark"></td>
                                    </tr>
                                    <tr>
                                        <td>6</td>
                                        <td><input type="text" name="rstrbhagwati" value="ROURKELA STR BHAGWATI"></td>
                                        {{-- <td><input type="text" name="rstrbhagwatimix" value="max"></td> --}}
                                        <td><input type="text" name="rstrbhagwatimin" value="" placeholder="Enter Rate"></td>
                                        <td><input type="text" name="rstrbhagwatiremark" value=""placeholder="Enter Remark"></td>
                                    </tr>
                                    <tr>
                                        <td>7</td>
                                        <td><input type="text" name="rstrh7" value="ROURKELA STR H"></td>
                                        {{-- <td><input type="text" name="rstrh7mix" value="max"></td> --}}
                                        <td><input type="text" name="rstrh7min" value="" placeholder="Enter Rate"></td>
                                        <td><input type="text" name="rstrh7remark" value="" placeholder="Enter Remark"></td>
                                    </tr>
                                    <tr>
                                        <td>8</td>
                                        <td><input type="text" name="tstso" value="TATA STR-O"></td>
                                        {{-- <td><input type="text" name="tstsomix" value="max"></td> --}}
                                        <td><input type="text" name="tstsomin" value="" placeholder="Enter Rate"></td>
                                        <td><input type="text" name="tstsoremark" value="" placeholder="Enter Remark"></td>
                                    </tr>
                                    <tr>
                                        <td>9</td>
                                        <td><input type="text" name="tstsasw" value="TATA STR-ASW"></td>
                                        {{-- <td><input type="text" name="tstsaswmix" value="max"></td> --}}
                                        <td><input type="text" name="tstsaswmin" value="" placeholder="Enter Rate"></td>
                                        <td><input type="text" name="tstsaswremark" value="" placeholder="Enter Remark"></td>
                                    </tr>
                                    <tr>
                                        <td>10</td>
                                        <td><input type="text" name="gstr" value="GIRIDIH STR"></td>
                                        {{-- <td><input type="text" name="gstrmix" value="max"></td> --}}
                                        <td><input type="text" name="gstrmin" value="" placeholder="Enter Rate"></td>
                                        <td><input type="text" name="gstrremark" value="" placeholder="Enter Remark"></td>
                                    </tr>
                                    <tr>
                                        <td>11</td>
                                        <td><input type="text" name="dstr" value="DHANBAD STR"></td>
                                        {{-- <td><input type="text" name="dstrmix" value="max"></td> --}}
                                        <td><input type="text" name="dstrmin" value="" placeholder="Enter Rate"></td>
                                        <td><input type="text" name="dstrremark" value="" placeholder="Enter Remark"></td>
                                    </tr>
                                    <tr>
                                        <td>12</td>
                                        <td><input type="text" name="tstr" value="TILAIYA STR"></td>
                                        {{-- <td><input type="text" name="tstrmix" value="max"></td> --}}
                                        <td><input type="text" name="tstrmin" value="" placeholder="Enter Rate"></td>
                                        <td><input type="text" name="tstrremark" value="" placeholder="Enter Remark"></td>
                                    </tr>
                                    <tr>
                                        <td>13</td>
                                        <td><input type="text" name="gpipe" value="GIRIDIH PIPE"></td>
                                        {{-- <td><input type="text" name="gpipemix" value="max"></td> --}}
                                        <td><input type="text" name="gpipemin" value="" placeholder="Enter Rate"></td>
                                        <td><input type="text" name="gpiperemark" value="" placeholder="Enter Remark"></td>
                                    </tr>
                                    <tr>
                                        <td>14</td>
                                        <td><input type="text" name="rstr" value="RAMGARH STR"></td>
                                        {{-- <td><input type="text" name="rstrmix" value="max"></td> --}}
                                        <td><input type="text" name="rstrmin" value="" placeholder="Enter Rate"></td>
                                        <td><input type="text" name="rstrremark" value="" placeholder="Enter Remark"></td>
                                    </tr>
                                    <tr>
                                        <td>15</td>
                                        <td><input type="text" name="jdspipe" value="JDS PIPE"></td>
                                        {{-- <td><input type="text" name="jdspipemix" value="max"></td> --}}
                                        <td><input type="text" name="jdspipemin" value="" placeholder="Enter Rate"></td>
                                        <td><input type="text" name="jdspiperemark" value="" placeholder="Enter Remark"></td>
                                    </tr>
                                    <tr>
                                        <td>16</td>
                                        <td><input type="text" name="jdsstr" value="JDS STR"></td>
                                        {{-- <td><input type="text" name="jdsstrmix" value="max"></td> --}}
                                        <td><input type="text" name="jdsstrmin" value="" placeholder="Enter Rate"></td>
                                        <td><input type="text" name="jdsstrremark" value="" placeholder="Enter Remark"></td>
                                    </tr>
                                    <tr>
                                        <td>17</td>
                                        <td><input type="text" name="sangle" value="SUPPER ANGLE"></td>
                                        {{-- <td><input type="text" name="sanglemix" value="max"></td> --}}
                                        <td><input type="text" name="sanglemin" value="" placeholder="Enter Rate"></td>
                                        <td><input type="text" name="sangleremark" value="" placeholder="Enter Remark"></td>
                                    </tr>
                                    <tr>
                                        <td>18</td>
                                        <td><input type="text" name="spipe" value="SUPPER PIPE"></td>
                                        {{-- <td><input type="text" name="spipemix" value="max"></td> --}}
                                        <td><input type="text" name="spipemin" value="" placeholder="Enter Rate"></td>
                                        <td><input type="text" name="spiperemark" value="" placeholder="Enter Remark"></td>
                                    </tr>
                                    <tr>
                                        <td>19</td>
                                        <td><input type="text" name="geplstr" value="GEPL STR"></td>
                                        {{-- <td><input type="text" name="geplstrmix" value="max"></td> --}}
                                        <td><input type="text" name="geplstrmin" value="" placeholder="Enter Rate"></td>
                                        <td><input type="text" name="geplstrremark" value="" placeholder="Enter Remark"></td>
                                    </tr>
                                    <tr>
                                        <td>20</td>
                                        <td><input type="text" name="rstrl" value="ROURKELA STR BAJ L"></td>
                                        {{-- <td><input type="text" name="rstrlmix" value="max"></td> --}}
                                        <td><input type="text" name="rstrlmin" value="" placeholder="Enter Rate"></td>
                                        <td><input type="text" name="rstrlremark" value="" placeholder="Enter Remark"></td>
                                    </tr><tr>
                                        <td>21</td>
                                        <td><input type="text" name="bstlpipe" value="BSTL PIPE"></td>
                                        {{-- <td><input type="text" name="bstlpipemix" value="max"></td> --}}
                                        <td><input type="text" name="bstlpipemin" value="" placeholder="Enter Rate"></td>
                                        <td><input type="text" name="bstlpiperemark" value="" placeholder="Enter Remark"></td>
                                    </tr>
                                    <tr>
                                        <td>22</td>
                                        <td><input type="text" name="msppipe" value="MSP PIPE"></td>
                                        {{-- <td><input type="text" name="msppipemix" value="max"></td> --}}
                                        <td><input type="text" name="msppipemin" value="" placeholder="Enter Rate"></td>
                                        <td><input type="text" name="msppiperemark" value="" placeholder="Enter Remark"></td>
                                    </tr>

                                    <tr>
                                        <td>23</td>
                                        <td><input type="text" name="manbhum" value="MANBHUM"></td>
                                        {{-- <td><input type="text" name="manbhummix" value="max"></td> --}}
                                        <td><input type="text" name="manbhummin" value="" placeholder="Enter Rate"></td>
                                        <td><input type="text" name="manbhumremark" value="" placeholder="Enter Remark"></td>
                                    </tr>
                                    <tr>
                                        <td>24</td>
                                        <td><input type="text" name="zaratmt" value="ZARA TMT"></td>
                                        {{-- <td><input type="text" name="zaratmtmix" value="max"></td> --}}
                                        <td><input type="text" name="zaratmtmin" value="" placeholder="Enter Rate"></td>
                                        <td><input type="text" name="zaratmtremark" value="" placeholder="Enter Remark"></td>
                                    </tr>
                                    <tr>
                                        <td>25</td>
                                        <td><input type="text" name="zeecontmt" value="ZEE CON TMT"></td>
                                        {{-- <td><input type="text" name="zeecontmtmix" value="max"></td> --}}
                                        <td><input type="text" name="zeecontmtmin" value="" placeholder="Enter Rate"></td>
                                        <td><input type="text" name="zeecontmtremark" value="" placeholder="Enter Remark"></td>
                                    </tr>
                                    <tr>
                                        <td>26</td>
                                        <td><input type="text" name="startmt" value="STAR TMT"></td>
                                        {{-- <td><input type="text" name="startmtmix" value="max"></td> --}}
                                        <td><input type="text" name="startmtmin" value="" placeholder="Enter Rate"></td>
                                        <td><input type="text" name="startmtremark" value="" placeholder="Enter Remark"></td>
                                    </tr>
                                    <tr>
                                        <td>27</td>
                                        <td><input type="text" name="gopaltmt" value="SHREE GOPAL TMT"></td>
                                        {{-- <td><input type="text" name="gopaltmtmix" value="max"></td> --}}
                                        <td><input type="text" name="gopaltmtmin" value="" placeholder="Enter Rate"></td>
                                        <td><input type="text" name="gopaltmtremark" value="" placeholder="Enter Remark"></td>
                                    </tr>
                                    <tr>
                                        <td>28</td>
                                        <td><input type="text" name="ohpltmt" value="OHPL TMT"></td>
                                        {{-- <td><input type="text" name="ohpltmtmix" value="max"></td> --}}
                                        <td><input type="text" name="ohpltmtmin" value="" placeholder="Enter Rate"></td>
                                        <td><input type="text" name="ohpltmtremark" value="" placeholder="Enter Remark"></td>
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
                                        <td><input type="text" name="pipe" value="PIPE"></td>
                                        <td><input type="text" name="piperate" value="" placeholder="Enter Rate"></td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td><input type="text" name="angle" value="ANGLE"></td>
                                        <td><input type="text" name="anglerate" value="" placeholder="Enter Rate"></td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td><input type="text" name="supper" value="SUPPER"></td>
                                        <td><input type="text" name="supperrate" value="" placeholder="Enter Rate"></td>
                                    </tr>
                                    <tr>
                                        <td>4</td>
                                        <td><input type="text" name="heavy" value="HEAVY"></td>
                                        <td><input type="text" name="heavyrate" value="" placeholder="Enter Rate"></td>
                                    </tr>
                                    <tr>
                                        <td>5</td>
                                        <td><input type="text" name="giprofile" value="GI PROFILE"></td>
                                        <td><input type="text" name="giprofilerate" value="" placeholder="Enter Rate"></td>
                                    </tr>
                                    <tr>
                                        <td>6</td>
                                        <td><input type="text" name="braket" value="BRACKET"></td>
                                        <td><input type="text" name="braketrate" value="" placeholder="Enter Rate"></td>
                                    </tr>
                                    <tr>
                                        <td>7</td>
                                        <td><input type="text" name="gibracket" value="GI BRACKET"></td>
                                        <td><input type="text" name="gibracketrate" value="" placeholder="Enter Rate"></td>
                                    </tr>
                                    <tr>
                                        <td>8</td>
                                        <td><input type="text" name="gilockplate" value="GI LOCKPLATE"></td>
                                        <td><input type="text" name="gilockplaterate" value="" placeholder="Enter Rate"></td>
                                    </tr>
                                    <tr>
                                        <td>9</td>
                                        <td><input type="text" name="spring" value="SPRING"></td>
                                        <td><input type="text" name="springrate" value="" placeholder="Enter Rate"></td>
                                    </tr>
                                    <tr>
                                        <td>10</td>
                                        <td><input type="text" name="std" value="STD"></td>
                                        <td><input type="text" name="stdrate" value="" placeholder="Enter Rate"></td>
                                    </tr>

                                </tbody>
                            </table>

                            <button type="submit" class="btn-primary:hover">Submit</button>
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