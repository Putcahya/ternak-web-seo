@extends('layouts.app')

@section('content')
<div class="p-8 max-w-4xl">
    <h2 class="text-2xl font-bold text-gray-900 mb-8">Pengaturan Sistem</h2>

    <div class="space-y-6">
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-gray-50 bg-gray-50/50">
                <h3 class="font-bold text-gray-800">API Gemini</h3>
            </div>
            <div class="p-6 space-y-4">
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Google AI Studio API Key</label>
                    <input type="password" value="••••••••••••••••" class="w-full bg-gray-50 border-gray-200 border rounded-xl py-3 px-4 text-sm outline-none">
                </div>
                <button class="bg-indigo-600 text-white px-6 py-2 rounded-lg text-sm font-bold">Simpan</button>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-gray-50 bg-gray-50/50">
                <h3 class="font-bold text-gray-800">Notifikasi Email</h3>
            </div>
            <div class="p-6">
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" checked class="w-5 h-5 text-indigo-600 rounded">
                    <span class="text-sm text-gray-700">Kirim email saat artikel berhasil di-publish otomatis.</span>
                </label>
            </div>
        </div>
    </div>
</div>
@endsection
