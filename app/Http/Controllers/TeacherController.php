<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Designation;
use App\Models\Teacher;
use App\Models\Offer;
use App\Models\Enroll;
use App\Models\Student;
use App\Models\Institute;
use App\Models\Attendance;
use Auth;
use Response;
use PDF;
use DB;
class TeacherController extends Controller
{

    public function __construct(){
        $this->middleware('auth');
    }

    public function add_teacher()
    {
        $designations = Designation::all();
        return view('teacher.add_teacher',compact('designations'));
    }

    
    public function store_teacher(Request $request)
    {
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
                    'name'        => $request->name,
                    'email'        => $request->email,
                    'role_id'        => $request->role_id,
                    'picture'        => $data['picture'],
                    'password' => Hash::make($request['password']),
                ]);
            
            Teacher::create([
                'user_id' => $data_insert->id, 
                'mobile'=> $request->mobile,
                'desig'=> $request->desig,
                'initial'=> $request->initial,
                'gender'=> $request->gender,
                'mobile'=> $request->mobile,
                'status'=> $request->status,
            ]);
            return redirect()->route('add.teacher')->with('success', "Teacher Added Successfully");
            
          }

          catch(\Exception $e) {
            // $msg = $e->getMessage();
            return redirect()->route('home')->with('fail', "Teacher Add Failed"); 
          }
    }
    


    public function teacher_lists(){
        $teachers = Teacher::with(['user', 'designation'])->orderBy('desig','asc')->get();
        return view('teacher.list',compact('teachers'));
    }

    public function update_teacher($id){
        $teacher = Teacher::find($id);
        $designations = Designation::all();
        return view('teacher.update_teacher', compact('teacher','designations','id'));
    }
    public function edit_teacher(Request $request, $id)
    {
        try{
            $data = Teacher::find($id);
            $data->desig = $request->desig;
            $data->initial = $request->initial;
            $data->gender = $request->gender;
            $data->status = $request->status;
            $data->status = $request->status;
            $data-> save();

            $teacher_update = User::where('id', $data->user_id)->first();
            $teacher_update->name = $request->name;
            if (request()->hasFile('picture')) {
                $image = request()->picture;
                $email = Auth::user()->email;
                $id = $teacher_update->id;
                $time = strstr($email, '@', true);
                
                $image_name_pp = $id . $time . '.' . $image->getClientOriginalExtension();
        
                $file_path = public_path('profile_picture/'.$teacher_update['picture']);

                if(file_exists($file_path)) {
                    unlink($file_path);
                }
                $dir = 'profile_picture/';
                //move file
                $image->move($dir, $image_name_pp);
                $teacher_update->picture = $image_name_pp;
            }
            $teacher_update-> save();
            return redirect()->back()->with('success', "Teacher updated Successfully");
        }
        
        catch(\Exception $e){
            return redirect()->back()->with('fail', "Teacher updated Failed");
        }
    }

    public function course_load(){
        if(Auth::user()->role_id == 2){
            $semesters = Offer::groupBy('sem_id')->select('sem_id')->get();
            $courses = Offer::whereIn("sem_id",$semesters)->get();
            //dd($courses);
            return view('teacher.course_load', compact('semesters','courses'));
        }else{
            return redirect()->route('home');
        }
        
    }

    public function getCourseLoad($id){
        
        if(!$id) {
            $html = '<option value="">'.'Select Course'.'</option>';
        }else {
            $html = '';
            $teacher = Teacher::where('user_id', Auth::user()->id)->first();
            $courses = Offer::where("sem_id",$id)->where('t_id', $teacher->id)->get();
            foreach ($courses as $city) {
                $html .= '<option value="'.$city->id.'">'.$city->course->c_title. ' ' .$city->course->c_no. ' '.$city->teacher->user->name. ' ' .$city->o_time.'</option>';
            }
        }
        return Response::json(['html' => $html]);
    }

    public function course_student(Request $request){
        $teacher = Teacher::where('user_id', Auth::user()->id)->select('id')->get();
        //dd($teacher);
        $incourse_marks_limit = 40;
        if(Auth::user()->role_id == 2){
            if($request->sem_id){
                $data = Enroll::join('offers', 'enrolls.o_id', '=', 'offers.id')
                        ->where('offers.sem_id', '=', $request->sem_id)
                        ->whereIn('offers.t_id', $teacher)
                        ->get();
            }
            if($request->o_id){
                $data = Enroll::join('offers', 'enrolls.o_id', '=', 'offers.id')
                        ->where('offers.id', '=', $request->o_id)
                        ->whereIn('offers.t_id', $teacher)
                        ->get();
            }
        }
        
        return view('teacher.course_student', compact('data','incourse_marks_limit'));
    }
    public function incourse_marks(Request $request, $o_id)
    {
        try{
            
            $data = Enroll::where('st_id',$request->st_id)->where('o_id',$o_id)->first();
            $data->marks_incourse = $request->marks_incourse;
            
            $data-> save();
            //dd($data);
            
            return redirect()->back()->with('success', "Marks Added");
        }
        
        catch(\Exception $e){
            return redirect()->back()->with('fail', "Marks Added Failed");
        }
    }

    public function incourse_submission(Request $request, $o_id)
    {
        try{
            
            $data = Offer::where('id',$o_id)->first();
            $data->incourse_sub = $request->incourse_sub;
            
            $data-> save();
            //dd($data);
            
            return redirect()->back()->with('success', "Marks Submitted");
        }
        
        catch(\Exception $e){
            return redirect()->back()->with('fail', "Marks Submitted Failed");
        }
    }

    public function final_submission(){
        if(Auth::user()->role_id == 2){
            $semesters = Offer::groupBy('sem_id')->select('sem_id')->get();
            $courses = Offer::whereIn("sem_id",$semesters)->get();
            //dd($courses);
            return view('teacher.final_submission', compact('semesters','courses'));
        }else{
            return redirect()->route('home');
        }
        
    }
    public function getFinalCourseLoad($id){
        
        if(!$id) {
            $html = '<option value="">'.'Select Course'.'</option>';
        }else {
            $html = '';
            $teacher = Teacher::where('user_id', Auth::user()->id)->first();
            $courses = Offer::where("sem_id",$id)->where('t_id', $teacher->id)->get();
            foreach ($courses as $city) {
                $html .= '<option value="'.$city->id.'">'.$city->course->c_title. ' ' .$city->course->c_no. ' '.$city->teacher->user->name. ' ' .$city->o_time.' ('.$city->section.')'.'</option>';
            }
        }
        return Response::json(['html' => $html]);
    }

    public function final_course_student(Request $request){
        $teacher = Teacher::where('user_id', Auth::user()->id)->select('id')->get();
        //dd($students);
        $final_marks_limit = 100.00;
        if(Auth::user()->role_id == 2){
            if($request->sem_id){
                $data = Enroll::join('offers', 'enrolls.o_id', '=', 'offers.id')
                        ->select('enrolls.*')
                        ->where('offers.sem_id', '=', $request->sem_id)
                        ->whereIn('offers.t_id', $teacher)
                        ->get();
            }
            if($request->o_id){
                $data = Enroll::join('offers', 'enrolls.o_id', '=', 'offers.id')
                        ->join('students','enrolls.st_id', '=', 'students.id')
                        ->select('enrolls.*')
                        ->where('offers.id', '=', $request->o_id)
                        ->whereIn('offers.t_id', $teacher)
                        ->orderByRaw('-enrolls.grade_letter ASC')
                        ->orderBy('enrolls.st_roll')
                        ->get();
            }
        }
        
        return view('teacher.final_course_student', compact('data','final_marks_limit'));
    }
    public function final_marks(Request $request, $o_id)
    {
        try{
            $data = Enroll::where('st_id',$request->st_id)->where('o_id',$o_id)->first();
            $data->class_test = $request->class_test;
            $data->attendance = $request->attendance;
            $data->assignment = $request->assignment;
            $data->presentation = $request->presentation;
            $data->quiz = $request->quiz;
            $data->present_status = $request->present_status;
            $data->marks_final = $request->marks_final;
            //dd($data->present_status);
            $data->marks_total = $request->class_test + $request->attendance + $request->assignment + $request->presentation + $request->quiz + $request->marks_final;
            //dd($data->present_status);
            if($data->present_status == '1'){
                if(in_array($data->marks_total, range(40.00, 44.99, 0.01))){
                    $data->grade_point = 2.00;
                    $data->grade_letter = 'D';
                  }elseif(in_array($data->marks_total, range(45.00, 49.99, 0.01))){
                    $data->grade_point = 2.25;
                    $data->grade_letter = 'C';
                  }elseif(in_array($data->marks_total, range(50.00, 54.99, 0.01))){
                    $data->grade_point = 2.50;
                    $data->grade_letter = 'C+';
                  }elseif(in_array($data->marks_total, range(55.00, 59.99, 0.01))){
                    $data->grade_point = 2.75;
                    $data->grade_letter = 'B-';
                  }elseif(in_array($data->marks_total, range(60.00, 64.99, 0.01))){
                    $data->grade_point = 3.00;
                    $data->grade_letter = 'B';
                  }elseif(in_array($data->marks_total, range(65.00, 69.99, 0.01))){
                    $data->grade_point = 3.25;
                    $data->grade_letter = 'B+';
                  }elseif(in_array($data->marks_total, range(70.00, 74.99, 0.01))){
                    $data->grade_point = 3.50;
                    $data->grade_letter = 'A-';
                  }elseif(in_array($data->marks_total, range(75.00, 79.99, 0.01))){
                    $data->grade_point = 3.75;
                    $data->grade_letter = 'A';
                  }elseif(in_array($data->marks_total, range(80.00, 100.00, 0.01))){
                    $data->grade_point = 4.00;
                    $data->grade_letter = 'A+';
                  }elseif(in_array($data->marks_total, range(0.00, 39.99, 0.01))){
                    $data->grade_point = 0.00;
                    $data->grade_letter = 'F';
                  }
            }elseif($data->present_status == '2'){
                $data->marks_final = NULL;
                $data->grade_point = NULL;
                $data->grade_letter = 'I';
            }
            
            $data->save();
            //dd($data);
            return redirect()->back()->with('success', "Marks Added");
        }
        
        catch(\Exception $e){
            return redirect()->back()->with('fail', "Marks Added Failed"); 
        }
    }

    public function final_marks_submission(Request $request, $o_id)
    {
        try{
            
            $data = Offer::where('id',$o_id)->first();
            $data->final_sub = $request->final_sub;
            
            $data-> save();
            //dd($data);
            
            return redirect()->back()->with('success', "Marks Submitted");
        }
        
        catch(\Exception $e){
            return redirect()->back()->with('fail', "Marks Submitted Failed");
        }
    }

    public function final_report(Request $request){
        $institute = Institute::where('id',1)->first();
        if($request->sem_id){
            $data = Enroll::join('offers', 'enrolls.o_id', '=', 'offers.id')
                    ->where('offers.sem_id', '=', $request->sem_id)
                    ->get();
            
        }
        if($request->o_id){
            $data = Enroll::join('offers', 'enrolls.o_id', '=', 'offers.id')
                    ->join('students','enrolls.st_id', '=', 'students.id')
                    ->where('offers.id', '=', $request->o_id)
                    ->orderBy('students.st_roll','asc')
                    ->get();
            //dd($data);
        }
        return PDF::loadView('teacher.final_report', compact('data','institute'))
        ->download($data->first()->offer->semester->sem_name.'-'.$data->first()->offer->semester->sem_year.'_'.$data->first()->offer->course->c_no.'_'.$data->first()->offer->teacher->user->name.'.pdf');
    }
    public function generate_attendance_marks(Request $request){
        if($request->o_id){
            $enrolls = $enrollment = Enroll::where('o_id', $request->o_id)->get();
            // dd($enrolls);
            foreach ($enrolls as $data) {
                
                $presentCount = Attendance::where('enroll_id', $data->id)
                                    ->where('offer_id', $request->o_id)
                                    ->where('status', 'present')
                                    ->count();
                $absentCount = Attendance::where('enroll_id', $data->id)
                                    ->where('offer_id', $request->o_id)
                                    ->where('status', 'absent')
                                    ->count();
                $totalClasses = $presentCount + $absentCount;
                $attendancePercentage = $totalClasses > 0 ? ($presentCount / $totalClasses) * 100 : 0;
                $attendanceMarks = round(($attendancePercentage / 100) * 10, 2);
                
                // Update attendance marks
                $data->attendance = $attendanceMarks;
                $data->marks_total = $data->class_test + $data->attendance + $data->assignment + $data->presentation + $data->quiz + $data->marks_final;
            //dd($data->present_status);
            if($data->present_status == '1'){
                if(in_array($data->marks_total, range(40.00, 44.99, 0.01))){
                    $data->grade_point = 2.00;
                    $data->grade_letter = 'D';
                  }elseif(in_array($data->marks_total, range(45.00, 49.99, 0.01))){
                    $data->grade_point = 2.25;
                    $data->grade_letter = 'C';
                  }elseif(in_array($data->marks_total, range(50.00, 54.99, 0.01))){
                    $data->grade_point = 2.50;
                    $data->grade_letter = 'C+';
                  }elseif(in_array($data->marks_total, range(55.00, 59.99, 0.01))){
                    $data->grade_point = 2.75;
                    $data->grade_letter = 'B-';
                  }elseif(in_array($data->marks_total, range(60.00, 64.99, 0.01))){
                    $data->grade_point = 3.00;
                    $data->grade_letter = 'B';
                  }elseif(in_array($data->marks_total, range(65.00, 69.99, 0.01))){
                    $data->grade_point = 3.25;
                    $data->grade_letter = 'B+';
                  }elseif(in_array($data->marks_total, range(70.00, 74.99, 0.01))){
                    $data->grade_point = 3.50;
                    $data->grade_letter = 'A-';
                  }elseif(in_array($data->marks_total, range(75.00, 79.99, 0.01))){
                    $data->grade_point = 3.75;
                    $data->grade_letter = 'A';
                  }elseif(in_array($data->marks_total, range(80.00, 100.00, 0.01))){
                    $data->grade_point = 4.00;
                    $data->grade_letter = 'A+';
                  }elseif(in_array($data->marks_total, range(0.00, 39.99, 0.01))){
                    $data->grade_point = 0.00;
                    $data->grade_letter = 'F';
                  }
            }elseif($data->present_status == '2'){
                $data->marks_final = NULL;
                $data->grade_point = NULL;
                $data->grade_letter = 'I';
            }
                $data->save();
            }
            return redirect()->back()->with('success', 'Attendance Mark Updated!');
        }
        
    }


    public function grade_sheet($o_id){
        $offer = Offer::find($o_id);
        //dd($o_id);
        return view('teacher.grade_sheet', compact('offer', 'o_id'));
    }

    public function grade_sheet_submission(Request $request, $o_id){
        try{
            $data = Offer::where('id', $o_id)->first();
            if (request()->hasFile('grade_sheet')) {
                $image = request()->grade_sheet;
                $id = $data->id;
                
                $image_name_pp = 'offer_id-'.$id . '.' . $image->getClientOriginalExtension();
        
                $file_path = public_path('grade_sheet/'.$data['grade_sheet']);
                
                // if(file_exists($file_path)) {
                //     unlink($file_path);
                // }
                $dir = 'grade_sheet/';
                //move file
                $image->move($dir, $image_name_pp);
                $data->grade_sheet = $image_name_pp;
            }
            $data-> save();
            return redirect()->back()->with('success', "Grade Sheet Uploaded Successfully");
        }
        
        catch(\Exception $e){
            return redirect()->back()->with('fail', "Grade Sheet Uploaded Failed");
        }
    }

}