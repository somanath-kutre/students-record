<x-layouts.app :title="__('Dashboard')">
    <div class="container">
        <div class="row w-100 ">
            <div class="col-12 shadow-lg p-3 mb-4 bg-white rounded">
                <h1 class="text-center fw-bold text-success" style="text-shadow: 1px 1px 2px rgba(0,0,0,0.2);">Indoor Game Prizes for {{ $studentindoorgames->name }}</h1>
            </div>
        </div>
        

        <table class="table p-4 shadow-lg rounded bg-white">
            <tr>
                <th>Register No</th>
                <td>{{ $studentindoorgames->regno }}</td>
            </tr>
            <tr>
                <th>Name</th>
                <td>{{$studentindoorgames->name }}</td>
            </tr>
            <tr>
                <th>Email</th>
                <td>{{ $studentindoorgames->email }}</td>
            </tr>
            <tr>
                <th>Chess</th>
                <td>{{ $studentindoorgames->chess }}</td>
            </tr>
            <tr>
                <th>Carrom</th>
                <td>{{ $studentindoorgames->carrom }}</td>
            </tr>
            <tr>
                <th>Table Tennis</th>
                <td>{{ $studentindoorgames->tt }}</td>
            </tr>
            <tr>
                <th>Ludo</th>
                <td>{{ $studentindoorgames->ludo }}</td>
            </tr>
        </table>
        
    </div>
</x-layouts.app>