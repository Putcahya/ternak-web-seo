<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - WPPublish</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-6">
    <div class="w-full max-w-md">
        <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
            <div class="p-8">
                <!-- Logo -->
                <div class="flex items-center gap-3 mb-8 justify-center">
                    <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                    </div>
                    <span class="text-2xl font-bold text-gray-900 tracking-tight">WPPublish</span>
                </div>

                <div class="text-center mb-8">
                    <h1 class="text-xl font-bold text-gray-900">Buat akun baru</h1>
                    <p class="text-gray-500 text-sm mt-1">Mulai kelola website WordPress Anda</p>
                </div>

                <form action="{{ route('register') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-2">Full Name</label>
                        <input 
                            type="text" 
                            name="name" 
                            required 
                            placeholder="John Doe"
                            class="w-full bg-gray-50 border-gray-200 border rounded-md py-2.5 px-3 text-sm focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all placeholder-gray-300"
                        >
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-2">Email Address</label>
                        <input 
                            type="email" 
                            name="email" 
                            required 
                            placeholder="name@company.com"
                            class="w-full bg-gray-50 border-gray-200 border rounded-md py-2.5 px-3 text-sm focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all placeholder-gray-300"
                        >
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-2">Password</label>
                        <input 
                            type="password" 
                            name="password" 
                            required 
                            placeholder="••••••••"
                            class="w-full bg-gray-50 border-gray-200 border rounded-md py-2.5 px-3 text-sm focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all placeholder-gray-300"
                        >
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-2">Confirm Password</label>
                        <input 
                            type="password" 
                            name="password_confirmation" 
                            required 
                            placeholder="••••••••"
                            class="w-full bg-gray-50 border-gray-200 border rounded-md py-2.5 px-3 text-sm focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all placeholder-gray-300"
                        >
                    </div>

                    <button 
                        type="submit" 
                        class="w-full bg-indigo-600 text-white font-bold py-2.5 rounded-md hover:bg-indigo-700 transition-colors text-sm shadow-md shadow-indigo-600/20"
                    >
                        Daftar Sekarang
                    </button>
                </form>
            </div>
            
            <div class="p-4 bg-gray-50 border-t border-gray-100 text-center">
                <p class="text-xs text-gray-500">Sudah punya akun? <a href="{{ route('login') }}" class="font-bold text-indigo-600 hover:underline">Masuk di sini</a></p>
            </div>
        </div>
    </div>
</body>
</html>
