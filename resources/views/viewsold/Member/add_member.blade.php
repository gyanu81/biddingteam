@extends('admin.layouts.master')
@section('title')
Add Co-ordiantor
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
    @media screen and (min-width: 500px)
    {
        .exam{
            width: 10%;
        }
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
        <h1 class="page-title">Add Co-ordiantors</h1>
        <div>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page"><a class="text-primary" href="{{route('members')}}">Applications</a></li>
                <li class="breadcrumb-item active" aria-current="page">Add Co-ordiantor</li>
            </ol>
        </div>
    </div>

    <div class="container-fluid  ">
        <div class="row justify-content-md-center">
            <div class="col-md-12 ">
                <div class="card px-5 py-3 mt-5 shadow">
                    {{-- <h1 class="text-blue text-center mt-3 mb-4" >Add Farmers</h1> --}}
                    <form id="myForm" action="{{route('add_member')}}" method="post" class="employee-form" enctype="multipart/form-data">
                        @csrf
                        <div class="form-section">
                            <div class="row">
                                <div class="col-md-4 col-lg-3">
                                    <label class="font-weight-bold">Name : <span class="text-danger">*</span></label> <input class="form-control" id="name" name="name" placeholder="" type="text" required value="{{old('name')}}" >
                               @error('name')<span style="color:red";>{{$message}}</span><br>@enderror
                                </div>

                                <div class="col-md-4 col-lg-3 mg-t-20 mg-md-t-0">
                                    <label class="font-weight-bold">C/O: <span class="text-danger">*</span></label> <input class="form-control" id="co_name" name="co_name" placeholder="" required type="text"  value="{{old('co_name')}}" >
                                    @error('co_name')<span style="color:red";>{{$message}}</span><br>@enderror
                                </div>
                                <div class="col-md-4 col-lg-3 mg-t-20 mg-md-t-0">
                                    <label class="font-weight-bold">Mobile No: <span class="text-danger">*</span></label> <input class="form-control" id="mobileno" name="mobileno" required placeholder="" type="tel" maxlength="10" value="{{old('mobileno')}}" >
                                    @error('mobileno')<span style="color:red";>{{$message}}</span><br>@enderror
                                </div>
                                <div class="col-md-4 col-lg-3 mg-t-20 mg-md-t-0">
                                    <label class="font-weight-bold">Email: <span class="text-danger">*</span></label> <input class="form-control" id="email" name="email" placeholder="" required type="email" value="{{old('email')}}" >
                                    @error('email')<span style="color:red";>{{$message}}</span><br>@enderror
                                </div>
                                <div class="col-md-4 col-lg-3 mg-t-20 mg-md-t-0">
                                    <input type="hidden" name="type" value="Coordinator">
                                    <label class="font-weight-bold" style="width: inherit"><span class="text-danger">*</span>
                                        <label for="position">DOB </label>
                                        <input type="date" name="dob" class="form-control" required value="{{old('dob')}}">
                                        @error('dob')<span style="color:red">{{$message}}</span><br>@enderror
                                </div>
                            <div class="col-sm-6 col-md-6">
                                <div class="row">
                                    <div class="col-sm-6 col-md-6">
                                        <div class="form-group mb-3">
                                            <label for="gender">Gender </label><span class="text-danger">*</span>
                                            <select name="gender" id="gender" class="form-control" style="-webkit-appearance: auto" required>
                                                <option value="">--Select Gender--</option>
                                                <option value="Male" @if(old('gender')) selected @endif>Male</option>
                                                <option value="Female" @if(old('gender')) selected @endif>Female</option>
                                                <option value="Others" @if(old('gender')) selected @endif>Others</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-md-6">
                                        <div class="form-group mb-3">
                                            <label for="gender">Caste </label><span class="text-danger">*</span>
                                            <select name="caste" id="caste" class="form-control" style="-webkit-appearance: auto" required>
                                                <option value="">--Select Caste--</option>
                                                <option value="GEN" @if(old('caste')) selected @endif>GEN</option>
                                                <option value="OBC" @if(old('caste')) selected @endif>OBC</option>
                                                <option value="ST" @if(old('caste')) selected @endif>ST</option>
                                                <option value="SC" @if(old('caste')) selected @endif>SC</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-6">
                                <div class="form-group mb-3">
                                    <label for="adhar_no">Adhaar No. </label>
                                    <input type="text" name="adhar_no" class="form-control" maxlength="12" value="{{old('adhar_no')}}">
                                </div>
                            </div>
                            </div>
                                <div class="form-group col mb-2 px-0">
                                <div class="row">
                                    <div class="form-group col-sm-6 col-md-6 mb-2">
                                        <label class="font-weight-bold">Address <span class="text-danger">*</span></label>
                                        <textarea rows="5" class="form-control" name="address" style="height: auto"></textarea>
                                    </div>
                                    <div class="form-group col-sm-6 col-md-6 mb-2">
                                        <div class="row">
                                            <div class="form-group col-sm-6 col-md-6">
                                                <label class="font-weight-bold">District <span class="text-danger">*</span></label>
                                                <select id="District_Name" name="district" class="form-control" value="{{old('district')}}" required>
                                                    <option value="">Select your District</option>
                                                    @foreach($District_Name as $list)
                                                        <option value="{{$list->District_Name}}">{{$list->District_Name}}</option>
                                                    @endforeach
                                                </select>
                                                @error('district')<span style="color:red";>{{$message}}</span><br>@enderror
                                            </div>
                                            <div class="form-group col-sm-6 col-md-6">
                                             <label class="font-weight-bold">Block <span class="text-danger">*</span></label>
                                                <select id="Block_Name" name="block" class="form-control" value="{{old('block')}}" required>
                                                    <option value="">Select your Block</option>
                                                </select>
                                                @error('block')<span style="color:red";>{{$message}}</span><br>@enderror
                                            </div>
                                            <div class="form-group col-sm-6 col-md-6">
                                                <label class="font-weight-bold">Panchayat <span class="text-danger">*</span></label>
                                                <select id="Panchayat_Name" name="panchayat" class="form-control" value="{{old('panchayat')}}" required>
                                                    <option value="">Select your Panchayat</option>
                                                </select>
                                                @error('panchayat')<span style="color:red";>{{$message}}</span><br>@enderror
                                            </div>
                                            <div class="form-group col-sm-6 col-md-6">
                                                <label class="font-weight-bold">Village <span class="text-danger">*</span></label>
                                                <select id="Village_Name" name="village" class="form-control" value="{{old('village')}}" required>
                                                    <option value="">Select your Village</option>
                                                </select>
                                                @error('village')<span style="color:red";>{{$message}}</span><br>@enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <h4 class="d-block w-100 pt-2">Apply For <span class="text-danger">*</span></h4>
                                <div class="row">
                                    <div class="form-group col-4 col-4">
                                        <input type="radio" id="districtco" name="apply_for" required value="District Co-ordinator" @if(old('apply_for')=="District Co-ordinator") checked @endif>
                                        <label class="font-weight-bold d-inline" for="districtco">District Co-ordinator</label>
                                    </div>
                                    <div class="form-group col-4 col-4">
                                        <input type="radio" id="blockco" name="apply_for" required value="Block Co-ordinator" @if(old('apply_for')=="Block Co-ordinator") checked @endif>
                                        <label class="font-weight-bold d-inline" for="blockco">Block Co-ordinator</label>
                                    </div>
                                    <div class="form-group col-4 col-4">
                                        <input type="radio" id="panchayatco" name="apply_for" required value="Panchayat Co-ordinator" @if(old('apply_for')=="Panchayat Co-ordinator") checked @endif>
                                        <label class="font-weight-bold d-inline" for="panchayatco">Panchayat Co-ordinator</label>
                                    </div>
                                    <div class="form-group col-md-6 col-sm-6 mt-3">
                                        <label class="font-weight-bold" for="preferdbp">Prefer District/Block/Panachayat  <span class="text-danger">*</span></label>
                                        <input type="text" id="preferdbp" class="form-control" name="preferdbp" required value="{{old('preferdbp')}}">
                                    </div>
                                    <div class="form-group col-md-6 col-sm-6 mt-3">
                                        <input type="hidden" name="level" value="Panchayat">
                                        <label class="font-weight-bold">Type<span class="text-danger">*</span></label>
                                        <select id="type" name="type" required class="form-control" style="-webkit-appearance: auto">
                                            <option value="">--</option>
                                            <option value="ABUSSL Member" @if(old('type')=="ABUSSL Member") selected @endif>ABUSSL Member</option>
                                            <option value="General Member" @if(old('type')=="General Member") selected @endif>General Member</option>
                                        </select>
                                        @error('type')<span style="color:red";>{{$message}}</span><br>@enderror
                                    </div>
                                    <div class="form-group col-md-6 col-sm-6 mt-3" id="abbussl_accntno">
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <h4 class="d-block w-100 pt-2">Educational & Technical Qualification
                                    <span style="float: right"><input type="checkbox"  id="check" name="qualification" value="Non Matric" @if(old('qualification'))=="Non Matric") checked @endif> <label for="nonmatric"><span style="font-size: 16px"> Non Matric</span> </label>  </span>

                                </h4>
                                <div class="form-group mb-20">

                                    <table class="table table-bordered table-responsive-sm">
                                        <thead>
                                        <tr>
                                            <th scope="col" class="exam" style="text-wrap:nowrap;text-align:center">Name of Exam</th>
                                            <th scope="col" style="width: 25%;text-align:center">Name of Board/University</th>
                                            <th scope="col" style="width: 25%;text-align:center">School/University</th>
                                            <th scope="col" style="width: 10%;text-align:center">Passing Year</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <th scope="row"><input placeholder="" type="text" id="exam1" name="exam1" class="form-control" value="Matric" readonly></th>
                                            <td><input placeholder="" type="text" id="university1" name="university1" class="form-control"  value="{{old('university1')}}"></td>
                                            <td><input placeholder="" type="text" id="school1" name="school1" class="form-control"  value="{{old('school1')}}"></td>
                                            <td><input placeholder="" type="text" id="year1" name="year1" class="form-control"  value="{{old('year1')}}"></td>
                                        </tr>
                                        <tr>
                                            <th scope="row"><input placeholder="" type="text" id="exam2" name="exam2" class="form-control" value="Intermediate" readonly></th>
                                            <td><input placeholder="" type="text" id="university2" name="university2" class="form-control"  value="{{old('university2')}}"></td>
                                            <td><input placeholder="" type="text" id="school2" name="school2" class="form-control"  value="{{old('school2')}}"></td>
                                            <td><input placeholder="" type="text" id="year2" name="year2" class="form-control"  value="{{old('year2')}}"></td>
                                        </tr>
                                        <tr>
                                            <th scope="row"><input placeholder="" type="text" id="exam3" name="exam3" class="form-control" value="Graduate" readonly></th>
                                            <td><input placeholder="" type="text" id="university3" name="university3" class="form-control"  value="{{old('university3')}}"></td>
                                            <td><input placeholder="" type="text" id="school3" name="school3" class="form-control"  value="{{old('school3')}}"></td>
                                            <td><input placeholder="" type="text" id="year3" name="year3" class="form-control"  value="{{old('year3')}}"></td>
                                        </tr>
                                        <tr>
                                            <th scope="row"><input placeholder="" type="text" id="exam4" name="exam4" class="form-control" value="Post Graduate" readonly></th>
                                            <td><input placeholder="" type="text" id="university4" name="university4" class="form-control"  value="{{old('university4')}}"></td>
                                            <td><input placeholder="" type="text" id="school4" name="school4" class="form-control"  value="{{old('school4')}}"></td>
                                            <td><input placeholder="" type="text" id="year4" name="year4" class="form-control"  value="{{old('year4')}}"></td>
                                        </tr>
                                        <tr>
                                            <th scope="row"><input placeholder="" type="text" id="exam5" name="exam5" class="form-control" value="Other" readonly></th>
                                            <td><input placeholder="" type="text" id="university5" name="university5" class="form-control" value="{{old('university5')}}"></td>
                                            <td><input placeholder="" type="text" id="school5" name="school5" class="form-control" value="{{old('school5')}}"></td>
                                            <td><input placeholder="" type="text" id="year5" name="year5" class="form-control" value="{{old('year5')}}"></td>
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
                                            <label for="bank_name">Bank Name<span class="text-danger">*</span></label>
                                            <input placeholder="" type="text" id="bank_name" name="bank_name" required class="form-control" value="{{old('bank_name')}}">
                                        </div>
                                        <div class="col-md-6 col-sm-6">
                                            <label for="bank_name">A/C No<span class="text-danger">*</span></label>
                                            <input placeholder="" type="text" id="account_no" name="account_no" required class="form-control" value="{{old('account_no')}}">
                                        </div>
                                        <div class="col-md-6 col-sm-6">
                                            <label for="bank_name">Branch<span class="text-danger">*</span></label>
                                            <input placeholder="" type="text" id="branch" name="branch" required class="form-control" value="{{old('branch')}}">
                                        </div>
                                        <div class="col-md-6 col-sm-6">
                                            <label for="bank_name">IFSC Code<span class="text-danger">*</span></label>
                                            <input placeholder="" type="text" id="ifsc_code" name="ifsc_code" required class="form-control" value="{{old('ifsc_code')}}">
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <div class="col-sm-12">
                                <h4 class="d-block w-100 pt-2">Document Details</h4>
                                <ol>
                                    <li>Adhar Card &nbsp;&nbsp; <input type="file" name="adhar_doc" accept="image/*" class="">
                                    </li>
                                    <li>Bank Passbook &nbsp;&nbsp; <input type="file" name="bank_passbook" accept="image/*" class="">
                                    </li>
                                    <li>Education Certificate &nbsp;&nbsp; <input type="file" accept="image/*" name="edu_certificate" class="">
                                    </li>
                                    <li>Photo &nbsp;&nbsp; <input type="file" name="image" accept="image/*" class="">
                                    </li>
                                    <li>Signature &nbsp;&nbsp; <input type="file" name="signature"  accept="image/*" class="">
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
                                                <option value="District" @if(old('level')=="District") selected @endif>District</option>
                                                <option value="Block" @if(old('level')=="Block") selected @endif>Block</option>
                                                <option value="Panchayat" @if(old('level')=="Panchayat") selected @endif>Panchayat</option>
                                            </select>
                                            @error('level')<span style="color:red">{{$message}}</span><br>@enderror
                                        </div>
                                    </div>
                                    <div class=" col-md-6 col-sm-6">
                                        <div class="form-group">
                                            <label class="font-weight-bold">District</label> <span class="text-danger"></span>
                                            <select id="allotment_district" multiple name="alloted_district[]" required class="form-control select2">
                                                @foreach($District_Name as $list)
                                                    <option value="{{$list->District_Name}}" @if(in_array($list->District_Name,old('alloted_district')??[])) selected @endif>{{$list->District_Name}}</option>
                                                @endforeach
                                            </select>
                                            @error('allotment_district')<span style="color:red">{{$message}}</span><br>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-6" id="allotmentblock" >
                                        <div class="form-group">
                                            <label class="font-weight-bold">Block</label> <span class="text-danger"></span>
                                            <select id="allotment_block" multiple name="alloted_block[]" class="form-control selectblock">

                                            </select>
                                            @error('allotment_block')<span style="color:red">{{$message}}</span><br>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-6" id="allotmentpanchayat" style="display: @if(old('level')=="Panchayat" || old('level')=="Block") block @else none @endif">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Panachayat</label> <span class="text-danger"></span>
                                            <select id="allotment_panchayat" multiple name="alloted_panchayat[]" class="form-control selectpanchayat">
                                            </select>
                                            @error('allotment_panchayat')<span style="color:red">{{$message}}</span><br>@enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <button class="btn btn-sm btn-primary mt-2">Submit</button>
                        </div>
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
        // $("#allotment_district").select2();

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
            if($(this).val()=="Block")
            {
                $("#allotmentblock").show();
            }else{
                $("#allotmentblock").hide();
            }
        });
        jQuery('#allotment_district').change(function() {
            let d_name = jQuery(this).val();
            console.log(d_name);
            let checkblock=$("#level").val();
            if(checkblock=="Block"){
                jQuery.ajax({
                    url: "{{route('getallotmentBlock')}}",
                    type: 'POST',
                    data: 'd_name=' + d_name + '&_token={{csrf_token()}}',
                    success: function(result) {
                        jQuery('#allotment_block').html(result)
                    }
                });
                $(".selectblock").select2();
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
                            jQuery('#allotment_panchayat').html(result)
                        }
                    });
                    $(".selectpanchayat").select2();
                }
            });
        </script>

        <script>
        function readURLt(input) {
               if (input.files && input.files[0]) {
                   var reader = new FileReader();

                   reader.onload = function (e) {
                       $('#aadhar')
                           .attr('src', e.target.result);
                   };

                   reader.readAsDataURL(input.files[0]);
               }
           }

       </script>
      <script>
     function toggleContent(contentId)
      {
        var content = document.getElementById('content1');
            if(contentId=="yes")
        {
            content.style.display = "block";
        }
             else
        {
            content.style.display = "none";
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
