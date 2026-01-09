<nav x-data="{ open: false }" class="bg-white border-b border-gray-100 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
                    </a>
                </div>

                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    @if(Auth::user()->usertype == 'admin')
                        {{-- MENU KHUSUS ADMIN --}}
                        <x-nav-link :href="route('admin.statistik')" :active="request()->routeIs('admin.statistik')">
                            {{ __('📊 Statistik PPDB') }}
                        </x-nav-link>

                        <x-nav-link :href="route('admin.index')" :active="request()->routeIs('admin.index')">
                            {{ __('👥 Manajemen Pendaftar') }}
                        </x-nav-link>

                        <x-nav-link :href="route('admin.jurusan')" :active="request()->routeIs('admin.jurusan')">
                            {{ __('🏫 Data Jurusan') }}
                        </x-nav-link>

                        <x-nav-link :href="route('admin.gelombang')" :active="request()->routeIs('admin.gelombang')">
                            {{ __('🎫 Manajemen Gelombang') }}
                        </x-nav-link>

                        <x-nav-link :href="route('admin.promo')" :Active="request()->routeIs('admin.promo')" :active="request()->routeIs('admin.promo')">
                            {{ __('🏷️ Promo') }}
                        </x-nav-link>
                        <x-nav-link :href="route('admin.pembayaran')" :active="request()->routeIs('admin.pembayaran')">
                            {{ __('💳 Pembayaran') }}
                        </x-nav-link>
                    @else
                        {{-- MENU KHUSUS SISWA --}}
                        <x-nav-link :href="route('siswa.dashboard')" :active="request()->routeIs('siswa.dashboard')">
                            {{ __('Dashboard') }}
                        </x-nav-link>
                        <x-nav-link :href="route('pembayaran')" :active="request()->routeIs('pembayaran')">
                            {{ __('💳 Pembayaran') }}
                        </x-nav-link>
                    @endif
                </div>
            </div>

            {{-- Settings Dropdown --}}
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                            <div class="flex items-center">
                                <span class="font-bold">{{ Auth::user()->name }}</span>
                                @if(Auth::user()->usertype == 'admin')
                                    <span class="ml-2 px-2 py-0.5 text-[10px] bg-yellow-100 text-yellow-800 rounded-full font-black uppercase tracking-widest">Admin</span>
                                @endif
                            </div>
                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile Settings') }}
                        </x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                <span class="text-red-600">{{ __('Log Out') }}</span>
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>
        </div>
    </div>
</nav>