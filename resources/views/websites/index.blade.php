@extends('layouts.app')

@section('content')
<div class="p-8">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Daftar Website</h2>
        <button class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-bold shadow-sm">Tambah Website</button>
    </div>
    
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="px-6 py-3 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Nama Website</th>
                    <th class="px-6 py-3 text-[10px] font-bold text-gray-400 uppercase tracking-widest">URL</th>
                    <th class="px-6 py-3 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Aksi</th>
                </tr>a
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($websites as $website)
                <tr>
                    <td class="px-6 py-4 text-sm font-semibold text-gray-900">{{ $website->name }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $website->url }}</td>
                    <td class="px-6 py-4">
                        <button class="text-indigo-600 text-xs font-bold hover:underline">Edit</button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="px-6 py-20 text-center text-gray-400 text-sm">Belum ada website yang ditambahkan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
