<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Semester;
use App\Models\Syllabus;
use App\Models\Fee;
use App\Models\Transaction;
use App\Models\Enroll;
use App\Models\Payment;
use App\Models\Message;
use App\Models\Institute;
use App\Models\DegreeAwardee;
use App\Models\Course;
use App\Models\Offer;
use App\Mail\UserEmail;
use Auth;
use DB;
use PDF;
use Mail;
class BackendController extends Controller
{ 
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function new_semester()
    {
        if(Auth::user()->role_id == 1){
            $semesters = Semester::orderBy('id','desc')->get();
            return view('backend.new_semester', compact('semesters'));
        }else{
            return redirect()->route('home');
        }
            
    }

    public function store_semester(Request $request)
    {
        try {
            $data_insert = Semester::create([
                'sem_name'        => $request->sem_name,
                'sem_year'        => $request->sem_year,
                'batch'        => $request->batch,
                'sem_start'        => $request->sem_start,
                'sem_end'        => $request->sem_end,
                'sem_status'        => $request->sem_status,
                'created_by'        => Auth::user()->id,
            ]);
            
            return redirect('/new-semester')->with('success', "Semester Added Successfully");
        }
        catch(\Exception $e) {
          return redirect()->route('home')->with('fail', "Course Add Failed"); 
        }
    }

    public function edit_semester($id)
    {
        if(Auth::user()->role_id == 1){
            $semesters = Semester::find($id);
            return view('backend.edit_semester', compact('semesters','id'));
        }else{
            return redirect()->route('home');
        }
            
    }

    public function update_semester(Request $request, $id)
    {
        try{
            $data = Semester::find($id);
            $data->sem_name = $request->sem_name;
            $data->sem_year = $request->sem_year;
            $data->batch = $request->batch;
            $data->sem_start = $request->sem_start;
            $data->sem_end = $request->sem_end;
            $data->is_enable_teaching_evaluation = $request->is_enable_teaching_evaluation;
            $data->sem_status = $request->sem_status;
            $data->updated_by = Auth::user()->id;
            $data-> save();
            return redirect('/new-semester')->with('success', "Semester updated Successfully");
        }
        
        catch(\Exception $e){
            return redirect()->route('update.semester', $id)->with('fail', "Semester updated Failed");
        }
    }

    
    public function new_syllabus(){
        if(Auth::user()->role_id == 1){
            $syllabuses = Syllabus::all();
            return view('backend.new_syllabus', compact('syllabuses'));
        }else{
            return redirect()->route('home');
        }
    }
    public function store_syllabus(Request $request)
    {
        try {
            $data_insert = Syllabus::create([
                'syl_name'        => $request->syl_name,
                'syl_start'        => $request->syl_start,
                'syl_end'        => $request->syl_end,
                'syl_status'        => $request->syl_status,
                'created_by'        => Auth::user()->id,
            ]);
            
            return redirect('/new-syllabus')->with('success', "Syllabus Added Successfully");
        }
        catch(\Exception $e) {
            return redirect()->route('home')->with('fail', "Syllabus Add Failed"); 
        }
    }

    public function edit_syllabus($id)
    {
        if(Auth::user()->role_id == 1){
            $syllabuses = Syllabus::find($id);
            return view('backend.edit_syllabus', compact('syllabuses','id'));
        }else{
            return redirect()->route('home');
        }
            
    }

    public function update_syllabus(Request $request, $id)
    {
        try{
            $data = Syllabus::find($id);
            $data->syl_name = $request->syl_name;
            $data->syl_start = $request->syl_start;
            $data->syl_end = $request->syl_end;
            $data->syl_status = $request->syl_status;
            $data->updated_by = Auth::user()->id;
            $data-> save();
            return redirect('/new-syllabus')->with('success', "Syllabus updated Successfully");
        }
        
        catch(\Exception $e){
            return redirect()->route('update.syllabus', $id)->with('fail', "Syllabus updated Failed");
        }
    }

    public function new_fees(){
        if(Auth::user()->role_id == 1){
            $fees = Fee::all();
            return view('backend.new_fees',compact('fees'));
        }else{
            return redirect()->route('home');
        }
    }
    public function store_fees(Request $request)
    {
        try {
            Fee::create([
                'f_title'        => $request->f_title,
                'f_amount'       => $request->f_amount,
                'f_paytime'      => $request->f_paytime,
                'f_status'       => $request->f_status,
                'created_by'        => Auth::user()->id,
            ]);
            return redirect('/new-fees')->with('success', "Fees Added Successfully");
        }
        catch(\Exception $e) {
          return redirect()->route('home')->with('fail', "Course Add Failed"); 
        }
    }
    public function edit_fees($id){
        if(Auth::user()->role_id == 1){
            $fees = Fee::find($id);
            return view('backend.edit_fees',compact('fees','id'));
        }else{
            return redirect()->route('home');
        }
    }
    public function update_fees(Request $request, $id)
    {
        try{
            
            $data = Fee::find($id);
            $data->f_title = $request->f_title;
            $data->f_amount = $request->f_amount;
            $data->f_paytime = $request->f_paytime;
            $data->f_status = $request->f_status;
            $data->updated_by = Auth::user()->id;
            $data-> save();
            return redirect('/new-fees')->with('success', "Fees updated Successfully");
        }
        
        catch(\Exception $e){
            return redirect()->route('update.fees', $id)->with('fail', "Fees updated Failed");
        }
    }

    public function new_payment(){
        if(Auth::user()->role_id == 1){
            $semesters = Semester::orderBy('id','desc')->get();
            return view('backend.student_search', compact('semesters'));
        }else{
            return redirect()->route('home');
        }
    }
    public function student_payment(Request $request){
        $data = Student::get();
        if( $request->sem_id){
            $data = $data->where('sem_id', '=', $request->sem_id);
        }
        $semesters = Semester::all();
        return view('backend.student_search_semester', compact('data','semesters'));
    }

    // public function show_payment($st_id)
    // {
    //     if(Auth::user()->role_id == 1){
    //         $transactions = Transaction::where('st_id',$st_id)->orderBy('tr_status')->get();
    //         $fee = Fee::where('id', 7)->first();
    //         //dd($transactions);
    //         $semesters_fees = Transaction::where('st_id', $st_id)->where('f_id', 7)->get();
    //         //$s = Transaction::where('st_id', $st_id)->where('f_id', 4)->first();
    //         //dd($s);
    //         $semesters = Semester::where('sem_status', 'Current')->select(DB::raw("CONCAT(sem_name,' ',sem_year) as sem"))->first();
    //         //dd($semesters->sem);
    //         if($semesters != NULL){
    //         $x = Transaction::join('students', 'transactions.st_id', '=', 'students.id')
    //                     ->select('transactions.*')
    //                     ->where('transactions.st_id', '=', $st_id)
    //                     ->where('transactions.f_id','=', $fee->id)
    //                     ->where('transactions.tr_description', '=', $semesters->sem)
    //                     ->first();
    //         //dd($x);
    //         }else{
    //             $x = 0;
    //         }        
    //         return view('backend.show_payment',compact('transactions','st_id','semesters_fees','semesters','fee','x'));
    //     }else{
    //         return redirect()->route('home');
    //     }
    // }
    // public function show_payment($st_id)
    // {
    //     if(Auth::user()->role_id == 1){
    //         $transactions = Transaction::where('st_id',$st_id)->orderBy('tr_status')->get();

    //         $payment_scheme_id = Student::where('id', $st_id)->first();
            
    //         $fee = Fee::where('id', 7)->where('payment_scheme_id', $payment_scheme_id->semester->payment_scheme_id)->select('id')->first();
          
    //         $semesters_fees = Transaction::where('st_id', $st_id)->where('f_id', 7)->get();

    //         $admission = Transaction::where('st_id', $st_id)->whereIn('f_id', [1,2,3,4,5])->get();
    //         $admission_pay = Transaction::where('st_id', $st_id)->whereIn('f_id', [1,2,3,4,5])->select(DB::raw("SUM(tr_payble)
    //         as payble"))->first();
            
    //         $transaction_id = Transaction::where('st_id', $st_id)->whereIn('f_id', [1,2,3,4,5])->select('id')->get();
    //         $paid_amount = Payment::whereIn('tr_id', $transaction_id)->select(DB::raw("SUM(pay_amount)
    //         as paid"), "pay_date")->first();
            
    //         $semesters = Semester::where('sem_status', 'Current')->select(DB::raw("CONCAT(sem_name,' ',sem_year) as sem"))->first();
    //         //dd($paid_amount);
            
    //         $sem = Semester::join('offers', 'semesters.id', '=', 'offers.sem_id')
    //                         ->join('enrolls', 'offers.id','=', 'enrolls.o_id')
    //                         ->join('students', 'enrolls.st_id', '=', 'students.id')
    //                         ->select('semesters.*')
    //                         ->where('enrolls.st_id', $st_id)
    //                         ->groupBy('semesters.id')
    //                         ->get();
    //         //dd($sem);s
    //         if($semesters != NULL){
    //         $x = Transaction::join('students', 'transactions.st_id', '=', 'students.id')
    //                     ->select('transactions.*')
    //                     ->where('transactions.st_id', '=', $st_id)
    //                     ->where('transactions.f_id','=', $fee->id)
    //                     ->where('transactions.tr_description', '=', $semesters->sem)
    //                     ->first();
    //         //dd($x);
    //         }else{
    //             $x = 0;
    //         }        
    //         return view('backend.show_payment1',compact('transactions','sem','admission','admission_pay','transaction_id','paid_amount','st_id','semesters_fees','semesters','fee','x'));
    //     }else{
    //         return redirect()->route('home');
    //     }
    // }
    public function show_payment_detail($st_id)
    {
        if(Auth::user()->role_id == 1){
            $transactions = Transaction::where('st_id',$st_id)->orderBy('tr_status')->get();
            $fee = Fee::where('id', 6)->first();
            //dd($transactions);
            $semesters_fees = Transaction::where('st_id', $st_id)->where('f_id', 6)->get();
            //$s = Transaction::where('st_id', $st_id)->where('f_id', 4)->first();
            //dd($s);
            $semesters = Semester::where('sem_status', 'Current')->select(DB::raw("CONCAT(sem_name,' ',sem_year) as sem"))->first();
            //dd($semesters->sem);
            if($semesters != NULL){
            $x = Transaction::join('students', 'transactions.st_id', '=', 'students.id')
                        ->select('transactions.*')
                        ->where('transactions.st_id', '=', $st_id)
                        ->where('transactions.f_id','=', $fee->id)
                        ->where('transactions.tr_description', '=', $semesters->sem)
                        ->first();
            //dd($x);
            }else{
                $x = 0;
            }        
            return view('backend.show_payment',compact('transactions','st_id','semesters_fees','semesters','fee','x'));
        }else{
            return redirect()->route('home');
        }
    }
    public function store_admission_payment(Request $request, $st_id)
    {
        try {
            $st_rolls = Student::where('id', $st_id)->first();
            $admission = Transaction::where('st_id', $st_id)->whereIn('f_id', [1,2,3,4,5])->get();
            foreach($admission as $key=>$value){
                $fe = [
                    'tr_id'       => $value->id,
                    'st_id'       => $value->st_id,
                    'st_roll'       => $st_rolls->st_roll,
                    'received_by'        => $request->received_by,
                    'pay_amount'        => $value->tr_payble,
                    'pay_mode'     => 'Bank',
                    'pay_date'     =>$request->pay_date,
                    'scroll_no'     =>$request->scroll_no,
                    'created_by'        => Auth::user()->id,
                    'updated_by'        => Auth::user()->id,
                    'created_at'        => now(),
                    'updated_at'        => now(),
                ];
                $payment = Payment::insert($fe);
            }
            $data = Transaction::where('st_id', $st_id)->whereIn('f_id', [1,2,3,4,5])
                    ->update(["tr_status" => "Paid",
                            "updated_by" => Auth::user()->id,
                        ]);
           
            return redirect()->route('show.payment',$request->st_id)->with('success', "Enrollment Added Successfully");
        }
        catch(\Exception $e) {
          return redirect()->route('show.payment',$request->st_id)->with('fail', "Course Add Failed"); 
        }
    }
    public function store_semester_payment(Request $request, $st_id)
    {
        try {
            $st_rolls = Student::where('id', $st_id)->first();
            $semester = Transaction::where('st_id', $st_id)->where('sem_id', $request->sem_id)->whereNotIn('f_id', [1,2,3,4,5,6,9])->get();
            //dd($semester);
            foreach($semester as $key=>$value){
                $fe = [
                    'tr_id'       => $value->id,
                    'st_id'       => $value->st_id,
                    'st_roll'       => $st_rolls->st_roll,
                    'received_by'        => $request->received_by,
                    'pay_amount'        => $value->tr_payble,
                    'pay_mode'     => 'Bank',
                    'pay_date'     =>$request->pay_date,
                    'scroll_no'     =>$request->scroll_no,
                    'created_by'        => Auth::user()->id,
                    'updated_by'        => Auth::user()->id,
                    'created_at'        => now(),
                    'updated_at'        => now(),
                ];
                $payment = Payment::insert($fe);
            }
            $data = Transaction::where('st_id', $st_id)->where('sem_id', $request->sem_id)->whereNotIn('f_id', [1,2,3,4,5,6,9])
                    ->update(["tr_status" => "Paid", 
                              "updated_by" => Auth::user()->id
                            ]);
            return redirect()->route('show.payment',$request->st_id)->with('success', "Semester Fee Added Successfully");
        }
        catch(\Exception $e) {
          return redirect()->route('show.payment',$request->st_id)->with('fail', "Semester Fee added Failed"); 
        }
    }
    public function add_semester_transaction(Request $request, $st_id){
        try {
            $semester = Semester::latest('id')->first();
            $st_rolls = Student::where('id', $st_id)->first();
            Transaction::create([
                'st_id'         => $request->st_id,
                'st_roll'         => $st_rolls->st_roll,
                'sem_id'         => $semester->id,
                'f_id'          => $request->f_id,
                'tr_payble'     => $request->tr_payble,
                'tr_status'     => $request->tr_status,
                'tr_description'=> $request->tr_description,
                'created_by'=> Auth::user()->id,
            ]);
            
            return redirect()->route('add.semester.transaction',$st_id)->with('success', "Semester Payment Added Successfully");
        }
        catch(\Exception $e) {
          return redirect()->route('home')->with('fail', "Semester Payment Add Failed"); 
        }
    }
    
    public function store_payment(Request $request, $st_id){
        try {
            $payment = Payment::create([
                'tr_id'         => $request->tr_id,
                'st_id'         => $st_id,
                'st_roll'       => $request->st_roll,
                'pay_amount'    => $request->pay_amount,
                'pay_mode'     => 'Bank',
                'received_by'     => $request->received_by,
                'scroll_no'     => $request->scroll_no,
                'pay_date'     =>$request->pay_date,
                'created_by'=> Auth::user()->id,
            ]);

            $data = Transaction::where('id',$payment->tr_id)->first();
            $have_paid = Payment::where('tr_id',$data->id)->select(DB::raw("SUM(pay_amount) as paid"))->first();
            if($data->tr_payble == $have_paid->paid){
                $data->tr_status = 'Paid';
                $data-> save();
            }else{
                $data->tr_status = 'Partial';
                $data-> save();
            }            
            return redirect()->route('add.semester.transaction',$st_id)->with('success', "Payment Added Successfully");
        }
        catch(\Exception $e) {
          return redirect()->route('home')->with('fail', "Semester Payment Add Failed"); 
        }
    }
    public function payment_ledger($st_id){
        $institute = Institute::where('id',1)->first();
        $transactions = Transaction::where('st_id',$st_id)->select('id')->get();
        //dd($transactions);
        $data = Payment::whereIn('tr_id', $transactions)->get();
        //dd($data);
        $total_payble = Transaction::where('st_id', $st_id)->select(DB::raw("SUM(tr_payble)
        as payble"))->first();
        $total_paid = Payment::whereIn('tr_id', $transactions)->select(DB::raw("SUM(pay_amount)
        as paid"))->first();
        //dd($total_payble->payble);
        return PDF::loadView('backend.payment_ledger', compact('institute','data','total_payble','total_paid'))->stream('payment_ledger.pdf');
    }
    public function payment_report(){
        $semesters = Semester::all();
        return view('student.payment_report',compact('semesters'));
    }
    public function student_payment_report(Request $request){
        //$data = Transaction::get();
       
        if( $request->sem_id){
            // $data = Transaction::groupBy('st_id')->select(DB::raw("SUM(tr_payble)
            // as paid"))->get();
            $data = Transaction::join('students', 'transactions.st_id', '=', 'students.id')
                                ->where('students.sem_id', $request->sem_id)
                                ->groupBy('transactions.st_id')
                                ->select(DB::raw("SUM(tr_payble) as payble"), 'transactions.*')
                                ->get();
        }
        $semesters = Semester::all();
        if($data->count()){
            return view('student.student_payment_report', compact('data','semesters'));
        }else{
            return redirect()->back()->with('fail','No Student Found');
        }
        
    }
    public function student_payment_report_pdf(Request $request){
        $institute = Institute::where('id',1)->first();
        if( $request->sem_id){
            $data = Transaction::join('students', 'transactions.st_id', '=', 'students.id')
                                ->where('students.sem_id', $request->sem_id)
                                ->groupBy('transactions.st_id')
                                ->select(DB::raw("SUM(tr_payble) as payble"), 'transactions.*')
                                ->get();
        }
        return PDF::loadView('student.student_payment_report_pdf', compact('data','institute'))->download('payment_report.pdf');
    }
    public function date_payment_report(){

        return view('student.date_payment_report');
    }
// Date Range Search
    function fetch_data(Request $request)
    {
     if($request->ajax())
     {
      if($request->from_date != '' && $request->to_date != '')
      {
       $data = DB::table('payments')
       ->select(DB::raw("SUM(payments.pay_amount)as paid"), 'payments.received_by','payments.pay_date', 'payments.pay_mode','users.name')
       ->join('users', 'users.id', '=', 'payments.received_by')
         ->whereBetween('payments.pay_date', array($request->from_date, $request->to_date))
         ->groupBy('received_by','pay_mode','pay_date')
         ->get();
      }
      else
      {
        $data = DB::table('payments')
        ->select(DB::raw("SUM(payments.pay_amount)as paid"), 'payments.received_by','payments.pay_date', 'payments.pay_mode','users.name')
        ->join('users', 'users.id', '=', 'payments.received_by')
        ->groupBy('received_by','pay_mode','pay_date')
        ->orderBy('pay_date', 'desc')->get();
       //dd($data);
      }
      return json_encode($data);
     }
    }
    public function individual_payment_report(){
        return view('backend.individual_payment_report');
    }
    public function generate_payment_report(Request $request)
    {
        $start = $request->start_date;
        $end = $request->end_date;
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);
        
        if($request->type == 1){
            $report_head = 'Admission Fee';
            $payments = Payment::join('transactions', 'payments.tr_id', '=', 'transactions.id')
                                ->join('fees', 'transactions.f_id', '=', 'fees.id')
                                ->select('payments.*', DB::raw('(SELECT SUM(p.pay_amount) FROM payments p WHERE p.st_id = payments.st_id AND p.pay_date = payments.pay_date) AS total_amount'))
                                ->whereBetween('payments.pay_date', [$request->start_date, $request->end_date])
                                ->where('fees.f_paytime', 'One time at Admission')
                                ->groupBy('payments.st_id', 'payments.pay_date')
                                ->orderBy('payments.pay_date','desc')
                                ->get();
        }else{
            $report_head = 'Semester Fee';
            $payments =  Payment::leftJoin('transactions', 'payments.tr_id', '=', 'transactions.id')
                                ->leftJoin('fees', 'transactions.f_id', '=', 'fees.id')
                                ->select(
                                    'payments.*',
                                    DB::raw('(SELECT SUM(p.pay_amount) FROM payments p WHERE p.st_id = payments.st_id AND p.pay_date = payments.pay_date) AS total_amount') // Aggregated column
                                )
                                ->whereBetween('payments.pay_date', [$request->start_date, $request->end_date])
                                ->whereIn('fees.f_paytime', ['Each Semester', 'Per Course'])
                                ->distinct('payments.tr_id')
                                ->groupBy('payments.st_id', 'payments.pay_date')
                                ->orderBy('payments.pay_date', 'desc')
                                ->get();
        }
        return PDF::loadView('backend.generate_payment_report', compact('payments','start','end','report_head'))->setPaper('a4', 'landscape')->stream($start.'_to_'.$end.'.pdf');
    }

    public function notify(){
        $semesters = Semester::all();
        return view('backend.notify_student_search', compact('semesters'));
    }

    public function send_message(Request $request){
        $data = Student::get();
        if( $request->sem_id){
            $data = $data->where('sem_id', '=', $request->sem_id);
        }
        $semesters = Semester::all();
        
        if($data->count()){
            return view('backend.send_message',compact('data','semesters'));
        }else{
            return redirect()->back()->with('fail', "No Student Found");
        }
    }

    public function store_send_message(Request $request){
        try {
            foreach($request->st_id as $key=>$value) {
            
                $insert = [
                    'st_id' => $request->st_id[$key],
                    'receiver_email' => $request->receiver_email[$key],
                    'receiver_id' => $request->receiver_id[$key],
                    'sender_id' => $request->sender_id[$key],
                    'created_at' => $request->created_at[$key],
                    'updated_at' => $request->updated_at[$key],
                    'message_body' => $request->message_body,
                    'message_subject' => $request->message_subject,
                ];
                DB::table('messages')->insert($insert);
            }    
            $users = Student::whereIn('id', $request->st_id)->get();
            $body = [
                'message_body' => $request->input('message_body'),
                'message_subject' => $request->input('message_subject')
            ];
            foreach ($users as $key => $user) {
                Mail::to($user->user->email)->send(new UserEmail($user, $body));
    
            }
            
            return redirect()->back()->with('success', "Message Send Successfully");
        }
        catch(\Exception $e) {
          return redirect()->route('home')->with('fail', "Course Add Failed"); 
        }
    } 

    public function student_result(){
        $student = Student::where('user_id', Auth::user()->id)->first();
        //dd($student->id);
        $semester = Enroll::join('offers', 'offers.id','=', 'enrolls.o_id')
                          ->join('semesters', 'semesters.id','=', 'offers.sem_id')
                          ->select('semesters.*')
                          ->where('enrolls.st_id', $student->id)
                        //   ->where('offers.final_ap', 1)
                          ->groupBy('semesters.id')
                          ->get();
       return view('student.student_result', compact('semester','student'));

    }
    public function completed_student(){
        if(Auth::user()->role_id == 1){
            $institute = Institute::where('id',1)->first();
            // $project_passed = Enroll::where('o_id', 84)->where('en_status', 'pass')->select('o_id')->get();
            // dd($project_passed);
            // $project_passed = Enroll::join('offers', 'offers.id', '=', 'enrolls.o_id')
            //                     ->join('courses', 'courses.id', '=', 'offers.c_id')
            //                     ->select('enrolls.o_id as offer')
            //                     ->where('offers.c_id','=', 35)
            //                     ->where('enrolls.en_status','=', 'pass')
            //                     ->groupBy('offer')
            //                     ->get()
            //                     ->pluck('offer')
            //                     ->toArray();
            //dd($project_passed);
    
            // $students = Student::join('enrolls', 'enrolls.st_id','=', 'students.id')
            //             ->join('offers', 'offers.id', '=', 'enrolls.o_id')
            //             ->join('courses', 'courses.id', '=', 'offers.c_id')
            //             ->select('students.*')
            //             ->where('enrolls.en_status','=', 'pass')
            //             ->where('enrolls.o_id', '=', 84)
            //             ->groupBy('students.id')
            //             ->having(DB::raw("SUM(courses.c_credit)"), '>=', 36)
            //             ->get();
            // DB::enableQueryLog();
            $major_course = Course::where('course_type_id', 1)->select('id')->get();
            //dd($major_course);
            $students = Student::join('enrolls', 'enrolls.st_id','=', 'students.id')
                        ->join('offers', 'offers.id', '=', 'enrolls.o_id')
                        ->join('courses', 'courses.id', '=', 'offers.c_id')
                        ->select('students.*', DB::raw("SUM(courses.c_credit) as completed_credit"))
                        ->whereIn('offers.c_id', $major_course) // Filter only major courses
                        ->where('enrolls.en_status','=', 'pass') // Filter only passed courses
                        ->groupBy('students.id')
                        ->havingRaw('COUNT(DISTINCT courses.id) = ?', [count($major_course)])
                        ->get();

    // dd($students);
            return view('backend.completed_student', compact('students','institute'));
        }
    }
    
    public function certificate_generate(Request $request){
        try{

            $major_course = Course::where('course_type_id', 1)->select('id')->get();
            $students = Student::join('enrolls', 'enrolls.st_id','=', 'students.id')
                ->join('offers', 'offers.id', '=', 'enrolls.o_id')
                ->join('courses', 'courses.id', '=', 'offers.c_id')
                ->select('students.*', DB::raw("SUM(courses.c_credit) as completed_credit"))
                ->whereIn('offers.c_id', $major_course) // Filter only major courses
                ->where('enrolls.en_status','=', 'pass') // Filter only passed courses
                ->groupBy('students.id')
                ->havingRaw('COUNT(DISTINCT courses.id) = ?', [count($major_course)])
                ->get();
                
            if($students->count() > 0){
                foreach($students as $data){
                    if($data->completed_credit >= 21){
                        $non_major_courses = Course::whereIn('course_type_id', [2,3])->pluck('id')->toArray();
                        $completed_non_major_credits = Student::join('enrolls', 'enrolls.st_id', '=', 'students.id')
                        ->join('offers', 'offers.id', '=', 'enrolls.o_id')
                        ->join('courses', 'courses.id', '=', 'offers.c_id')
                        ->select('students.*', DB::raw("SUM(courses.c_credit) as nm_completed_credit"))
                        ->whereIn('offers.c_id', $non_major_courses) // Filter non-major courses
                        ->where('enrolls.en_status', '=', 'pass') // Filter only passed courses
                        ->where('students.id', $data->id)
                        ->first();
                        if($completed_non_major_credits->nm_completed_credit >= 15){
                            $nc_course = Course::where('course_type_id', 3)->select('id')->get();
                            $enrolls = Enroll::join('students', 'students.id','=', 'enrolls.st_id')
                                ->join('offers', 'offers.id', '=', 'enrolls.o_id')
                                ->join('courses', 'courses.id', '=', 'offers.c_id')
                                ->select('enrolls.*')
                                ->where('enrolls.en_status','=', 'pass')
                                ->where('enrolls.st_id', '=', $data->id)
                                ->orderBy('enrolls.id', 'desc')
                                ->first();
                            $total_point = Enroll::join('offers', 'offers.id','=', 'enrolls.o_id')
                                        ->join('courses', 'courses.id','=', 'offers.c_id')
                                        ->select(DB::raw("SUM(enrolls.grade_point) as point"))
                                        ->where('enrolls.en_status', '=', 'pass')
                                        ->where('enrolls.st_id', '=', $data->id)
                                        ->whereNotIn('offers.c_id', $nc_course)
                                        ->first();
                            $course_count = Enroll::join('offers', 'offers.id','=', 'enrolls.o_id')
                                        ->join('courses', 'courses.id','=', 'offers.c_id')
                                        ->select('enrolls.*')
                                        ->where('enrolls.en_status', '=', 'pass')
                                        ->where('enrolls.st_id', '=', $data->id)
                                        ->whereNotIn('offers.c_id', $nc_course)
                                        ->get();
                                
                            $data->st_status = 'Completed';
                            $data->completed_semester = $enrolls->offer->sem_id;
                            $data->updated_by = Auth::user()->id;
                            $data->cgpa = number_format($total_point->point/$course_count->count(), 2);
                            $data-> save();
                        }
                    }
                }
                return redirect()->route('completed.student')->with('success', "Certificate Generate Successfully");
            }else{
                return redirect()->route('completed.student')->with('fail', "No New Student Found");
            }
        }
        
        catch(\Exception $e){
            return redirect()->route('completed.student')->with('fail', "Certificate Generate Failed");
        }
    }
    public function certificate_generate1(Request $request){
        try{
            $students = Student::join('enrolls', 'enrolls.st_id','=', 'students.id')
                                ->join('offers', 'offers.id', '=', 'enrolls.o_id')
                                ->join('courses', 'courses.id', '=', 'offers.c_id')
                                ->select('students.*')
                                ->where('enrolls.en_status','=', 'pass')
                                ->groupBy('students.id')
                                ->having(DB::raw("SUM(courses.c_credit)"), '>=', 36)
                                ->get();

            if($students->count() > 0){
                foreach($students as $data){
                    $enrolls = Enroll::join('students', 'students.id','=', 'enrolls.st_id')
                                ->join('offers', 'offers.id', '=', 'enrolls.o_id')
                                ->join('courses', 'courses.id', '=', 'offers.c_id')
                                ->select('enrolls.*')
                                ->where('enrolls.en_status','=', 'pass')
                                ->where('enrolls.st_id', '=', $data->id)
                                ->orderBy('enrolls.id', 'desc')
                                ->first();
                    $total_point = Enroll::join('offers', 'offers.id','=', 'enrolls.o_id')
                                ->join('courses', 'courses.id','=', 'offers.c_id')
                                ->select(DB::raw("SUM(enrolls.grade_point) as point"))
                                ->where('enrolls.en_status', '=', 'pass')
                                ->where('enrolls.st_id', '=', $data->id)
                                ->whereNotIn('courses.id', [1])
                                ->first();

                    $course_count = Enroll::join('offers', 'offers.id','=', 'enrolls.o_id')
                                ->join('courses', 'courses.id','=', 'offers.c_id')
                                ->select('enrolls.*')
                                ->where('enrolls.en_status', '=', 'pass')
                                ->where('enrolls.st_id', '=', $data->id)
                                ->whereNotIn('courses.id', [1])
                                ->get();
                                
                    $data->st_status = 'Completed';
                    $data->completed_semester = $enrolls->offer->sem_id;
                    $data->cgpa = number_format($total_point->point/$course_count->count(), 2);
                    $data-> save();
                }
            
            
                return redirect()->route('completed.student')->with('success', "Certificate Generate Successfully");
            }else{
                return redirect()->route('completed.student')->with('fail', "No New Student Found");
            }
        }
        
        catch(\Exception $e){
            return redirect()->route('completed.student')->with('fail', "Certificate Generate Failed");
        }
    }
    public function marksheet($st_id){
        if(Auth::user()->role_id == 1){
            $institute = Institute::where('id',1)->first();
            $student = Student::where('id', $st_id)->first();
            $courses = Enroll::join('offers', 'offers.id', '=', 'enrolls.o_id')
                             ->join('courses', 'courses.id', '=', 'offers.c_id')
                             ->select('enrolls.*')
                             ->where('enrolls.en_status','=', 'pass')
                             ->where('enrolls.st_id', $st_id)
                             ->whereNotIn('courses.id', [1])
                             ->orderBy('offers.sem_id')
                             ->orderBy('courses.id')
                             ->get();
            $nc_course = Enroll::join('offers', 'offers.id', '=', 'enrolls.o_id')
                                    ->join('courses', 'courses.id', '=', 'offers.c_id')
                                    ->select('enrolls.*')
                                    ->where('enrolls.en_status','=', 'pass')
                                    ->where('enrolls.st_id', $st_id)
                                    ->where('courses.id', 1)
                                    ->first();
            //return view('backend.marksheet', compact('courses','student','st_id')); ->setPaper('a4', 'landscape')
            return PDF::loadView('backend.marksheet', compact('courses','student','institute','st_id','nc_course'))->stream($student->st_roll.'_tabulation_sheet.pdf');
        }
    }

    public function semester_result(){
        if(Auth::user()->role_id == 1){
            $semesters = Semester::orderBy('id','desc')->get();
            return view('backend.semester_result', compact('semesters'));
        }else{
            return redirect()->route('home');
        }
    }
    public function semester_result_pdf(Request $request){
        //$data = Student::get();
        if( $request->sem_id){
            // $data = $data->where('sem_id', '=', $request->sem_id);
            $data = Enroll::join('offers', 'offers.id', '=', 'enrolls.o_id')
                    ->select('enrolls.*')
                    ->where('offers.sem_id','=', $request->sem_id)
                    ->orderBy('enrolls.st_roll')
                    ->get();
        }
        return PDF::loadView('backend.semester_result_pdf', compact('data'))
                ->setPaper('a4')
                ->download($data->first()->offer->semester->sem_name.'-'.$data->first()->offer->semester->sem_year.'.pdf');
    }

    //Semester Report
    public function semester_report(){
        $semesters = Semester::orderBy('id','desc')->get();
        return view('backend.semester_report_search', compact('semesters'));
    }

    public function semester_report_search(Request $request){
        $data = Student::get();
        if($request->sem_id){
            $data = $data->where('completed_semester', '=', $request->sem_id);
            // $students = Student::join('enrolls', 'enrolls.st_id','=', 'students.id')
            //                     ->join('offers', 'offers.id', '=', 'enrolls.o_id')
            //                     ->join('courses', 'courses.id', '=', 'offers.c_id')
            //                     ->select('enrolls.*')
            //                     ->where('enrolls.en_status','=', 'pass')
            //                     ->where('offers.sem_id','=', $request->sem_id)
            //                     ->groupBy('enrolls.st_id')
            //                     ->having(DB::raw("SUM(courses.c_credit)"), '=', 12)
            //                     ->get();
        }
        
        return view('student.semester_report_search_student', compact('data'));
    }
    public function final_result(){
        $semesters = Semester::orderBy('id','desc')->get();
        return view('report.final_result', compact('semesters'));
    }
    public function final_result_pdf(Request $request){
        $institute = Institute::where('id',1)->first();
        $data = Student::get();
        if($request->completed_semester){
            $data = $data->where('completed_semester', '=', $request->completed_semester);
        }
        return PDF::loadView('report.final_result_pdf', compact('institute','data'))->download('final_result.pdf');
    }
    public function final_result_payment_pdf(Request $request){
        $institute = Institute::where('id',1)->first();
        $data = Student::get();
        if($request->completed_semester){
            $filteredData  = $data->where('completed_semester', '=', $request->completed_semester);
            $students = [];
            foreach($filteredData as $st){
                $payble_amount = Transaction::where('st_id', $st->id)
                ->select(DB::raw("SUM(tr_payble) as payble"))
                ->pluck('payble') // Use pluck directly for a single value
                ->first();
                $paid_amount = Payment::where('st_id', $st->id)
                    ->select(DB::raw("SUM(pay_amount) as paid"))
                    ->pluck('paid')
                    ->first();
                if ($payble_amount !== null && $paid_amount !== null && $payble_amount == $paid_amount) {
                    $students[] = $st;
                }
            }
        }
        return PDF::loadView('report.final_result_payment_pdf', compact('institute','students'))->download('final_result_payment.pdf');
    }
    public function final_result_due_pdf(Request $request){
        $institute = Institute::where('id',1)->first();
        $data = Student::get();
        if($request->completed_semester){
            $filteredData  = $data->where('completed_semester', '=', $request->completed_semester);
            $students = [];
            foreach($filteredData as $st){
                $payble_amount = Transaction::where('st_id', $st->id)
                ->select(DB::raw("SUM(tr_payble) as payble"))
                ->pluck('payble') // Use pluck directly for a single value
                ->first();
                $paid_amount = Payment::where('st_id', $st->id)
                    ->select(DB::raw("SUM(pay_amount) as paid"))
                    ->pluck('paid')
                    ->first();
                if ($payble_amount !== null && $paid_amount !== null && $payble_amount > $paid_amount) {
                    $students[] = $st;
                }
            }
        }
        return PDF::loadView('report.final_result_due_pdf', compact('institute','students'))->download('final_result_due.pdf');
    }
    
}