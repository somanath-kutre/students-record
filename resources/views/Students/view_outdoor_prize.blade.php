<x-layouts.app :title="__('Dashboard')">
    <div class="container">
        <div class="row w-100 ">
            <div class="col-12 shadow-lg p-3 mb-4 bg-white rounded">
                <h1 class="text-center fw-bold text-success" style="text-shadow: 1px 1px 2px rgba(0,0,0,0.2);">Outoor Game Prizes for {{ $studentoutdoorgames->name }}</h1>
            </div>
        </div>
        

        <table class="table p-4 shadow-lg rounded bg-white">
            <tr>
                <th>Register No</th>
                <td>{{ $studentoutdoorgames->regno }}</td>
            </tr>
            <tr>
                <th>Name</th>
                <td>{{$studentoutdoorgames->name }}</td>
            </tr>
            <tr>
                <th>Email</th>
                <td>{{ $studentoutdoorgames->email }}</td>
            </tr>
            <tr>
                <th>Cricket</th>
                <td>{{ $studentoutdoorgames->cricket }}</td>
            </tr>
            <tr>
                <th>Football</th>
                <td>{{ $studentoutdoorgames->football }}</td>
            </tr>
            <tr>
                <th>Volly-Ball</th>
                <td>{{ $studentoutdoorgames->vollyball }}</td>
            </tr>
            <tr>
                <th>Hand-Ball</th>
                <td>{{ $studentoutdoorgames->hand_ball }}</td>
            </tr>
            <tr>
                <th>100 Mtr Running</th>
                <td>{{ $studentoutdoorgames->hundred }}</td>
            </tr>
            <tr>
                <th>400 Mtr Running</th>
                <td>{{ $studentoutdoorgames->four_hundred }}</td>
            </tr>
            <tr>
                <th>1600 Mtr Running</th>
                <td>{{ $studentoutdoorgames->sexteen_hundred }}</td>
            </tr>
            <tr>
                <th>Relay</th>
                <td>{{ $studentoutdoorgames->relay }}</td>
            </tr>
        </table>
        
    </div>
</x-layouts.app>