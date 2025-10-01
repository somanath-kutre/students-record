<x-layouts.app :title="__('Dashboard')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <div class="row w-100 ">
            <div class="col-12 shadow-lg p-3 mb-4 bg-white rounded">
                <h1 class="text-center fw-bold text-success" style="text-shadow: 1px 1px 2px rgba(0,0,0,0.2);">Students information</h1>
            </div>
        </div>
       
        @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    
    <table class="table  p-4 shadow-lg rounded bg-white">
        @forelse($student as $student_data)
        <tr><th>Register No:</th> <td>{{ $student_data->regno }}</td></tr>
        <tr><th>Name:</th> <td>{{ $student_data->name }}</td></tr>
        <tr><th>E-mail:</th> <td>{{ $student_data->email }}</td></tr>
        <tr><th>Date Of Birth</th> <td>{{ $student_data->dob }}</td></tr>
        <tr><th>Gender</th> <td>{{ $student_data->gender }}</td></tr>
        <tr><th>Phone No.</th> <td>{{ $student_data->phone }}</td></tr>
        <tr><th>Address</th> <td>{{ $student_data->address}}</td></tr>
        <tr><th>Created Date/Time</th> <td>{{ $student_data->created_at}}</td></tr>
        @empty
        <tr>
            <td colspan="7" class="text-center">No student records found</td>
        </tr>
      @endforelse
    </table>

    
       
    </div>
    
</x-layouts.app>
