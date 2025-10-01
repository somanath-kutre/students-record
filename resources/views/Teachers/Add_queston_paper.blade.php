<x-layouts.app :title="__('Dashboard')">
    <div class="container">
        {{-- @extends('layouts.app') --}}
        <div class=" w-full container-fluide">
            <div class="row h-50 bg-primary">
            <div class=" ">
                    <h1 class="text-center">WELCOME</h1>
            </div>
        </div>
        </div>


<div class="container mt-5">
    <h2 class="text-center mb-6 mt-3 text-success fw-bold shadow-lg rounded">Upload Question Paper (PDF)</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('teachers.add.qustion.paper') }}" method="POST" enctype="multipart/form-data" class="p-4 bg-white  rounded shadow-lg">
        @csrf

        <div class="mb-3">
            <label for="file_name" class="form-label fw-bold">File Name</label>
            <input type="text" name="file_name" class="mr-5 p-3 col-md-6 form-control border-primary shadow-lg" required>
        </div>

        <div class="mb-3">
            <label for="strem" class="form-label fw-bold">Stream</label>
            <input type="text" name="strem" class="mr-5 p-3 col-md-6 form-control border-primary shadow-lg" required>
        </div>
        <div class="row">
        @for($i=1;$i<=6;$i++)
        <div class="mb-3 col-md-6">
            <label for="pdf_file_{{ $i }}" class="form-label fw-bold">Upload PDF subject{{$i}}</label>
            <input type="file" name="pdf_file_{{ $i }}" class="mr-5 p-3 col-md-6 form-control border-primary shadow-lg" accept="public/pdf" required>
        </div>
    @endfor
    </div>

        <button type="submit" class="btn btn-primary">Upload</button>
    </form>
</div>


    

</x-layouts.app>