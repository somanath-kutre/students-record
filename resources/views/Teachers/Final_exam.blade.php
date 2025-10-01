<x-layouts.app :title="__('Dashboard')">
    <div class="container mt-5">
        <div class="row w-100 ">
            <div class="col-12 shadow-lg p-3 mb-4 bg-white rounded">
                <h1 class="text-center fw-bold text-success" style="text-shadow: 1px 1px 2px rgba(0,0,0,0.2);">Submit Final Exam Marks</h1>
            </div>
        </div>
        <!-- Display success message -->
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form action="{{ route('teachers.exam_store') }}" method="POST" class="p-4 shadow-lg rounded bg-white">
            @csrf

            <!-- Registration Number -->
            <div class="mb-3">
                <label for="regno" class="form-label fw-bold">Registration No.</label>
                <input type="text" class="form-control border-primary" name="regno" required placeholder="Enter Registration No">
                @error('regno') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <!-- Student Name -->
            <div class="mb-3">
                <label for="name" class="form-label fw-bold">Student Name</label>
                <input type="text" class="form-control border-primary" name="name" required placeholder="Enter Student Name">
                @error('name') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <!-- Marks for 6 Subjects -->
            <div class="row">
                @for($i = 1; $i <= 6; $i++)
                    <div class="col-md-4 mb-3">
                        <label for="marks{{ $i }}" class="form-label fw-bold">Marks {{ $i }}</label>
                        <input type="number" class="form-control border-primary" name="marks{{ $i }}" required min="0" max="100" placeholder="Enter Marks">
                        @error("marks$i") <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                @endfor
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn btn-primary mt-3">Submit</button>
        </form>
    </div>
</x-layouts.app>
