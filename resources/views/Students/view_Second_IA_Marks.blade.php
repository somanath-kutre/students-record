<x-layouts.app :title="__('Dashboard')">
    <div class="container">
        <div class="row w-100 ">
            <div class="col-12 shadow-lg p-3 mb-4 bg-white rounded">
                <h1 class="text-center fw-bold text-success" style="text-shadow: 1px 1px 2px rgba(0,0,0,0.2);">{{ $second_ia_data->name }} Your Second IA Marks</h1>
            </div>
        </div>
        <table class="table p-4 shadow-lg rounded bg-white">
           
            <tr><th>Register No:</th> <td>{{ $second_ia_data->regno }}</td></tr>
            <tr><th>Name:</th> <td>{{ $second_ia_data->name }}</td></tr>
            <tr><th>Stream:</th> <td>{{ $second_ia_data->strem }}</td></tr>

            <tr class="table-dark"><th>Subjects</th><th>Marks</th></tr>
            <tr><td>{{ $second_ia_data->subject1 }}</td> <td id="marks1">{{ $second_ia_data->marks1 }}</td></tr>
            <tr><td>{{ $second_ia_data->subject2 }}</td> <td id="marks2">{{ $second_ia_data->marks2 }}</td></tr>
            <tr><td>{{ $second_ia_data->subject3 }}</td> <td id="marks3">{{ $second_ia_data->marks3 }}</td></tr>
            <tr><td>{{ $second_ia_data->subject4 }}</td> <td id="marks4">{{ $second_ia_data->marks4 }}</td></tr>
            <tr><td>{{ $second_ia_data->subject5 }}</td> <td id="marks5">{{ $second_ia_data->marks5 }}</td></tr>
            <tr><td>{{ $second_ia_data->subject6 }}</td> <td id="marks6">{{ $second_ia_data->marks6 }}</td></tr>
            <tr><td>Total Marks</td> <td id="totalMarks"></td></tr>
            <tr><td></td> <td > <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#marksCardModal">
                                                                        View Mark Card
                                                                         </button></td></tr>
        </table>
        <div class="modal fade" id="marksCardModal" tabindex="-1" aria-labelledby="marksCardLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content shadow-lg">
                    <div class="modal-header">
                        <h5 class="modal-title" id="marksCardLabel">Student Mark Card</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    
                    <div class="mark-card p-3">
                        <div class="school-header text-center">
                            <h2>XYZ PU College</h2>
                            <h4>Internal Assessment - Marks Statement</h4>
                            <hr>
                        </div>
        
                        <table class="table table-bordered">
                            <tr><th>Register No:</th> <td>{{ $second_ia_data->regno }}</td></tr>
                            <tr><th>Name:</th> <td>{{ $second_ia_data->name }}</td></tr>
                            <tr><th>Stream:</th> <td>{{ $second_ia_data->strem }}</td></tr>
        
                            <tr class="table-dark"><th>Subjects</th><th>Marks</th></tr>
                            <tr><td>{{ $second_ia_data->subject1 }}</td> <td>{{ $second_ia_data->marks1 }}</td></tr>
                            <tr><td>{{ $second_ia_data->subject2 }}</td> <td>{{ $second_ia_data->marks2 }}</td></tr>
                            <tr><td>{{ $second_ia_data->subject3 }}</td> <td>{{ $second_ia_data->marks3 }}</td></tr>
                            <tr><td>{{ $second_ia_data->subject4 }}</td> <td>{{ $second_ia_data->marks4 }}</td></tr>
                            <tr><td>{{ $second_ia_data->subject5 }}</td> <td>{{ $second_ia_data->marks5 }}</td></tr>
                            <tr><td>{{ $second_ia_data->subject6 }}</td> <td>{{ $second_ia_data->marks6 }}</td></tr>
        
                            <tr>
                                <th>Total Marks</th>
                                <td>
                                    {{
                                        $second_ia_data->marks1 +
                                        $second_ia_data->marks2 +
                                        $second_ia_data->marks3 +
                                        $second_ia_data->marks4 +
                                        $second_ia_data->marks5 +
                                        $second_ia_data->marks6
                                    }}
                                </td>
                            </tr>
                        </table>
        
                        <div class="footer mt-4">
                            <p style="text-align: right">Principal Signature: ___________________</p>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <a href="{{ route('students.print.second.ia') }}" class="btn btn-primary" target="blank" >
                            Print Mark Card
                        </a>
                    </div>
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