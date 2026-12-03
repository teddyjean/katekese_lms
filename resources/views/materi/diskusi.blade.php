@extends('layouts.app')
@section('title', 'Diskusi - ' . $material->title)
@section('content')

{{-- Breadcrumb + judul --}}
<div class="mb-6">
    <a href="{{ $backUrl }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-blue-700 bg-blue-50 hover:bg-blue-100 border border-blue-100 rounded-full px-4 py-1.5 transition-colors">&larr; Kembali ke Materi</a>
    <h1 class="text-2xl font-bold text-gray-800 mt-2">Diskusi: {{ $material->title }}</h1>
    <p class="text-gray-500 text-sm mt-1">{{ $material->batch->name }}</p>
</div>

@if(session('success'))
<div class="mb-4 bg-green-50 border border-green-200 text-green-700 text-sm px-4 py-3 rounded-xl max-w-3xl">
    {{ session('success') }}
</div>
@endif

<div class="bg-white rounded-xl shadow-sm border border-gray-100 max-w-3xl overflow-hidden">

    {{-- Daftar pesan --}}
    <div class="p-6 space-y-5">
        @forelse($material->messages as $msg)
            <div>
                <p class="text-sm">
                    <span class="font-semibold text-gray-800">{{ $msg->author->name }}</span>
                    <span class="text-xs text-gray-400 ml-1">{{ $msg->created_at->translatedFormat('d M Y, H:i') }}</span>
                </p>
                <p class="text-gray-700 whitespace-pre-line mt-1 leading-relaxed">{{ $msg->body }}</p>
            </div>
        @empty
            <p class="text-sm text-gray-400 italic">
                {{ $isKatekisPengajar ? 'Belum ada diskusi. Mulai dengan pertanyaan pembuka untuk siswa.' : 'Diskusi belum dibuka oleh katekis.' }}
            </p>
        @endforelse
    </div>

    {{-- Kotak kirim --}}
    <div class="border-t border-gray-100 p-4">
        @if($canPost)
        <form method="POST" action="{{ $storeUrl }}" class="flex flex-col gap-2">
            @csrf
            <textarea name="body" rows="3" required maxlength="5000"
                      placeholder="Tulis pesan..."
                      class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300 resize-none"></textarea>
            @error('body') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
            <button type="submit" class="self-end bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-5 py-2 rounded-xl transition-colors shadow-sm">
                Kirim
            </button>
        </form>
        @else
        <p class="text-xs text-gray-400 italic">
            @if(! $material->messages->count() && ! $isKatekisPengajar)
                Menunggu katekis membuka diskusi ini.
            @else
                Anda tidak mengajar kelas ini &mdash; hanya bisa melihat diskusi.
            @endif
        </p>
        @endif
    </div>

</div>

@endsection
