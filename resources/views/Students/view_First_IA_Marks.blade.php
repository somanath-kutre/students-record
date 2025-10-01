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
                <h1 class="text-center fw-bold text-success" style="text-shadow: 1px 1px 2px rgba(0,0,0,0.2);">{{ $first_ia_data->name }} Your First IA Marks</h1>
            </div>
        </div>
        <table class="table p-4 shadow-lg rounded bg-white"  >
           
            <tr><th>Register No:</th> <td>{{ $first_ia_data->regno }}</td></tr>
            <tr><th>Name:</th> <td>{{ $first_ia_data->name }}</td></tr>
            <tr><th>Stream:</th> <td>{{ $first_ia_data->strem }}</td></tr>

            <tr class="table-dark"><th>Subjects</th><th>Marks</th></tr>
            <tr><td>{{ $first_ia_data->subject1 }}</td> <td id="marks1">{{ $first_ia_data->marks1 }}</td></tr>
            <tr><td>{{ $first_ia_data->subject2 }}</td> <td id="marks2">{{ $first_ia_data->marks2 }}</td></tr>
            <tr><td>{{ $first_ia_data->subject3 }}</td> <td id="marks3">{{ $first_ia_data->marks3 }}</td></tr>
            <tr><td>{{ $first_ia_data->subject4 }}</td> <td id="marks4">{{ $first_ia_data->marks4 }}</td></tr>
            <tr><td>{{ $first_ia_data->subject5 }}</td> <td id="marks5">{{ $first_ia_data->marks5 }}</td></tr>
            <tr><td>{{ $first_ia_data->subject6 }}</td> <td id="marks6">{{ $first_ia_data->marks6 }}</td></tr>
            <tr><th>Total Marks</th> <td id="totalMarks"></td></tr>
            <tr><th></th> <td ><button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#marksCardModal">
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
                        <tr><th>Register No:</th> <td>{{ $first_ia_data->regno }}</td></tr>
                        <tr><th>Name:</th> <td>{{ $first_ia_data->name }}</td></tr>
                        <tr><th>Stream:</th> <td>{{ $first_ia_data->strem }}</td></tr>
                
                        <tr class="table-dark"><th>Subjects</th><th>Marks</th></tr>
                        <tr><td>{{ $first_ia_data->subject1 }}</td> <td>{{ $first_ia_data->marks1 }}</td></tr>
                        <tr><td>{{ $first_ia_data->subject2 }}</td> <td>{{ $first_ia_data->marks2 }}</td></tr>
                        <tr><td>{{ $first_ia_data->subject3 }}</td> <td>{{ $first_ia_data->marks3 }}</td></tr>
                        <tr><td>{{ $first_ia_data->subject4 }}</td> <td>{{ $first_ia_data->marks4 }}</td></tr>
                        <tr><td>{{ $first_ia_data->subject5 }}</td> <td>{{ $first_ia_data->marks5 }}</td></tr>
                        <tr><td>{{ $first_ia_data->subject6 }}</td> <td>{{ $first_ia_data->marks6 }}</td></tr>
                
                        <tr>
                            <th>Total Marks</th>
                            <td>
                                {{
                                    $first_ia_data->marks1 +
                                    $first_ia_data->marks2 +
                                    $first_ia_data->marks3 +
                                    $first_ia_data->marks4 +
                                    $first_ia_data->marks5 +
                                    $first_ia_data->marks6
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
                    <a href="{{ route('students.print.first.ia') }}" class="btn btn-primary" target="blank" >
                        Print Mark Card
                    </a>
                </div>
            </div>
        </div>
    </div>
    <script>
        $(document).ready(function () {
            $('#printMarkCard').click(function (e) {
                e.preventDefault();
    
                let content = $('#markCardContent').html();
    
                let html = `
                <html>
                    <head>
                        <title>Mark Card</title>
                        <style>
                            body { font-family: Arial, sans-serif; padding: 20px; }
                            table { width: 100%; border-collapse: collapse; margin-top: 10px; }
                            th, td { border: 1px solid #000; padding: 8px; text-align: left; }
                            .table-dark th { background-color: #e5e5e5; }
                            th { background-color: #f0f0f0; }
                        </style>
                    </head>
                    <body>
                        ${content}
                    </body>
                </html>`;
    
                // let printWindow = window.open('', '', 'width=800,height=600');
                // printWindow.document.write(html);
                // printWindow.document.close("self");
                // printWindow.focus();
                // printWindow.print();
                // printWindow.close();
            });
        });
    </script>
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