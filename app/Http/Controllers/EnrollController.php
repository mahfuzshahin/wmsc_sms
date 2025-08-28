<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Offer;
use App\Models\Enroll;
use App\Models\Semester;
use App\Models\Transaction;
use App\Models\Fee;
use App\Models\Student;
use App\Models\Institute;
use Auth;
use DB;
use Response;
use PDF;


class EnrollController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function show_enroll($st_id)
    {
        $enrollments = Enroll::where('st_id',$st_id)->get();
        $students = Student::find($st_id);
        $x = Enroll::join('offers', 'enrolls.o_id', '=', 'offers.id')
                    ->select('offers.c_id')
                    ->where('enrolls.st_id', $st_id)
                    ->whereIn('enrolls.en_status', ['pass','enroll'])
                    ->orderBy('offers.sem_id', 'DESC')
                    ->get();
        $current_semester = Semester::where('sem_status', 'Current')->first();
        $offers = Offer::where('o_status','1')
                  ->where('offers.sem_id',$current_semester->id)
                  ->whereNotIn('offers.c_id',$x)
                    ->get();
        $payment_scheme_id = $students->semester->payment_scheme_id;
        
        $fees = Fee::where('f_title', 'Tuition Fee')->where('payment_scheme_id', $payment_scheme_id)->select('f_amount','id')->first();
        // dd($fees->id);
        return view('student.show_enroll',compact('enrollments','offers','st_id','fees','students'));
    }
    
    public function store_enroll(Request $request, $st_id){
        try {
            $st_rolls = Student::where('id', $st_id)->first();
            $input = $request->all();
            $enrolls = [];
            $transactions = [];
            $enrollIds = [];
            $transactionIds = [];
            foreach($request->o_id as $key=>$value){
                $data_insert = collect([
                    'st_id'       => $request->st_id[$key],
                    'st_roll'         => $st_rolls->st_roll,
                    'o_id'        => $request->o_id[$key],
                    't_id'        => $request->t_id[$value],
                    'en_status'   => $request->en_status[$key],
                    'f_id'        => $request->f_id[$key],
                    'sem_id'        => $request->sem_id[$key],
                    'tr_status'   => $request->tr_status[$key],
                    'tr_payble'   => $request->tr_payble[$key],
                    'tr_description'=> $request->tr_description[$value],
                    'created_by'=> Auth::user()->id,
                    'created_at'=> $request->created_at[$key],
                    'updated_at'=> $request->updated_at[$key],
                ]);
                $enrolls[] = $data_insert->except(['f_id','sem_id','tr_payble','tr_description','tr_status'])->toArray();
                $transactions[] = $data_insert->except(['o_id','t_id','en_status'])->toArray();
            }
            $en = Enroll::insert( $enrolls );
            $tr = Transaction::insert($transactions);
            $test2 = Transaction::where('st_id', $st_id)->whereIn('tr_description',$request->tr_description)->where('sem_id', $request->sem_id)->get();
            $enrolls = Enroll::where('st_id', $st_id)
                        ->whereIn('o_id', $request->o_id)
                        ->get();

            // $payment_scheme_id = $st_rolls->semester->payment_scheme_id;
            // $fees = Fee::where('f_title', 'Semester Fee')->where('payment_scheme_id', $payment_scheme_id)->select('f_amount','id')->first();
            // $semester_transaction = Transaction::where('st_id', $st_id)
            //             ->where('sem_id', $request->sem_id)
            //             ->where('f_id', $fees->id)
            //             ->get();
            // if($semester_transaction->count() < 1){
            //     $semester = Semester::where('sem_status', 'Current')->first();
            //     $fee = Fee::where('f_title', 'Semester Fee')->where('payment_scheme_id', $payment_scheme_id)->first();
            //     Transaction::create([
            //         'st_id'         => $st_id,
            //         'st_roll'         => $st_rolls->st_roll,
            //         'sem_id'         => $semester->id,
            //         'f_id'          => $fee->id,
            //         'tr_payble'     => $fee->f_amount,
            //         'tr_status'     =>  'Due',
            //         'tr_description'=> $semester->sem_name.' '.$semester->sem_year,
            //         'created_by'=> Auth::user()->id,
            //     ]);
            // }
            foreach($enrolls as $key => $enroll){
                $enroll->tr_id = $test2[$key]->id;
                $enroll->save();
            }
            return redirect()->route('store.enroll',$st_id)->with('success', "Enrollment Added Successfully");
        }
        catch(\Exception $e) {
          return redirect()->route('home')->with('fail', "Course Add Failed"); 
        }
    }
    public function update_enroll($id){
        $enroll = Enroll::find($id);
        $x = Enroll::join('offers', 'enrolls.o_id', '=', 'offers.id')
                    ->select('offers.c_id')
                    ->where('enrolls.st_id', $enroll->st_id)
                    ->whereIn('enrolls.en_status', ['pass','enroll'])
                    ->get();
        $offers = Offer::where('o_status','1')
                    ->get();
        $fees = Fee::where('f_title', 'Tuition Fee')->select('f_amount')->first();
        return view('student.update_enroll', compact('enroll','x','offers','fees','id'));
    }
    public function edit_enroll(Request $request, $id)
    {
        try{
            $teacher = Offer::where('id',$request->o_id)->first();
            $tr_des = Enroll::where('id',$id)->first();
            
            $data = Enroll::find($id);
            $data->o_id = $request->o_id;
            $data->t_id = $teacher->t_id;
            $data->save();
            
            // $transaction_update = Transaction::where('st_id', $data->st_id)
            //                         ->where('f_id', 8)
            //                         ->where('tr_description',$tr_des->offer->course->c_no )
            //                         ->first();

            $transaction_update = Transaction::where('st_id', $data->st_id)->where('id', $data->tr_id)
            ->update(["tr_description" => $data->offer->course->c_no,
                    "updated_by" => Auth::user()->id,
                ]);
            //dd($transaction_update->tr_description);
            // if(is_null($transaction_update->tr_description)){
            //     $transaction_update->tr_description = $data->offer->course->c_no;
                
            // }else{
            //     $transaction_update->tr_description = $teacher->course->c_no;
            // }
            // $transaction_update->save();
           
            return redirect()->back()->with('success', "Enrollment updated Successfully");
        }
        
        catch(\Exception $e){
            return redirect()->back()->with('fail', "Enrollment updated Failed");
        }
    }
    public function delete_enroll($id){
        try{
            $enroll = Enroll::where('id', $id)->where('en_status', 'enroll')->first();
            $transactionId = $enroll->tr_id;

            $transaction = Transaction::where('id', $transactionId)->delete();

            $delete_enroll = $enroll->delete();
            return redirect()->back()->with('success', "Enrollment Deleted Successfully");
        }catch(\Exception $e){
            return redirect()->back()->with('fail', "Enrollment Deleted Failed");
        }
    }
    public function enroll_by_course(){
        $semesters = Offer::groupBy('sem_id')->select('sem_id')->orderBy('sem_id','desc')->get();
        //$semesters = Enroll::groupBy('sem_id')->get();
        // $semesters = Enroll::join('offers', 'enrolls.o_id', '=', 'offers.id')
        //             ->select('offers.sem_id')
        //             ->get();
        //dd($semesters);
        $courses = Offer::whereIn("sem_id",$semesters)->get();
        //dd($courses);
        return view('student.enroll_by_course', compact('semesters','courses'));
    }
    public function getCourse($id){
        
        if(!$id) {
            $html = '<option value="">'.'Select Course'.'</option>';
        }else {
            $html = '';
            $courses = Offer::where("sem_id",$id)->get();
            foreach ($courses as $city) {
                $html .= '<option value="'.$city->id.'">'.$city->course->c_title. ' ' .$city->course->c_no. ' '.$city->teacher->user->name.' ('.$city->section.')'. '</option>';
            }
        }
        return Response::json(['html' => $html]);
    }
    public function enrolled_student(Request $request){
        $institute = Institute::where('id',1)->first();
        if($request->sem_id){
            $data = Enroll::join('offers', 'enrolls.o_id', '=', 'offers.id')
                    ->where('offers.sem_id', '=', $request->sem_id)
                    ->get();
            
        }
        if($request->o_id){
            $data = Enroll::join('offers', 'enrolls.o_id', '=', 'offers.id')
                    ->where('offers.id', '=', $request->o_id)
                    ->get();
            //dd($data);
        }
        if($data->count()){
            return view('student.enrolled_student', compact('data','institute'));
        }else{
            return redirect()->back()->with('fail','No Student Found');
        }
    }
    public function enrollment_report(Request $request){
        $institute = Institute::where('id',1)->first();
        if($request->sem_id){
            $data = Enroll::join('offers', 'enrolls.o_id', '=', 'offers.id')
                    ->where('offers.sem_id', '=', $request->sem_id)
                    ->get();
            
        }
        if($request->o_id){
            $data = Enroll::join('offers', 'enrolls.o_id', '=', 'offers.id')
                    ->where('offers.id', '=', $request->o_id)
                    ->get();
            //dd($data);
        }
        return PDF::loadView('student.enrollment_report', compact('data','institute'))->download('student_report.pdf');
    }
    public function retake_enroll($id){
        try{
            $data = Enroll::find($id);
            $data->en_status = 'retake';
            $data->updated_by =Auth::user()->id;
            $data->save();
            return redirect()->back()->with('success', "Eligible for Retake");
        }
        catch(\Exception $e){
            return redirect()->back()->with('fail', "Eligible for Retake Failed");
        }
    }
}