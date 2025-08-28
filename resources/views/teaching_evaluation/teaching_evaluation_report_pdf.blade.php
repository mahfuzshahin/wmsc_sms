<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teaching Evaluation</title>
    <style>
    /* body {
        font-family: Arial, sans-serif;
        margin: 20px;
        background-color: #f9f9f9;
        color: #333;
    } */

    h1 {
        text-align: center;
        color: #000;
    }

    /* .attendance-container {
        max-width: 800px;
        margin: 0 auto;
        background: #fff;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    } */


    @page {
        margin-top: 25px;
        margin-right: 25px;
        margin-bottom: 100px;
        margin-left: 25px;
    }

    .pagenum:before {
        content: counter(page);
    }

    footer {
        position: fixed;
        bottom: -60px;
        left: 0px;
        right: 0px;
        height: 50px;
        font-size: 14px !important;
        font-weight: bold;
        color: #000;
        text-align: center;
    }
    </style>
</head>

<body>
    <footer>
        <table width="50%" border="0" cellpadding="0" cellspacing="0">
            <tbody>
                <tr>
                    <td>Teacher</td>
                    <td>: {{$data->first()->offer->teacher->user->name ?? ''}}</td>
                    <td rowspan="3"><span class="pagenum"></span></td>
                </tr>
                <tr>
                    <td>Course Code and Title</td>
                    <td>: {{$data->first()->offer->course->c_no ?? ''}}:
                        {{$data->first()->offer->course->c_title ?? ''}}</td>
                </tr>
                <tr>
                    <td>Semester</td>
                    <td>: {{$data->first()->offer->semester->sem_name ?? ''}}
                        {{$data->first()->offer->semester->sem_year ?? ''}}</td>
                </tr>
            </tbody>
        </table>

    </footer>
    <div class="attendance-container">
        <h1>Teacing Evaluation </h1>

        <table width="100%" border="1" cellpadding="4" bordercolor="#000000" style="border-collapse: collapse;">
            <thead>
                <tr>
                    <th>Question</th>
                    @foreach($rating_types as $rating_type)
                    <th>{{ $rating_type->name }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach($questions as $question)
                <tr>
                    <td>{{ $question->question }}</td>
                    @foreach($rating_types as $rating_type)
                    <td>
                        @php
                        $ratingCount = $data->where('evaluation_id', $question->id)
                        ->where('rating_type_id', $rating_type->id)
                        ->sum('rating_count');
                        @endphp
                        {{ $ratingCount }}
                    </td>
                    @endforeach
                </tr>
                @endforeach
            </tbody>
        </table>

    </div>
</body>

</html>