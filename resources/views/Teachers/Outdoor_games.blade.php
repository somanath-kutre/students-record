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
                <h3 class="text-center mb-6 mt-3 text-success fw-bold shadow-lg rounded">OutDoor Sports Information</h3>
                <form action="{{ route('teachers.outdoor.store') }}" method="POST">
                    @csrf
                    <div class="shadow-sm p-3 mb-5 bg-white">
                        <div class="row">
                            <div class="col-md-6 gap-5">
                                <label for="regno" class="form-label pt-3 fw-bold">Register Number</label>
                                <input type="text" id="regno" name="regno" class="mr-5 p-3 col-md-6 form-control border-primary shadow-lg" placeholder="Enter Register Number" required>
                            </div>
                            <div class="col-md-6 gap-5">
                                <label for="name" class="form-label pt-3 fw-bold">Name</label>
                                <input type="text" id="name" name="name" class="mr-5 p-3 col-md-6 form-control border-primary shadow-lg" placeholder="Enter Name" required>
                            </div>
                        </div>
                
                        <div class="row">
                            <div class="col-md-6 gap-5">
                                <label for="cricket" class="form-label pt-3 fw-bold">Cricket Prize</label>
                                <input type="text" id="cricket" name="cricket" class="mr-5 p-3 col-md-6 form-control border-primary shadow-lg" placeholder="Enter Cricket Prize" required>
                            </div>
                            <div class="col-md-6 gap-5">
                                <label for="football" class="form-label pt-3 fw-bold">Football Prize</label>
                                <input type="text" id="football" name="football" class="mr-5 p-3 col-md-6 form-control border-primary shadow-lg" placeholder="Enter Football Prize" required>
                            </div>
                        </div>
                
                        <div class="row">
                            <div class="col-md-6 gap-5">
                                <label for="volleyball" class="form-label pt-3 fw-bold">Volleyball</label>
                                <input type="text" id="volleyball" name="volleyball" class="mr-5 p-3 col-md-6 form-control border-primary shadow-lg" placeholder="Enter Volleyball Prize" required>
                            </div>
                            <div class="col-md-6 gap-5">
                                <label for="hand_ball" class="form-label pt-3 fw-bold">Handball</label>
                                <input type="text" id="hand_ball" name="hand_ball" class="mr-5 p-3 col-md-6 form-control border-primary shadow-lg" placeholder="Enter Handball Prize" required>
                            </div>
                        </div>
                
                        <h3>Running</h3>
                        <div class="row">
                            <div class="col-md-6 gap-5">
                                <label for="hundred" class="form-label pt-3 fw-bold">100 Meters</label>
                                <input type="text" id="hundred" name="hundred" class="mr-5 p-3 col-md-6 form-control border-primary shadow-lg" placeholder="Enter 100m Prize" required>
                            </div>
                            <div class="col-md-6 gap-5">
                                <label for="four_hundred" class="form-label pt-3 fw-bold">400 Meters</label>
                                <input type="text" id="four_hundred" name="four_hundred" class="mr-5 p-3 col-md-6 form-control border-primary shadow-lg" placeholder="Enter 400m Prize" required>
                            </div>
                        </div>
                
                        <div class="row">
                            <div class="col-md-6 gap-5">
                                <label for="sixteen_hundred" class="form-label pt-3 fw-bold">1600 Meters</label>
                                <input type="text" id="sixteen_hundred" name="sixteen_hundred" class="mr-5 p-3 col-md-6 form-control border-primary shadow-lg" placeholder="Enter 1600m Prize" required>
                            </div>
                            <div class="col-md-6 gap-5">
                                <label for="relay" class="form-label pt-3 fw-bold">Relay</label>
                                <input type="text" id="relay" name="relay" class="mr-5 p-3 col-md-6 form-control border-primary shadow-lg" placeholder="Enter Relay Prize" required>
                            </div>
                        </div>
                
                        <div class="row">
                            <button type="submit" class="btn btn-primary mt-2 col-md-12">Submit</button>
                        </div>
                    </div>
                </form>
                
        </div>

    </div>   
</x-layouts.app>