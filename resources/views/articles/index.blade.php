@extends('layouts.app')

@section('content')
<div class="p-8">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Daftar Artikel</h2>
        <a href="{{ route('generate.index') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-bold shadow-sm">Generate AI</a>
    </div>
    
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="px-6 py-3 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Judul</th>
                    <th class="px-6 py-3 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Website</th>
                    <th class="px-6 py-3 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Status</th>
                    <th class="px-6 py-3 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($articles as $article)
                <tr>
                    <td class="px-6 py-4">
                        <p class="text-sm font-semibold text-gray-900">{{ $article->title }}</p>
                        @if($article->is_ai_generated) <span class="text-[8px] bg-purple-50 text-purple-600 px-1 font-bold rounded uppercase">AI</span> @endif
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $article->website->name }}</td>
                    <td class="px-6 py-4 text-xs font-medium">{{ ucfirst($article->status) }}</td>
                    <td class="px-6 py-4">
                        <button class="text-indigo-600 text-xs font-bold hover:underline">Detail</button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-20 text-center text-gray-400 text-sm">Belum ada artikel.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-4 border-t border-gray-50">
            {{ $articles->links() }}
        </div>
    </div>
</div>
@endsection
