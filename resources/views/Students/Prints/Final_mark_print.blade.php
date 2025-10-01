<!DOCTYPE html>
<html>
<head>
    <title>Student Mark Card</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @page {
            size: A4;
            margin: 3mm;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            padding: 40px;
            background-color: #ffc477;
            color: #000;
        }

        .mark-card {
            max-width: 1000px;
            height: 950px;
            margin: auto;
            border: 2px solid #ccc;
            padding: 10px;
            border-radius: 10px;
        }

        h2, h4 {
            text-align: center;
        }

        .school-header {
            padding-top:40px;
            margin-bottom: 70px;
        }

        .table th, .table td {
            
            padding: 10px !important;
            vertical-align: middle;
        }

        .footer {
            margin-top: 80px;
            text-align: right;
        }

        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body onload="window.print()">

<div class="mark-card">
    <div class="school-header" style="text-align: center; display: flex; flex-direction: column; align-items: center;">
        <img src="http://127.0.0.1:8000/images/school_logo_new.png" style="width:100px;height:auto;">
        <h2>XYZ PU College</h2>
        <h4>First Internal Assessment - Marks Statement</h4>
        <hr style="width: 100%;">
    </div>

    <div class="row">
        <div class="col-md-6">
         <h3 class="text-center">Register No: {{ $final_exam_data->regno }}</h3>
        </div>
        <div class="col-md-6">
         <h3 class="text-center">Name: {{ $final_exam_data->name }}</h3>
        </div>
     </div>
     <div>
         <div class="row mt-3">
             <h4 class="text-center"> Stream:{{ $final_exam_data->strem }}</h4>
         </div>
     </div>
    <table class="table table-bordered mt-4">
        
        {{-- <tr><th>Register No:</th> <td>{{ $first_ia_data->regno }}</td></tr>
        <tr><th>Name:</th> <td>{{ $first_ia_data->name }}</td></tr>
        <tr><th>Stream:</th> <td>{{ $first_ia_data->strem }}</td></tr> --}}

        <tr class="table-dark"><th>Subjects</th><th>Marks</th></tr>
        <tr><td>{{ $final_exam_data->subject1 }}</td> <td>{{ $final_exam_data->marks1 }}/20</td></tr>
        <tr><td>{{ $final_exam_data->subject2 }}</td> <td>{{ $final_exam_data->marks2 }}/20</td></tr>
        <tr><td>{{ $final_exam_data->subject3 }}</td> <td>{{ $final_exam_data->marks3 }}/20</td></tr>
        <tr><td>{{ $final_exam_data->subject4 }}</td> <td>{{ $final_exam_data->marks4 }}/20</td></tr>
        <tr><td>{{ $final_exam_data->subject5 }}</td> <td>{{ $final_exam_data->marks5 }}/20</td></tr>
        <tr><td>{{ $final_exam_data->subject6 }}</td> <td>{{ $final_exam_data->marks6 }}/20</td></tr>

        <tr>
            <th>Total Marks</th>
            <td>
                {{
                    $final_exam_data->marks1 +
                    $final_exam_data->marks2 +
                    $final_exam_data->marks3 +
                    $final_exam_data->marks4 +
                    $final_exam_data->marks5 +
                    $final_exam_data->marks6
                }}
            </td>
        </tr>
    </table>

    <div class="footer">
        <p>Principal Signature: ___________________</p>
    </div>
</div>
<script></script>

</body>
</html>
