<x-layouts.app :title="__('Dashboard')">
    <style>
       
        

        .mark-card {
            max-width: 800px;
            margin: auto;
            border: 1px solid #ccc;
            padding: 30px;
            border-radius: 10px;
        }

        h2, h4 {
            text-align: center;
        }

        .school-header {
            margin-bottom: 40px;
        }

        .table th, .table td {
            padding: 10px !important;
            vertical-align: middle;
        }

        .footer {
            margin-top: 40px;
            text-align: right;
        }

        
    </style>
    <div class="container">
        <div class="row w-100 ">
            <div class="col-12 shadow-lg p-3 mb-4 bg-white rounded">
                <h1 class="text-center fw-bold text-success" style="text-shadow: 1px 1px 2px rgba(0,0,0,0.2);">{{ $final_exam_data->name }} Your Final Exam Marks</h1>
            </div>
        </div>
        <table class="table p-4 shadow-lg rounded bg-white">
           
            <tr><th>Register No:</th> <td>{{ $final_exam_data->regno }}</td></tr>
            <tr><th>Name:</th> <td>{{ $final_exam_data->name }}</td></tr>
            <tr><th>Stream:</th> <td>{{ $final_exam_data->strem }}</td></tr>

            <tr class="table-dark"><th>Subjects</th><th>Theory Marks</th></tr>
            <tr><td>{{ $final_exam_data->subject1 }}</td> <td id="marks1">{{ $final_exam_data->marks1 }}</td></tr>
            <tr><td>{{ $final_exam_data->subject2 }}</td> <td id="marks2">{{ $final_exam_data->marks2 }}</td></tr>
            <tr><td>{{ $final_exam_data->subject3 }}</td> <td id="marks3">{{ $final_exam_data->marks3 }}</td></tr>
            <tr><td>{{ $final_exam_data->subject4 }}</td> <td id="marks4">{{ $final_exam_data->marks4 }}</td></tr>
            <tr><td>{{ $final_exam_data->subject5 }}</td> <td id="marks5">{{ $final_exam_data->marks5 }}</td></tr>
            <tr><td>{{ $final_exam_data->subject6 }}</td> <td id="marks6">{{ $final_exam_data->marks6 }}</td></tr>
            <tr><td>Total Mark</td> <td id="totalMarks"></td></tr>
            <tr><td></td> <td ><button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#marksCardModal">
                View Mark Card
            </button></td></tr>
        </table>
    </div>
    <div class="modal fade" id="marksCardModal" tabindex="-1" aria-labelledby="marksCardLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content shadow-lg">
                <div class="modal-header">
                    <h5 class="modal-title" id="marksCardLabel">Student Mark Card</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="mark-card">
                    <div class="school-header">
                        <h2>XYZ PU College</h2>
                        <h4>Internal Assessment - Marks Statement</h4>
                        <hr>
                    </div>
                
                    <table class="table table-bordered">
                        <tr><th>Register No:</th> <td>{{ $final_exam_data->regno }}</td></tr>
                        <tr><th>Name:</th> <td>{{ $final_exam_data->name }}</td></tr>
                        <tr><th>Stream:</th> <td>{{ $final_exam_data->strem }}</td></tr>
                
                        <tr class="table-dark"><th>Subjects</th><th>Marks</th></tr>
                        <tr><td>{{ $final_exam_data->subject1 }}</td> <td>{{ $final_exam_data->marks1 }}</td></tr>
                        <tr><td>{{ $final_exam_data->subject2 }}</td> <td>{{ $final_exam_data->marks2 }}</td></tr>
                        <tr><td>{{ $final_exam_data->subject3 }}</td> <td>{{ $final_exam_data->marks3 }}</td></tr>
                        <tr><td>{{ $final_exam_data->subject4 }}</td> <td>{{ $final_exam_data->marks4 }}</td></tr>
                        <tr><td>{{ $final_exam_data->subject5 }}</td> <td>{{ $final_exam_data->marks5 }}</td></tr>
                        <tr><td>{{ $final_exam_data->subject6 }}</td> <td>{{ $final_exam_data->marks6 }}</td></tr>
                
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
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <a href="{{ route('students.print.final_exam') }}" class="btn btn-primary" target="blank" >
                        Print Mark Card
                    </a>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
        let total = 0;
        for (let i = 1; i <= 6; i++) {
            let mark = parseInt(document.getElementById('marks' + i).innerText) || 0;
            total += mark;
        }
        document.getElementById('totalMarks').innerText = total;
    });
        
    </script>
</x-layouts.app>