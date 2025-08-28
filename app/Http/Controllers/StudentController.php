<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Student;
use App\Models\Semester;
use App\Models\Transaction;
use App\Models\Fee;
use App\Models\Enroll;
use App\Models\Offer;
use App\Models\Payment;
use App\Models\Institute;
use App\Models\Hall;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use DB;
use Auth;
use PDF;
class StudentController extends Controller
{
    public function __construct(){
        $this->middleware('auth');
    }
    // Add Student Form
    public function add_student()
    {
        if(Auth::user()->role_id == 1){
            $semesters = Semester::orderBy('id','DESC')->get();
            $halls = Hall::all();
            return view('student.add_student',compact('semesters','halls'));
        }else{
            return redirect()->route('home');
        }
    }
    public function store_student(Request $request){
        try {
            if (request()->hasFile('picture')) {
                $image = request()->picture;
                $time = time();
                $image_name_pp = $time . '_pp.' . $image->getClientOriginalExtension();
                //set directory image_name
                $dir = 'profile_picture/';
                //move file
                $image->move($dir, $image_name_pp);
                //$request->pp_image = $image_name_pp;
                $data['picture'] = $image_name_pp;
            }
            $data_insert = User::create([
                    'name'    => $request->name,
                    'email'   => $request->email,
                    'role_id'        => $request->role_id,
                    'picture'        => $data['picture'],
                    'password' => Hash::make($request['password']),
                ]);
            
            $student = Student::create([
                'user_id'  => $data_insert->id, 
                'st_roll'  => $request->st_roll,
                'reg_no'   => $request->reg_no,
                'st_mobile'=> $request->st_mobile,
                'sem_id'   => $request->sem_id,
                'st_gender'=> $request->st_gender,
                'st_mobile'=> $request->st_mobile,
                'hall_id'  => $request->hall_id,
                'father_name'  => $request->father_name,
                'mother_name'  => $request->mother_name,
                'st_status'=> $request->st_status
            ]);

            $pay_scheme = $student->semester->payment_scheme_id;
            
            $fees = Fee::where('f_paytime','One time at Admission')->where('payment_scheme_id', $pay_scheme)->get();
            
            foreach($fees as $key=>$value){
                $fe = [
                    'st_id'       => $student->id,
                    'st_roll'     => $student->st_roll,
                    'sem_id'      => $student->sem_id,
                    'f_id'        => $value->id,
                    'tr_payble'   => $value->f_amount,
                    'tr_status'   => 'Due',
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ];
                Transaction::insert($fe);
            }

            return redirect()->route('add.student')->with('success', "Student Added Successfully");
            
          }

          catch(\Exception $e) {
            return redirect()->route('home')->with('fail', "Student Add Failed"); 
          }
    }
    public function student_lists(){
        $students = Student::all();
        return view('student.list',compact('students'));
    }
    public function student_search(){
        $semesters = Semester::orderBy('id','desc')->get();
        return view('student.student_search', compact('semesters'));
    }
    public function student_search_semester(Request $request){
        $data = Student::get();


        if( $request->sem_id){
            $data = $data->where('sem_id', '=', $request->sem_id);
        }
        $semesters = Semester::all();
        //dd($data);
        $batch = Semester::where('id',$request->sem_id)->first();
        return view('student.student_search_semester', compact('data','semesters','batch'));
    }
    public function student_detail($id)
    {
        $student = Student::find($id);
        //dd($student);
        $enrolls = Enroll::where('st_id', $id)->get();
        $transactions = Transaction::where('st_id', $id)->get();
        return view('student.student_detail', compact('student','enrolls','transactions'));
    }
    public function student_update($id)
    {
        if(Auth::user()->role_id == 1){
            $student = Student::find($id);
            $semesters = Semester::all();
            $halls = Hall::all();
            return view('student.update_student', compact('student','semesters','halls'));
        }
        else{
            return redirect()->route('home');
        }
    }
    public function student_edit(Request $request, $id)
    {
        try{
            $data = Student::find($id);
            $data->reg_no = $request->reg_no;
            $data->st_gender = $request->st_gender;
            $data->st_mobile = $request->st_mobile;
            $data->sem_id = $request->sem_id;
            $data->hall_id = $request->hall_id;
            $data->father_name = $request->father_name;
            $data->mother_name = $request->mother_name;
            $data->st_status = $request->st_status;
            $data-> save();

            $student_update = User::where('id', $data->user_id)->first();
            $student_update->name = $request->name;
            //dd(request()->hasFile('picture'));
            if (request()->hasFile('picture')) {
                $image = request()->picture;
                $st_roll = $request->st_roll;
                // $id = Auth::user()->id;
                // $time = strstr($email, '@', true);
                //dd($st_roll);
                $image_name_pp = $st_roll . '.' . $image->getClientOriginalExtension();
                
                $file_path = public_path('profile_picture/'.$student_update['picture']);

                if(file_exists($file_path)) {
                    unlink($file_path);
                }
                $dir = 'profile_picture/';
                //move file
                $image->move($dir, $image_name_pp);
                $student_update->picture = $image_name_pp;
            }
            $student_update->save();
            return redirect()->back()->with('success', "Student updated Successfully");
        }
        
        catch(\Exception $e){
            return redirect()->back()->with('fail', "Student updated Failed");
        }
    }
    public function reset_password(Request $request, $id){
        try{
            $data = Student::find($id);
            $user = User::where('id', $data->user_id)->first();
            $user->password = Hash::make($request->password);
            $user->updated_by = Auth::user()->id;
            $user->save();
            return redirect()->back()->with('success', "Password Reset Successfully");
        }
        catch(\Exception $e){
            return redirect()->back()->with('fail', "Password Reset Failed");
        }
    }

    public function semester_result(){
        if(Auth::user()->role_id == 3){
            $semesters = Semester::all();
            return view('student.student_result_semester_search', compact('semesters'));
        }else{
            return redirect()->route('home');
        }
    }

    public function student_result(Request $request){
        //$data = Offer::get();
        $student = Student::where('user_id', Auth::user()->id)->first();
        if( $request->sem_id){
            $data = Enroll::join('offers', 'enrolls.o_id', '=', 'offers.id')
                    ->select('enrolls.*')
                    ->where('offers.sem_id', '=', $request->sem_id)
                    ->where('enrolls.st_id', '=', $student->id)
                    ->get();
        }
        $semesters = Semester::all();
        if($data->count()){
            return view('student.enrolled_course', compact('data'));
        }else{
            return redirect()->back()->with('fail', "This semester is not exist for you");
        }
        
    }

    public function admit_card(){
        if(Auth::user()->role_id == 3){
            $institute = Institute::where('id',1)->first();
            $student = Student::where('user_id', Auth::user()->id)->first();
            //dd($student);
            $total_payble = Transaction::where('st_id',$student->id)->whereNotIn('f_id',[1,2,3,4,5])->sum('tr_payble');
            $transac = Transaction::where('st_id',$student->id)->whereNotIn('f_id',[1,2,3,4,5])->select('id')->get();
            
            $total_due = Payment::join('transactions','payments.tr_id','=','transactions.id')
                        ->select('payments.*')
                        ->whereIn('payments.tr_id',$transac)
                        ->sum('payments.pay_amount');

            // if($total_payble == $total_due){
            //     $semester = Semester::latest('id')->first();
            //     $offer = Offer::where('sem_id', $semester->id)->select('id')->get();
            //     $data = Enroll::where('st_id',$student->id)->whereIn('o_id', $offer)->get();
            //     return PDF::loadView('student.admit_card',compact('data','semester','student'))->download('admit_card.pdf');
            // }else{
            //     return view('student.no_admit_card');
            // }
            $semester = Semester::latest('id')->first();
            $offer = Offer::where('sem_id', $semester->id)->select('id')->get();
            $data = Enroll::where('st_id',$student->id)->whereIn('o_id', $offer)->get();
            $url = url('/').'/admit-card-verification/'.$student->st_roll;
            $qrCode = QrCode::size(300)->generate($url);
            return PDF::loadView('student.admit_card',['qrCode' => $qrCode],compact('data','semester','student','institute','total_payble','total_due'))
            ->download('Admit_'.$student->st_roll.'_Semester_'.$semester->sem_name.'_'.$semester->sem_year.'.pdf');
            
        }else{
            return redirect()->route('home');
        }
    }
    public function payment_scheme(){
        if(Auth::user()->role_id == 3){
            $student = Student::where('user_id', Auth::user()->id)->first();
            $admission = Transaction::where('st_id', $student->id)->whereIn('f_id', [1,2,3,4,5])->get();
            $admission_pay = Transaction::where('st_id', $student->id)->whereIn('f_id', [1,2,3,4,5])->select(DB::raw("SUM(tr_payble)
            as payble"))->first();
            $transaction_id = Transaction::where('st_id', $student->id)->whereIn('f_id', [1,2,3,4,5])->select('id')->get();
            
            $paid_amount = Payment::where('st_id', $student->id)->whereIn('tr_id', $transaction_id)->select(DB::raw("SUM(pay_amount)
            as paid"))->first();
            
            $sem = Semester::join('offers', 'semesters.id', '=', 'offers.sem_id')
                            ->join('enrolls', 'offers.id','=', 'enrolls.o_id')
                            ->join('students', 'enrolls.st_id', '=', 'students.id')
                            ->select('semesters.*')
                            ->where('enrolls.st_id', $student->id)
                            ->groupBy('semesters.id')
                            ->get();
            
            return view('student.payment_scheme', compact('student','sem','admission','admission_pay','transaction_id','paid_amount'));
        }else{
            return redirect()->route('home');
        }
    }
    public function admin_payment_voucher($st_id){
        if(Auth::user()->role_id == 1){
            $institute = Institute::where('id',1)->first();
            $student = Student::where('id', $st_id)->first();
            $admission = Transaction::where('st_id', $st_id)->whereIn('f_id', [1,2,3,4,5])->get();
            $admission_pay = Transaction::where('st_id', $st_id)->whereIn('f_id', [1,2,3,4,5])->select(DB::raw("SUM(tr_payble)
            as payble"))->first();
            $amountInWords = $this->numberToWord($admission_pay->payble);
            $transaction_id = Transaction::where('st_id', $st_id)->whereIn('f_id', [1,2,3,4,5])->select('id')->get();
            
            $paid_amount = Payment::where('st_id', $st_id)->whereIn('tr_id', $transaction_id)->select(DB::raw("SUM(pay_amount)
            as paid"))->first();
           
            return PDF::loadView('student.admin_payment_voucher', compact('institute','student','amountInWords','admission','admission_pay','transaction_id','paid_amount'))
            ->setPaper('letter', 'landscape')
            ->download($student->st_roll.'_Intake_'.$student->semester->sem_name.'_'.$student->semester->sem_year.'.pdf');
            
        }else{
            return redirect()->route('home');
        }
    }
    public function payment_voucher(){
        if(Auth::user()->role_id == 3){
            $institute = Institute::where('id',1)->first();
            $student = Student::where('user_id', Auth::user()->id)->first();
            $admission = Transaction::where('st_id', $student->id)->whereIn('f_id', [1,2,3,4,5])->get();
            $admission_pay = Transaction::where('st_id', $student->id)->whereIn('f_id', [1,2,3,4,5])->select(DB::raw("SUM(tr_payble)
            as payble"))->first();
            $amountInWords = $this->numberToWord($admission_pay->payble);
            $transaction_id = Transaction::where('st_id', $student->id)->whereIn('f_id', [1,2,3,4,5])->select('id')->get();
            
            $paid_amount = Payment::where('st_id', $student->id)->whereIn('tr_id', $transaction_id)->select(DB::raw("SUM(pay_amount)
            as paid"))->first();
           
            return PDF::loadView('student.admission_payment_voucher', compact('institute','student','amountInWords','admission','admission_pay','transaction_id','paid_amount'))
            ->setPaper('letter', 'landscape')
            ->download($student->st_roll.'_Intake_'.$student->semester->sem_name.'_'.$student->semester->sem_year.'.pdf');
            
        }else{
            return redirect()->route('home');
        }
    }
    public function semester_payment_voucher($sem_id){
        if(Auth::user()->role_id == 3){
            $institute = Institute::where('id',1)->first();
            $student = Student::where('user_id', Auth::user()->id)->first();
            $transactions = Transaction::where('st_id', $student->id)
                            ->where('sem_id', $sem_id)
                            ->whereNotIn('f_id', [1,2,3,4,5,6])
                            ->orderBy('f_id')
                            ->get();
            $semester_pay = Transaction::where('st_id', $student->id)
                            ->where('sem_id', $sem_id)
                            ->whereNotIn('f_id', [1,2,3,4,5,6])
                            ->select(DB::raw("SUM(tr_payble) as payble"))
                            ->first();
            $amountInWords = $this->numberToWord($semester_pay->payble);
            return PDF::loadView('student.semester_payment_voucher', compact('institute','student','transactions','amountInWords','sem_id','semester_pay'))
            ->setPaper('letter', 'landscape')
            ->download($student->st_roll.'_'.$transactions->first()->semester->sem_name.'_'.$transactions->first()->semester->sem_year.'.pdf');
            
        }else{
            return redirect()->route('home');
        }
    }
    public function numberToWord($num = '')
    {
        $num    = ( string ) ( ( int ) $num );
        if( ( int ) ( $num ) && ctype_digit( $num ) )
        {
            $words  = array( );
             
            $num    = str_replace( array( ',' , ' ' ) , '' , trim( $num ) );
             
            $list1  = array('','one','two','three','four','five','six','seven',
                'eight','nine','ten','eleven','twelve','thirteen','fourteen',
                'fifteen','sixteen','seventeen','eighteen','nineteen');
             
            $list2  = array('','ten','twenty','thirty','forty','fifty','sixty',
                'seventy','eighty','ninety','hundred');
             
            $list3  = array('','thousand','million','billion','trillion',
                'quadrillion','quintillion','sextillion','septillion',
                'octillion','nonillion','decillion','undecillion',
                'duodecillion','tredecillion','quattuordecillion',
                'quindecillion','sexdecillion','septendecillion',
                'octodecillion','novemdecillion','vigintillion');
             
            $num_length = strlen( $num );
            $levels = ( int ) ( ( $num_length + 2 ) / 3 );
            $max_length = $levels * 3;
            $num    = substr( '00'.$num , -$max_length );
            $num_levels = str_split( $num , 3 );
             
            foreach( $num_levels as $num_part )
            {
                $levels--;
                $hundreds   = ( int ) ( $num_part / 100 );
                $hundreds   = ( $hundreds ? ' ' . $list1[$hundreds] . ' Hundred' . ( $hundreds == 1 ? '' : 's' ) . ' ' : '' );
                $tens       = ( int ) ( $num_part % 100 );
                $singles    = '';
                 
                if( $tens < 20 ) { $tens = ( $tens ? ' ' . $list1[$tens] . ' ' : '' ); } else { $tens = ( int ) ( $tens / 10 ); $tens = ' ' . $list2[$tens] . ' '; $singles = ( int ) ( $num_part % 10 ); $singles = ' ' . $list1[$singles] . ' '; } $words[] = $hundreds . $tens . $singles . ( ( $levels && ( int ) ( $num_part ) ) ? ' ' . $list3[$levels] . ' ' : '' ); } $commas = count( $words ); if( $commas > 1 )
            {
                $commas = $commas - 1;
            }
             
            $words  = implode( ', ' , $words );
             
            $words  = trim( str_replace( ' ,' , ',' , ucwords( $words ) )  , ', ' );
            if( $commas )
            {
                $words  = str_replace( ',' , ' and' , $words );
            }
             
            return $words;
        }
        else if( ! ( ( int ) $num ) )
        {
            return 'Zero';
        }
        return '';
    }

    public function course_enroll()
    {
        $st_id = Student::where('user_id', Auth::user()->id)->select(DB::raw('id'))->first();
        $enrollments = Enroll::where('st_id',$st_id->id)->get();
        $students = Student::where('id',$st_id->id)->first();
        $x = Enroll::join('offers', 'enrolls.o_id', '=', 'offers.id')
                    ->select('offers.c_id')
                    ->where('enrolls.st_id', $st_id->id)
                    ->whereIn('enrolls.en_status', ['pass','enroll'])
                    ->orderBy('offers.sem_id', 'DESC')
                    ->get();
        //dd($x);
        $current_semester = Semester::where('sem_status', 'Current')->first();
        $offers = Offer::where('o_status','1')
                  ->where('offers.sem_id',$current_semester->id)
                  ->where('offers.offer_close_date', '>=', date('Y-m-d'))
                  ->whereNotIn('offers.c_id',$x)
                  ->orderBy('offers.o_time')
                  ->get();
        $payment_scheme_id = $students->semester->payment_scheme_id;
        
        $fees = Fee::where('f_title', 'Tuition Fee')->where('payment_scheme_id', $payment_scheme_id)->select('f_amount')->first();
        //dd($fees);
        return view('student.course_enroll',compact('enrollments','offers','st_id','fees','students'));
    }
    
    public function store_course_enroll(Request $request){
        try {
            $st_id = Student::where('user_id', Auth::user()->id)->select(DB::raw('id'))->first();
            $st_rolls = Student::where('id', $st_id->id)->first();
            $input = $request->all();
            $enrolls = [];
            $transactions = [];
            $enrollIds = [];
            $transactionIds = [];
            if (!$request->has('o_id')) {
                return redirect()->route('store.course.enroll')->with('fail', 'Please select courses first.');
            }
            foreach($request->o_id as $key=>$value){
                $data_insert = collect([
                    'st_id'       => $request->st_id[$key],
                    'st_roll'     => $st_rolls->st_roll,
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
            $maxRows = Enroll::join('offers', 'enrolls.o_id', '=', 'offers.id')
                        ->select('enrolls.*')
                        ->where('st_id', $st_id->id)
                        ->where('offers.sem_id', $request->sem_id)
                        ->get();
              
            $count = $maxRows->count() + count($enrolls);
            // $payment_scheme_id = $st_rolls->semester->payment_scheme_id;
            // $fees = Fee::where('f_title', 'Semester Fee')->where('payment_scheme_id', $payment_scheme_id)->select('f_amount','id')->first();
            // $semester_transaction = Transaction::where('st_id', $st_id->id)
            //                         ->where('sem_id', $request->sem_id)
            //                         ->where('f_id', $fees->id)
            //                         ->get();
                                    
            // if($semester_transaction->count() < 1){
            //     $semester = Semester::latest('id')->first();
            //     $fee = Fee::where('f_title', 'Semester Fee')->where('payment_scheme_id', $payment_scheme_id)->first();
            //     Transaction::create([
            //         'st_id'         => $st_id->id,
            //         'st_roll'         => $st_rolls->st_roll,
            //         'sem_id'         => $semester->id,
            //         'f_id'          => $fee->id,
            //         'tr_payble'     => $fee->f_amount,
            //         'tr_status'     =>  'Due',
            //         'tr_description'=> $semester->sem_name.' '.$semester->sem_year,
            //         'created_by'=> Auth::user()->id,
            //     ]);
            // }
            
            if( $count <= 4){
                $en = Enroll::insert($enrolls);
                $tr = Transaction::insert($transactions);
                $test2 = Transaction::where('st_id', $st_id->id)->whereIn('tr_description',$request->tr_description)->where('sem_id', $request->sem_id)->get();
                $enrolls = Enroll::where('st_id', $st_id->id)
                            ->whereIn('o_id', $request->o_id)
                            ->get();
                foreach($enrolls as $key => $enroll){
                    $enroll->tr_id = $test2[$key]->id;
                    $enroll->save();
                }
                
                return redirect()->route('course.enroll')->with('success', "Enrollment Added Successfully");
            }else{
                return redirect()->route('course.enroll')->with('fail', "Please select maximum 4 courses in a semesrter");
            }
        }
        catch(\Exception $e) {
          return redirect()->route('home')->with('fail', "Enrollment Add Failed"); 
        }
    }

}