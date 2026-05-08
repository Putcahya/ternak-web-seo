<!-- Di bagian Sidebar (User Mini Profile) -->
<div class="p-4 border-t border-slate-800 mt-auto">
    <div class="flex items-center gap-3 px-2">
        <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=6366f1&color=fff" 
             class="w-9 h-9 rounded-full border-2 border-slate-700" alt="Avatar">
        <div class="flex-1 overflow-hidden">
            <p class="text-sm font-medium truncate text-white">{{ Auth::user()->name }}</p>
            <p class="text-xs text-slate-500 truncate">{{ Auth::user()->email }}</p>
        </div>
    </div>
</div>

<!-- Di bagian Navbar (Profile Dropdown) -->
<div class="relative" x-data="{ open: false }">
    <button @click="open = !open" class="flex items-center gap-2 p-1 hover:bg-gray-100 rounded-xl transition-all">
        <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=6366f1&color=fff" 
             class="w-8 h-8 rounded-lg shadow-sm" alt="Avatar">
        <span class="hidden sm:inline text-sm font-medium text-gray-700">{{ Auth::user()->name }}</span>
        <svg class="hidden sm:inline w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
        </svg>
    </button>
    
    <!-- Dropdown Menu -->
    <div x-show="open" @click.away="open = false" x-cloak
         class="absolute right-0 mt-2 w-48 bg-white border border-gray-100 rounded-xl shadow-lg py-1 z-40">
        <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Profile</a>
        <hr class="my-1 border-gray-100">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                Logout
            </button>
        </form>
    </div>
</div>