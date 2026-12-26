@extends('layouts.app')

@section('title', 'Galeri Dokumentasi')

@section('content')
    <section class="mx-auto w-full max-w-[1152px] rounded-[24px] border border-[#E2E8D8] bg-white p-6 shadow-sm md:p-8">
        <a href="{{ route('community.my-activities') }}" class="text-sm font-semibold text-[#2D6A4F] hover:underline">← Kembali ke Aktivitas Saya</a>
        <p class="mt-5 text-sm font-semibold uppercase tracking-wide text-[#2D6A4F]">Galeri aktivitas</p>
        <h1 class="mt-1 text-2xl font-bold text-slate-900">{{ $activity->judul }}</h1>

        @if (session('success'))
            <div class="mt-5 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="mt-5 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('community.activities.documentations.store', $activity) }}" method="POST" enctype="multipart/form-data" class="mt-6 grid gap-4 rounded-2xl border border-[#E2E8D8] bg-[#F4F6F0] p-5 md:grid-cols-[1fr_1fr_auto] md:items-end">
            @csrf
            <label class="block text-sm font-semibold text-slate-700">Foto dokumentasi (JPG, PNG, WebP; maksimal 5 MB)
                <input type="file" name="file_dokumentasi" accept="image/jpeg,image/png,image/webp" required class="mt-2 w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm">
            </label>
            <label class="block text-sm font-semibold text-slate-700">Keterangan (opsional)
                <input type="text" name="keterangan" maxlength="1000" value="{{ old('keterangan') }}" class="mt-2 w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm">
            </label>
            <button class="rounded-xl bg-[#2D6A4F] px-4 py-3 text-sm font-semibold text-white">Unggah foto</button>
        </form>

        <div class="mt-7 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($documentations as $documentation)
                <article class="overflow-hidden rounded-2xl border border-[#E2E8D8]">
                    <img src="{{ asset('storage/'.$documentation->file_dokumentasi) }}" alt="{{ $documentation->keterangan ?: 'Dokumentasi aktivitas' }}" class="h-56 w-full object-cover">
                    <form action="{{ route('community.documentations.update', $documentation) }}" method="POST" enctype="multipart/form-data" class="space-y-3 p-4">
                        @csrf
                        @method('PUT')
                        <label class="block text-sm font-semibold text-slate-700">Keterangan
                            <input type="text" name="keterangan" maxlength="1000" value="{{ $documentation->keterangan }}" class="mt-2 w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm">
                        </label>
                        <label class="block text-sm font-semibold text-slate-700">Ganti foto (opsional)
                            <input type="file" name="file_dokumentasi" accept="image/jpeg,image/png,image/webp" class="mt-2 w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm">
                        </label>
                        <button class="rounded-lg bg-[#2D6A4F] px-3 py-2 text-sm font-semibold text-white">Simpan perubahan</button>
                    </form>
                    <form action="{{ route('community.documentations.destroy', $documentation) }}" method="POST" class="px-4 pb-4" onsubmit="return confirm('Hapus foto dokumentasi ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="rounded-lg border border-rose-200 px-3 py-2 text-sm font-semibold text-rose-700">Hapus foto</button>
                    </form>
                </article>
            @empty
                <div class="rounded-2xl border border-dashed border-[#E2E8D8] p-8 text-center text-sm text-slate-500 sm:col-span-2 lg:col-span-3">Belum ada foto dokumentasi aktivitas.</div>
            @endforelse
        </div>

        <div class="mt-5">{{ $documentations->links() }}</div>
    </section>
@endsection
