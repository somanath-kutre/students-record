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
                <h1 class="text-center mb-6 mt-3 text-success fw-bold shadow-lg rounded">Indoor Sports Information</h1>
                <form action="{{route('teachers.indoor.store')}}" method="POST" class="shadow-lg">
                    @csrf
                    <div class=" shadow-sm p-3 mb-5 bg-white">
                    <div class="row">
                        <div class=" col-md-6   gap-5">
                            <label for="regno" class="form-label pt-3 fw-bold">Register number</label>
                            <input type="text" id="regno" name="regno" class=" mr-5 p-3 col-md-6 form-control border-primary shadow-lg" placeholder="Enter Register number" required>
                        </div>
                        <div class=" col-md-6   gap-5">
                            <label for="name" class="form-label pt-3 fw-bold">Name</label>
                            <input type="text" id="name" name="name" class=" mr-5 p-3 col-md-6 form-control border-primary shadow-lg" placeholder="Enter Name" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class=" col-md-6   gap-5">
                            <label for="chess" class="form-label pt-3 fw-bold">Chess prize</label>
                            <input type="text" id="chess" name="chess" class=" mr-5 p-3 col-md-6 form-control border-primary shadow-lg" placeholder="Enter Register number" required>
                        </div>
                        <div class=" col-md-6   gap-5">
                            <label for="carrom" class="form-label pt-3 fw-bold">Carrom</label>
                            <input type="text" id="carrom" name="carrom" class=" mr-5 p-3 col-md-6 form-control border-primary shadow-lg" placeholder="Enter Name" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class=" col-md-6   gap-5">
                            <label for="tt" class="form-label pt-3 fw-bold">Table Tannis</label>
                            <input type="text" id="tt" name="tt" class=" mr-5 p-3 col-md-6 form-control border-primary shadow-lg" placeholder="Enter Register number" required>
                        </div>
                        <div class=" col-md-6   gap-5">
                            <label for="carrom" class="form-label pt-3 fw-bold">Ludo</label>
                            <input type="text" id="Ludo" name="Ludo" class=" mr-5 p-3 col-md-6 form-control border-primary shadow-lg" placeholder="Enter Name" required>
                        </div>
                    </div>
                    <div class="row">
                    <button type="submit" class="btn btn-primary mt-2  col-md-12 ">Submit</button>
                    </div>
                    </div>
                </form>
        </div>

    </div>   
</x-layouts.app>