<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Commission;
use App\Models\District;
use App\Models\Members;
use App\Models\Trainee;
use App\Models\User;
use Box\Spout\Common\Entity\Style\Border;
use Box\Spout\Common\Entity\Style\Color;
use Box\Spout\Writer\Common\Creator\Style\BorderBuilder;
use Box\Spout\Writer\Common\Creator\Style\StyleBuilder;
use Box\Spout\Writer\Common\Creator\WriterEntityFactory;
use Couchbase\Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function commission(Request $request){
        $commission=[];
        $cordinators=[];
        if($request->filled('daterange')){
            if($request->daterange=="1-15"){
                $date1=$request->year.'-'.$request->month.'-1';
                $date2=$request->year.'-'.$request->month.'-15';
                $startdate=date('Y-m-d',strtotime($date1));
                $enddate=date('Y-m-d',strtotime($date2));
            }else{
                $date1=$request->year.'-'.$request->month.'-6';
                $date2=$request->year.'-'.$request->month.'-31';
                $startdate=date('Y-m-d',strtotime($date1));
                $enddate=date('Y-m-d',strtotime($date2));
                if(date('d',strtotime($enddate))=="01"){
                    $enddate=date('Y-m-d',strtotime($date2.'-1 day'));
                }
            }
            if(Auth::user()->type=="Cordinator"){
                $cordinators=Members::where('user_id',Auth::user()->id)->get();
            }else{
                $cordinators=Members::where('status','Active')->get();
            }
            $cordinators->each(function ($value) use ($enddate, $startdate) {
                $commission=Commission::where('member_id',$value->id)->whereDate('date', '>=', $startdate)->whereDate('date', '<=', $enddate)->sum('amount');
                $value->amount=$commission;
            });
        }
        return view('report.commision',compact('commission','cordinators'));
    }
    public function trainee(Request $request){
        $districts = Address::select('District_Name')->distinct()->get();
        if($request->filled('export')){
            $trainee= (new Trainee())->newQuery();
            if($request->filled('district'))
            {
                $trainee = $trainee->where('district',$request->district);
            }
            if($request->filled('block'))
            {
                $trainee = $trainee->where('block',$request->block);
            }
            if($request->filled('panchayat'))
            {
                $trainee = $trainee->where('panchayat',$request->panchayat);
            }
            $trainee=$trainee->get();
            try {
                $filename='traineereport.xlsx';
                $filePath = getcwd().'/export/'.$filename;
                $writer = WriterEntityFactory::createXLSXWriter();
                //style
                $border = (new BorderBuilder())
                    ->setBorderBottom(Color::BLACK, Border::WIDTH_THIN, Border::STYLE_SOLID)
                    ->setBorderTop(Color::BLACK, Border::WIDTH_THIN, Border::STYLE_SOLID)
                    ->build();
                $style = (new StyleBuilder())
                    ->setBorder($border)
                    ->setBackgroundColor(Color::rgb(95,158,160))
                    ->setFontColor(Color::WHITE)
                    ->setFontSize(13)
                    ->build();
                //style
                $writer->openToFile($filePath);
                $cells=[ 'Sl no.',
                    'Name',
                    'Adhaar No.',
                    'DOB',
                    'District',
                    'Mobile No.',
                    'Qualification',
                    'Coorinator Name',
                    'Course',
                    'Status'
                ];
                $row = WriterEntityFactory::createRowFromArray($cells);
                $row->setStyle($style);
                $writer->addRow($row);
                $records = $trainee;
                foreach ($records as $k=>$record) {
                    $sn=$k+1;
                    $qualification="";
                    if($record->qualification=="Non Matric"){
                        $qualification=$record->qualification;
                    }else{
                        if(!empty($record->exam4)){
                            $qualification=$record->exam4;
                        }
                        if(!empty($record->exam3)){
                            $qualification=$record->exam3;
                        }
                        if(!empty($record->exam2)){
                            $qualification=$record->exam2;
                        }
                        if(!empty($record->exam1)){
                            $qualification=$record->exam1;
                        }
                    }
                    $cells = [
                        WriterEntityFactory::createCell($sn),
                        WriterEntityFactory::createCell($record->name),
                        WriterEntityFactory::createCell($record->adhar_no),
                        WriterEntityFactory::createCell(date('d-m-Y',strtotime($record->dob))),
                        WriterEntityFactory::createCell($record->district),
                        WriterEntityFactory::createCell($record->mobileno),
                        WriterEntityFactory::createCell($qualification),
                        WriterEntityFactory::createCell($record->sponsorName),
                        WriterEntityFactory::createCell($record->course),
                        WriterEntityFactory::createCell($record->status),
                    ];
                    $singleRow = WriterEntityFactory::createRow($cells);
                    $writer->addRow($singleRow);
                }
                $writer->close();
            } catch(Exception $e) {
                echo $e->getMessage();
            }
            //dd($singleRow);
            return response()->download($filePath, $filename, [
                'Content-Type' => 'application/vnd.ms-excel',
                'Content-Disposition' => 'inline; filename="' . $filename . '"'
            ]);
            die();
        }
        return view('report.trainee',compact('districts'));
    }
    public function coordinator(Request $request){
        $districts = Address::select('District_Name')->distinct()->get();
        if($request->filled('export')){
            $members= (new Members)->newQuery();
            $members=$members->where('status','Approved');
            if($request->filled('district'))
            {
                $members = $members->whereJsonContains('alloted_district',$request->district);
            }
            if($request->filled('block'))
            {
                $members = $members->whereJsonContains('alloted_block',$request->block);
            }
            if($request->filled('panchayat'))
            {
                $members = $members->whereJsonContains('alloted_panchayat',$request->panchayat);
            }
            $members=$members->get();
            try {
                $filename='coordinatorreport.xlsx';
                $filePath = getcwd().'/export/'.$filename;
                $writer = WriterEntityFactory::createXLSXWriter();
                //$writer->openToBrowser($filePath);
                //$writer->setShouldFormatDates(true);
                //style
                $border = (new BorderBuilder())
                    ->setBorderBottom(Color::BLACK, Border::WIDTH_THIN, Border::STYLE_SOLID)
                    ->setBorderTop(Color::BLACK, Border::WIDTH_THIN, Border::STYLE_SOLID)
                    ->build();
                $style = (new StyleBuilder())
                    ->setBorder($border)
                    ->setBackgroundColor(Color::rgb(95,158,160))
                    ->setFontColor(Color::WHITE)
                    ->setFontSize(13)
                    ->build();
                //style
                $writer->openToFile($filePath);
                $cells=[ 'Sl no.',
                    'Name',
                    'Adhaar No.',
                    'DOB',
                    'District',
                    'Mobile No.',
                    'Qualification',
                    'Referral Code',
                    'Designation',
                    'Sponsor Name'
                ];
                $row = WriterEntityFactory::createRowFromArray($cells);
                $row->setStyle($style);
                $writer->addRow($row);
                $records = $members;
                foreach ($records as $k=>$record) {
                    $sn=$k+1;
                    $userdetails=User::where('id',$record->user_id)->first();
                    if(!empty($record->sponser_code)){
                        $sponser=User::where('referral_code',$record->sponser_code)->first()->name;
                    }else{
                        $sponser="";
                    }
                    $qualification="";
                    if($record->qualification=="Non Matric"){
                        $qualification=$record->qualification;
                    }else{
                        if(!empty($record->exam4)){
                            $qualification=$record->exam4;
                        }
                        if(!empty($record->exam3)){
                            $qualification=$record->exam3;
                        }
                        if(!empty($record->exam2)){
                            $qualification=$record->exam2;
                        }
                        if(!empty($record->exam1)){
                            $qualification=$record->exam1;
                        }
                    }
                    $cells = [
                        WriterEntityFactory::createCell($sn),
                        WriterEntityFactory::createCell($record->name),
                        WriterEntityFactory::createCell($record->adhar_no),
                        WriterEntityFactory::createCell(date('d-m-Y',strtotime($record->dob))),
                        WriterEntityFactory::createCell(implode(',',$record->alloted_district)),
                        WriterEntityFactory::createCell($record->mobileno),
                        WriterEntityFactory::createCell($qualification),
                        WriterEntityFactory::createCell($userdetails->referral_code??""),
                        WriterEntityFactory::createCell($record->apply_for),
                        WriterEntityFactory::createCell($sponser),
                    ];
                    $singleRow = WriterEntityFactory::createRow($cells);
                    $writer->addRow($singleRow);
                }
                $writer->close();
            } catch(Exception $e) {
                echo $e->getMessage();
            }
            //dd($singleRow);
            return response()->download($filePath, $filename, [
                'Content-Type' => 'application/vnd.ms-excel',
                'Content-Disposition' => 'inline; filename="' . $filename . '"'
            ]);
            die();
        }
        return view('report.coordinator',compact('districts'));
    }
}
