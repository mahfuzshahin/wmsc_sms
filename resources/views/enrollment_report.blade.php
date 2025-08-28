<!DOCTYPE html>
<html>
<head>
    <title>Hi</title>
</head>
<body>
    
    <table class="table table-hover mb-0" style="text-align:left;">
                                
                                <tr>
                                    <th>Course: {{$data->first()->offer->course->c_no}}</th>
                                    <th>Credit: {{$data->first()->offer->course->c_credit}}</th>
                                </tr>
                                <tr>
                                    <th>Teacher: {{$data->first()->offer->teacher->user->name}}</th>
                                    <th>Time: {{$data->first()->offer->o_time}}</th>
                                </tr>
                                <tr>
                                    <th>Total Student: {{$data->count()}}</th>
                                    <th><a>Report Down load</a></th>
                                </tr>
                               
                            </table><!--end /table-->
</body>
</html>