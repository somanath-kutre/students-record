<x-layouts.app :title="__('Dashboard')">
    <div class="container">
        <div class="row">
          <h1 class="text-center mb-6 mt-3 text-success fw-bold shadow-lg rounded">All Students Information</h1>
        </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered shadow-lg">
        <thead class="table-dark">
            <tr>
                <th>Register No</th>
                <th>Name</th>
                <th>Email</th>
                <th>Date of Birth</th>
                <th>Gender</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($students as $student)
                <tr>
                    <td>{{ $student->regno }}</td>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->email }}</td>
                    <td>{{ $student->dob }}</td>
                    <td>{{ ucfirst($student->gender) }}</td>
                    <td>{{ $student->phone }}</td>
                    <td>{{ $student->address }}</td>
                   <td> {{-- <button type="button" href="{{route('teachers.edit.student.info.show',$student->id)}}"  class="btn btn-primary mt-0.5">EDIT </button> --}}
                        <a href="{{ route('teachers.edit.student.info.show', $student->id) }}" class="btn btn-primary btn-sm">Edit</a>
                        <form action="{{ route('teachers.delete.student.info', $student->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Are you sure?')" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                        <button type="button"  class="btn btn-success btn-sm mt-1">EXPORT </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">No student records found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    </div>
</x-layouts.app>