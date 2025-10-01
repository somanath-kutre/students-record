<x-layouts.app :title="__('Dashboard')">
    <div class="container mt-5">
        <!-- Tabs Navigation -->
        <ul class="nav nav-tabs" id="myTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="subjects-tab" data-bs-toggle="tab" data-bs-target="#subjects" type="button" role="tab">
                    Add Subjects
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="firstIA-tab" data-bs-toggle="tab" data-bs-target="#firstIA" type="button" role="tab">
                    First IA
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="secondIA-tab" data-bs-toggle="tab" data-bs-target="#secondIA" type="button" role="tab">
                    Second IA
                </button>
            </li>
        </ul>

        <div class="tab-content mt-3" id="myTabContent">

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <!-- Tab 1: Add Subjects -->
            <div class="tab-pane fade show active" id="subjects" role="tabpanel">
                <h1 class="text-center mb-6 mt-3 text-success fw-bold shadow-lg rounded">ADD SUBJECTS</h1>
                <form action="{{ route('teachers.subjectsadd') }}" method="POST" class="p-4 shadow-lg rounded bg-white">
                    @csrf
                    <div>
                        <label for="regno" class="fw-bold">Registration No.</label>
                        <input type="text" class="form-control border-primary" name="regno" placeholder="Enter Registration Number" required>
                    </div>
                    <div>
                        <label for="strem" class="fw-bold">Your Stream</label>
                        <input type="text" class="form-control border-primary" name="strem" placeholder="Enter Students Stream" required>
                    </div>
                    <div class="row">
                        
                            @for($i = 1; $i <= 6; $i++)
                            <div class="col-md-4 mb-3">
                                <label for="subject{{ $i }}" class="fw-bold">Subject {{ $i }}</label>
                                <input type="text" class="form-control border-primary" name="subject{{ $i }}" placeholder="Enter subject{{ $i }}"  required>
                            </div>
                             @endfor
                        
                    </div>
                    <button type="submit" class="btn btn-primary mt-3">Submit</button>
                </form>
            </div>

            <!-- Tab 2: First IA -->
            <div class="tab-pane fade" id="firstIA" role="tabpanel">
                <div class="container">
                    <h3 class="text-center mb-6 mt-3 text-success fw-bold shadow-lg rounded">First IA Records</h3>
                    <form action="{{ route('teachers.IA.store') }}" method="POST" class="p-4 shadow-lg rounded bg-white">
                        @csrf

                        <div class="mb-3">
                            <label for="regno" class="form-label fw-bold">Registration No.</label>
                            <input type="text" class="form-control border-primary" name="regno" required placeholder="Enter Registration No">
                            @error('regno') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="name" class="form-label fw-bold">Student Name</label>
                            <input type="text" class="form-control border-primary" name="name" required placeholder="Enter Student Name">
                            @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="row">
                            @for($i = 1; $i <= 6; $i++)
                                <div class="col-md-4 mb-3">
                                    <label for="marks{{ $i }}" class="form-label fw-bold">Marks {{ $i }}</label>
                                    <input type="number" class="form-control border-primary" name="marks{{ $i }}" required min="0" max="100" placeholder="Enter Marks">
                                    @error("marks$i") <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                            @endfor
                        </div>

                        <button type="submit" class="btn btn-primary mt-3">Submit</button>
                    </form>
                </div>
            </div>

            <!-- Tab 3: Second IA -->
            <div class="tab-pane fade" id="secondIA" role="tabpanel">
                <h1 class="text-center mb-6 mt-3 text-success fw-bold shadow-lg rounded">Second IA Marks</h1>
                <form action="{{ route('teachers.second.IA.store') }}" method="POST" class="p-4 shadow-lg rounded bg-white">
                    @csrf

                    <div class="mb-3">
                        <label for="regno" class="form-label fw-bold">Registration No.</label>
                        <input type="text" class="form-control border-primary" name="regno" required placeholder="Enter Registration No">
                        @error('regno') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="name" class="form-label fw-bold">Student Name</label>
                        <input type="text" class="form-control border-primary" name="name" required placeholder="Enter Student Name">
                        @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="row">
                        @for($i = 1; $i <= 6; $i++)
                            <div class="col-md-4 mb-3">
                                <label for="marks{{ $i }}" class="form-label fw-bold">Marks {{ $i }}</label>
                                <input type="number" class="form-control border-primary" name="marks{{ $i }}" required min="0" max="100" placeholder="Enter Marks">
                                @error("marks$i") <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                        @endfor
                    </div>

                    <button type="submit" class="btn btn-primary mt-3">Submit</button>
                </form>
            </div>

        </div>
    </div>
</x-layouts.app>
