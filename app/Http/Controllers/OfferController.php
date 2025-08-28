<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Semester;
use App\Models\Course;
use App\Models\Teacher;
use App\Models\Offer;
use App\Models\Enroll;
use App\Models\Institute;
use App\Models\Grade;
use Auth;
use Response;
use PDF;
class OfferController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function new_offer()
    {
        $semesters = Semester::orderBy('id','desc')->get();
        $courses = Course::all();
        $teachers = Teacher::all();
        $current_semester = Semester::where('sem_status', 'Current')->first();
        $offers = Offer::where('o_status', '1')->where('sem_id',  $current_semester->id)->orderBy('sem_id', 'DESC')->get();
        return view('offer.new_offer',compact('semesters','courses','teachers','offers'));
    }
    public function store_offer(Request $request){
        try {
            $data_insert = Offer::create([
                'sem_id'      => $request->sem_id,
                'c_id'        => $request->c_id,
                't_id'        => $request->t_id,
                'offer_close_date'        => $request->offer_close_date,
                'seat_limit'        => $request->seat_limit,
                'o_day'       => $request->o_day,
                'o_time'      => $request->o_time,
                'section'     => $request->section,
                'o_status'    => $request->o_status,
            ]);
            return redirect()->route('new.offer')->with('success', "Offer Added Successfully");
        }
        catch(\Exception $e) {
          return redirect()->route('home')->with('fail', "Student Add Failed"); 
        }
    }

    public function edit_offer($id)
    {
        if(Auth::user()->role_id == 1){
            $offers = Offer::find($id);
            $semesters = Semester::all();
            $courses = Course::all();
            $teachers = Teacher::all();
            return view('offer.edit_offer', compact('semesters','courses','teachers','offers','id'));
        }else{
            return redirect()->route('home');
        }
            
    }
    public function update_offer(Request $request, $id)
    {
        try{
            $data = Offer::find($id);
            $data->sem_id = $request->sem_id;
            $data->c_id = $request->c_id;
            $data->t_id = $request->t_id;
            $data->offer_close_date = $request->offer_close_date;
            $data->seat_limit = $request->seat_limit;
            $data->o_day = $request->o_day;
            $data->o_time = $request->o_time;
            $data->o_time = $request->o_time;
            $data->section = $request->section;
            $data->o_status = $request->o_status;
            $data-> save();
            return redirect()->route('new.offer')->with('success', "Offer updated Successfully");
        }
        
        catch(\Exception $e){
            return redirect()->route('update.offer', $id)->with('fail', "Offer updated Failed");
        }
    }
    public function update_course_outline($id){
        if(Auth::user()->role_id == 2){
            $offers = Offer::find($id);
            return view('offer.update_course_outline',compact('offers','id'));
        }else{
            return redirect()->route('home');
        }
        
    }
    public function edit_course_outline(Request $request, $id)
    {
        try{
            $data = Offer::find($id);
            //dd(request()->hasFile('course_outline'));
            if (request()->hasFile('course_outline')) {
                $image = request()->course_outline;
                //dd($image);
                $email = Auth::user()->email;
                $id = Auth::user()->id;
                $time = strstr($email, '@', true);
                $image_name_pp = 'offer_id_'. $data->id . '.' . $image->getClientOriginalExtension();
                
                // $file_path = public_path('course_outline/'.$data['course_outline']);
                
                // if(file_exists($file_path)) {
                //     unlink($file_path);
                // }
                $dir = 'course_outline/';
                $image->move($dir, $image_name_pp);
                $data->course_outline = $image_name_pp;
                //dd($image_name_pp);
            }
            $data-> save();
            return redirect()->back()->with('success', "Teacher updated Successfully");
        }
        
        catch(\Exception $e){
            return redirect()->back()->with('fail', "Teacher updated Failed");
        }
    }

    public function incourse_approval(){
        $semesters = Offer::groupBy('sem_id')->select('sem_id')->get();
        $courses = Offer::whereIn("sem_id",$semesters)->get();
        //dd($courses);
        return view('offer.incourse_marks_approval', compact('semesters','courses'));
    }
    public function getIncourseCourse($id){
        
        if(!$id) {
            $html = '<option value="">'.'Select Course'.'</option>';
        }else {
            $html = '';
            $courses = Offer::where("sem_id",$id)->where('incourse_sub',1)->get();
            foreach ($courses as $city) {
                $html .= '<option value="'.$city->id.'">'.$city->course->c_title. ' ' .$city->course->c_no. ' '.$city->teacher->user->name. ' '.$city->o_time. '</option>';
            }
        }
        return Response::json(['html' => $html]);
    }

    public function incourse_student(Request $request){
        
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
        
        return view('offer.incourse_student', compact('data'));
    }
    public function incourse_marks_approval(Request $request, $o_id)
    {
        try{
            
            $data = Offer::where('id',$o_id)->first();
            $data->incourse_ap = $request->incourse_ap;
            
            $data-> save();
            //dd($data);
            
            return redirect()->back()->with('success', "Marks Approved");
        }
        
        catch(\Exception $e){
            return redirect()->back()->with('fail', "Marks Approved Failed");
        }
    }

    public function final_approval(){
        $semesters = Offer::groupBy('sem_id')->select('sem_id')->orderBy('sem_id','desc')->get();
        $courses = Offer::whereIn("sem_id",$semesters)->get();
        //dd($courses);
        return view('offer.final_marks_approval', compact('semesters','courses'));
    }

    public function getFinalCourse($id){
        
        if(!$id) {
            $html = '<option value="">'.'Select Course'.'</option>';
        }else {
            $html = '';
            $courses = Offer::where("sem_id",$id)->where('final_sub',1)->get();
            foreach ($courses as $city) {
                $html .= '<option value="'.$city->id.'">'.$city->course->c_title. ' ' .$city->course->c_no. ' '.$city->teacher->user->name. ' '.$city->o_time.', '.(($city->final_ap == 1) ? '(Approved)' : (($city->final_sub == 1) ? '(Submitted)' : '(Not Submitted)')). '</option>';
            }
        }
        return Response::json(['html' => $html]);
    }

    public function final_student(Request $request){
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
            $grades = Grade::all();
            $result_summery = Enroll::select('grade_letter', \DB::raw('count(*) as count'))->where('o_id', $request->o_id)->groupBy('grade_letter')->orderBy('grade_letter')->get();
            
        }
        return view('offer.final_student', compact('data','result_summery', 'institute','grades'));
    }

    public function final_marks_approval(Request $request, $o_id)
    {
        try{
            
            $data = Offer::where('id',$o_id)->first();
            $data->final_ap = $request->final_ap;
            if($data->final_ap == NULL){
                $data->final_sub = NULL;
            }
            $data-> save();
            //dd($data);
            if($data->final_ap == 1){
                $enrolled = Enroll::where('o_id', $o_id)->get();
                foreach($enrolled as $value){
                    if($value->grade_letter == 'I'){
                        $value->en_status = 'Incomplete';
                    }elseif($value->grade_letter == 'F'){
                        $value->en_status = 'fail';
                    }else{
                        $value->en_status = 'pass';
                    }
                    $value->save();
                }
                return redirect()->back()->with('success', "Marks Approved");
            }else{
                return redirect()->back()->with('fail', "Marks Not Approved");
            }
        }
        
        catch(\Exception $e){
            return redirect()->back()->with('fail', "Marks Approved Failed");
        }
    }

    public function class_routine()
    {
        if(Auth::user()->role_id == 1){
            $semester = Semester::where('sem_status', 'Current')->first();
            $offers = Offer::where('o_status',1)->where('sem_id',$semester->id)->orderby('o_time','asc')->get();
            if($offers->count() > 1){
                return view('offer.class_routine', compact('offers'));
            }else{
                return redirect()->back()->with('fail', "No Data Found");
            }
            
        }else{
            return redirect()->route('home');
        }
            
    }
    public function course_enrolled_student($id){
        $institute = Institute::where('id',1)->first();
        $offer = Offer::find($id);
        $students = Enroll::where('o_id',$id)->get();

        return view('offer.course_enrolled_student',compact('institute','offer','students','id'));
    }
    
}