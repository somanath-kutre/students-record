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
                <th>Chess</th>
                <th>Carrom</th>
                <th>Table Tannis</th>
                <th>Ludo</th>
                
            </tr>
        </thead>
        <tbody>
            @forelse($indoor_games as $indoor)
                <tr>
                    <td>{{ $indoor->regno }}</td>
                    <td>{{ $indoor->name }}</td>
                    <td>{{ $indoor->chess }}</td>
                    <td>{{ $indoor->carrom }}</td>
                    <td>{{ $indoor->tt }}</td>
                    <td>{{ $indoor->Ludo }}</td>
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