<x-layouts.app :title="__('Dashboard')">
    <div class="container">
        <div calss="row">
        <h1 class="text-center fw-bold text-success" style="text-shadow: 1px 1px 2px rgba(0,0,0,0.2);">questrion paper</h1>
        </div>
        <ul class="nav nav-tabs" id="mainTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="tab1-tab" data-bs-toggle="tab" data-bs-target="#tab1" type="button" role="tab">Commerce Question Pper</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="tab2-tab" data-bs-toggle="tab" data-bs-target="#tab2" type="button" role="tab">Computer Question Pper</button>
            </li>
        </ul>
    
        <div class="tab-content mt-3" id="mainTabContent">
            <!-- Main Tab 1 Content -->
            <div class="tab-pane fade show active" id="tab1" role="tabpanel">
                <h4>Question paper</h4>
                
                <!-- Nested Sub Tabs -->
                <ul class="nav nav-pills mt-3" id="nestedTab1" role="tablist">
                    <li class="nav-item" role="presentation">
                        <a type="button" class="btn btn-success" href="http://127.0.0.1:8000/pdf/IC.pdf" target="_blank">Commerce 2024 question paper</a>
                        {{-- <button class="nav-link active" id="subtab1-tab" data-bs-toggle="pill" data-bs-target="#subtab1" type="button" role="tab">Commerce</button> --}}
                    </li>
                    <li class="nav-item" role="presentation">
                        <a type="button" class="btn btn-success mx-2" href="http://127.0.0.1:8000/pdf/IC.pdf" target="_blank">Commerce 2025 question paper</a>
                        {{-- <button class="nav-link" id="subtab2-tab" data-bs-toggle="pill" data-bs-target="#subtab2" type="button" role="tab">Computer application</button> --}}
                    </li>
                </ul>
                
    
               
            </div>
            <div class="tab-pane fade show" id="tab2" role="tabpanel">
                <h4>Question paper</h4>
                
                <!-- Nested Sub Tabs -->
                <ul class="nav nav-pills mt-3" id="nestedTab1" role="tablist">
                    <li class="nav-item" role="presentation">
                        <a type="button" class="btn btn-success" href="http://127.0.0.1:8000/pdf/C PROGRAMING.pdf" target="_blank">Computer 2024 question paper</a>
                        {{-- <button class="nav-link active" id="subtab1-tab" data-bs-toggle="pill" data-bs-target="#subtab1" type="button" role="tab">Commerce</button> --}}
                    </li>
                    <li class="nav-item" role="presentation">
                        <a type="button" class="btn btn-success mx-2" href="http://127.0.0.1:8000/pdf/C PROGRAMING.pdf" target="_blank">Computer 2025 question paper</a>
                        {{-- <button class="nav-link" id="subtab2-tab" data-bs-toggle="pill" data-bs-target="#subtab2" type="button" role="tab">Computer application</button> --}}
                    </li>
                </ul>
                
    
               
            </div>
    
            {{-- <!-- Main Tab 2 Content -->
            <div class="tab-pane fade" id="tab2" role="tabpanel">
                <h4>Main Tab 2 Content</h4>
                <p>You can add more nested tabs here too, just like in Main Tab 1.</p>
            </div> --}}
        </div>
    </div>
    </div>
</x-layouts.app>