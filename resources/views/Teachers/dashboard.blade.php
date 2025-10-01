<x-layouts.app :title="__('Dashboard')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <h1>WELCOME TO Teachers dashboard</h1>
        <div class="row g-3">
            <div class="col-md-3 me-3 mb-3 px-2 shadow-lg bg-warning text-white p-4 rounded" style="width: 300px; height: 200px; border:1px solid black;">
                <div >
                    <h3>Total Students</h3>
                    {{-- <h1 class="display-4 fw-bold">{{ $studentCount }}</h1> --}}
                </div>
            </div>
            <div class="col-md-3 me-3 mb-3 px-2 shadow-lg bg-warning text-white p-4 rounded" style="width: 300px; height: 200px; border:1px solid black;">
                <div >
                    <h3> total number of students</h3>
                </div>
            </div>
            <div class="col-md-3  px-2 shadow-lg bg-warning text-white p-4 rounded" style="width: 300px; height: 200px; border:1px solid black">
                <div >
                    <h3> total number of students</h3>
                </div>
            </div>
        </div>
        {{-- <div class="grid auto-rows-min gap-4 md:grid-cols-3">
            <div class="relative aspect-video overflow-hidden rounded-xl border bg-amber-400 border-neutral-300 dark:border-neutral-700">
                <x-placeholder-pattern class="absolute inset-0 size-full stroke-gray-900/20 dark:stroke-neutral-100/20" />
            </div>
        
            <div class="relative aspect-video overflow-hidden rounded-xl border bg-sky-300 border-neutral-200 dark:border-neutral-700">
                <x-placeholder-pattern class="absolute inset-0 size-full stroke-gray-900/20 dark:stroke-neutral-100/20" />
            </div>
        
            <div class="relative aspect-video overflow-hidden rounded-xl border bg-emerald-300 border-neutral-200 dark:border-neutral-700">
                <x-placeholder-pattern class="absolute inset-0 size-full stroke-gray-900/20 dark:stroke-neutral-100/20" />
            </div>
        </div>
        
        <div class="relative h-full flex-1 overflow-hidden rounded-xl border bg-indigo-200 border-neutral-200 dark:border-neutral-700">
            <x-placeholder-pattern class="absolute inset-0 size-full stroke-gray-900/20 dark:stroke-neutral-100/20" />
        </div> --}}
        
    </div>
    
</x-layouts.app>
