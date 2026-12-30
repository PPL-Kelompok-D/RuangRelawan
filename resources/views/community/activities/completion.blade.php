@extends('layouts.app')

@section('title', 'Ajukan Penyelesaian Aktivitas')

@section('content')
<section class="mx-auto w-full max-w-3xl rounded-[24px] border border-[#E2E8D8] bg-white p-6 shadow-sm md:p-8">
    <a href="{{ route('community.my-activities') }}" class="text-sm font-semibold text-[#2D6A4F] hover:underline">← Kembali ke Aktivitas Saya</a>

    <p class="mt-5 text-sm font-semibold uppercase tracking-wide text-[#2D6A4F]">Dokumentasi kegiatan</p>
    <h1 class="mt-1 text-2xl font-bold text-slate-900">Ajukan penyelesaian</h1>
    <p class="mt-2 text-slate-600">{{ $activity->judul }}</p>

    @if($errors->any())
        <div class="mt-5 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('community.activities.completion.store', $activity) }}" method="POST" enctype="multipart/form-data" class="mt-6 space-y-5">
        @csrf

        <label class="block">
            <span class="mb-2 block text-sm font-semibold text-slate-700">Ringkasan hasil kegiatan</span>
            <textarea name="summary" rows="6" required minlength="20" maxlength="5000" class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-[#2D6A4F] focus:outline-none focus:ring-2 focus:ring-[#2D6A4F]/20">{{ old('summary') }}</textarea>
        </label>

        <label class="block">
            <span class="mb-2 block text-sm font-semibold text-slate-700">Hasil aktual</span>
            <textarea name="hasil_aktual" rows="5" required minlength="10" maxlength="5000" class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-[#2D6A4F] focus:outline-none focus:ring-2 focus:ring-[#2D6A4F]/20">{{ old('hasil_aktual') }}</textarea>
            <span class="mt-1 block text-xs text-slate-500">Jelaskan hasil nyata, capaian, dan dampak yang terjadi.</span>
        </label>

        <label class="block">
            <span class="mb-2 block text-sm font-semibold text-slate-700">Dokumentasi (JPG, PNG, atau PDF, maks. 10 MB)</span>
            <input name="documentation" type="file" accept=".jpg,.jpeg,.png,.pdf" required class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm">
            <span class="mt-1 block text-xs text-slate-500">Pilih satu berkas dokumentasi kegiatan.</span>
        </label>

        <button class="rounded-xl bg-[#2D6A4F] px-5 py-3 font-semibold text-white hover:bg-[#24583f]">Kirim dokumentasi</button>
    </form>
</section>
@endsection