@extends('layouts.app')

@section('content')
<div class="p-8 max-w-4xl">
    <h2 class="text-2xl font-bold text-gray-900 mb-2">AI Generator</h2>
    <p class="text-sm text-gray-500 mb-8">Generate artikel SEO berkualitas tinggi menggunakan AI Gemini.</p>

    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <form action="{{ route('generate.process') }}" method="POST" class="p-8 space-y-6">
            @csrf
            <div>
                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Pilih Website</label>
                <select name="website_id" class="w-full bg-gray-50 border-gray-200 border rounded-xl py-3 px-4 text-sm outline-none focus:ring-2 focus:ring-indigo-600 transition-all">
                    @foreach($websites as $website)
                    <option value="{{ $website->id }}">{{ $website->name }} ({{ $website->url }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Topik atau Keyword</label>
                <input type="text" name="topic" placeholder="Contoh: Cara merawat kucing agar bulunya lebat" class="w-full bg-gray-50 border-gray-200 border rounded-xl py-3 px-4 text-sm outline-none focus:ring-2 focus:ring-indigo-600 transition-all">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Bahasa</label>
                    <select class="w-full bg-gray-50 border-gray-200 border rounded-xl py-3 px-4 text-sm outline-none focus:ring-2 focus:ring-indigo-600 transition-all">
                        <option>Bahasa Indonesia</option>
                        <option>English</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Tone</label>
                    <select class="w-full bg-gray-50 border-gray-200 border rounded-xl py-3 px-4 text-sm outline-none focus:ring-2 focus:ring-indigo-600 transition-all">
                        <option>Informative</option>
                        <option>Casual</option>
                        <option>Professional</option>
                    </select>
                </div>
            </div>

            <button type="submit" class="w-full bg-indigo-600 text-white font-bold py-4 rounded-xl hover:bg-indigo-700 transition-colors shadow-lg shadow-indigo-600/20">
                Generate Artikel Sekarang
            </button>
        </form>
    </div>
</div>
@endsection
