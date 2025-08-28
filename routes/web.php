<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TeacherController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


Auth::routes();
Route::get('/logout', [App\Http\Controllers\MetricaController::class, 'logout'])->name('logout');

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/add-to-log', [App\Http\Controllers\HomeController::class, 'myTestAddToLog']);
Route::get('/logActivity', [App\Http\Controllers\HomeController::class, 'logActivity']);


Route::get('/', function () {
    return redirect('login');
});

Route::get('/change-password', [UserController::class, 'changePassword'])->name('changePassword');
Route::post('/change-password', [UserController::class, 'changePasswordSave'])->name('postChangePassword');

Route::get('update-profile',[UserController::class,'update_profile'])->name('profile');
Route::put('update-profile',[UserController::class,'update'])->name('profile.update');

//Add Semester
Route::get('/new-semester', [App\Http\Controllers\BackendController::class, 'new_semester'])->name('new.semester');
Route::post('/new-semester', [App\Http\Controllers\BackendController::class, 'store_semester'])->name('store.semester');
Route::get('/edit-semester/{id}', [App\Http\Controllers\BackendController::class, 'edit_semester'])->name('edit.semester');
Route::put('/edit-semester/{id}', [App\Http\Controllers\BackendController::class, 'update_semester'])->name('update.semester');

//Add Syllabus
Route::get('/new-syllabus', [App\Http\Controllers\BackendController::class, 'new_syllabus'])->name('new.syllabus');
Route::post('/new-syllabus', [App\Http\Controllers\BackendController::class, 'store_syllabus'])->name('store.syllabus');
Route::get('/edit-syllabus/{id}', [App\Http\Controllers\BackendController::class, 'edit_syllabus'])->name('edit.syllabus');
Route::put('/edit-syllabus/{id}', [App\Http\Controllers\BackendController::class, 'update_syllabus'])->name('update.syllabus');

// Add Fees
Route::get('/new-fees', [App\Http\Controllers\BackendController::class, 'new_fees'])->name('new.fees');
Route::post('/new-fees', [App\Http\Controllers\BackendController::class, 'store_fees'])->name('store.fees');
Route::get('/edit-fees/{id}', [App\Http\Controllers\BackendController::class, 'edit_fees'])->name('edit.fees');
Route::put('/edit-fees/{id}', [App\Http\Controllers\BackendController::class, 'update_fees'])->name('update.fees');

//Payment
Route::get('/payment', [App\Http\Controllers\BackendController::class, 'new_payment'])->name('new.payment');
Route::get('/student-payment', [App\Http\Controllers\BackendController::class, 'student_payment'])->name('student.payment');
// Route::get('/payment/show-payment/{st_id}', [App\Http\Controllers\BackendController::class, 'show_payment'])->name('show.payment');

Route::get('/payment/show-payment/{st_id}', [App\Http\Controllers\BackendController::class, 'show_payment_detail'])->name('show.payment');


Route::post('/payment/post-admission-payment/{st_id}', [App\Http\Controllers\BackendController::class, 'store_admission_payment'])->name('store.admission.payment');
Route::post('/payment/post-semester-payment/{st_id}', [App\Http\Controllers\BackendController::class, 'store_semester_payment'])->name('store.semester.payment');

Route::post('/payment/show-payment/{st_id}', [App\Http\Controllers\BackendController::class, 'add_semester_transaction'])->name('add.semester.transaction');

Route::post('/payment/post-payment/{st_id}', [App\Http\Controllers\BackendController::class, 'store_payment'])->name('store.payment');
Route::get('/payment-ledger/{st_id}', [App\Http\Controllers\BackendController::class, 'payment_ledger'])->name('payment.ledger');
Route::get('/payment-report', [App\Http\Controllers\BackendController::class, 'payment_report'])->name('payment.report');
Route::get('/student-payment-report', [App\Http\Controllers\BackendController::class, 'student_payment_report'])->name('payment.student');

Route::get('/date-payment-report', [App\Http\Controllers\BackendController::class, 'date_payment_report'])->name('date.payment.report');
Route::post('/daterange/fetch_data', [App\Http\Controllers\BackendController::class, 'fetch_data'])->name('daterange.fetch_data');

Route::get('/individual-payment-report', [App\Http\Controllers\BackendController::class, 'individual_payment_report'])->name('individual.payment.report');
Route::post('/generate-payment-report', [App\Http\Controllers\BackendController::class, 'generate_payment_report'])->name('generate.payment.report');

Route::get('/student-payment-report_pdf', [App\Http\Controllers\BackendController::class, 'student_payment_report_pdf'])->name('payment.student.pdf');

//Add Student
Route::get('/add-student', [App\Http\Controllers\StudentController::class, 'add_student'])->name('add.student');
Route::post('/add-student', [App\Http\Controllers\StudentController::class, 'store_student'])->name('store.student');
Route::get('/student-lists', [App\Http\Controllers\StudentController::class, 'student_lists'])->name('student.list');
Route::get('/student-detail/{id}', [App\Http\Controllers\StudentController::class, 'student_detail'])->name('student.detail');
Route::get('/student-update/{id}', [App\Http\Controllers\StudentController::class, 'student_update'])->name('student.update');
Route::put('/student-update/{id}', [App\Http\Controllers\StudentController::class, 'student_edit'])->name('student.edit');
Route::put('/reset-password/{id}', [App\Http\Controllers\StudentController::class, 'reset_password'])->name('reset.password');

Route::get('/student-search', [App\Http\Controllers\StudentController::class, 'student_search'])->name('enroll');
Route::get('/student-search-semester', [App\Http\Controllers\StudentController::class, 'student_search_semester'])->name('semester.student');
Route::get('/semester-result', [App\Http\Controllers\StudentController::class, 'semester_result'])->name('semester.result');
Route::get('/student-result', [App\Http\Controllers\StudentController::class, 'student_result'])->name('student.result');

Route::get('/payment-scheme', [App\Http\Controllers\StudentController::class, 'payment_scheme'])->name('payment.scheme');
Route::get('/payment-voucher', [App\Http\Controllers\StudentController::class, 'payment_voucher'])->name('payment.voucher');
Route::get('/admin-payment-voucher/{st_id}', [App\Http\Controllers\StudentController::class, 'admin_payment_voucher'])->name('admin.payment.voucher');
Route::get('/semester-payment-voucher/{sem_id}', [App\Http\Controllers\StudentController::class, 'semester_payment_voucher'])->name('semester.payment.voucher');


// Course Add
Route::get('/new-course', [App\Http\Controllers\CourseController::class, 'new_course'])->name('new.course');
Route::post('/new-course', [App\Http\Controllers\CourseController::class, 'store_course'])->name('store.course');
Route::get('/course/{id}', [App\Http\Controllers\CourseController::class, 'update_course'])->name('update.course');
Route::put('/course/{id}', [App\Http\Controllers\CourseController::class, 'edit_course'])->name('edit.course');

// Add Teacher
Route::get('/add-teacher', [App\Http\Controllers\TeacherController::class, 'add_teacher'])->name('add.teacher');
Route::post('/add-teacher', [App\Http\Controllers\TeacherController::class, 'store_teacher'])->name('store.teacher');
Route::get('/teacher-lists', [App\Http\Controllers\TeacherController::class, 'teacher_lists'])->name('teacher.list');
Route::get('/teacher/{id}', [App\Http\Controllers\TeacherController::class, 'update_teacher'])->name('update.teacher');
Route::put('/teacher/{id}', [App\Http\Controllers\TeacherController::class, 'edit_teacher'])->name('edit.teacher');


//Add offer
Route::get('/new-offer', [App\Http\Controllers\OfferController::class, 'new_offer'])->name('new.offer');
Route::post('/new-offer', [App\Http\Controllers\OfferController::class, 'store_offer'])->name('store.offer');
Route::get('/edit-offer/{id}', [App\Http\Controllers\OfferController::class, 'edit_offer'])->name('edit.offer');
Route::put('/edit-offer/{id}', [App\Http\Controllers\OfferController::class, 'update_offer'])->name('update.offer');
Route::get('/update-course-outline/{id}', [App\Http\Controllers\OfferController::class, 'update_course_outline'])->name('update.course.outline');
Route::put('/update-course-outline/{id}', [App\Http\Controllers\OfferController::class, 'edit_course_outline'])->name('edit.course.outline');
Route::get('/course-enrolled-student/{id}', [App\Http\Controllers\OfferController::class, 'course_enrolled_student'])->name('course.enrolled.student');
Route::get('export/', [OfferController::class, 'export'])->name('export');


//enroll
Route::get('/enroll/show-enroll/{st_id}', [App\Http\Controllers\EnrollController::class, 'show_enroll'])->name('show.enroll');
Route::post('/enroll/show-enroll/{st_id}', [App\Http\Controllers\EnrollController::class, 'store_enroll'])->name('store.enroll');
// Update Enrollment
Route::get('/enroll/update-enroll/{id}', [App\Http\Controllers\EnrollController::class, 'update_enroll'])->name('update.enroll');
Route::put('/enroll/update-enroll/{id}', [App\Http\Controllers\EnrollController::class, 'edit_enroll'])->name('edit.enroll');
// Retake
Route::get('/enroll/retake-enroll/{id}', [App\Http\Controllers\EnrollController::class, 'retake_enroll'])->name('retake.enroll');
//delete
Route::get('/enroll/delte-enroll/{id}', [App\Http\Controllers\EnrollController::class, 'delete_enroll'])->name('delete.enroll');

// Enroll by Course
Route::get('/enroll/enroll-by-course', [App\Http\Controllers\EnrollController::class, 'enroll_by_course'])->name('enroll.by_course');
Route::get('/enroll/getcourse/{id}', [App\Http\Controllers\EnrollController::class, 'getCourse'])->name('get.course');
Route::get('/enroll/enrolled-student', [App\Http\Controllers\EnrollController::class, 'enrolled_student'])->name('enrolled.student');

// Student Report
Route::get('/enrollment-report', [App\Http\Controllers\EnrollController::class, 'enrollment_report'])->name('enrollment.report');


// InCourse Marks Submission
Route::get('/course-load', [App\Http\Controllers\TeacherController::class, 'course_load'])->name('course.load');
Route::get('/getcourseload/{id}', [App\Http\Controllers\TeacherController::class, 'getCourseLoad'])->name('get.course.load');
Route::get('/course-student', [App\Http\Controllers\TeacherController::class, 'course_student'])->name('course.student');
// Upload Result
Route::put('/incourse-marks/{o_id}', [App\Http\Controllers\TeacherController::class, 'incourse_marks'])->name('incourse.marks');
Route::put('/incourse-submission/{o_id}', [App\Http\Controllers\TeacherController::class, 'incourse_submission'])->name('incourse.submission');


// Incourse Marks Approval
Route::get('/incourse-approval', [App\Http\Controllers\OfferController::class, 'incourse_approval'])->name('incourse.approval');
Route::get('/incourse/getcourse/{id}', [App\Http\Controllers\OfferController::class, 'getIncourseCourse'])->name('get.incourse.course');
Route::get('/incourse/students', [App\Http\Controllers\OfferController::class, 'incourse_student'])->name('incourse.student');
Route::put('/incourse-approval/{o_id}', [App\Http\Controllers\OfferController::class, 'incourse_marks_approval'])->name('incourse.marks.approval');


// Final Marks Submission
Route::get('/final-submission', [App\Http\Controllers\TeacherController::class, 'final_submission'])->name('final_submission');
Route::get('/getfinalcourseload/{id}', [App\Http\Controllers\TeacherController::class, 'getFinalCourseLoad'])->name('get.final.course.load');
Route::get('/final-course-student', [App\Http\Controllers\TeacherController::class, 'final_course_student'])->name('final.course.student');
Route::put('/final-marks/{o_id}', [App\Http\Controllers\TeacherController::class, 'final_marks'])->name('final.marks');
Route::put('/final-submission/{o_id}', [App\Http\Controllers\TeacherController::class, 'final_marks_submission'])->name('final.marks.submission');
Route::get('/grade-sheet-submission/{o_id}', [App\Http\Controllers\TeacherController::class, 'grade_sheet'])->name('grade.sheet');
Route::put('/grade-sheet-submission/{o_id}', [App\Http\Controllers\TeacherController::class, 'grade_sheet_submission'])->name('grade.sheet.submission');

Route::get('/final-report', [App\Http\Controllers\TeacherController::class, 'final_report'])->name('final.report');
Route::get('/generate-attendance-marks', [App\Http\Controllers\TeacherController::class, 'generate_attendance_marks'])->name('generate.attendance.marks');

// Final Marks Approval
Route::get('/final-approval', [App\Http\Controllers\OfferController::class, 'final_approval'])->name('final.approval');
Route::get('/final/getcourse/{id}', [App\Http\Controllers\OfferController::class, 'getFinalCourse'])->name('get.final.course');
Route::get('/final/students', [App\Http\Controllers\OfferController::class, 'final_student'])->name('final.student');
Route::put('/final-approval/{o_id}', [App\Http\Controllers\OfferController::class, 'final_marks_approval'])->name('final.marks.approval');


Route::get('/class-routine', [App\Http\Controllers\OfferController::class, 'class_routine'])->name('class.routine');


Route::get('/admit-card', [App\Http\Controllers\StudentController::class, 'admit_card'])->name('admit.card');

// Message 
Route::get('/notify', [App\Http\Controllers\BackendController::class, 'notify'])->name('notify');
Route::get('/send-message', [App\Http\Controllers\BackendController::class, 'send_message'])->name('send.message');
Route::post('/send-messages', [App\Http\Controllers\BackendController::class, 'store_send_message'])->name('store.send.message');

// Student Mark Sheet
Route::get('/result', [App\Http\Controllers\BackendController::class, 'student_result'])->name('result');


// complete student
Route::get('/completed-student', [App\Http\Controllers\BackendController::class, 'completed_student'])->name('completed.student');
Route::put('/completed-student', [App\Http\Controllers\BackendController::class, 'certificate_generate'])->name('certificate.generate');
Route::get('/marksheet/{st_id}', [App\Http\Controllers\BackendController::class, 'marksheet'])->name('marksheet');

//Semester Report
Route::get('/semester-report', [App\Http\Controllers\BackendController::class, 'semester_report'])->name('semester.report');
Route::get('/semester-report-search', [App\Http\Controllers\BackendController::class, 'semester_report_search'])->name('semester.report.search');


// Semester Wise Result
Route::get('/semester-result', [App\Http\Controllers\BackendController::class, 'semester_result'])->name('semester.result');
Route::get('/semester-result-pdf', [App\Http\Controllers\BackendController::class, 'semester_result_pdf'])->name('semester.result.pdf');

//Self Enrollment
Route::get('/course-enroll', [App\Http\Controllers\StudentController::class, 'course_enroll'])->name('course.enroll');
Route::post('/course-enroll', [App\Http\Controllers\StudentController::class, 'store_course_enroll'])->name('store.course.enroll');

//Admit Card Verification
Route::get('/admit-card-verification/{st_roll}', [App\Http\Controllers\FrontendController::class, 'admit_card_verification'])->name('admit_card_verification');

/// Final Result
Route::get('/final-result', [App\Http\Controllers\BackendController::class, 'final_result'])->name('final.result');
Route::get('/final-result-pdf', [App\Http\Controllers\BackendController::class, 'final_result_pdf'])->name('final.result.pdf');
Route::get('/final-result-payment-pdf', [App\Http\Controllers\BackendController::class, 'final_result_payment_pdf'])->name('final.result.payment.pdf');
Route::get('/final-result-due-pdf', [App\Http\Controllers\BackendController::class, 'final_result_due_pdf'])->name('final.result.due.pdf');

//Attendance
Route::get('/attendance', [App\Http\Controllers\AttendanceController::class, 'attendance'])->name('attendance');
Route::post('/attendance/store/{date}', [App\Http\Controllers\AttendanceController::class, 'storeAttendance'])->name('attendance.store');


Route::get('/update-attendance', [App\Http\Controllers\AttendanceController::class, 'update_attendance'])->name('update.attendance');
Route::get('/edit-attendance/{offer_id}/{date}', [App\Http\Controllers\AttendanceController::class, 'edit_attendance'])->name('edit.attendance');
Route::put('/store-edit-attendance/{offer_id}/{date}', [App\Http\Controllers\AttendanceController::class, 'store_edit_attendance'])->name('store.edit.attendance');

Route::get('/attendance-report', [App\Http\Controllers\AttendanceController::class, 'attendance_report'])
    ->name('attendance.report');
Route::get('/attendance-report-pdf', [App\Http\Controllers\AttendanceController::class, 'attendance_report_pdf'])
    ->name('attendance.report.pdf');

Route::get('/view-attendance/{offer_id}/{enroll_id}', [App\Http\Controllers\AttendanceController::class, 'view_attendance'])
    ->name('view.attendance');

// Teaching Evaluation
Route::get('/teaching-evaluation/{id}', [App\Http\Controllers\TeachingEvaluationController::class, 'teaching_evaluation'])->name('teaching.evaluation');
Route::post('/store-teaching-evaluation/{id}', [App\Http\Controllers\TeachingEvaluationController::class, 'store_teaching_evaluation'])->name('store.teaching.evaluation');
Route::get('/new-evaluation-question', [App\Http\Controllers\TeachingEvaluationController::class, 'new_evaluation_question'])->name('new.evaluation.question');
Route::post('/store-evaluation-question', [App\Http\Controllers\TeachingEvaluationController::class, 'store_evaluation_question'])->name('store.evaluation.question');
Route::get('/edit-evaluation-question/{id}', [App\Http\Controllers\TeachingEvaluationController::class, 'edit_evaluation_question'])->name('edit.evaluation.question');
Route::put('/update-evaluation-question/{id}', [App\Http\Controllers\TeachingEvaluationController::class, 'update_evaluation_question'])->name('update.evaluation.question');

Route::get('/teaching/evaluation/getcourse/{id}', [App\Http\Controllers\TeachingEvaluationController::class, 'getTeachingEvaluationCourse'])->name('get.teaching.evaluation.course');
Route::get('/teaching-evaluation-report', [App\Http\Controllers\TeachingEvaluationController::class, 'teaching_evaluation_report'])->name('teaching.evaluation.report');
Route::get('/teaching-evaluation-report-pdf', [App\Http\Controllers\TeachingEvaluationController::class, 'teaching_evaluation_report_pdf'])->name('teaching.evaluation.report.pdf');