@php
    $isAuthenticated = Auth::check();
    $unreadNotifications = $isAuthenticated ? Auth::user()->unreadNotifications : collect();
@endphp

<nav x-data="{ open: false, notificationsOpen: false }" class="bg-white border-b border-slate-100 shadow-sm sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between gap-4">
            
            <!-- Kiri: Logo dan Menu Utama -->
            <div class="flex items-center gap-6">
                <!-- Logo Custom TaskVault -->
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 group">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-600 text-white shadow-md shadow-indigo-200 transition group-hover:scale-105 group-hover:bg-indigo-700">
                        <i class="fa-solid fa-vault text-lg"></i>
                    </div>
                    <div class="flex flex-col leading-tight">
                        <span class="text-lg font-bold text-slate-800 tracking-tight">Task<span class="text-indigo-600">Vault</span></span>
                        <span class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider">Secure Workspace</span>
                    </div>
                </a>

                <!-- Navigasi Utama -->
                <div class="hidden md:flex md:items-center md:space-x-1">
                    <a href="{{ route('dashboard') }}" class="px-3 py-2 rounded-lg text-sm font-semibold transition {{ request()->routeIs('dashboard') ? 'bg-indigo-50 text-indigo-600' : 'text-slate-600 hover:text-indigo-600 hover:bg-slate-50' }}">
                        <i class="fa-solid fa-chart-line mr-1.5"></i> Dashboard
                    </a>
                    @if($isAuthenticated)
                        <a href="{{ route('tasks.index') }}" class="px-3 py-2 rounded-lg text-sm font-semibold transition {{ request()->routeIs('tasks.*') ? 'bg-indigo-50 text-indigo-600' : 'text-slate-600 hover:text-indigo-600 hover:bg-slate-50' }}">
                            <i class="fa-solid fa-list-check mr-1.5"></i> Tugas
                        </a>
                    @endif
                </div>
            </div>

            <!-- Kanan: Notifikasi dan Dropdown User -->
            <div class="flex items-center gap-3">
                @if($isAuthenticated)
                    @php
                        $user = Auth::user();
                        $roleName = $user->roles->first()->name ?? 'User';
                        
                        // Definisikan badge warna berdasarkan role
                        $roleBadgeColor = 'bg-slate-100 text-slate-700';
                        if ($roleName === 'Admin') {
                            $roleBadgeColor = 'bg-red-50 text-red-700 border border-red-100';
                        } elseif ($roleName === 'Client') {
                            $roleBadgeColor = 'bg-teal-50 text-teal-700 border border-teal-100';
                        } elseif ($roleName === 'Worker') {
                            $roleBadgeColor = 'bg-emerald-50 text-emerald-700 border border-emerald-100';
                        }
                    @endphp

                    <!-- 🔔 Pusat Notifikasi Dropdown -->
                    <div class="relative">
                        <button @click="notificationsOpen = !notificationsOpen" @click.outside="notificationsOpen = false" class="relative p-2 text-slate-400 hover:text-slate-600 hover:bg-slate-50 rounded-full transition focus:outline-none">
                            <i class="fa-solid fa-bell text-xl"></i>
                            @if($unreadNotifications->count() > 0)
                                <span class="absolute top-1 right-1 flex h-4 w-4 items-center justify-center rounded-full bg-red-500 text-[9px] font-black text-white ring-2 ring-white">
                                    {{ $unreadNotifications->count() }}
                                </span>
                            @endif
                        </button>

                        <!-- Panel Dropdown Notifikasi -->
                        <div x-show="notificationsOpen" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95" class="absolute right-0 mt-2 w-80 rounded-xl bg-white border border-slate-150 shadow-xl z-50 py-1" style="display: none;">
                            <div class="flex items-center justify-between px-4 py-2 border-b border-slate-100">
                                <span class="text-xs font-bold text-slate-800">Notifikasi Tenggat Waktu</span>
                                @if($unreadNotifications->count() > 0)
                                    <form action="{{ route('notifications.read_all') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="text-[10px] font-bold text-indigo-600 hover:underline">Tandai semua dibaca</button>
                                    </form>
                                @endif
                            </div>

                            <div class="max-h-64 overflow-y-auto">
                                @forelse($unreadNotifications as $notification)
                                    @php
                                        $type = $notification->data['type'] ?? 'hourly';
                                        $priority = $notification->data['priority'] ?? 'Medium';
                                        
                                        $bellColor = 'text-amber-500';
                                        if ($priority === 'Urgent') {
                                            $bellColor = 'text-red-500 animate-pulse';
                                        } elseif ($priority === 'High') {
                                            $bellColor = 'text-orange-500';
                                        }
                                    @endphp
                                    <div class="flex items-start gap-2.5 px-4 py-3 hover:bg-slate-50 border-b border-slate-50 last:border-0 transition">
                                        <div class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-slate-50 {{ $bellColor }}">
                                            <i class="fa-solid fa-triangle-exclamation"></i>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-xs font-semibold text-slate-800 leading-tight">
                                                {{ $notification->data['message'] ?? 'Ada tugas mendekati deadline.' }}
                                            </p>
                                            <span class="text-[9px] text-slate-400 mt-1 block">
                                                {{ $notification->created_at->diffForHumans() }}
                                            </span>
                                        </div>
                                        <form action="{{ route('notifications.read', $notification->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="text-slate-400 hover:text-indigo-600 transition" title="Tandai dibaca">
                                                <i class="fa-solid fa-check text-xs"></i>
                                            </button>
                                        </form>
                                    </div>
                                @empty
                                    <div class="px-4 py-8 text-center text-slate-400 text-xs">
                                        <i class="fa-regular fa-bell-slash text-2xl mb-2 block"></i>
                                        Tidak ada notifikasi deadline mendekati.
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <!-- 👤 Dropdown User Profil (Pojok Kanan Atas) -->
                    <x-dropdown align="right" width="56">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center gap-2.5 rounded-full border border-slate-200 bg-white pl-1.5 pr-3.5 py-1 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 hover:border-slate-350 focus:outline-none">
                                <img src="{{ $user->profile_picture_url }}" alt="{{ $user->name }}" class="h-7 w-7 rounded-full object-cover shadow-inner ring-1 ring-slate-100">
                                <span class="hidden sm:inline-block max-w-[120px] truncate text-xs">{{ $user->name }}</span>
                                <i class="fa-solid fa-chevron-down text-[10px] text-slate-400"></i>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <!-- Header info user -->
                            <div class="px-4 py-3 border-b border-slate-100">
                                <p class="text-xs font-bold text-slate-800 truncate">{{ $user->name }}</p>
                                <p class="text-[10px] text-slate-500 truncate mb-1.5">{{ $user->email }}</p>
                                <span class="inline-block px-2 py-0.5 text-[9px] font-black rounded-md uppercase {{ $roleBadgeColor }}">
                                    {{ $roleName }}
                                </span>
                            </div>
                            
                            <x-dropdown-link :href="route('profile.edit')">
                                <i class="fa-solid fa-user-gear mr-2 text-slate-400"></i> Pengaturan Profil
                            </x-dropdown-link>

                            <x-dropdown-link :href="route('tasks.index')">
                                <i class="fa-solid fa-list-check mr-2 text-slate-400"></i> Semua Tugas
                            </x-dropdown-link>

                            <hr class="border-slate-100 my-1">

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault(); this.closest('form').submit();" class="text-red-600 hover:text-red-700">
                                    <i class="fa-solid fa-right-from-bracket mr-2 text-red-400"></i> Keluar / Log Out
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>

                @else
                    <!-- Tampilan Tombol Auth untuk Guest (Login / Register) -->
                    <div class="flex items-center gap-2">
                        <a href="{{ route('login') }}" class="inline-flex items-center px-4 py-2 border border-slate-200 rounded-full text-xs font-bold uppercase tracking-wider text-slate-600 hover:bg-slate-50 hover:text-slate-800 transition">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 rounded-full text-xs font-bold uppercase tracking-wider text-white hover:bg-indigo-700 shadow-sm hover:shadow transition">
                            Daftar
                        </a>
                    </div>
                @endif

                <!-- Hamburger menu kecil (untuk mobile) -->
                <button @click="open = ! open" class="inline-flex md:hidden items-center justify-center p-2 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-50 transition focus:outline-none">
                    <i class="fa-solid" :class="{'fa-xmark': open, 'fa-bars': ! open}"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Menu Drawer Mobile -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden md:hidden border-t border-slate-100 bg-white">
        <div class="pt-2 pb-3 space-y-1 px-4">
            <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded-lg text-base font-semibold transition {{ request()->routeIs('dashboard') ? 'bg-indigo-50 text-indigo-600' : 'text-slate-600 hover:text-indigo-600 hover:bg-slate-50' }}">
                <i class="fa-solid fa-chart-line mr-2"></i> Dashboard
            </a>
            @if($isAuthenticated)
                <a href="{{ route('tasks.index') }}" class="block px-3 py-2 rounded-lg text-base font-semibold transition {{ request()->routeIs('tasks.*') ? 'bg-indigo-50 text-indigo-600' : 'text-slate-600 hover:text-indigo-600 hover:bg-slate-50' }}">
                    <i class="fa-solid fa-list-check mr-2"></i> Tugas
                </a>
            @endif
        </div>

        @if($isAuthenticated)
            <div class="pt-4 pb-3 border-t border-slate-100">
                <div class="flex items-center px-4 mb-3">
                    <img src="{{ $user->profile_picture_url }}" alt="{{ $user->name }}" class="h-10 w-10 rounded-full object-cover">
                    <div class="ml-3">
                        <div class="font-bold text-sm text-slate-800 leading-none">{{ $user->name }}</div>
                        <div class="text-xs text-slate-400 mt-0.5 leading-none">{{ $user->email }}</div>
                    </div>
                </div>

                <div class="space-y-1 px-4">
                    <a href="{{ route('profile.edit') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-slate-600 hover:text-indigo-600 hover:bg-slate-50 transition">
                        <i class="fa-solid fa-user-gear mr-2 text-slate-400"></i> Pengaturan Profil
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <a href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();" class="block px-3 py-2 rounded-lg text-sm font-semibold text-red-600 hover:text-red-700 hover:bg-red-50 transition">
                            <i class="fa-solid fa-right-from-bracket mr-2 text-red-400"></i> Keluar / Log Out
                        </a>
                    </form>
                </div>
            </div>
        @else
            <div class="pt-4 pb-3 border-t border-slate-100 px-4 flex gap-2">
                <a href="{{ route('login') }}" class="flex-1 text-center py-2 border border-slate-200 rounded-lg text-sm font-bold text-slate-600 hover:bg-slate-50 transition">
                    Masuk
                </a>
                <a href="{{ route('register') }}" class="flex-1 text-center py-2 bg-indigo-600 rounded-lg text-sm font-bold text-white hover:bg-indigo-700 transition">
                    Daftar
                </a>
            </div>
        @endif
    </div>
</nav>
