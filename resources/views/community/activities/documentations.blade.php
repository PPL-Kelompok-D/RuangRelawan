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

        <div class="mt-7 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($documentations as $documentation)
                <article class="overflow-hidden rounded-2xl border border-[#E2E8D8]">
                    <img src="{{ asset('storage/'.$documentation->file_dokumentasi) }}" alt="{{ $documentation->keterangan ?: 'Dokumentasi aktivitas' }}" class="h-56 w-full object-cover">
                    <p class="p-4 text-sm text-slate-600">{{ $documentation->keterangan ?: 'Dokumentasi aktivitas' }}</p>
                </article>
            @empty
                <div class="rounded-2xl border border-dashed border-[#E2E8D8] p-8 text-center text-sm text-slate-500 sm:col-span-2 lg:col-span-3">Belum ada foto dokumentasi aktivitas.</div>
            @endforelse
        </div>

        <div class="mt-5">{{ $documentations->links() }}</div>
    </section>
@endsection
