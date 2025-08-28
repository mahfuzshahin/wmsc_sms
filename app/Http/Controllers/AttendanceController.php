<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Designation;
use App\Models\Teacher;
use App\Models\Offer;
use App\Models\Enroll;
use App\Models\Student;
use App\Models\Institute;
use App\Models\Attendance;
use Auth;
use PDF;

class AttendanceController extends Controller
{
    //
    // public function attendance(){
    //     if(Auth::user()->role_id == 2){
    //         $semesters = Offer::groupBy('sem_id')->select('sem_id')->get();
    //         $courses = Offer::whereIn("sem_id",$semesters)->get();
    //         return view('attendance.attendance', compact('semesters','courses'));
    //     }else{
    //         return redirect()->route('home');
    //     }
    // }
    public function attendance(Request $request) {
        if (Auth::user()->role_id != 2) {
            return redirect()->route('home');
        }
        $semesters = Offer::groupBy('sem_id')->select('sem_id')->get();
        $semesterIds = $semesters->pluck('sem_id')->toArray();
        $courses = Offer::whereIn("sem_id", $semesterIds)->get();
        $date = $request->date ?? date('Y-m-d'); 

        $students = [];
        $existingAttendance = Attendance::where('offer_id', $request->o_id)
                                        ->where('date', $request->date)
                                        ->exists();
    
        if ($existingAttendance) {
            return redirect()->route('attendance')->with('fail', 'Attendance for this course on the selected date has already been recorded.');
        }
        
        if ($request->has('sem_id') && $request->has('o_id')) {
            
            $students = Enroll::where('o_id', $request->o_id)
                ->with('student')
                ->get();
        }
        return view('attendance.attendance', compact('semesters', 'courses', 'students','date'));
    }
    public function storeAttendance(Request $request, $date) {
        $request->validate([
            'offer_id' => 'required|integer',
            'attendance' => 'required|array',
        ]);
        $existingAttendance = Attendance::where('offer_id', $request->offer_id)
                                        ->where('date', $date)
                                        ->exists();
    
        if ($existingAttendance) {
            return redirect()->route('attendance')->with('fail', 'Attendance for this course on the selected date has already been recorded.');
        }
        foreach ($request->attendance as $student_id => $data) {
            $status = $data['status'] ?? 'absent';
            Attendance::create([
                'offer_id' => $request->offer_id,
                'enroll_id' => $data['enroll_id'],
                'st_roll' => $data['st_roll'],
                'date' => $date,
                'status' => $status,
                'created_by' => Auth::id(),
            ]);
            // $enrollment = Enroll::where('id', $data['enroll_id'])->first();
            // $presentCount = Attendance::where('enroll_id', $student_id)
            //                     ->where('offer_id', $request->offer_id)
            //                     ->where('status', 'present')
            //                     ->count();
            // $absentCount = Attendance::where('enroll_id', $student_id)
            //                     ->where('offer_id', $request->offer_id)
            //                     ->where('status', 'absent')
            //                     ->count();
            // $totalClasses = $presentCount + $absentCount;
            // $attendancePercentage = $totalClasses > 0 ? ($presentCount / $totalClasses) *
            // 100 : 0;
            // $attendanceMarks = round(($attendancePercentage / 100) * 10, 2);
            // if ($enrollment) {
            //     $enrollment->attendance = $attendanceMarks;
            //     $enrollment->save();
            // }
        }
    
        return redirect()->route('attendance')->with('success', 'Attendance recorded successfully!');
    }

    public function generateAttendanceReport(Request $request){
        $offer_id = $request->input('offer_id');
    
        // Fetch unique attendance dates
        $dates = Attendance::where('offer_id', $offer_id)
                            ->orderBy('date')
                            ->pluck('date')
                            ->unique()
                            ->toArray();
    
        // Fetch attendance data and group by student
        $attendances = Attendance::with('enroll.student')
                                 ->where('offer_id', $offer_id)
                                 ->get()
                                 ->groupBy('enroll_id');
    
        // Fetch offer details
        $offer = Offer::findOrFail($offer_id);
    
        // Calculate attendance summary for each student
        $studentsData = [];
        foreach ($attendances as $student_id => $records) {
            $presentCount = $records->where('status', 'present')->count();
            $absentCount = $records->where('status', 'absent')->count();
            $totalClasses = $presentCount + $absentCount;
            $attendancePercentage = $totalClasses > 0 ? ($presentCount / $totalClasses) * 100 : 0;
            $attendanceMarks = round(($attendancePercentage / 100) * 10, 2); // Marks out of 10
    
            $studentsData[$student_id] = [
                'records' => $records,
                'presentCount' => $presentCount,
                'absentCount' => $absentCount,
                'attendanceMarks' => $attendanceMarks
            ];
        }
    
        // Generate PDF
        $pdf = PDF::loadView('attendance.attendance_report', compact('studentsData', 'offer', 'dates'))->setPaper('a4', 'landscape');
    
        // Return the PDF file as a download
        return $pdf->stream('attendance_report_' . $offer->sem_id . '_' . $offer->course_id . '.pdf');
    }
    
    public function update_attendance(Request $request) {
        if (Auth::user()->role_id != 2) {
            return redirect()->route('home');
        }
        $semesters = Offer::groupBy('sem_id')->select('sem_id')->get();
        $semesterIds = $semesters->pluck('sem_id')->toArray();
        $courses = Offer::whereIn("sem_id", $semesterIds)->get();
        $attendance_dates = [];
        if ($request->has('sem_id') && $request->has('o_id')) {
            $attendance_dates = Attendance::where('offer_id', $request->o_id)
                                ->selectRaw('date, offer_id, COUNT(*) as count') // Include offer_id properly
                                ->groupBy('date', 'offer_id') // Group by both date and offer_id
                                ->get();
        }
        return view('attendance.update_attendance', compact('semesters', 'courses', 'attendance_dates'));
    }
    // public function edit_attendance($offer_id, $date){
    //     $students = Attendance::where('offer_id', $offer_id)
    //                         ->where('date',$date)
    //                         ->get();
    //     return view('attendance.edit_attendance', compact('offer_id', 'date', 'students'));
    // }
public function edit_attendance($offer_id, $date)
{
    // Fetch all enrolled students for the offer
    $enrolledStudents = Enroll::where('o_id', $offer_id)->get();

    // Fetch existing attendance records for the offer and date
    $attendanceRecords = Attendance::where('offer_id', $offer_id)
                                     ->where('date', $date)
                                     ->get();

    $enrolledStudentIds = $enrolledStudents->pluck('id')->toArray();
    $attendanceStudentIds = $attendanceRecords->pluck('enroll_id')->toArray();

    $missingStudentIds = array_diff($enrolledStudentIds, $attendanceStudentIds);
    $missingStudents = Enroll::whereIn('id', $missingStudentIds)->get();

    foreach ($missingStudents as $student) {
        Attendance::create([
            'offer_id' => $offer_id,
            'enroll_id' => $student->id,
            'st_roll' => $student->st_roll,
            'date' => $date,
            'status' => 'Absent',
            'created_by' => Auth::user()->id,
        ]);
    }

    $updatedAttendanceRecords = Attendance::where('offer_id', $offer_id)
                                           ->where('date', $date)
                                           ->orderBy('st_roll','asc')
                                           ->get();

    return view('attendance.edit_attendance', compact('offer_id', 'date', 'enrolledStudents', 'updatedAttendanceRecords'));
}


    public function store_edit_attendance(Request $request, $offer_id, $date){
        $request->validate([
            'attendance' => 'required|array',
        ]);

        foreach ($request->attendance as $enroll_id => $data) {
            Attendance::updateOrCreate(
                [
                    'offer_id' => $offer_id,
                    'enroll_id' => $enroll_id,
                    'date' => $date,
                ],
                [
                    'st_roll' => $data['st_roll'],
                    'status' => $data['status'] ?? 'absent',
                ]
            );
        }

        return redirect()->back()->with('success', 'Attendance updated successfully!');
    }
    public function attendance_report() {
        if (Auth::user()->role_id != 2) {
            return redirect()->route('home');
        }
        $semesters = Offer::groupBy('sem_id')->select('sem_id')->get();
        $semesterIds = $semesters->pluck('sem_id')->toArray();
        $courses = Offer::whereIn("sem_id", $semesterIds)->get();
        
        return view('attendance.attendance_report', compact('semesters', 'courses'));
    }

    // public function attendance_report_pdf(Request $request){
    //     $offer_id = $request->input('o_id');
    //     if(!$offer_id){
    //         return redirect()->back()->with('fail', 'Select Course First'); 
    //     }
    //     $dates = Attendance::where('offer_id', $offer_id)
    //                         ->orderBy('date')
    //                         ->pluck('date')
    //                         ->unique()
    //                         ->toArray();
    //     $attendances = Attendance::with('enroll.student')
    //                              ->where('offer_id', $offer_id)
    //                              ->get()
    //                              ->groupBy('enroll_id');
    //     $offer = Offer::findOrFail($offer_id);
    //     $studentsData = [];
    //     foreach ($attendances as $student_id => $records) {
    //         $presentCount = $records->where('status', 'present')->count();
    //         $absentCount = $records->where('status', 'absent')->count();
    //         $totalClasses = $presentCount + $absentCount;
    //         $attendancePercentage = $totalClasses > 0 ? ($presentCount / $totalClasses) * 100 : 0;
    //         $attendanceMarks = round(($attendancePercentage / 100) * 10, 2);
    
    //         $studentsData[$student_id] = [
    //             'records' => $records,
    //             'presentCount' => $presentCount,
    //             'absentCount' => $absentCount,
    //             'attendanceMarks' => $attendanceMarks
    //         ];
    //     }
    //     $pdf = PDF::loadView('attendance.attendance_report_pdf', compact('studentsData', 'offer', 'dates'))->setPaper('a4', 'landscape');
    //     return $pdf->stream('attendance_report_' . $offer->sem_id . '_' . $offer->course_id . '.pdf');
    // }
public function attendance_report_pdf(Request $request)
{
    $offer_id = $request->input('o_id');
    if (!$offer_id) {
        return redirect()->back()->with('fail', 'Select Course First');
    }

    $dates = Attendance::where('offer_id', $offer_id)
        ->orderBy('date')
        ->pluck('date')
        ->unique()
        ->toArray();

    $enrolledStudents = Enroll::with('student.user')
        ->where('o_id', $offer_id)
        ->get();

    $attendanceRecords = Attendance::where('offer_id', $offer_id)
        ->get()
        ->groupBy('enroll_id');

    $studentsData = [];
    foreach ($enrolledStudents as $enroll) {
        $studentId = $enroll->id;

        // Ensure all dates have an attendance entry, default to "absent"
        $records = $attendanceRecords->has($studentId) ? $attendanceRecords[$studentId] : collect();
        $attendanceByDate = [];

        foreach ($dates as $date) {
            $attendance = $records->firstWhere('date', $date);

            if (!$attendance) {
                // If no attendance record exists, add a default "Absent" record
                $attendanceByDate[$date] = (object) [
                    'date' => $date,
                    'status' => 'absent',
                ];
            } else {
                $attendanceByDate[$date] = $attendance;
            }
        }

        $presentCount = collect($attendanceByDate)->where('status', 'present')->count();
        $absentCount = collect($attendanceByDate)->where('status', 'absent')->count();
        $totalClasses = count($dates);
        $studentsData[$studentId] = [
            'records' => collect($attendanceByDate),
            'enroll' => $enroll,
            'presentCount' => $presentCount,
            'absentCount' => $absentCount,
        ];
    }

    $offer = Offer::findOrFail($offer_id);

    $pdf = PDF::loadView('attendance.attendance_report_pdf', compact('studentsData', 'offer', 'dates','totalClasses'))
        ->setPaper('a4', 'landscape');
    return $pdf->stream('attendance_report_' . $offer->sem_id . '_' . $offer->course_id . '.pdf');
}



    public function view_attendance($offer_id, $enroll_id){
        if (Auth::user()->role_id != 3) {
            return redirect()->route('home');
        }
        $attendances = Attendance::where('offer_id', $offer_id)
                            ->where('enroll_id',$enroll_id)
                            ->get();
        if($attendances->isEmpty()) {
            return redirect()->back()->with('fail', 'No attendance records found for this course.');
        }
        $pdf = PDF::loadView('attendance.view_attendance', compact('offer_id', 'enroll_id', 'attendances'));
        return $pdf->stream('attendance_report_' . $enroll_id . '.pdf');
        // return view('attendance.view_attendance', compact('offer_id', 'date', 'students'));

    }
    
    
}