<x-layouts.app :title="__('Dashboard')">
    

    

    <div class="container">
        <div class=" w-full container-fluide">
            <div class="row h-50 bg-primary">
            <div class=" ">
                    <h1 class="text-center">WELCOME</h1>
            </div>
        </div>
        </div>
       
        <div >
            
            <h3 class="text-center mb-6 mt-3 text-success fw-bold shadow-lg rounded">Teacher Information</h3>
            <form action="{{ route('teachers.info.store') }}" method="POST" class="p-2 shadow-lg rounded bg-white">
                @csrf
            
                
            <div class="row">
                <div class=" col-md-6   gap-5">
                    <label for="regno" class="form-label pt-3 fw-bold">Register number</label>
                    <input type="text" id="regno" name="regno" class=" mr-5 p-3 col-md-6 form-control border-primary shadow-lg" placeholder="Enter Register number" required>
                </div>
                <div class=" col-md-6   gap-5">
                    <label for="name" class="form-label pt-3 fw-bold">Full Name</label>
                    <input type="text" id="name" name="name" class=" mr-5 p-3 col-md-6 form-control border-primary shadow-lg" placeholder="Enter full name" required>
                </div>
            
                <div class="col-md-6 ">
                    <label for="email" class="form-label pt-3 fw-bold">Email Address</label>
                    <input type="email" id="email" name="email" class="form-control p-3 border-primary shadow-lg" placeholder="Enter email" required>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <label for="dob" class="form-label pt-3 fw-bold">Date of Birth</label>
                    <input type="date" id="dob" name="dob" class="form-control p-3 border-primary shadow-lg" required>
                </div>
            
                <div class="col-md-6">
                    <label class="form-label fw-bold pt-3">Gender</label>
                    <select name="gender" class="form-select p-3 border-primary shadow-lg" required>
                        <option value="">Select Gender</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                        <option value="other">Other</option>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <label for="mobile_number" class="form-label pt-3 fw-bold">Mobile Number</label>
                    <input type="text" id="phone" name="phone" class=" p-3 form-control border-primary shadow-lg" placeholder="Enter mobile number" required>
                </div>
            
                <div class="col-md-6 mb-3">
                    <label for="address" class="form-label pt-3 fw-bold">Address</label>
                    <textarea id="address" name="address" class="form-control border-primary shadow-lg" placeholder="Enter address" rows="3"></textarea>
                </div>
            </div>
                <button type="submit" class="btn btn-primary w-100 py-2 shadow">Submit</button>
            </form>
        </div>
       
    </div>

</x-layouts.app>