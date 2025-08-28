<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Course;
use App\Models\Enroll;
use App\Models\Transaction;
use App\Models\Semester;
use App\Models\Offer;
use Auth;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        if(Auth::user()->role_id == 1){
            \LogActivity::addToLog('Admin Dashboard');
            $student_count = Student::count();
            $teacher_count = Teacher::count();
            $course_count = Course::count();
            $admin_count = User::where('role_id', 1)->where('id', '!=', 1)->count();
            return view('home.index', compact('student_count','teacher_count','course_count','admin_count'));
        }elseif(Auth::user()->role_id == 2){
            \LogActivity::addToLog('Teacher Dashboard');
            $teacher = Teacher::where('user_id', Auth::user()->id)->first();
            $semester = Semester::latest('id')->first();
            $offers = Offer::where('o_status',1)
                ->where('sem_id',$semester->id)
                ->where('t_id',$teacher->id)
                ->orderby('o_time','asc')->get();
            return view('home.teacher',compact('offers'));
        }
        else{
            \LogActivity::addToLog('Student Dashboard');
            $student = Student::where('user_id', Auth::user()->id)->first();
            $enrolls = Enroll::where('st_id', $student->id)->get();
            $enroll_id = Enroll::where('st_id', $student->id)->select('o_id')->get();
            //dd($enroll_id);
            $transactions = Transaction::where('st_id', $student->id)->get();
            //$results = Enroll::where('st_id', $student->id)->get();
            $results = Enroll::join('offers', 'enrolls.o_id', '=', 'offers.id')
                        ->select('enrolls.*')
                        ->whereIn('offers.id', $enroll_id)
                        ->where('enrolls.st_id', $student->id)
                        ->get();
            //dd($results);
            $cgpa = Enroll::join('offers', 'enrolls.o_id', '=', 'offers.id')
                    ->select('enrolls.*')
                    ->whereIn('offers.id', $enroll_id)
                    ->where('enrolls.st_id', $student->id)
                    ->where('offers.final_ap', 1)
                    //->sum('enrolls.grade_point');
                    ->get();
            $total = 0;
            foreach($cgpa as $v){
            $total += $v->grade_point * $v->offer->course->c_credit;
            }
         
            $credit = Offer::join('courses', 'offers.c_id', '=', 'courses.id')
                    ->select('courses.c_credit')
                    ->whereIn('offers.id', $enroll_id)
                    ->where('offers.final_ap', 1)
                    ->sum('courses.c_credit');
           //dd($credit);
            return view('home.student',compact('student','enrolls','transactions','results','total', 'credit'));
        }
        
    }
    public function myTestAddToLog(){
        \LogActivity::addToLog('My Testing Add To Log.');
        dd('log insert successfully.');
    }
}