<style>
   .bl{border-left: 0.1px solid #000;}
    .br{border-right: 0.1px solid #000;}
    .bt{border-top: 0.1px solid #000;}
    .bb{border-bottom: 0.1px solid #000;}
    .bl_red{border-left: 0.2px solid #790102;}
    .br_red{border-right: 0.2px solid #790102;}
    .bt_red{border-top: 0.2px solid #790102;}
    .bb_red{border-bottom: 0.2px solid #790102;}
    .fz{font-size: 8.5px;font-family: NotoSans-Bold;}
    .fz1{font-size: 9px;font-weight:700;color: #000;text-align: left;font-family: NotoSans-Bold;}
    .fz2{font-size: 8.5px;color: #000;text-transform: uppercase;font-family:Popins;}
    .text_r{text-align: right;background-color: #0b4534}
    .w1{width: 70px;display: block;vertical-align:middle;}
    .w2{width: 132px;}
    .w3{width: 10px;}
    .w4{width: 5px;}
    .w5{width: 8px;}
    .w6{width: 100px;}
    .w7{width: 10px;}
     .w8{width: 55px;font-size: 8.5px;font-family: NotoSans-Bold;}
    .table{
        vertical-align: center;padding: 0;line-height: 1.1;
        width: 300px;

    }
    .bt-red { border-bottom: 1.5px solid #790102;width:310px;}
    .name { font-size: 14px; text-transform: uppercase;font-weight: 900}
    .bg1 {background-color: #ededed;}
    .bg2 {background-color: #790102;vertical-align: middle}
    .fz3{font-size: 11px;color: #ededed;text-align: right;width: 52%;font-weight: lighter}
    .text_a{color: #ededed;text-decoration: none;}
    .brw{border-right: 0.5px solid #fff;}
    .logowidth{height:70px;}
    .h1{vertical-align:middle;line-height:2;width:301px;}
    .photo{width:52px;}
    .text-center{text-align:center}
    .sign{
        width:50px;
    }
</style>
<table cellspacing="6" border="0">

    @php
        $count=sizeof($ids);
        function get_($i){ return $admission=App\Admission::find($i); }
    @endphp
     @for ($i = 0; $i < $count; $i++)
        <tr>
            @if(array_key_exists($i,$ids))
                <td> @php $datan=get_($ids[$i]); @endphp
                    <table cellpadding="3" class="table">
                    <tr>
                        <td colspan="4" class="bt-red"><img class="logowidth" src="{{asset('assets/'.$constant->value)}}"></td>
                    </tr>

            <tr class="bg1">
                <td class="w4 h1"></td><td colspan="3" class="h1"><p class="name"><strong>{{$datan->name}}</strong></p></td>
            </tr>
            <tr class="bg1">
                <td class="w5"></td><td class="w1"><span class="fz1"><strong>Father Name:</strong></span></td><td class="w2"><span class="fz2">{{$datan->father}}</span></td><td class="text-center w6" rowspan="4"><img class="photo bb_red br_red bt_red bl_red" src="{{$datan->photo}}" alt="photo"> </td>
            </tr>
            <tr class="bg1">
                <td class="w5"></td><td class="w1"><span class="fz1"><strong>Course Name:</strong></span></td><td class="w2"><span class="fz2">{{$datan->courseDetail[0]->course}}</span></td>
            </tr>
            <tr class="bg1">
                <td class="w5"></td><td class="w1"><span class="fz1"><strong>Batch:</strong></span></td><td class="w2"><span class="fz2">{{$datan->courseDetail[0]->Batch}}</span></td>
                
            </tr>
              <tr class="bg1">
                <td class="w5"></td><td class="w1"><span class="fz1"><strong>Regd. No.:</strong></span></td><td class="w2"><span class="fz1">{{$datan->admission_no}}</span></td>
            </tr>
            <tr class="bg1">
                <td class="w5"></td><td class="w1"><span class="fz1"><strong>Enroll No:</strong></span></td><td class="w2"><span class="fz2">{{$datan->courseDetail[0]->enrollment_no}}</span></td>
            </tr>
            <tr class="bg1">
                <td class="w5"></td><td class="w1"><span class="fz1"><strong>Branch:</strong></span></td><td class="w2"><span class="fz2">{!!getBranch($datan->courseDetail[0]->branchID)->inst_name??""!!}</span></td>
                <td style="text-align: center"><img class="sign" src="{{asset('assets/images/signature.png')}}"></td>
            </tr>
            <tr class="bg2">
                <td colspan="2" class="fz3 brw">
                    <table cellpadding="4">
                    <tr>
                        <td style="text-align: left"><a href="" target="_blank" class="text_a">{{$constant_site->value}}</a></td>
                    </tr>
                     </table>
                </td>
                <td colspan="2" class="fz3">
                    <table cellpadding="4">
                    <tr>
                    <td>Authorized Signature&nbsp;</td>
                    </tr>
                </table>
                </td>
            </tr>
        </table>
       </td>
        @endif
             

        </tr>
    @endfor
     




</table>




i want this type of design this is use in single id convert it 

<table cellspacing="6" border="0">

    @php
        $enrollment=\App\Model\EnrolledCourse::where('id',$ids)->first();
        $count=1;
        $admission=App\Admission::find($enrollment->stuID);
    @endphp
        <tr>
                <td> @php $datan=$admission; @endphp
                    <table cellpadding="3" class="table">
                    <tr>
                        <td colspan="4" class="bt-red"><img class="logowidth" src="{{asset('assets/'.$constant->value)}}"></td>
                    </tr>

            <tr class="bg1">
                <td class="w5 h1"></td><td colspan="4" class="h1"><p class="name"><strong>{{$datan->name}}</strong></p></td>
            </tr>
            <tr class="bg1">
                <td class="w5"></td><td class="w1"><span class="fz1"><strong>Father Name:</strong></span></td><td class="w2"><span class="fz2">{{$datan->father}}</span></td><td class="text-center w6" rowspan="4"><img class="photo bb_red br_red bt_red bl_red" src="{{$datan->photo}}" alt="photo"> </td>
            </tr>
            <tr class="bg1">
                <td class="w5"></td><td class="w1"><span class="fz1"><strong>Course Name:</strong></span></td><td class="w2"><span class="fz2">{{$enrollment->course}}</span></td>
            </tr>
            <tr class="bg1">
                <td class="w5"></td><td class="w1"><span class="fz1"><strong>Batch:</strong></span></td><td class="w2"><span class="fz2">{{$enrollment->Batch}}</span></td>
            </tr>
            <tr class="bg1">
                <td class="w5"></td><td class="w1"><span class="fz1"><strong>Regd. No.:</strong></span></td><td class="w2"><span class="fz1">{{$datan->admission_no}}</span></td>
            </tr>
            <tr class="bg1">
                <td class="w5"></td><td class="w1"><span class="fz1"><strong>Enroll No:</strong></span></td><td class="w2" style="width:232px"><span class="fz2">{{$enrollment->enrollment_no}}</span></td>
            </tr>
            <tr class="bg1">
                <td class="w5"></td><td class="w1"><span class="fz1"><strong>Branch:</strong></span></td><td class="w2"><span class="fz2">{!!getBranch($enrollment->branchID)->inst_name??""!!}</span></td>
                <td style="text-align: center"><img class="sign" src="{{asset('assets/images/signature.png')}}"></td>
            </tr>
            <tr class="bg2">
                <td colspan="2" class="fz3 brw">
                    <table cellpadding="4">
                    <tr>
                        <td style="text-align: left"><a href="" target="_blank" class="text_a">{{$constant_site->value}}</a></td>
                    </tr>
                     </table>
                </td>
                <td colspan="2" class="fz3">
                    <table cellpadding="4">
                    <tr>
                    <td>Authorized Signature&nbsp;</td>
                    </tr>
                </table>
                </td>
            </tr>
        </table>
       </td>
        </tr>
</table>

