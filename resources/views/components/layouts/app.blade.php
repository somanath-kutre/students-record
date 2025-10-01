<x-layouts.app.sidebar :title="$title ?? null">
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
{{-- @vite(['resources/css/style.css']) --}}

<!-- Bootstrap JS Bundle (includes Popper.js) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- Common Header -->
@if(Auth::check())
    <div class="bg-dark text-white py-5 px-5 mb-5 shadow-sm d-flex justify-content-between align-items-center">
        <div>
            <h5 class="mb-0">👋 Welcome, {{ Auth::user()->name }}!</h5>
            <small>Account created on {{ Auth::user()->created_at->format('F d, Y') }}</small>
        </div>
        
        <div>
           
               
                
    
                
                <!-- Desktop User Menu -->
                <flux:dropdown position="top" align="end">
                    <flux:profile
                        class="cursor-pointer"
                        :initials="auth()->user()->initials()"
                    />
    
                    <flux:menu class="min-w-[220px] bg-white dark:bg-neutral-900 rounded-xl shadow-lg ring-1 ring-neutral-200 dark:ring-neutral-700 p-2 space-y-2">
    
                    <!-- User Info -->
                    <flux:menu.radio.group>
                        <div class="flex items-center gap-3 px-3 py-2">
                            <div class="h-10 w-10 flex items-center justify-center rounded-full bg-neutral-200 dark:bg-neutral-700 text-black dark:text-white font-semibold text-base">
                                {{ auth()->user()->initials() }}
                            </div>
                            <div class="text-left">
                                <div class="font-semibold text-sm text-gray-900 dark:text-white truncate">
                                    {{ auth()->user()->name }}
                                </div>
                                <div class="text-xs text-gray-500 dark:text-gray-400 truncate">
                                    {{ auth()->user()->email }}
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>
                
                    <flux:menu.separator />
                
                    <!-- Settings -->
                    <flux:menu.radio.group>
                        <flux:menu.item
                            :href="route('settings.profile')"
                            icon="cog"
                            wire:navigate
                            class="hover:bg-neutral-100 dark:hover:bg-neutral-800 px-3 py-2 rounded-md transition-all"
                        >
                            {{ __('Settings') }}
                        </flux:menu.item>
                    </flux:menu.radio.group>
                
                    <flux:menu.separator />
                
                    <!-- Logout Button -->
                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item
                            as="button"
                            type="submit"
                            icon="arrow-right-start-on-rectangle"
                            class="w-full text-left px-3 py-2 rounded-md hover:bg-red-100 dark:hover:bg-red-800 text-red-600 dark:text-red-400 transition-all"
                        >
                            {{ __('Log Out') }}
                        </flux:menu.item>
                    </form>
                
                </flux:menu>
                </flux:dropdown>
           
            
            
        </div>
    </div>
@endif
    <flux:main>
        {{ $slot }}
    </flux:main>
</x-layouts.app.sidebar>
