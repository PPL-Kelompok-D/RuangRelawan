@extends('layouts.app')

@section('title', 'Dashboard Komunitas')

@section('content')
<div class="min-h-screen bg-[#F4F6F0] py-8">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">

        {{-- Header --}}
        <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-semibold text-[#2D6A4F]">
                    COMMUNITY PANEL
                </p>

                <h1 class="mt-2 text-2xl font-bold text-slate-800 sm:text-3xl">
                    Selamat Datang, {{ $community->nama_community }}!
                </h1>

                <p class="mt-2 text-sm text-slate-500">
                    Pantau kegiatan dan perkembangan relawan komunitas Anda.
                </p>
            </div>

            <a href="{{ route('community.activities.create') }}"
               class="inline-flex items-center justify-center rounded-xl bg-[#2D6A4F] px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#24563F]">
                + Buat Kegiatan
            </a>
        </div>

        {{-- Notifikasi --}}
        @if(session('success'))
            <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        {{-- Statistik --}}
        <div class="mb-8 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">

            {{-- Total Kegiatan --}}
            <div class="rounded-2xl border border-[#E2E8D8] bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">Total Kegiatan</p>
                    <span class="rounded-xl bg-[#E8F1E9] p-3 text-xl">📋</span>
                </div>
                <p class="mt-4 text-3xl font-bold text-slate-800">
                    {{ number_format($totalKegiatan) }}
                </p>
                <p class="mt-1 text-xs text-slate-500">Seluruh kegiatan komunitas</p>
            </div>

            {{-- Kegiatan Aktif --}}
            <div class="rounded-2xl border border-[#E2E8D8] bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">Kegiatan Aktif</p>
                    <span class="rounded-xl bg-[#E8F1E9] p-3 text-xl">🟢</span>
                </div>
                <p class="mt-4 text-3xl font-bold text-slate-800">
                    {{ number_format($kegiatanAktif) }}
                </p>
                <p class="mt-1 text-xs text-slate-500">Kegiatan yang dipublikasikan</p>
            </div>

            {{-- Menunggu Verifikasi --}}
            <div class="rounded-2xl border border-[#E2E8D8] bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">Menunggu Verifikasi</p>
                    <span class="rounded-xl bg-amber-100 p-3 text-xl">⏳</span>
                </div>
                <p class="mt-4 text-3xl font-bold text-slate-800">
                    {{ number_format($menungguVerifikasi) }}
                </p>
                <p class="mt-1 text-xs text-slate-500">Kegiatan yang belum diverifikasi</p>
            </div>

            {{-- Kegiatan Selesai --}}
            <div class="rounded-2xl border border-[#E2E8D8] bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">Kegiatan Selesai</p>
                    <span class="rounded-xl bg-[#E8F1E9] p-3 text-xl">🏆</span>
                </div>
                <p class="mt-4 text-3xl font-bold text-slate-800">
                    {{ number_format($kegiatanSelesai) }}
                </p>
                <p class="mt-1 text-xs text-slate-500">Kegiatan berstatus selesai</p>
            </div>

            {{-- Total Pendaftar --}}
            <div class="rounded-2xl border border-[#E2E8D8] bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">Total Pendaftar</p>
                    <span class="rounded-xl bg-[#E8F1E9] p-3 text-xl">👥</span>
                </div>
                <p class="mt-4 text-3xl font-bold text-slate-800">
                    {{ number_format($totalPendaftar) }}
                </p>
                <p class="mt-1 text-xs text-slate-500">Seluruh pendaftaran kegiatan</p>
            </div>

            {{-- Relawan Diterima --}}
            <div class="rounded-2xl border border-[#E2E8D8] bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">Relawan Diterima</p>
                    <span class="rounded-xl bg-[#E8F1E9] p-3 text-xl">🤝</span>
                </div>
                <p class="mt-4 text-3xl font-bold text-slate-800">
                    {{ number_format($relawanDiterima) }}
                </p>
                <p class="mt-1 text-xs text-slate-500">Pendaftar dengan status diterima</p>
            </div>

        </div>

        {{-- Kegiatan Terbaru --}}
        <div class="overflow-hidden rounded-2xl border border-[#E2E8D8] bg-white shadow-sm">

            <div class="flex flex-col gap-3 border-b border-[#E2E8D8] px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-lg font-bold text-slate-800">
                        Kegiatan Terbaru
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Lima kegiatan terakhir yang dibuat komunitas Anda.
                    </p>
                </div>

                <a href="{{ route('community.my-activities') }}"
                   class="text-sm font-semibold text-[#2D6A4F] transition hover:text-[#24563F]">
                    Lihat Semua →
                </a>
            </div>

            @forelse($kegiatanTerbaru as $activity)
                <div class="flex flex-col gap-3 border-b border-[#E2E8D8] px-6 py-5 last:border-0 sm:flex-row sm:items-center sm:justify-between">

                    <div class="min-w-0">
                        <h3 class="font-semibold text-slate-800">
                            {{ $activity->judul }}
                        </h3>

                        <p class="mt-1 text-sm text-slate-500">
                            {{ $activity->category?->nama_kategori ?? 'Kategori belum tersedia' }}
                        </p>

                        <p class="mt-1 text-xs text-slate-400">
                            {{ $activity->tanggal_mulai
                                ? \Illuminate\Support\Carbon::parse($activity->tanggal_mulai)->format('d M Y')
                                : 'Tanggal belum ditentukan' }}
                        </p>
                    </div>

                    @php
                        $statusLabels = [
                            'menunggu_verifikasi' => 'Menunggu Verifikasi',
                            'dipublikasikan' => 'Aktif',
                            'ditolak' => 'Ditolak',
                            'selesai' => 'Selesai',
                        ];

                        $statusColors = [
                            'menunggu_verifikasi' => 'bg-amber-100 text-amber-700',
                            'dipublikasikan' => 'bg-green-100 text-green-700',
                            'ditolak' => 'bg-red-100 text-red-700',
                            'selesai' => 'bg-green-100 text-green-700',
                        ];
                    @endphp

                    <span class="inline-flex w-fit rounded-full px-3 py-1 text-xs font-semibold {{ $statusColors[$activity->status_aktivitas] ?? 'bg-slate-100 text-slate-600' }}">
                        {{ $statusLabels[$activity->status_aktivitas] ?? $activity->status_aktivitas }}
                    </span>

                </div>
            @empty
                <div class="px-6 py-12 text-center">
                    <div class="mb-3 text-4xl">📋</div>

                    <h3 class="font-semibold text-slate-700">
                        Belum Ada Kegiatan
                    </h3>

                    <p class="mt-2 text-sm text-slate-500">
                        Mulai buat kegiatan pertama komunitas Anda.
                    </p>

                    <a href="{{ route('community.activities.create') }}"
                       class="mt-5 inline-flex rounded-xl bg-[#2D6A4F] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#24563F]">
                        Buat Kegiatan
                    </a>
                </div>
            @endforelse

        </div>

    </div>
</div>
@endsection