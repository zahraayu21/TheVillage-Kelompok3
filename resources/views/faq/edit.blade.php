@extends('layouts.admin')

@section('title', 'Edit FAQ')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Edit FAQ</h1>
            <p class="text-sm text-gray-500">Perbarui pertanyaan dan jawaban FAQ.</p>
        </div>
        <a href="{{ route('admin.faq.index') }}" class="text-sm text-gray-600 hover:underline">
            Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.faq.update', $faq->getKey()) }}" method="POST"
          class="space-y-4 rounded-xl border border-gray-200 bg-white p-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div>
                <label for="kategori" class="block text-sm font-medium text-gray-700">Kategori</label>
                <input type="text" id="kategori" name="kategori"
                       value="{{ old('kategori', $faq->kategori ?? 'Umum') }}"
                       class="mt-1 w-full rounded-lg border-gray-300 text-sm">
            </div>
            <div>
                <label for="urutan" class="block text-sm font-medium text-gray-700">Urutan Tampil</label>
                <input type="number" id="urutan" name="urutan" min="0"
                       value="{{ old('urutan', $faq->urutan ?? 0) }}"
                       class="mt-1 w-full rounded-lg border-gray-300 text-sm">
            </div>
        </div>

        <div>
            <label for="pertanyaan" class="block text-sm font-medium text-gray-700">Pertanyaan</label>
            <input type="text" id="pertanyaan" name="pertanyaan"
                   value="{{ old('pertanyaan', $faq->pertanyaan) }}" required
                   class="mt-1 w-full rounded-lg border-gray-300 text-sm">
        </div>

        <div>
            <label for="jawaban" class="block text-sm font-medium text-gray-700">Jawaban</label>
            <textarea id="jawaban" name="jawaban" rows="5" required
                      class="mt-1 w-full rounded-lg border-gray-300 text-sm">{{ old('jawaban', $faq->jawaban) }}</textarea>
        </div>

        <label class="inline-flex items-center gap-2 text-sm text-gray-700">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $faq->is_active))
                   class="rounded border-gray-300 text-emerald-600">
            Tampilkan FAQ di halaman publik
        </label>

        <div class="flex justify-end gap-2 pt-2">
            <a href="{{ route('admin.faq.index') }}"
               class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                Batal
            </a>
            <button type="submit"
                    class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700">
                Perbarui
            </button>
        </div>
    </form>
</div>
@endsection