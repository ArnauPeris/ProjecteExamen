<nav x-data="{ open: false }" class="bg-white p-auto">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <img src="{{ asset('imgs/logo_CarlesVallbona2.png') }}" alt="Logo Institut Carles Vallbona" width="50">
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('professor_index')" class="text-black text-decoration-none" :active="request()->routeIs('professor_index')">
                        {{ __('Professors') }}
                    </x-nav-link>

                    <x-nav-link :href="route('grup_index')" class="text-black text-decoration-none" :active="request()->routeIs('grup_index')">
                        {{ __('Grups') }}
                    </x-nav-link>

                    <x-nav-link :href="route('modul_index')" class="text-black text-decoration-none" :active="request()->routeIs('modul_index')">
                        {{ __('Mòduls') }}
                    </x-nav-link>

                    <x-nav-link :href="route('alumne_index')" class="text-black text-decoration-none" :active="request()->routeIs('alumne_index')">
                        {{ __('Alumnes') }}
                    </x-nav-link>
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-black bg-white focus:outline-none transition ease-in-out duration-150">
                            @if(isset(Auth::user()->name))
                                <div>{{ Auth::user()->name }}</div>
                            @else
                                <div>Guest</div>
                            @endif

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        @if(isset(Auth::user()->name))
                            <x-dropdown-link :href="route('profile.edit')" class="text-black text-decoration-none">
                                {{ __('Profile') }}
                            </x-dropdown-link>

                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault();
                                                this.closest('form').submit();"
                                        class="text-black text-decoration-none">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        @else
                            <x-dropdown-link :href="route('login')" class="text-black text-decoration-none">
                                {{ __('Login') }}
                            </x-dropdown-link>

                            <x-dropdown-link :href="route('register')" class="text-black text-decoration-none">
                                {{ __('Register') }}
                            </x-dropdown-link>
                        @endif
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-black hover:text-gray-500 hover:bg-light focus:outline-none focus:bg-light focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('professor_index')" :active="request()->routeIs('professor_index')">
                {{ __('Professors') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('professor_index')" :active="request()->routeIs('grup_index')">
                {{ __('Grups') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('professor_index')" :active="request()->routeIs('modul_index')">
                {{ __('Mòduls') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('professor_index')" :active="request()->routeIs('alumne_index')">
                {{ __('Alumnes') }}
            </x-responsive-nav-link>
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200 dark:border-gray-600">
            <div class="px-4">
                <div class="font-medium text-black">@if(isset(Auth::user()->name)) {{ Auth::user()->name }} @else <span>Guest</span> @endif</div>
                @if(isset(Auth::user()->name))<div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>@endif
            </div>

            <div class="mt-3 space-y-1">
                @if(isset(Auth::user()->name))
                    <x-responsive-nav-link :href="route('profile.edit')">
                        {{ __('Profile') }}
                    </x-responsive-nav-link>

                
                    <!-- Authentication -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                            {{ __('Log Out') }}
                        </x-responsive-nav-link>
                    </form>
                @else
                    <x-responsive-nav-link :href="route('login')">
                        {{ __('Login') }}
                    </x-responsive-nav-link>

                    <x-responsive-nav-link :href="route('register')">
                        {{ __('Register') }}
                    </x-responsive-nav-link>
                @endif
            </div>
        </div>
    </div>
</nav>
