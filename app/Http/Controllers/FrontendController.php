<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Transaction;
use App\Models\Payment;
use App\Models\Institute;
use App\Models\Semester;
use App\Models\Offer;
use App\Models\Enroll;
class FrontendController extends Controller
{

        // Admit Card Verification
    public function admit_card_verification($st_roll){
        $institute = Institute::where('id',1)->first();
        $semester = Semester::latest('id')->first();
        $student = Student::where('st_roll', $st_roll)->first();
        $total_payble = Transaction::where('st_id',$student->id)->whereNotIn('f_id',[1,2,3,4,5,6])->sum('tr_payble');
        $transac = Transaction::where('st_id',$student->id)->whereNotIn('f_id',[1,2,3,4,5,6])->select('id')->get();
            
        $total_due = Payment::join('transactions','payments.tr_id','=','transactions.id')
                    ->select('payments.*')
                    ->whereIn('payments.tr_id',$transac)
                    ->sum('payments.pay_amount');

        $offer = Offer::where('sem_id', $semester->id)->select('id')->get();
        $data = Enroll::where('st_id',$student->id)->whereIn('o_id', $offer)->get();
        return view('backend.admit_card_verification', compact('student','total_due','st_roll','institute','semester','total_payble','data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}