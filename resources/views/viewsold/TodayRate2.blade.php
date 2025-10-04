<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rate Update Page</title>
    <link rel="stylesheet" href="assets/styles/vendor/datatables.min.css">
    <link rel="stylesheet" href="assets/styles/vendor/select2.min.css">
    <link href="css/daterangepicker.css" rel="stylesheet">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-daterangepicker/3.0.5/daterangepicker.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-daterangepicker/3.0.5/daterangepicker.min.js"></script>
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
</head>
<body>

<div class="row"></div>
<div class="breadcrumb"></div>
<div class="separator-breadcrumb border-top"></div>

<div class="row">
    <div class="col-sm-12 col-md-12 col-lg-12 col-xl-12">
        <div class="card">
            <br>
            <div class="tab-content">
                <div class="tab-pane active" id="tab5">
                    <div class="table-responsive">
                       
                                    <p class="header">आज का भाव <br>     {{$rateupdate ->created_at->format('d-m-Y h:i A')}}</p>
                        <table id="truckRateTable">
                            <thead>
                                <tr>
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
                                    <td><strong>{{ truckRateInfo.rpipec }}</strong></td>
                                    <td><strong>{{ truckRateInfo.rpipecmin }}</strong></td>
                                    <td><strong>{{ truckRateInfo.rstrl }}</strong></td>
                                    <td><strong>{{ truckRateInfo.rstrlmin }}</strong></td>
                                    <td><strong>{{ truckRateInfo.zaratmt }}</strong></td>
                                    <td><strong>{{ truckRateInfo.zaratmtmin }}</strong></td>
                                </tr>
                                <tr>
                                    <td><strong>{{ truckRateInfo.rpipeo }}</strong></td>
                                    <td><strong>{{ truckRateInfo.rpipeomin }}</strong></td>
                                    <td><strong>{{ truckRateInfo.rstrh }}</strong></td>
                                    <td><strong>{{ truckRateInfo.rstrhmin }}</strong></td>
                                    <td><strong>{{ truckRateInfo.zeecontmt }}</strong></td>
                                    <td><strong>{{ truckRateInfo.zeecontmtmin }}</strong></td>
                                </tr>
                                <tr>
                                    <td><strong>{{ truckRateInfo.gpipe }}</strong></td>
                                    <td><strong>{{ truckRateInfo.gpipemin }}</strong></td>
                                    <td><strong>{{ truckRateInfo.rstrsubh }}</strong></td>
                                    <td><strong>{{ truckRateInfo.rstrsubhmin }}</strong></td>
                                    <td><strong>{{ truckRateInfo.startmt }}</strong></td>
                                    <td><strong>{{ truckRateInfo.startmtmin }}</strong></td>
                                </tr>
                                <tr>
                                    <td><strong>{{ truckRateInfo.jdspipe }}</strong></td>
                                    <td><strong>{{ truckRateInfo.jdspipemin }}</strong></td>
                                    <td><strong>{{ truckRateInfo.rstrbhagwati }}</strong></td>
                                    <td><strong>{{ truckRateInfo.rstrbhagwatimin }}</strong></td>
                                    <td><strong>{{ truckRateInfo.gopaltmt }}</strong></td>
                                    <td><strong>{{ truckRateInfo.gopaltmtmin }}</strong></td>
                                </tr>
                                <tr>
                                    <td><strong>{{ truckRateInfo.spipe }}</strong></td>
                                    <td><strong>{{ truckRateInfo.spipemin }}</strong></td>
                                    <td><strong>{{ truckRateInfo.rstrh7 }}</strong></td>
                                    <td><strong>{{ truckRateInfo.rstrh7min }}</strong></td>
                                    <td><strong>{{ truckRateInfo.ohpltmt }}</strong></td>
                                    <td><strong>{{ truckRateInfo.ohpltmtmin }}</strong></td>
                                </tr>
                                <tr>
                                    <td><strong>{{ truckRateInfo.bstlpipe }}</strong></td>
                                    <td><strong>{{ truckRateInfo.bstlpipemin }}</strong></td>
                                    <td><strong>{{ truckRateInfo.gstr }}</strong></td>
                                    <td><strong>{{ truckRateInfo.gstrmin }}</strong></td>
                                    <td><strong>{{ truckRateInfo.sangle }}</strong></td>
                                    <td><strong>{{ truckRateInfo.sanglemin }}</strong></td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td></td>
                                    <td><strong>{{ truckRateInfo.dstr }}</strong></td>
                                    <td><strong>{{ truckRateInfo.dstrmin }}</strong></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td></td>
                                    <td><strong>{{ truckRateInfo.tstr }}</strong></td>
                                    <td><strong>{{ truckRateInfo.tstrmin }}</strong></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td></td>
                                    <td><strong>{{ truckRateInfo.rstr }}</strong></td>
                                    <td><strong>{{ truckRateInfo.rstrmin }}</strong></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td></td>
                                    <td><strong>{{ truckRateInfo.jdsstr }}</strong></td>
                                    <td><strong>{{ truckRateInfo.jdsstrmin }}</strong></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td></td>
                                    <td><strong>{{ truckRateInfo.geplstr }}</strong></td>
                                    <td><strong>{{ truckRateInfo.geplstrmin }}</strong></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td></td>
                                    <td><strong>{{ truckRateInfo.rstrl }}</strong></td>
                                    <td><strong>{{ truckRateInfo.rstrlmin }}</strong></td>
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
                                    <td><strong>{{ godownRateInfo.pipe }}</strong></td>
                                    <td><strong>{{ godownRateInfo.piperate }}</strong></td>
                                    <td><strong>{{ godownRateInfo.angle }}</strong></td>
                                    <td><strong>{{ godownRateInfo.anglerate }}</strong></td>
                                    <td><strong>{{ godownRateInfo.supper }}</strong></td>
                                    <td><strong>{{ godownRateInfo.supperrate }}</strong></td>
                                </tr>
                                <tr>
                                    <td><strong>{{ godownRateInfo.heavy }}</strong></td>
                                    <td><strong>{{ godownRateInfo.heavyrate }}</strong></td>
                                    <td><strong>{{ godownRateInfo.giprofile }}</strong></td>
                                    <td><strong>{{ godownRateInfo.giprofilerate }}</strong></td>
                                    <td><strong>{{ godownRateInfo.braket }}</strong></td>
                                    <td><strong>{{ godownRateInfo.braketrate }}</strong></td>
                                </tr>
                                <tr>
                                    <td><strong>{{ godownRateInfo.gibracket }}</strong></td>
                                    <td><strong>{{ godownRateInfo.gibracketrate }}</strong></td>
                                    <td><strong>{{ godownRateInfo.gilockplate }}</strong></td>
                                    <td><strong>{{ godownRateInfo.gilockplaterate }}</strong></td>
                                    <td><strong>{{ godownRateInfo.spring }}</strong></td>
                                    <td><strong>{{ godownRateInfo.springrate }}</strong></td>
                                </tr>
                                <tr>
                                    <td><strong>{{ godownRateInfo.std }}</strong></td>
                                    <td><strong>{{ godownRateInfo.stdrate }}</strong></td>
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

<script src="assets/js/vendor/echarts.min.js"></script>
<script src="assets/js/es5/echart.options.min.js"></script>
<script src="assets/js/vendor/datatables.min.js"></script>
<script src="assets/js/vendor/select2.min.js"></script>
<script src="assets/js/es5/dashboard.v2.script.js"></script>
<script src="js/moment.min.js"></script>
<script src="js/daterangepicker.min.js"></script>

</body>
</html>
