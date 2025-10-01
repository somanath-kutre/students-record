<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-white dark:bg-zinc-800">
        <flux:sidebar sticky stashable class="border-r border-zinc-200 bg-orange-500 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:sidebar.toggle class="lg:hidden" icon="x-mark" />

            @php
                         $user = Auth::user();
            @endphp
           <script>
            @if($user->usertype === 'teacher')
                var dashboardRoute = "{{ route('teachers.dashboard') }}";
            @elseif($user->usertype === 'student')
                var dashboardRoute = "{{ route('students.dashboard') }}";
            @else
                var dashboardRoute = "#";
                console.log('Undefined user type');
            @endif
        
            console.log(dashboardRoute);
        </script>

            <a href="{{ $user->usertype === 'teacher' ? route('teachers.dashboard') : ($user->usertype === 'student' ? route('students.dashboard') : '#') }}" class="mr-5 flex items-center space-x-2" wire:navigate>
                <x-app-logo />
            </a>

            <flux:navlist variant="outline">
                <flux:navlist.group :heading="__('Platform')" class="grid">
                    
                    @php
                         $user = Auth::user();
                    @endphp

                        @if($user->usertype === 'student')
                        <a href="{{ route('students.dashboard') }}" class="btn btn-primary btn-lg w-100 mb-2 active" style="font-size: 16px;"> {{ __('User Information') }}</a>
                        <a href="{{ route('students.First.IA.Marks') }}" class="btn btn-primary btn-lg w-100 mb-2 active" style="font-size: 16px;"> {{ __('View First IA Marks') }}</a>
                        <a href="{{ route('students.Second.IA.Marks') }}" class="btn btn-primary btn-lg w-100 mb-2 active" style="font-size: 16px;"> {{ __('View Second IA Marks') }}</a>
                        <a href="{{ route('students.Final.Exam.Marks') }}" class="btn btn-primary btn-lg w-100 mb-2 active" style="font-size: 16px;"> {{ __('View Final Exam Marks') }}</a>
                        <a href="{{ route('students.indoor.prize') }}" class="btn btn-primary btn-lg w-100 mb-2 active" style="font-size: 16px;"> {{ __('View Inddor Game Ranking') }}</a>
                        <a href="{{ route('students.outdoor.prize') }}" class="btn btn-primary btn-lg w-100 mb-2 active" style="font-size: 16px;"> {{ __('View Outdoor Game Ranking') }}</a>
                        <a href="{{ route('students.question.paper') }}" class="btn btn-primary btn-lg w-100 mb-2 active" style="font-size: 16px;"> {{ __('View  question paper') }}</a>
                        {{-- <flux:navlist.item icon="home" :href="route('students.dashboard')" :current="request()->routeIs('students.dashboard')" wire:navigate>{{ __('User Information') }}</flux:navlist.item>
                        <flux:navlist.item icon="" :href="route('students.First.IA.Marks')" :current="request()->routeIs('students.First.IA.Marks')" wire:navigate>{{ __('View First IA Marks') }}</flux:navlist.item>
                        <flux:navlist.item icon="" :href="route('students.Second.IA.Marks')" :current="request()->routeIs('students.Second.IA.Marks')" wire:navigate>{{ __('View Second IA Marks') }}</flux:navlist.item>
                        <flux:navlist.item icon="" :href="route('students.Final.Exam.Marks')" :current="request()->routeIs('students.Final.Exam.Marks')" wire:navigate>{{ __('View Final Exam Marks') }}</flux:navlist.item>
                        <flux:navlist.item icon="" :href="route('students.indoor.prize')" :current="request()->routeIs('students.indoor.prize')" wire:navigate>{{ __('View Inddor Game Ranking') }}</flux:navlist.item>
                        <flux:navlist.item icon="" :href="route('students.outdoor.prize')" :current="request()->routeIs('students.outdoor.prize')" wire:navigate>{{ __('View Outdoor Game Ranking') }}</flux:navlist.item> --}}
                        

                        @endif
                   
                    @if($user->usertype === 'teacher')
                    <a href="{{ route('teachers.dashboard') }}" class="btn btn-dark btn-lg w-100 mb-2 active" style="font-size: 16px;"> {{ __('Dashboard') }}</a>
                    <a href="{{ route('teachers.info.show') }}" class="btn btn-dark btn-lg w-100 mb-2" style="font-size: 16px;">{{ __('Add Student Info') }}</a>
                  <a href="{{ route('teachers.IA.view') }}" class="btn btn-dark btn-lg w-100 mb-2" style="font-size: 16px;">{{ __('IA Exam Data') }}</a>
                    <a href="{{ route('teachers.exam.show') }}" class="btn btn-dark btn-lg w-100 mb-2" style="font-size: 16px;">{{ __('Final Exam marks') }}</a>
                    <a href="{{ route('teachers.indoor.show') }}" class="btn btn-dark btn-lg w-100 mb-2" style="font-size: 16px;">{{ __('Indoor Sports') }}</a>
                    <a href="{{ route('teachers.outdoor.show') }}" class="btn btn-dark btn-lg w-100 mb-2" style="font-size: 16px;">{{ __('OutDoor Sports') }}</a>
                    <a href="{{ route('teachers.qustion.paper') }}" class="btn btn-dark btn-lg w-100 mb-2" style="font-size: 16px;">{{ __('Add Question Paper') }}</a>
                    <h4 style="font-decoration:underline">-------------------</h4>
                    <button class="btn btn-gray mb-2" style="color:white;background-color: gray;font-size: 15px; border:1px dotted black" >View Students Information</button>
                    <h4 style="font-decoration:underline">-------------------</h4>
                    <a href="{{ route('teachers.student.info.show') }}" class="btn btn-dark btn-lg w-100 mb-2" style="font-size: 16px;">{{ __('View Students Info') }}</a>
                    <a href="{{ route('teachers.student.FirstIA.show') }}" class="btn btn-dark btn-lg w-100 mb-2" style="font-size: 16px;">{{ __('View Students First IA Marks') }}</a>
                    <a href="{{ route('teachers.student.SecondIA.show') }}" class="btn btn-dark btn-lg w-100 mb-2" style="font-size: 16px;">{{ __('View Students Second IA Marks') }}</a>
                    <a href="{{ route('teachers.student.Final.exam.show') }}" class="btn btn-dark btn-lg w-100 mb-2" style="font-size: 16px;">{{ __('View Students Final Exam Marks') }}</a>
                    <a href="{{ route('teachers.students.indoor.prize') }}" class="btn btn-dark btn-lg w-100 mb-2" style="font-size: 16px;">{{ __('View Students Indoor Prize') }}</a>
                    <a href="{{ route('teachers.students.outdoor.prize') }}" class="btn btn-dark btn-lg w-100 mb-2" style="font-size: 16px;">{{ __('View Students Outdoor Prize') }}</a>
                   
                
                    {{-- <flux:navlist.item icon="home" :href="route('teachers.dashboard')" :current="request()->routeIs('teachersdashboard')" wire:navigate>{{ __('Dashboard') }}</flux:navlist.item>
                    <flux:navlist.item icon="" :href="route('teachers.info.show')" :current="request()->routeIs('students.info.show')" wire:navigate>{{ __('Add Student Info') }}</flux:navlist.item>
                    <flux:navlist.item icon="" :href="route('teachers.IA.view')" :current="request()->routeIs('teachers.IA.view')" wire:navigate>{{ __('IA Exam Data') }}</flux:navlist.item>
                    <flux:navlist.item icon="" :href="route('teachers.exam.show')" :current="request()->routeIs('teachers.exam.show')" wire:navigate>{{ __('Final Exam marks') }}</flux:navlist.item>
                    <flux:navlist.item icon="" :href="route('teachers.indoor.show')" :current="request()->routeIs('teachers.indoor.show')" wire:navigate>{{ __('Indoor Sporsts') }}</flux:navlist.item>
                    <flux:navlist.item icon="" :href="route('teachers.outdoor.show')" :current="request()->routeIs('teachers.outdoor.show')" wire:navigate>{{ __('OutDoor  Sporsts') }}</flux:navlist.item>
                    <flux:navlist.item icon="" :href="route('teachers.student.info.show')" :current="request()->routeIs('teachers.student.info.show')" wire:navigate>{{ __('View Students Info') }}</flux:navlist.item>
                    <flux:navlist.item icon="" :href="route('teachers.student.FirstIA.show')" :current="request()->routeIs('teachers.student.FirstIA.show')" wire:navigate>{{ __('View Students First IA Marks') }}</flux:navlist.item>
                    <flux:navlist.item icon="" :href="route('teachers.student.SecondIA.show')" :current="request()->routeIs('teachers.student.SecondIA.show')" wire:navigate>{{ __('View Students Second IA Marks') }}</flux:navlist.item>
                    <flux:navlist.item icon="" :href="route('teachers.student.Final.exam.show')" :current="request()->routeIs('teachers.student.Final.exam.show')" wire:navigate>{{ __('View Students Final Exam Marks') }}</flux:navlist.item>
                    <flux:navlist.item icon="" :href="route('teachers.students.indoor.prize')" :current="request()->routeIs('teachers.students.indoor.prize')" wire:navigate>{{ __('View Students Indoor Prize') }}</flux:navlist.item>
                    <flux:navlist.item icon="" :href="route('teachers.students.outdoor.prize')" :current="request()->routeIs('teachers.students.outdoor.prize')" wire:navigate>{{ __('View Students Outdoor Prize') }}</flux:navlist.item>
                    <flux:navlist.item icon="" :href="route('teachers.qustion.paper')" :current="request()->routeIs('teachers.qustion.paper')" wire:navigate>{{ __('Add qustion Paper') }}</flux:navlist.item> --}}
                    @endif
                    

                </flux:navlist.group>
            </flux:navlist>

            <flux:spacer />

            {{-- <flux:navlist variant="outline">
                <flux:navlist.item icon="folder-git-2" href="https://github.com/laravel/livewire-starter-kit" target="_blank">
                {{ __('Repository') }}
                </flux:navlist.item>

                <flux:navlist.item icon="book-open-text" href="https://laravel.com/docs/starter-kits" target="_blank">
                {{ __('Documentation') }}
                </flux:navlist.item>
            </flux:navlist> --}}

            <!-- Desktop User Menu -->
            <flux:dropdown position="bottom" align="start">
                <flux:profile
                    :name="auth()->user()->name"
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevrons-up-down"
                />

                <flux:menu class="w-[220px]">
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-left text-sm">
                                <span class="relative flex h-8 w-8 shrink-0 overflow-hidden rounded-lg">
                                    <span
                                        class="flex h-full w-full items-center justify-center rounded-lg bg-neutral-200 text-white dark:bg-neutral-700 dark:text-white"
                                    >
                                        {{ auth()->user()->initials() }}
                                    </span>
                                </span>

                                <div class="grid flex-1 text-left text-sm leading-tight">
                                    <span class="truncate font-semibold">{{ auth()->user()->name }}</span>
                                    <span class="truncate text-xs">{{ auth()->user()->email }}</span>
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.radio.group>
                        <flux:menu.item :href="route('settings.profile')" icon="cog" wire:navigate>{{ __('Settings') }}</flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full">
                            {{ __('Log Out') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:sidebar>

        <!-- Mobile User Menu -->
        <flux:header class="lg:hidden">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

            <flux:spacer />

            <flux:dropdown position="top" align="end">
                <flux:profile
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevron-down"
                />

                <flux:menu>
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-left text-sm">
                                <span class="relative flex h-8 w-8 shrink-0 overflow-hidden rounded-lg">
                                    <span
                                        class="flex h-full w-full items-center justify-center rounded-lg bg-neutral-200 text-black dark:bg-neutral-700 dark:text-white"
                                    >
                                        {{ auth()->user()->initials() }}
                                    </span>
                                </span>

                                <div class="grid flex-1 text-left text-sm leading-tight">
                                    <span class="truncate font-semibold">{{ auth()->user()->name }}</span>
                                    <span class="truncate text-xs">{{ auth()->user()->email }}</span>
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.radio.group>
                        <flux:menu.item :href="route('settings.profile')" icon="cog" wire:navigate>{{ __('Settings') }}</flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full">
                            {{ __('Log Out') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:header>

        {{ $slot }}

        @fluxScripts
    </body>
</html>
