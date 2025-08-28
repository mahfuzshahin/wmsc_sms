 <!-- leftbar-tab-menu -->
 <div class="leftbar-tab-menu">
     <div class="main-icon-menu">
         <a href="{{route('home')}}" class="logo logo-metrica d-block text-center">
             <span>
                 <img src="{{ URL::asset('assets/images/logo-sm.png')}}" alt="logo-small" class="logo-sm">
             </span>
         </a>
         <nav class="nav">
             <a href="#MetricaDashboard" class="nav-link" data-toggle="tooltip-custom" data-placement="right"
                 data-trigger="hover" title="" data-original-title="Dashboard">
                 <i data-feather="monitor" class="align-self-center menu-icon icon-dual"></i>
             </a>
             @if(Auth::user()->role_id == 1)
             <a href="#MetricaPayment" class="nav-link" data-toggle="tooltip-custom" data-placement="right"
                 data-trigger="hover" title="" data-original-title="Payment">
                 <i data-feather="package" class="align-self-center menu-icon icon-dual"></i>
             </a>
             @endif
             <!--end MetricaDashboards-->
             @if(Auth::user()->role_id == 1)
             <a href="#MetricaApps" class="nav-link" data-toggle="tooltip-custom" data-placement="right"
                 data-trigger="hover" title="" data-original-title="Configuration">
                 <i data-feather="settings" class="align-self-center menu-icon icon-dual"></i>
             </a>
             @endif
         </nav>
         <!--end nav-->
         <div class="pro-metrica-end">
             <!-- <a href="" class="help" data-toggle="tooltip-custom" data-placement="right"  data-trigger="hover" title="" data-original-title="Chat">
                        <i data-feather="message-circle" class="align-self-center menu-icon icon-md icon-dual mb-4"></i> 
                    </a> -->
             <a href="" class="profile">
                 <img src="{{ asset('profile_picture')}}/{{ Auth::user()->picture }}" alt="profile-user"
                     class="rounded-circle thumb-sm">
             </a>
         </div>
     </div>
     <!--end main-icon-menu-->

     <div class="main-menu-inner">
         <!-- LOGO -->
         <div class="topbar-left">
             <a href="{{route('home')}}" class="logo">
                 <span>
                     <p>SMS</p>
                 </span>
             </a>
         </div>
         <!--end logo-->
         <div class="menu-body slimscroll">
             <div id="MetricaDashboard" class="main-icon-menu-pane">
                 <div class="title-box">
                     <h6 class="menu-title">Dashboard</h6>
                 </div>
                 <ul class="nav metismenu">
                     <li class="nav-item"><a class="nav-link" href="{{route('home')}}">Home</a></li>
                     @if(Auth::user()->role_id == 1)
                     <li class="nav-item">
                         <a class="nav-link" href="javascript: void(0);"><span class="w-100">Student</span><span
                                 class="menu-arrow"><i class="mdi mdi-chevron-right"></i></span></a>
                         <ul class="nav-second-level" aria-expanded="false">
                             <li><a href="{{route('add.student')}}">Add Student</a></li>
                             <li><a href="{{route('student.list')}}">Student Lists</a></li>
                         </ul>
                     </li>
                     <!--end nav-item-->
                     <li class="nav-item">
                         <a class="nav-link" href="javascript: void(0);"><span class="w-100">Teacher</span><span
                                 class="menu-arrow"><i class="mdi mdi-chevron-right"></i></span></a>
                         <ul class="nav-second-level" aria-expanded="false">
                             <li><a href="{{route('add.teacher')}}">Add Teacher</a></li>
                             <li><a href="{{route('teacher.list')}}">Teacher Lists</a></li>
                         </ul>
                     </li>
                     <!--end nav-item-->
                     <li class="nav-item"><a class="nav-link" href="{{route('enroll')}}">Course Enrollment</a></li>
                     <li class="nav-item"><a class="nav-link" href="{{route('enroll.by_course')}}">Enrolled Student By
                             Course</a></li>

                     <li class="nav-item">
                         <a class="nav-link" href="{{route('final.approval')}}">Final Marks Approval</a>
                     </li>
                     <li class="nav-item">
                         <a class="nav-link" href="{{route('semester.result')}}">Semester Result</a>
                     </li>
                     <li class="nav-item">
                         <a class="nav-link" href="{{route('completed.student')}}">Credit Completed</a>
                     </li>
                     <li class="nav-item"><a class="nav-link" href="{{route('teaching.evaluation.report')}}">Instruction
                             Evaluation
                         </a></li>
                     <!-- <li class="nav-item">
                         <a class="nav-link" href="{{route('notify')}}">Send Message by Intake</a>
                     </li> -->
                     @elseif(Auth::user()->role_id == 2)

                     <li class="nav-item"><a class="nav-link" href="{{route('final_submission')}}">Final Marks
                             Submission</a></li>
                     <li class="nav-item"><a class="nav-link" href="{{route('attendance')}}">Attendance Entry</a></li>
                     <li class="nav-item"><a class="nav-link" href="{{route('update.attendance')}}">Attendance
                             Update</a></li>
                     <li class="nav-item"><a class="nav-link" href="{{route('attendance.report')}}">Attendance
                             Report</a></li>

                     @elseif(Auth::user()->role_id == 3)
                     <li class="nav-item">
                         <a class="nav-link" href="{{route('course.enroll')}}">Course Enroll</a>
                     </li>
                     <li class="nav-item"><a class="nav-link" href="{{route('result')}}">Result
                         </a>
                     </li>

                     <li class="nav-item"><a class="nav-link" href="{{route('admit.card')}}">Admit Card
                         </a>
                     </li>
                     <li class="nav-item"><a class="nav-link" href="{{route('payment.scheme')}}">Payment Ledger
                         </a>
                     </li>
                     @else
                     @endif
                 </ul>
             </div>
             @if(Auth::user()->role_id == 1)
             <div id="MetricaPayment" class="main-icon-menu-pane">
                 <div class="title-box">
                     <h6 class="menu-title">Payment</h6>
                 </div>
                 <ul class="nav metismenu">


                     <li class="nav-item"><a class="nav-link" href="{{route('new.payment')}}">Payment</a></li>

                     <li class="nav-item"><a class="nav-link" href="{{route('payment.report')}}">Payment
                             Report by Intake</a>
                     </li>

                     <!-- <li class="nav-item">
                         <a class="nav-link" href="{{route('date.payment.report')}}">Date Wise Payment Report</a>
                     </li> -->
                     <li class="nav-item">
                         <a class="nav-link" href="{{route('individual.payment.report')}}">Payment Report</a>
                     </li>
                     <!-- <li class="nav-item">
                         <a class="nav-link" href="{{route('notify')}}">Send Message by Intake</a>
                     </li> -->
                 </ul>
             </div>
             @endif

             <div id="MetricaApps" class="main-icon-menu-pane">
                 <div class="title-box">
                     <h6 class="menu-title">Configuration</h6>
                 </div>
                 <ul class="nav metismenu">

                     <li class="nav-item"><a class="nav-link" href="{{route('new.semester')}}">Semester</a></li>
                     <li class="nav-item"><a class="nav-link" href="{{route('new.syllabus')}}">Syllabus</a></li>
                     <li class="nav-item"><a class="nav-link" href="{{route('new.course')}}">Course</a></li>
                     <li class="nav-item"><a class="nav-link" href="{{route('new.offer')}}">Courses Offered</a></li>
                     <li class="nav-item"><a class="nav-link" href="{{route('new.fees')}}">Fees</a></li>
                     <li class="nav-item"><a class="nav-link" href="{{route('class.routine')}}">Class Routine</a></li>
                     <li class="nav-item"><a class="nav-link" href="{{route('new.evaluation.question')}}">Instruction
                             Evaluation
                             Form</a></li>
                 </ul>
             </div><!-- end Crypto -->


         </div>
         <!--end menu-body-->
     </div><!-- end main-menu-inner-->
 </div>
 <!-- end leftbar-tab-menu-->