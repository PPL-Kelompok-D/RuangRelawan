@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="min-h-screen bg-[#F4F6F0] px-5 py-8">
    <div class="mx-auto max-w-7xl">

        {{-- Header --}}
        <div class="mb-8">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#2D6A4F]">
                Admin Panel
            </p>

            <h1 class="mt-1 text-2xl font-bold text-slate-900 sm:text-3xl">
                Dashboard Admin
            </h1>

            <p class="mt-2 text-sm text-slate-500">
                Pantau perkembangan dan aktivitas platform RuangRelawan.
            </p>
        </div>

        {{-- Statistik --}}
        <div class="mb-8 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">

            {{-- Total Akun Relawan --}}
            <div class="rounded-2xl border border-[#E2E8D8] bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">Total Akun Relawan</p>
                    <span class="rounded-xl bg-emerald-50 p-3 text-xl text-[#2D6A4F]">♙</span>
                </div>

                <p class="mt-4 text-3xl font-bold text-slate-900">
                    {{ number_format($totalRelawan) }}
                </p>

                <p class="mt-1 text-xs text-slate-400">Pengguna terdaftar</p>
            </div>

            {{-- Total Komunitas --}}
            <div class="rounded-2xl border border-[#E2E8D8] bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">Total Komunitas</p>
                    <span class="rounded-xl bg-emerald-50 p-3 text-xl text-[#2D6A4F]">⌂</span>
                </div>

                <p class="mt-4 text-3xl font-bold text-slate-900">
                    {{ number_format($totalKomunitas) }}
                </p>

                <p class="mt-1 text-xs text-slate-400">Organisasi terdaftar</p>
            </div>

            {{-- Kegiatan Aktif --}}
            <div class="rounded-2xl border border-[#E2E8D8] bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">Kegiatan Aktif</p>
                    <span class="rounded-xl bg-emerald-50 p-3 text-xl text-[#2D6A4F]">✓</span>
                </div>

                <p class="mt-4 text-3xl font-bold text-slate-900">
                    {{ number_format($kegiatanAktif) }}
                </p>

                <p class="mt-1 text-xs text-slate-400">Kegiatan dipublikasikan</p>
            </div>

            {{-- Menunggu Verifikasi --}}
            <div class="rounded-2xl border border-[#E2E8D8] bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">Menunggu Verifikasi</p>
                    <span class="rounded-xl bg-amber-50 p-3 text-xl text-amber-600">◷</span>
                </div>

                <p class="mt-4 text-3xl font-bold text-slate-900">
                    {{ number_format($menungguVerifikasi) }}
                </p>

                <p class="mt-1 text-xs text-slate-400">Pengajuan perlu ditinjau</p>
            </div>

            {{-- Kegiatan Selesai --}}
            <div class="rounded-2xl border border-[#E2E8D8] bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">Kegiatan Selesai</p>
                    <span class="rounded-xl bg-emerald-50 p-3 text-xl text-[#2D6A4F]">✓</span>
                </div>

                <p class="mt-4 text-3xl font-bold text-slate-900">
                    {{ number_format($kegiatanSelesai) }}
                </p>

                <p class="mt-1 text-xs text-slate-400">Kegiatan berstatus selesai</p>
            </div>

            {{-- Total Pendaftaran --}}
            <div class="rounded-2xl border border-[#E2E8D8] bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">Total Pendaftaran</p>
                    <span class="rounded-xl bg-emerald-50 p-3 text-xl text-[#2D6A4F]">👥</span>
                </div>

                <p class="mt-4 text-3xl font-bold text-slate-900">
                    {{ number_format($totalPendaftaran) }}
                </p>

                <p class="mt-1 text-xs text-slate-400">Seluruh pendaftaran relawan</p>
            </div>

        </div>

        {{-- Menu Admin --}}
        <div class="rounded-2xl border border-[#E2E8D8] bg-white p-6 shadow-sm">

            <h2 class="text-lg font-bold text-slate-900">
                Pengelolaan Platform
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Kelola dan tinjau aktivitas yang berlangsung di RuangRelawan.
            </p>

            <a href="{{ route('admin.verifications.index') }}"
               class="mt-5 inline-flex items-center gap-2 rounded-xl bg-[#2D6A4F] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#24563F]">
                Lihat Antrean Verifikasi
                <span>→</span>
            </a>

        </div>

    </div>
</div>
@endsection