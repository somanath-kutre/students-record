<x-layouts.app :title="__('Dashboard')">
    <div class="container">
        @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row">
        <h1 class="text-center mb-6 mt-3 text-success fw-bold shadow-lg rounded">All Students Indoor Sports Prize Information</h1>
      </div>

    <table class="table table-bordered shadow-lg">
        <thead class="table-dark">
            <tr>
                <th>Registration Number</th>
                <th>Name</th>
                <th>cricket</th>
                <th>football</th>
                <th>vollyball</th>
                <th>hundred</th>
                <th>vollyball</th>
                <th>four_hundred</th>
                <th>sexteen_hundred</th>
                <th>relay</th>
                <th>Action</th>
                
            </tr>
        </thead>
        <tbody>
            @forelse($Outdoor_Games as $outdoor)
                <tr>
                    <td>{{ $outdoor->regno }}</td>
                    <td>{{ $outdoor->name }}</td>
                    <td>{{ $outdoor->cricket }}</td>
                    <td>{{ $outdoor->football }}</td>
                    <td>{{ $outdoor->vollyball }}</td>
                    <td>{{ $outdoor->hand_ball }}</td>
                    <td>{{ $outdoor->hundred}}</td>
                    <td>{{ $outdoor->four_hundred }}</td>
                    <td>{{ $outdoor->sexteen_hundred }}</td>
                    <td>{{ $outdoor->relay }}</td>
                    <td><button type="button"  class="btn btn-primary mt-0.5">EDIT </button>
                        <button type="button"  class="btn btn-danger mt-0.5">EDIT </button>
                        <button type="button"  class="btn btn-success mt-0.5">EXPORT </button>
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