<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Syllabus;
use App\Models\Course;
use App\Models\Prereq;
use Auth;

class CourseController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function new_course()
    {
        if(Auth::user()->role_id == 1){
            $syllabuses = Syllabus::all();
            $courses = Course::all();
            return view('course.new_course',compact('syllabuses','courses'));
        }else{
            return redirect()->route('home');
        }
    }

    
    public function store_course(Request $request)
    {
        try {
            $data_insert = Course::create([
                'c_no'        => $request->c_no,
                'c_title'        => $request->c_title,
                'c_credit'        => $request->c_credit,
                'c_desc'        => $request->c_desc,
                'syl_id'        => $request->syl_id,
                'c_status'        => $request->c_status,
            ]);
            
            if($request->pre_c_id != 0){
                Prereq::create([
                    'c_id' => $data_insert->id, 
                    'pre_c_id'=> $request->pre_c_id,
                ]);
            }
            if($request->pre_c_id_2 != 0){
                Prereq::create([
                    'c_id' => $data_insert->id, 
                    'pre_c_id'=> $request->pre_c_id_2,
                ]);
            }
            return redirect()->route('new.course')->with('success', "Course Added Successfully");
        }
        catch(\Exception $e) {
          return redirect()->route('new.course')->with('fail', "Course Add Failed"); 
        }
    }
    public function update_course($id){
        $course = Course::find($id);
        $syllabuses = Syllabus::all();
        $courses = Course::all();
        $pre_req_one = Prereq::where('c_id',$id)->get();
        $p1 = $pre_req_one->get(0);
        $p2 = $pre_req_one->get(1);
        return view('course.update_course', compact('course','syllabuses','pre_req_one','p1','p2','courses','id'));
    }
    public function edit_course(Request $request, $id)
    {
        try{
            $data = Course::find($id);
            $data->c_no = $request->c_no;
            $data->c_title = $request->c_title;
            $data->c_credit = $request->c_credit;
            $data->c_desc = $request->c_desc;
            $data->c_status = $request->c_status;
            $data-> save();
            
            $preq_update = Prereq::where('c_id', $data->id)->get();
            if(!$preq_update->get(0)){
                if($request->pre_c_id != 0){
                    Prereq::create([
                        'c_id' => $data->id, 
                        'pre_c_id'=> $request->pre_c_id,
                    ]);
                }
            }else{
                $preq_update[0]->pre_c_id = $request->pre_c_id;
                $preq_update[0]-> save();
            }
            if(!$preq_update->get(1)){
                if($request->pre_c_id_2){
                    Prereq::create([
                        'c_id' => $data->id, 
                        'pre_c_id'=> $request->pre_c_id_2,
                    ]);
                }
            }else{
                $preq_update[1]->pre_c_id = $request->pre_c_id_2;
                $preq_update[1]-> save();
            }
            return redirect()->back()->with('success', "Couse updated Successfully");
        }
        
        catch(\Exception $e){
            return redirect()->back()->with('fail', "Couse updated Failed");
        }
    }
    
    
}