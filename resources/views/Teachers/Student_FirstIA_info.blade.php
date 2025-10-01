<x-layouts.app :title="__('Dashboard')">
    <div class="container">
        <div class="row">
            <h1 class="text-center mb-6 mt-3 text-success fw-bold shadow-lg rounded">All Students First IA Marks Information</h1>
          </div>

            @foreach ($data as $stream => $students)
    <h4 class="mt-4">{{ $stream }} Stream</h4>
    <table class="table table-bordered shadow-lg">
        <thead>
            <tr>
                <th>Register No</th>
                <th>Name</th>
                <th>Stream</th>
                {{-- Subject Header Row (from first student in group) --}}
                @if (isset($students[0]))
                    @for ($i = 1; $i <= 6; $i++)
                        @php $subject = 'subject' . $i; @endphp
                        @if (!empty($students[0]->$subject))
                            <th>{{ $students[0]->$subject }}</th>
                        @endif
                    @endfor
                @endif
            </tr>
        </thead>
        <tbody>
            @foreach ($students as $student)
                <tr>
                    <td>{{ $student->regno }}</td>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->strem }}</td>

                    @for ($i = 1; $i <= 6; $i++)
                        @php $mark = 'marks' . $i; @endphp
                        @if (!empty($student->$mark))
                            <td>{{ $student->$mark }}</td>
                        @endif
                    @endfor
                    <td><button type="button"  class="btn btn-primary mt-0.5">EDIT </button>
                        <button type="button"  class="btn btn-danger mt-0.5">EDIT </button>
                        <button type="button"  class="btn btn-success mt-0.5">EXPORT </button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endforeach

            

















            {{-- <table class="table table-bordered">
            @foreach ($data as $student)
                <tr><th>Register No:</th>
                    <th>Name:</th> 
                    <th>Stream:</th>
                    <th>{{ $data->subject1 }}</th>
                    <th>{{ $data->subject2 }}</th>
                    <th>{{ $data->subject3 }}</th>
                    <th>{{ $data->subject4 }}</th>
                    <th>{{ $data->subject5 }}</th>
                    <th>{{ $data->subject6 }}</th>
                </tr>   
                 <tr>   
                    <td>{{ $data->regno }}</td>
                    <td>{{ $data->name }}</td>
                    <td>{{ $data->strem }}</td>
                    <td>{{ $data->marks1 }}</td>
                    <td>{{ $data->marks2 }}</td>
                    <td>{{ $data->marks3 }}</td>
                    <td>{{ $data->marks4 }}</td>
                    <td>{{ $data->marks5 }}</td>
                    <td>{{ $data->marks6 }}</td>
                </tr>
              @endforeach  
                
            </table> --}}

        {{-- <table class="table table-bordered">
           
            <tr><th>Register No:</th> <td>{{ $data->regno }}</td></tr>
            <tr><th>Name:</th> <td>{{ $data->name }}</td></tr>
            <tr><th>Stream:</th> <td>{{ $data->strem }}</td></tr>

            <tr class="table-dark"><th>Subjects</th><th>Marks</th></tr>
            <tr><td>{{ $data->subject1 }}</td> <td>{{ $data->marks1 }}</td></tr>
            <tr><td>{{ $data->subject2 }}</td> <td>{{ $data->marks2 }}</td></tr>
            <tr><td>{{ $data->subject3 }}</td> <td>{{ $data->marks3 }}</td></tr>
            <tr><td>{{ $data->subject4 }}</td> <td>{{ $data->marks4 }}</td></tr>
            <tr><td>{{ $data->subject5 }}</td> <td>{{ $data->marks5 }}</td></tr>
            <tr><td>{{ $data->subject6 }}</td> <td>{{ $data->marks6 }}</td></tr>
        </table> --}}
    </div>
</x-layouts.app>