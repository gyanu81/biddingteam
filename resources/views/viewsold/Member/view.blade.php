@extends('admin.layouts.master')
@section('title')
    Application Profile
@endsection
@section('page-css')
    <style>
        table th{
            padding: 6px 10px !important;
        }
        h4{
            padding: 0;
            margin: 0;
        }
        td{
            font-weight: bolder;
        }
        span{
            font-weight: lighter;
            font-size: 16px;
            font-weight: 400;
        }
        @media print {
            table td{
                padding: 0;
                font-weight: bolder;
            }
            h4{
                padding: 6px 10px !important;
                background-color: #1E89EB !important;
            }
            table th{
                padding: 0 !important;
                background-color: #1E89EB !important;
            }
        }
        @media print {
            html, body {
                height:100vh;
                margin: 0 !important;
                padding: 0 !important;
                overflow: hidden;
            }
            span{
                font-weight: lighter;
                font-size: 16px;
                font-weight: 400;
            }
        }
        </style>
@endsection
@section('main-content')
<div class="main-container container-fluid">
    <!-- PAGE-HEADER -->
    <div class="page-header" id="header">
        <h1 class="page-title"></h1>
        <div>
            <ol class="breadcrumb" >
                <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page"><a class="text-primary" href="{{route('members')}}">Application</a></li>
            </ol>
        </div>
    </div>
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xl-12">
                <div class="card">
                    <div class="card-header justify-content-end">
                        <a href="{{route('printcordinator',$member->id)}}" class="btn-primary btn" target="_blank">Print</a>
                    </div>
                    <div class="card-body pt-4">
                        <div class="grid-margin">
                            <div class="">
                                <div class="panel panel-primary">
                                    <div class="panel-body tabs-menu-body border-0 pt-0">
                                        <div class="tab-content">
                                            <div class="tab-pane active" id="tab5">
                                                <div class="table-responsive">
                                                    <table id="data-table" class="table table-bordered text-nowrap mb-0">
                                                  <thead class="border-top">
{{--                                                  <tr>--}}
{{--                                                      <td colspan="2" style="text-align: center">--}}
{{--                                                          <img src="{{asset('images/brand/logo-3.png')}}" width="360" height="70" alt="Srijan">--}}
{{--                                                      </td>--}}
{{--                                                  </tr>--}}
                                                        </thead>
                                                        <tbody>
                                                            <tr class="card-title mb-0" style="background:#1E89EB;">
                                                                <th colspan="6" >
                                                                    <h4 style="text-align:center;"> <p style="color: white;">Co-ordinators Application Details</p> </h4>
                                                                </th>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    Sponsor Name : <span>{{getSponser($member->sponser_code)->name??''}}</span>
                                                                </td>
                                                                <td>

                                                                    Sponsor Code : <span>{{$member->sponser_code??''}}</span>
                                                                </td>
                                                                <td style="text-align: center" rowspan="4">
                                                                <span><img src="{{$member->image}}" width="125" height="150" ></span></td>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    Name : <span>{{$member->name??''}}</span>
                                                                </td>
                                                                <td>
                                                                    C/O : <span>{{$member->co_name??''}}</span>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td class="bg-transparent border-bottom-0" >
                                                                    Mobile No. : <span>{{$member->mobileno??''}}</span>
                                                                </td>
                                                                <td class="bg-transparent border-bottom-0" >
                                                                    Email : <span>{{$member->email??''}}</span>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td class="bg-transparent border-bottom-0" >
                                                                    DOB : <span>{{$member->dob??''}}</span>
                                                                </td>
                                                                <td class="bg-transparent border-bottom-0" >
                                                                    Gender : <span>{{$member->gender??''}}</span>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td class="bg-transparent border-bottom-0" >
                                                                    Caste : <span>{{$member->caste??''}}</span>
                                                                </td>
                                                                <td class="bg-transparent border-bottom-0" colspan="2">
                                                                    Adhaar No. : <span>{{$member->adhar_no??''}}</span>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td class="bg-transparent border-bottom-0" colspan="3">
                                                                    Address : <span>{{$member->address??''}}</span>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td class="bg-transparent border-bottom-0" >
                                                                    District : <span>{{$member->district??''}}</span>
                                                                </td>
                                                                <td class="bg-transparent border-bottom-0" >
                                                                    Block : <span>{{$member->block??''}}</span>
                                                                </td>
                                                                <td class="bg-transparent border-bottom-0" >
                                                                    Panchayat : <span>{{$member->panchayat??''}}</span>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td class="bg-transparent border-bottom-0" >
                                                                    Village : <span>{{$member->village??''}}</span>
                                                                </td>
                                                                <td class="bg-transparent border-bottom-0" >
                                                                    po : <span>{{$member->po??''}}</span>
                                                                </td>
                                                                <td class="bg-transparent border-bottom-0" >
                                                                    ps : <span>{{$member->ps??''}}</span>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td class="bg-transparent border-bottom-0" >
                                                                    Apply For : <span>{{$member->apply_for??''}}</span>
                                                                </td>
                                                                <td class="bg-transparent border-bottom-0" >
                                                                    Prefer District/Block/Panachayat : <span>{{$member->preferdbp??''}}</span>
                                                                </td>
                                                                <td class="bg-transparent border-bottom-0" >
                                                                    Type : <span>{{$member->type??''}}</span>
                                                                </td>
                                                            </tr>
                                                            @if($member->type=="ABUSSL Member")
                                                            <tr>
                                                                <td class="bg-transparent border-bottom-0" colspan="3">
                                                                    ABUSSL Account No : <span>{{$member->abbusslaccnt_no??''}}</span>
                                                                </td>
                                                            </tr>
                                                            @endif
                                                            <tr>
                                                                <td colspan="3">
                                                                    <table width="100%">
                                                                        <thead>
                                                                            <tr>
                                                                                <td colspan="4" class="text-center">Educational & Technical Qualification</td>
                                                                            </tr>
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
                                                                                        @if(!empty($member[$edulists[0].$i]) && !empty($member[$edulists[0].$i]))
                                                                                                @foreach($edulists as $k=>$edulist)
                                                                                                    <td><span>{{$member[$edulist.$i]}}</span></td>
                                                                                                @endforeach
                                                                                            @endif
                                                                                        </tr>
                                                                                @endfor
                                                                        </tbody>
                                                                    </table>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td colspan="3">
                                                                    <table width="100%">
                                                                        <thead>
                                                                            <tr>
                                                                                <td colspan="4" class="text-center">Account Details</td>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>Bank Name</td>
                                                                                <td><span>{{$member->bank_name}}</span></td>
                                                                                <td>Branch</td>
                                                                                <td><span>{{$member->branch}}</span></td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td>A/C No</td>
                                                                                <td><span>{{$member->account_no}}</span></td>
                                                                                <td>IFSC Code</td>
                                                                                <td><span>{{$member->ifsc_code}}</span></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td colspan="3">
                                                                    <table width="100%">
                                                                        <thead>
                                                                        <tr>
                                                                            <td colspan="6">Document Details</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>Adhar Card</td>
                                                                            <td>Bank Passbook</td>
                                                                            <td>Education Certificate</td>
                                                                            <td>Signature</td>
                                                                        </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                        <tr>
                                                                            <td><span><a href="{{$member->adhar_doc}}" target="_blank"><img src="{{$member->adhar_doc}}" alt=""></a></span></td>
                                                                            <td><span><a href="{{$member->bank_passbook}}" target="_blank"><img src="{{$member->bank_passbook}}" alt=""></a></span></td>
                                                                            <td><span><a href="{{$member->edu_certificate}}" target="_blank"><img src="{{$member->edu_certificate}}" alt=""></a></span></td>
                                                                            <td><span><a href="{{$member->signature}}" target="_blank"><img src="{{$member->signature}}" alt=""></a></span></td>
                                                                        </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td colspan="">Payment Status: <span class="font-weight-light"> {{$member->payment_status}} </span></td>
                                                                <td colspan="2">Status:
                                                                @if($member->status=="Pending")
                                                                    <form method="post" action="{{route('update_status',[$member->id])}}">
                                                                        @csrf
                                                                        <button class="btn btn-sm btn-success" name="status" value="Approved">Approve</button>
                                                                        <button class="btn btn-sm btn-danger" name="status" value="Rejected">Reject</button>
                                                                    </form>
                                                                @else
                                                                    <span class="badge @if($member->status=="Rejected") badge-danger @else badge-success @endif">{{$member->status}}</span>
                                                                @endif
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
            <!-- COL END -->
    <!-- COL END -->
</div>
</div>
@endsection

@section('bottom-js')
<script>

    function printpage()
    {
        var printButton = document.getElementById("print");
        var header = document.getElementById("header");
        header.style.display = 'none';
        printButton.style.display = 'none';
        window.print();
        header.style.display = 'block';
        printButton.style.display = 'block';
    }
    </script>
@endsection
