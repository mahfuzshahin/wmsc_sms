<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Enroll;
use App\Models\Evaluation;
use App\Models\RatingType;
use App\Models\EvaluationResponse;
use App\Models\OfferEvaluation;
use App\Models\Semester;
use App\Models\Offer;
use Auth;
use Response;
use PDF;

class TeachingEvaluationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function teaching_evaluation($id)
    {
        $enroll = Enroll::find($id);
        $check_enable_teaching_evaluation = Semester::where('id', $enroll->offer->sem_id)->first();
        if($check_enable_teaching_evaluation->is_enable_teaching_evaluation == 0){
            return redirect()->route('home')->with('fail', 'Teaching evaluation is not enabled');
        }
        if($enroll->teaching_evaluation){
            return redirect()->route('home')->with('fail', 'You have already submitted');
        }
        if(Auth::user()->role_id == 3){
            $evaluations = Evaluation::where('semester_id', $check_enable_teaching_evaluation->id)->where('status', 1)->get();
            $rating_types = RatingType::where('status','active')->get();
            return view('student.teaching_evaluation', compact('enroll','id','evaluations','rating_types'));
        }else{
            return redirect()->route('home')->with('fail', 'Access Denied');
        }
        
    }

    public function store_teaching_evaluationTest(Request $request, $id)
    {
        $request->validate([
            'responses' => 'required|array',
            'responses.*.rating' => 'required|integer|exists:rating_types,id',
            'responses.*.evaluation_id' => 'required|integer|exists:evaluations,id',
        ]);
        foreach ($request->responses as $response) {
            EvaluationResponse::create([
                'enroll_id' => $id,
                'evaluation_id' => $response['evaluation_id'],
                'rating_type_id' => $response['rating'],
                'offer_id' => $response['offer_id'],
                'st_roll' => $response['st_roll'],
            ]);
        }
        $enroll = Enroll::find($id);
        $enroll->teaching_evaluation = 1;
        $enroll->save();
        return redirect()->route('home')->with('success', 'Teaching evaluation submitted successfully.');
    }

    public function store_teaching_evaluation(Request $request, $id)
    {
        $request->validate([
            'responses' => 'required|array',
            'responses.*.rating' => 'required|integer|exists:rating_types,id',
            'responses.*.evaluation_id' => 'required|integer|exists:evaluations,id',
        ]);

        // foreach ($request->responses as $response) {
        //     $existing_evaluation = OfferEvaluation::where('offer_id', $response['offer_id'])
        //                         ->where('rating_type_id',$response['rating'])
        //                         ->first();
        //     if(!$existing_evaluation){
        //         OfferEvaluation::create([
        //             'evaluation_id' => $response['evaluation_id'],
        //             'rating_type_id' => $response['rating'],
        //             'offer_id' => $response['offer_id'],
        //             'rating_count' => 1,
        //         ]);
        //     }else{
        //         $existing_evaluation->increment('rating_count');
        //     }
        // }
        foreach ($request->responses as $response) {
            $evaluation_ids = explode(',', $response['evaluation_id']);
            foreach ($evaluation_ids as $evaluation_id) {
                $existing_evaluation = OfferEvaluation::where('offer_id', $response['offer_id'])
                                    ->where('rating_type_id', $response['rating'])
                                    ->where('evaluation_id', $evaluation_id)
                                    ->first();
                if (!$existing_evaluation) {
                    OfferEvaluation::create([
                        'evaluation_id' => $evaluation_id,
                        'rating_type_id' => $response['rating'],
                        'offer_id' => $response['offer_id'],
                        'rating_count' => 1,
                    ]);
                } else {
                    $existing_evaluation->increment('rating_count');
                }
            }
        }
        

        $enroll = Enroll::find($id);
        $enroll->teaching_evaluation = 1;
        $enroll->save();
        return redirect()->route('home')->with('success', 'Teaching evaluation submitted successfully.');
    }


    public function new_evaluation_question()
    {
        if(Auth::user()->role_id != 1){
            return redirect()->route('home')->with('fail', 'Access Denied');
        }
        $semesters = Semester::where('sem_status', 'Current')->orderBy('id','DESC')->get();
        $evaluations = Evaluation::all();
        return view('teaching_evaluation.new_evaluation_question', compact('semesters','evaluations'));
    }

   
    public function store_evaluation_question(Request $request)
    {
        try {
            $data_insert = Evaluation::create([
                'semester_id'        => $request->semester_id,
                'question'        => $request->question,
                'created_by'        => Auth::user()->id,
            ]);
            
            return redirect()->route('new.evaluation.question')->with('success', "Evaluation Question Created Successfully");
        }
        catch(\Exception $e) {
          return redirect()->route('home')->with('fail', "Evaluation Question Created Failed"); 
        }
    }

    public function edit_evaluation_question($id)
    {
        if(Auth::user()->role_id != 1){
            return redirect()->route('home')->with('fail', 'Access Denied');
        }
        $evaluation = Evaluation::find($id);
        return view('teaching_evaluation.edit_evaluation_question', compact('evaluation','id'));
    }
    public function update_evaluation_question(Request $request, $id)
    {
        try{
            $data = Evaluation::find($id);
            $data->question = $request->question;
            $data->status = $request->status;
            $data->updated_by = Auth::user()->id;
            $data-> save();
            return redirect()->route('new.evaluation.question')->with('success', "Semester updated Successfully");
        }
        catch(\Exception $e){
            return redirect()->route('edit.evaluation.question', $id)->with('fail', "Semester updated Failed");
        }
    }

    public function getTeachingEvaluationCourse($id){
        
        if(!$id) {
            $html = '<option value="">'.'Select Course'.'</option>';
        }else {
            $html = '';
            $courses = Offer::where("sem_id",$id)->get();
            foreach ($courses as $city) {
                $html .= '<option value="'.$city->id.'">'.$city->course->c_title. ' ' .$city->course->c_no. ' '.$city->teacher->user->name.' </option>';
            }
        }
        return Response::json(['html' => $html]);
    }

    public function teaching_evaluation_report(){
        if(Auth::user()->role_id != 1){
            return redirect()->route('home')->with('fail', 'Access Denied');
        }
        $semesters = Offer::groupBy('sem_id')->select('sem_id')->orderBy('sem_id','desc')->get();
        $courses = Offer::whereIn("sem_id",$semesters)->get();
        //dd($courses);
        return view('teaching_evaluation.teaching_evaluation_report', compact('semesters','courses'));
    }
    public function teaching_evaluation_report_pdf(Request $request){
        
        if(Auth::user()->role_id != 1){
            return redirect()->route('home')->with('fail', 'Access Denied');
        }
        $data = [];
        $rating_types = RatingType::where('status','active')->get();
        $questions = Evaluation::where('semester_id',$request->sem_id)->where('status',1)->get();
        if($request->offer_id){
            $data = OfferEvaluation::where('offer_id', $request->offer_id)
                    ->get();
        }
        if($data->count() == 0){
            return redirect()->route('teaching.evaluation.report')->with('fail', 'No data found');
        }
        $pdf = PDF::loadView('teaching_evaluation.teaching_evaluation_report_pdf', compact('rating_types', 'data','questions'))->setPaper('a4', 'landscape');
        return $pdf->stream('teaching_evaluation_report_pdf' . $request->offer_id . '.pdf');
    }

   
}