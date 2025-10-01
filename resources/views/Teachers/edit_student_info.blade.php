<x-layouts.app :title="__('Dashboard')">
    <div class=" w-full container-fluide">
        <div class="row h-50 bg-primary">
        <div class=" ">
                <h1 class="text-center">WELCOME</h1>
        </div>
    </div>
    </div>
    <h1 class="text-center mb-6 mt-3 text-success fw-bold shadow-lg rounded">Edit Student Information</h1>
        <form action="{{ route('teachers.update.student.info', $student->id) }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-bold">Name</label>
                <input type="text" name="name" value="{{ $student->name }}" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Email</label>
                <input type="email" name="email" value="{{ $student->email }}" class="form-control" required>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <label for="mobile_number" class="form-label pt-3 fw-bold">Mobile Number</label>
                    <input type="text" id="phone" name="phone" value="{{ $student->phone }}" class=" p-3 form-control border-primary shadow-lg" placeholder="Enter mobile number" required>
                </div>
            
                <div class="col-md-6 mb-3">
                    <label for="address" class="form-label pt-3 fw-bold">Address</label>
                    <textarea id="address" name="address" value="{{ $student->address }}" class="form-control border-primary shadow-lg" placeholder="Enter address" rows="3" required></textarea>
                </div>
            </div>

            <button type="submit" class="btn btn-success">Update</button>
            <a href="{{ route('teachers.student.info.show') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</x-layouts.app>
