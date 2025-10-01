<x-layouts.app :title="__('Dashboard')">
    <div class="container">
        <div class="row">
            <h1 class="text-center mb-6 mt-3 text-success fw-bold shadow-lg rounded">All Students Final Exam Marks Information</h1>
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
                <th>Action</th>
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

    </div>
</x-layouts.app>