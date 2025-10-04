<html>
<head>
    <title>
        Trainee Application
    </title>
</head>
<style>
        table th{
            padding: 6px 10px !important;
        }
        h4{
            padding: 0;
            margin: 0;
            font-family: sans-serif;
        }
        td{
            font-weight: bolder;
            font-family: sans-serif;
            border: 1px solid #000;
            padding: 4px;
        }
        table{
            border-collapse: collapse !important;
        }
        span{
            font-weight: lighter;
            font-size: 16px;
            font-weight: 400;
        }
        #print{
            float: right;
            display: block;
            background: rgb(231, 132, 9);
            border: 1px solid rgb(0, 0, 0);
            color: rgb(255, 255, 255);
            padding: 4px 12px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
        }
        @media print {
            table td{
                padding: 6px 10px ;
                font-weight: bolder;
            }
            h4{
                padding: 6px!important;
                background-color: #1E89EB !important;
                font-family: sans-serif;
                margin: 0;
            }
            table th{
                background-color: #1E89EB !important;
                padding: 6px 10px !important;
            }
        }
        @media print {
            html, body {
                height:95vh;
                padding: 0 !important;
                overflow: hidden;
            }
            span{
                font-weight: lighter;
                font-size: 16px;
                font-weight: 400;
            }
            p{margin: 0;padding:0}
        }
        </style>
<body>
<div class="main-container container-fluid">
    <div class="row">
        <div class="col-sm-12 col-md-12 col-lg-12 col-xl-12">
            <div class="card">
                <div class="card-header justify-content-end">
                    <input type="button" id="print" class="toggle btn btn-primary float-right" value="Print" style="float:right" onclick="printpage();">
                </div>
                <div class="card-body pt-4">
                    <div class="grid-margin">
                        <div class="">
                            <div class="panel panel-primary">
                                <div class="panel-body tabs-menu-body border-0 pt-0">
                                    <div class="tab-content">
                                        <div class="tab-pane active" id="tab5">
                                            <div class="table-responsive">
                                                <table id="data-table" class="table table-bordered text-nowrap mb-0" style="margin: 0 auto">
                                                    <thead class="border-top" style="border: 0px">
                                                          <tr>
                                                              <td colspan="3" style="text-align: center;width: 150px;border: 0px">
                                                                  <img src="{{asset('images/logo.jpg')}}" width="80" height="80" alt="Abussl">
                                                                  <h5 style="padding: 0px;background-color: unset">ABUSSL, JHARKHAND</h5>
                                                              </td>
                                                          </tr>
                                                    </thead>
                                                    <tbody>
                                                    <tr>
                                                        <td colspan="3" style="border: 0;text-align: left">Application No.: {{$trainee->app_no}}</td>
                                                    </tr>
                                                    <tr class="card-title mb-0" style="background:#1E89EB;">
                                                        <th colspan="6">
                                                            <h4 style="text-align:center;"> <p style="color: white;">Application Details</p> </h4>
                                                        </th>
                                                    </tr>
                                                    <tr>
                                                        <td style="">
                                                            Sponsor Name : <span>{{$trainee->sponsorName??''}}</span>
                                                        </td>
                                                        <td style="">
                                                            Sponsor Code : <span>{{$trainee->sponser_code??''}}</span>
                                                        </td>
                                                        <td style="text-align: center" rowspan="5">
                                                            <span><img src="{{$trainee->image}}" width="125" height="150" ></span></td>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            Name : <span>{{$trainee->name??''}}</span>
                                                        </td>
                                                        <td>
                                                            C/O : <span>{{$trainee->co_name??''}}</span>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="bg-transparent border-bottom-0" >
                                                            Mobile No. : <span>{{$trainee->mobileno??''}}</span>
                                                        </td>
                                                        <td class="bg-transparent border-bottom-0" >
                                                            Email : <span>{{$trainee->email??''}}</span>
                                                        </td>

                                                    </tr>
                                                    <tr>
                                                        <td class="bg-transparent border-bottom-0" >
                                                            Caste : <span>{{$trainee->caste??''}}</span>
                                                        </td>
                                                        <td class="bg-transparent border-bottom-0" >
                                                            DOB : <span>{{date('d-m-Y',strtotime($trainee->dob))}}</span>
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <td class="bg-transparent border-bottom-0" >
                                                            Gender : <span>{{$trainee->gender??''}}</span>
                                                        </td>
                                                        <td class="bg-transparent border-bottom-0" >
                                                            Adhaar No. : <span>{{$trainee->adhar_no??''}}</span>
                                                        </td>

                                                    </tr>
                                                    <tr>
                                                        <td class="bg-transparent border-bottom-0" >
                                                            District : <span>{{$trainee->district??''}}</span>
                                                        </td>
                                                        <td class="bg-transparent border-bottom-0" colspan="">
                                                            Block : <span>{{$trainee->block??''}}</span>
                                                        </td>
                                                        <td class="bg-transparent border-bottom-0" >
                                                            Panchayat : <span>{{$trainee->panchayat??''}}</span>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="bg-transparent border-bottom-0" colspan="3">
                                                            Address : <span>{{$trainee->address??''}}</span>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="bg-transparent border-bottom-0" colspan="">
                                                            Village : <span>{{$trainee->village??''}}</span>
                                                        </td>
                                                        <td class="bg-transparent border-bottom-0" colspan="1">
                                                            PO : <span>{{$trainee->po??''}}</span>   &nbsp;&nbsp;
                                                            PS : <span>{{$trainee->ps??''}}</span>
                                                        </td>
                                                        <td class="bg-transparent border-bottom-0" colspan="2">
                                                            Pin Code : <span>{{$trainee->pin_code??''}}</span>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="bg-transparent border-bottom-0" colspan="3">
                                                            Course : <span>{{$trainee->course??''}}</span>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="3" style="padding: 0;margin: 0">
                                                            <table width="100%">
                                                                <thead>
                                                                <tr>
                                                                    <td colspan="6" class="text-center">Educational Qualification {{": " .$trainee->qualification}}</td>
                                                                </tr>

                                                              @if($trainee->qualification!="Non Matric")
                                                                  <tr>
                                                                    <td>Name of Exam</td>
                                                                    <td>Name of Board/University</td>
                                                                    <td>School/University</td>
                                                                    <td>Passing Year</td>
                                                                </tr>
                                                                </thead>
                                                                <tbody>
                                                                @php $edulists=['exam','university','school','year']; @endphp
                                                                @for($i=1;$i<=5;$i++)
                                                                    <tr>
                                                                        @if(!empty($trainee[$edulists[0].$i]) && !empty($trainee[$edulists[1].$i]))
                                                                            @foreach($edulists as $k=>$edulist)
                                                                                <td><span>{{$trainee[$edulist.$i]}}</span></td>
                                                                            @endforeach
                                                                        @endif
                                                                    </tr>
                                                                @endfor
                                                                @endif

                                                                </tbody>
                                                            </table>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="2">
                                                            Prefer Training Center : {{$trainee->preferred_trainingcenter??''}}
                                                        </td>
                                                        <td colspan="1" style="text-align: right" rowspan="2">
                                                                        <span style="width: 180px;display: inline-block;text-align: center;">
                                                                            <img src="{{$trainee->signature}}" width="100" height="60" ></span>
                                                            </br>
                                                            <span style="width: 180px;display: inline-block;text-align: center;">
                                                               <strong style="padding-top: 15px;line-height: 30px;">Signature</strong>
                                                            </span>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="2">
                                                        Refer Training Center: <br>
                                                        </td>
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
                </div>
            </div>
        </div>
    </div>
</div>

<script>

    function printpage()
    {
        var printButton = document.getElementById("print");
        // var header = document.getElementById("header");
        // header.style.display = 'none';
        printButton.style.display = 'none';
        window.print();
        //header.style.display = 'block';
        printButton.style.display = 'block';
    }
    </script>
</body>
</html>
