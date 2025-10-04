@extends('admin.layouts.master')
@section('title')
    Edit Co-ordiantor
@endsection
@section('page-css')
    <link rel="stylesheet" href="{{asset('css/select2.css')}}">
    <style>
        .form-section {
            display: none;
        }

        .form-section.current {
            display: inline;
        }
        .parsley-errors-list {
            color: red;
        }
        .font-weight-bold
        {
            font-size: 13px !important;
            font-weight: 800;
            display: block;
            margin-bottom: 2px;
        }
        .select2{
            width: 100% !important;
        }

        table.table.table-bordered.table-responsive-sm.non-metric {
    display: none;
}
    </style>
@endsection

@section('main-content')
    <div class="main-container container-fluid">
        <!-- PAGE-HEADER -->
        <div class="page-header">
            <h1 class="page-title">Edit Co-ordinators</h1>
            <div>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><a class="text-primary" href="{{route('members')}}">Applications</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Edit Co-ordiantor</li>
                </ol>
            </div>
        </div>

        <div class="container-fluid  ">
            <div class="row justify-content-md-center">
                <div class="col-md-12 ">
                    <div class="card px-5 py-3 mt-5 shadow">
                        {{-- <h1 class="text-blue text-center mt-3 mb-4" >Add Farmers</h1> --}}
                        <form id="myForm" action="{{route('update_member',[$member->id])}}" method="post" class="employee-form" enctype="multipart/form-data">
                            @csrf
                            <div class="form-section">
                                <div class="row">
                                    <div class="col-md-4 col-lg-3">
                                        <label class="font-weight-bold">Name : <span class="tx-danger"></span></label> <input class="form-control" id="name" name="name" placeholder="" type="text" value="{{$member->name}}" >
                                        @error('name')<span style="color:red";>{{$message}}</span><br>@enderror
                                    </div>
                                    <div class="col-md-4 col-lg-3">
                                        <label class="font-weight-bold">C/O: <span class="tx-danger"></span></label> <input class="form-control" id="co_name" name="co_name" placeholder="" type="text" value="{{$member->co_name}}" >
                                        @error('co_name')<span style="color:red";>{{$message}}</span><br>@enderror
                                    </div>

                                    <div class="col-md-4 col-lg-3 mg-t-20 mg-md-t-0">
                                        <label class="font-weight-bold">Mobile No: <span class="tx-danger"></span></label> <input  class="form-control" id="mobileno" name="mobileno" placeholder="" type="tel" maxlength="10" value="{{$member->mobileno}}" >
                                        @error('mobileno')<span style="color:red";>{{$message}}</span><br>@enderror
                                    </div>
                                    <div class="col-md-4 col-lg-3 mg-t-20 mg-md-t-0">
                                        <label class="font-weight-bold">Email: <span class="tx-danger"></span></label> <input  class="form-control" id="email" name="email" placeholder="" type="email" value="{{$member->email}}">
                                        @error('email')<span style="color:red";>{{$message}}</span><br>@enderror
                                    </div>
                                    <div class="col-md-4 col-lg-3 mg-t-20 mg-md-t-0">
                                        <input type="hidden" name="type" value="Coordinator">
                                        <label class="font-weight-bold" style="width: inherit">
                                            <label for="position">DOB </label>
                                            <input type="date" name="dob" class="form-control" required value="{{$member->dob}}">
                                            @error('dob')<span style="color:red">{{$message}}</span><br>@enderror
                                    </div>
                                    <div class="col-sm-6 col-md-6">
                                        <div class="row">
                                            <div class="col-sm-6 col-md-6">
                                                <div class="form-group mb-3">
                                                    <label for="gender">Gender </label>
                                                    <select name="gender" id="gender" class="form-control" style="-webkit-appearance: auto" required>
                                                        <option value="">--Select Gender--</option>
                                                        <option value="Male" @if($member->gender=="Male") selected @endif>Male</option>
                                                        <option value="Female" @if($member->gender=="Female") selected @endif>Female</option>
                                                        <option value="Others" @if($member->gender=="Others") selected @endif>Others</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-sm-6 col-md-6">
                                                <div class="form-group mb-3">
                                                    <label for="gender">Caste </label>
                                                    <select name="caste" id="caste" class="form-control" style="-webkit-appearance: auto" required>
                                                        <option value="">--Select Caste--</option>
                                                        <option value="GEN" @if($member->caste=="GEN") selected @endif>GEN</option>
                                                        <option value="OBC" @if($member->caste=="OBC") selected @endif>OBC</option>
                                                        <option value="ST" @if($member->caste=="ST") selected @endif>ST</option>
                                                        <option value="SC" @if($member->caste=="SC") selected @endif>SC</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-4 col-md-4">
                                        <div class="form-group mb-3">
                                            <label for="adhar_no">Adhaar No. </label>
                                            <input type="text" name="adhar_no" class="form-control" maxlength="12" value="{{$member->adhar_no}}">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group col mb-2 px-0">
                                    <div class="row">
                                        <div class="form-group col-sm-6 col-md-6 mb-2">
                                            <label class="font-weight-bold">Address</label> <span class="text-danger"></span>
                                            <textarea rows="5" class="form-control" name="address" style="height: auto">{{$member->address}}</textarea>
                                        </div>
                                        <div class="form-group col-sm-6 col-md-6 mb-2">
                                            <div class="row">
                                                <div class="form-group col-sm-6 col-md-6">
                                                    <label class="font-weight-bold">District</label> <span class="text-danger"></span>
                                                    <select id="District_Name" name="district" class="form-control" value="{{old('district')}}" >
                                                        <option value="">Select your District</option>
                                                        @foreach($District_Name as $list)
                                                            <option value="{{$list->District_Name}}" @if($list->District_Name==$member->district) selected @endif>{{$list->District_Name}}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('district')<span style="color:red";>{{$message}}</span><br>@enderror
                                                </div>
                                                <div class="form-group col-sm-6 col-md-6">
                                                    <label class="font-weight-bold">Block</label> <span class="text-danger"></span>
                                                    <select id="Block_Name" name="block" class="form-control" value="{{old('block')}}">
                                                        <option value="">Select your Block</option>
                                                        @foreach(\App\Models\Address::select('Block_Name')->where('District_Name', $member->district)->distinct()->get()??[] as $block)
                                                            <option value="{{$block->Block_Name}}" @if($block->Block_Name==$member->block) selected @endif>{{ $block->Block_Name }} </option>
                                                        @endforeach
                                                    </select>
                                                    @error('block')<span style="color:red">{{$message}}</span><br>@enderror
                                                </div>
                                                <div class="form-group col-sm-6 col-md-6">
                                                    <label class="font-weight-bold">Panchayat</label> <span class="text-danger"></span>
                                                    <select id="Panchayat_Name" name="panchayat" class="form-control" value="{{old('panchayat')}}">
                                                        <option value="">Select your Panchayat</option>
                                                        @foreach(\App\Models\Address::select('Panchayat_Name')->where('Block_Name', $member->block)->distinct()->get()??[] as $panchayat)
                                                            <option value="{{$panchayat->Panchayat_Name}}" @if($panchayat->Panchayat_Name==$member->panchayat) selected @endif>{{ $panchayat->Panchayat_Name }} </option>
                                                        @endforeach
                                                    </select>
                                                    @error('panchayat')<span style="color:red";>{{$message}}</span><br>@enderror
                                                </div>
                                                <div class="form-group col-sm-6 col-md-6">
                                                    <label class="font-weight-bold">Village</label> <span class="text-danger"></span>
                                                    <select id="Village_Name" name="village" class="form-control" value="{{old('village')}}">
                                                        <option value="">Select your Village</option>
                                                        @foreach(\App\Models\Address::select('Village_Name')->where('Panchayat_Name', $member->panchayat)->distinct()->get()??[] as $village)
                                                            <option value="{{$village->Village_Name}}" @if($village->Village_Name==$member->village) selected @endif>{{ $village->Village_Name }} </option>
                                                        @endforeach
                                                    </select>
                                                    @error('village')<span style="color:red";>{{$message}}</span><br>@enderror
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group col-sm-4 col-md-4 mb-2">
                                            <label class="font-weight-bold">P.O.</label> <span class="text-danger"></span>
                                            <input type="text" class="form-control" name="po" value="{{$member->po}}">
                                            @error('po')<span style="color:red";>{{$message}}</span><br>@enderror
                                        </div>
                                        <div class="form-group col-sm-4 col-md-4 mb-2">
                                            <label class="font-weight-bold">P.S.</label> <span class="text-danger"></span>
                                            <input type="text" class="form-control" name="ps" value="{{$member->ps}}">
                                            @error('ps')<span style="color:red";>{{$message}}</span><br>@enderror
                                        </div>
                                        <div class="form-group col-sm-4 col-md-4 mb-2">
                                            <label class="font-weight-bold">Pin Code</label> <span class="text-danger"></span>
                                            <input type="text" class="form-control" name="pin_code" value="{{$member->pin_code}}">
                                            @error('pin_code')<span style="color:red";>{{$message}}</span><br>@enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <h4 class="d-block w-100 pt-2">Apply For</h4>
                                    <div class="row">
                                        <div class="form-group col-sm-4 col-md-4">
                                            <input type="radio" id="districtco" name="apply_for" required="" value="District Co-ordinator"  @if($member->apply_for=="District Co-ordinator") checked @endif>
                                            <label class="font-weight-bold" for="districtco" style="display: inline-block">District Co-ordinator</label>
                                        </div>
                                        <div class="form-group col-sm-4 col-md-4">
                                            <input type="radio" id="blockco" name="apply_for" required="" value="Block Co-ordinator" @if($member->apply_for=="Block Co-ordinator") checked @endif>
                                            <label class="font-weight-bold" for="blockco" style="display: inline-block">Block Co-ordinator</label>
                                        </div>
                                            <div class="form-group col-sm-4 col-md-4">
                                            <input type="radio" id="panchayatco" name="apply_for" required="" value="Panchayat Co-ordinator" @if($member->apply_for=="Panchayat Co-ordinator") checked @endif>
                                            <label class="font-weight-bold" for="panchayatco" style="display: inline-block">Panchayat Co-ordinator</label>
                                        </div>
                                        <div class="form-group col-md-6 col-sm-6 mt-3">
                                            <label class="font-weight-bold" for="preferdbp">Prefer District/Block/Panachayat  <span class="text-danger">*</span></label>
                                            <input type="text" id="preferdbp" class="form-control" name="preferdbp" required="" value="{{$member->preferdbp}}">
                                        </div>
                                        <div class="form-group col-md-6 col-sm-6 mt-3">
                                            <input type="hidden" name="level" value="Panchayat">
                                            <label class="font-weight-bold">Type<span class="text-danger">*</span></label>
                                            <select id="type" name="type" required="" class="form-control" style="-webkit-appearance: auto">
                                                <option value="">--</option>
                                                <option value="ABUSSL Member" @if($member->type=="ABUSSL Member") selected @endif>ABUSSL Member</option>
                                                <option value="General Member" @if($member->type=="General Member") selected @endif>General Member</option>
                                            </select>
                                        </div>
                                       
                                            <div class="form-group col-md-6 col-sm-6 mt-3" id="abbussl_accntno">
                                                @if($member->type=="ABUSSL Member")
                                                <label class="font-weight-bold" for="abbusslaccnt_no">ABUSSL Account No.<span class="text-danger">*</span></label>
                                                <input type="text" id="abbusslaccnt_no" class="form-control" name="abbusslaccnt_no" required="" value="{{$member->abbusslaccnt_no}}">
                                            </div>
                                        
                                        @endif
                                       
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <h4 class="d-block w-100 pt-2">Educational & Technical Qualification
                                        <span style="float: right"><input type="checkbox" id="check" name="qualification" value="Non Matric" @if($member->qualification=="Non Matric") checked @endif> <label for="nonmatric"><span style="font-size: 16px"> Non Matric</span> </label>  </span>
                                    </h4>
                                    <div class="form-group mb-20">

                                        <table class="table table-bordered table-responsive-sm">
                                            <thead>
                                            <tr>
                                                <th scope="col" style="text-wrap:nowrap;text-align:center">Name of Exam</th>
                                                <th scope="col" style="width: 25%;text-align:center">Name of Board/University</th>
                                                <th scope="col" style="width: 25%;text-align:center">School/University</th>
                                                <th scope="col" style="width: 10%;text-align:center">Passing Year</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <tr>
                                                <th scope="row"><input placeholder="" type="text" id="exam1" name="exam1" class="form-control" value="Matric" readonly></th>
                                                <td><input placeholder="" type="text" id="university1" name="university1" class="form-control"  value="{{$member->university1}}"></td>
                                                <td><input placeholder="" type="text" id="school1" name="school1" class="form-control"  value="{{$member->school1}}"></td>
                                                <td><input placeholder="" type="text" id="year1" name="year1" class="form-control"  value="{{$member->year1}}"></td>
                                            </tr>
                                            <tr>
                                                <th scope="row"><input placeholder="" type="text" id="exam2" name="exam2" class="form-control" value="Intermediate" readonly></th>
                                                <td><input placeholder="" type="text" id="university2" name="university2" class="form-control"  value="{{$member->university2}}"></td>
                                                <td><input placeholder="" type="text" id="school2" name="school2" class="form-control"  value="{{$member->school2}}"></td>
                                                <td><input placeholder="" type="text" id="year2" name="year2" class="form-control"  value="{{$member->year2}}"></td>
                                            </tr>
                                            <tr>
                                                <th scope="row"><input placeholder="" type="text" id="exam3" name="exam3" class="form-control" value="Graduate" readonly></th>
                                                <td><input placeholder="" type="text" id="university3" name="university3" class="form-control"  value="{{$member->university3}}"></td>
                                                <td><input placeholder="" type="text" id="school3" name="school3" class="form-control"  value="{{$member->school3}}"></td>
                                                <td><input placeholder="" type="text" id="year3" name="year3" class="form-control"  value="{{$member->year3}}"></td>
                                            </tr>
                                            <tr>
                                                <th scope="row"><input placeholder="" type="text" id="exam4" name="exam4" class="form-control" value="Post Graduate" readonly></th>
                                                <td><input placeholder="" type="text" id="university4" name="university4" class="form-control"  value="{{$member->university4}}"></td>
                                                <td><input placeholder="" type="text" id="school4" name="school4" class="form-control"  value="{{$member->school4}}"></td>
                                                <td><input placeholder="" type="text" id="year4" name="year4" class="form-control"  value="{{$member->year4}}"></td>
                                            </tr>
                                            <tr>
                                                <th scope="row"><input placeholder="" type="text" id="exam5" name="exam5" class="form-control" value="Other" readonly></th>
                                                <td><input placeholder="" type="text" id="university5" name="university5" class="form-control" value="{{$member->university5}}"></td>
                                                <td><input placeholder="" type="text" id="school5" name="school5" class="form-control" value="{{$member->school5}}"></td>
                                                <td><input placeholder="" type="text" id="year5" name="year5" class="form-control" value="{{$member->year5}}"></td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <div class="col-sm-12">
                                    <h4 class="d-block w-100 pt-2">Account Details</h4>
                                    <div class="form-group mb-20">
                                        <div class="row">
                                            <div class="col-md-6 col-sm-6">
                                                <label for="bank_name">Bank Name</label>
                                                <input placeholder="" type="text" id="bank_name" name="bank_name" required class="form-control" value="{{$member->bank_name}}">
                                            </div>
                                            <div class="col-md-6 col-sm-6">
                                                <label for="bank_name">A/C No</label>
                                                <input placeholder="" type="text" id="account_no" name="account_no" required class="form-control" value="{{$member->account_no}}">
                                            </div>
                                            <div class="col-md-6 col-sm-6">
                                                <label for="bank_name">Branch</label>
                                                <input placeholder="" type="text" id="branch" name="branch" required class="form-control" value="{{$member->branch}}">
                                            </div>
                                            <div class="col-md-6 col-sm-6">
                                                <label for="bank_name">IFSC Code</label>
                                                <input placeholder="" type="text" id="ifsc_code" name="ifsc_code" required class="form-control" value="{{$member->ifsc_code}}">
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <h4 class="d-block w-100 pt-2">Document Details</h4>
                                    <ol>
                                        <li>Adhar Card &nbsp;&nbsp; <input type="file" name="adhar_doc" accept="image/*" class="">
                                            @if(!empty($member->adhar_doc))<a href="{{$member->adhar_doc}}" target="_blank">View</a> @endif
                                        </li>
                                        <li>Bank Passbook &nbsp;&nbsp; <input type="file" name="bank_passbook" accept="image/*" class="">
                                            @if(!empty($member->bank_passbook))<a href="{{$member->bank_passbook}}" target="_blank">View</a> @endif
                                        </li>
                                        <li>Education Certificate &nbsp;&nbsp; <input type="file" accept="image/*" name="edu_certificate" class="">
                                            @if(!empty($member->edu_certificate))<a href="{{$member->edu_certificate}}" target="_blank">View</a> @endif
                                        </li>
                                        <li>Photo &nbsp;&nbsp; <input type="file" name="image" accept="image/*" class="">
                                            @if(!empty($member->image))<a href="{{$member->image}}" target="_blank">View</a> @endif
                                        </li>
                                        <li>Signature &nbsp;&nbsp; <input type="file" name="signature"  accept="image/*" class="">
                                            @if(!empty($member->signature))<a href="{{$member->signature}}" target="_blank">View</a> @endif
                                        </li>
                                    </ol>
                                </div>

                                <div class="col-sm-12">
                                    <h4 class="d-block w-100 pt-2">Allotment Details</h4>
                                    <div class="row">
                                        <div class=" col-md-6 col-sm-6">
                                            <div class="form-group mb-20">
                                                <label class="font-weight-bold">Level</label> <span class="text-danger"></span>
                                                <select id="level" name="level" class="form-control" required>
                                                    <option value="District" @if($member->level=="District") selected @endif>District</option>
                                                    <option value="Block" @if($member->level=="Block") selected @endif>Block</option>
                                                    <option value="Panchayat" @if($member->level=="Panchayat") selected @endif>Panchayat</option>
                                                </select>
                                                @error('level')<span style="color:red">{{$message}}</span><br>@enderror
                                            </div>
                                        </div>
                                        <div class=" col-md-6 col-sm-6">
                                            <div class="form-group">
                                                <label class="font-weight-bold">District</label> <span class="text-danger"></span>
                                                <select id="allotment_district" multiple name="alloted_district[]" required class="form-control select2">
                                                    @foreach($District_Name as $list)
                                                        <option value="{{$list->District_Name}}" @if(in_array($list->District_Name,$member->alloted_district??[])) selected @endif>{{$list->District_Name}}</option>
                                                    @endforeach
                                                </select>
                                                @error('allotment_district')<span style="color:red">{{$message}}</span><br>@enderror
                                            </div>
                                        </div>      
                                        <div class="col-md-6 col-sm-6" id="allotmentblock" >
                                            <div class="form-group">
                                                <label class="font-weight-bold">Block</label> <span class="text-danger"></span>
                                                <select id="allotment_block" multiple name="alloted_block[]" class="form-control selectblock">
                                                    @foreach($alloted_block??[] as $ab)
                                                        <option value="{{$ab->Block_Name}}" @if(in_array($ab->Block_Name,$member->alloted_block)) selected @endif>{{$ab->Block_Name}}</option>
                                                    @endforeach
                                                </select>
                                                @error('allotment_block')<span style="color:red">{{$message}}</span><br>@enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-sm-6" id="allotmentpanchayat" style="display: @if($member->level=="Panchayat" || $member->level=="Block") block @else none @endif">
                                            <div class="form-group">
                                                <label class="font-weight-bold">Panachayat</label> <span class="text-danger"></span>
                                                <select id="allotment_panchayat" multiple name="alloted_panchayat[]" class="form-control selectpanchayat">
                                                    @foreach($alloted_panchayat??[] as $ap)
                                                        <option value="{{$ap->Panchayat_Name}}" @if(in_array($ap->Panchayat_Name,$member->alloted_panchayat)) selected @endif>{{$ap->Panchayat_Name}}</option>
                                                    @endforeach
                                                </select>
                                                @error('allotment_panchayat')<span style="color:red">{{$message}}</span><br>@enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                                <button class="btn btn-sm btn-primary mt-2">Update</button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
        @endsection

        @section('page-js')



            <script src="{{asset('js/select2.js')}}"></script>

            <script>
                $(document).ready(function() {
                    $(".form_control").chosen({
                        height: "100px",
                        width: "100%"
                    });
                });
            </script>
        @endsection

        @section('bottom-js')
            <script>
                $(function() {
                    var $sections = $('.form-section');

                    function navigateTo(index) {

                        $sections.removeClass('current').eq(index).addClass('current');

                        $('.form-navigation .previous').toggle(index > 0);
                        var atTheEnd = index >= $sections.length - 1;
                        $('.form-navigation .next').toggle(!atTheEnd);
                        $('.form-navigation [Type=submit]').toggle(atTheEnd);


                        const step = document.querySelector('.step' + index);
                        step.style.backgroundColor = "#17a2b8";
                        step.style.color = "white";



                    }

                    function curIndex() {

                        return $sections.index($sections.filter('.current'));
                    }

                    $('.form-navigation .previous').click(function() {
                        navigateTo(curIndex() - 1);
                    });

                    $('.form-navigation .next').click(function() {
                        $('.employee-form').parsley().whenValidate({
                            group: 'block-' + curIndex()
                        }).done(function() {
                            navigateTo(curIndex() + 1);
                        });

                    });

                    $sections.each(function(index, section) {
                        $(section).find(':input').attr('data-parsley-group', 'block-' + index);
                    });


                    navigateTo(0);



                });
            </script>

            <script>
                $("#allotment_district").select2();
                $("#allotment_block").select2();
                $("#allotment_panchayat").select2();

                jQuery(document).ready(function() {
                    jQuery('#District_Name').on('change',function() {
                        let d_name = jQuery(this).val();
                        jQuery('#Panchayat_Name').html('<option>Select your Panchayat</option>');
                        jQuery('#Village_Name').html('<option>Select your Village</option>');
                        jQuery.ajax({
                            url: "{{route('getBlock')}}",
                            type: 'POST',
                            data: 'd_name=' + d_name + '&_token={{csrf_token()}}',
                            success: function(result) {
                                jQuery('#Block_Name').html(result)
                            }
                        });
                    });
                    jQuery('#Block_Name').change(function() {
                        let b_name = jQuery(this).val();
                        jQuery.ajax({
                            url: "{{route('getPanchayat')}}",
                            type: 'POST',
                            data: 'b_name=' + b_name + '&_token={{csrf_token()}}',
                            success: function(result) {
                                jQuery('#Panchayat_Name').html(result)
                            }
                        });
                    });
                    jQuery('#Panchayat_Name').change(function() {
                        let p_name = jQuery(this).val();
                        jQuery.ajax({
                            url: "{{route('getVillage')}}",
                            type: 'POST',
                            data: 'p_name=' + p_name + '&_token={{csrf_token()}}',
                            success: function(result) {
                                jQuery('#Village_Name').html(result)
                            }
                        });
                    });

                });
                jQuery('#level').change(function() {
                    $("#allotmentblock").hide();
                    if($(this).val()=="District")
                    {
                        $("#allotmentblock").show();
                        $("#allotment_district").val('').trigger('change');
                        $("#allotmentblock").show();
                        $("#allotmentpanchayat").hide();
                    }
                     if($(this).val()=="Block"){
                         $("#allotmentblock").show();
                         $("#allotmentpanchayat").show();
                        $("#allotment_block").val('').trigger('change');
                    }
                     if($(this).val()=="Panchayat"){
                        $("#allotmentblock").show();
                         $("#allotment_block").val('').trigger('change');
                         $("#allotmentpanchayat").show();
                     }
                });
                jQuery('#allotment_district').change(function() {
                    let d_name = jQuery(this).val();
                    let checkblock=$("#level").val();
                    $("#allotment_block").val('').trigger('change');
                    $("#allotment_panchayat").val('').trigger('change');
                    //if(checkblock=="District"){
                        jQuery.ajax({
                            url: "{{route('getallotmentBlock')}}",
                            type: 'POST',
                            data: 'd_name=' + d_name + '&_token={{csrf_token()}}',
                            success: function(result) {
                                jQuery('#allotment_block').html(result)
                            }
                        });
                        $(".selectblock").select2();
                    //}
                });
                jQuery('#allotment_block').change(function() {
                    let b_name = jQuery(this).val();
                    let checklevel=$("#level").val();
                    if(checklevel=="Block" || checklevel=="Panchayat"){
                        jQuery.ajax({
                            url: "{{route('getallotmentPanchayat')}}",
                            type: 'POST',
                            data: 'b_name=' + b_name + '&_token={{csrf_token()}}',
                            success: function(result) {
                                console.log(result);
                                jQuery('#allotment_panchayat').html(result)
                            }
                        });
                        $(".selectpanchayat").select2();
                    }
                });
            </script>
            <script>
                function readURL(input) {
                    if (input.files && input.files[0]) {
                        var reader = new FileReader();
                        reader.onload = function (e) {
                            $('#blah')
                                .attr('src', e.target.result);
                        };
                        reader.readAsDataURL(input.files[0]);
                    }
                }
            </script>
            <script>
                $("#type").on('change',function () {
                    if($(this).val()=="ABUSSL Member"){
                        $("#abbussl_accntno").html("<label class=\"font-weight-bold\" for=\"abbusslaccnt_no\">ABUSSL Account No.<span class=\"text-danger\">*</span></label><input type=\"text\" id=\"abbusslaccnt_no\" class=\"form-control\" name=\"abbusslaccnt_no\" required=\"\" value=\"\">");
                    }else{
                        $("#abbussl_accntno").html('');
                    }
                });
            </script>

<script>
    $('#check').change(function(){
if($(this).is(":checked")) {
$('table.table.table-bordered.table-responsive-sm').addClass('non-metric');
} else {
$('table.table.table-bordered.table-responsive-sm').removeClass('non-metric');
}
});

</script>
@endsection
