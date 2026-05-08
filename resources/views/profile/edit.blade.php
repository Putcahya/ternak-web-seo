<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile - WPPublish</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 flex">
    <!-- Sidebar (Same as Dashboard) -->
    <aside class="w-64 h-screen bg-white border-r border-gray-200 fixed left-0 top-0 hidden lg:block overflow-y-auto">
        <div class="p-6">
            <div class="flex items-center gap-3 mb-10">
                <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                </div>
                <span class="text-xl font-bold text-gray-900 tracking-tight">WPPublish</span>
            </div>

            <nav class="space-y-1">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2 text-gray-600 hover:bg-gray-50 rounded-md text-sm font-medium transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    Dashboard
                </a>
                <!-- ... other menu items ... -->
            </nav>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="lg:ml-64 flex-1 min-h-screen">
        <header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-8 sticky top-0 z-10">
            <h2 class="text-lg font-bold text-gray-900">Profile Settings</h2>
        </header>

        <div class="p-8 max-w-2xl">
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-gray-100">
                    <h3 class="font-bold text-gray-900">Informasi Profil</h3>
                    <p class="text-xs text-gray-500 mt-1">Perbarui informasi akun dan alamat email Anda.</p>
                </div>
                <div class="p-6">
                    <form action="{{ route('profile.update') }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PATCH')
                        
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-2">Nama</label>
                            <input type="text" name="name" value="{{ Auth::user()->name ?? 'Admin User' }}" class="w-full bg-gray-50 border-gray-200 border rounded-md py-2 px-3 text-sm focus:ring-1 focus:ring-indigo-500 outline-none">
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-2">Email</label>
                            <input type="email" name="email" value="{{ Auth::user()->email ?? 'admin@example.com' }}" class="w-full bg-gray-50 border-gray-200 border rounded-md py-2 px-3 text-sm focus:ring-1 focus:ring-indigo-500 outline-none">
                        </div>

                        <div class="flex items-center gap-4">
                            <button type="submit" class="bg-indigo-600 text-white font-bold py-2 px-6 rounded-md hover:bg-indigo-700 transition-colors text-sm">
                                Simpan Perubahan
                            </button>
                            @if (session('success'))
                                <span class="text-xs text-green-600 font-medium">Berhasil disimpan!</span>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
