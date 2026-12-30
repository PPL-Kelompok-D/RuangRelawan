@extends('layouts.app')

@section('title', $activity->judul)

@section('content')
<main class="mx-auto max-w-5xl space-y-6 p-6">
    <a href="{{ route('activities.index') }}" class="font-semibold text-emerald-700">
        ← Kembali ke daftar aktivitas
    </a>

    <article class="space-y-6 rounded-2xl border bg-white p-6">
        @if ($activity->gambar_aktivitas)
            <img
                src="{{ asset('storage/' . $activity->gambar_aktivitas) }}"
                alt="{{ $activity->judul }}"
                class="max-h-96 w-full rounded-xl object-cover"
            >
        @endif

        <header>
            <p class="text-sm font-semibold text-emerald-700">
                {{ $activity->category?->nama_kategori ?? 'Aksi sosial' }}
            </p>
            <h1 class="mt-2 text-3xl font-bold">{{ $activity->judul }}</h1>
            <p class="mt-2 text-slate-600">
                Diselenggarakan oleh {{ $activity->community?->nama_community ?? 'Komunitas' }}
            </p>
        </header>

        <section>
            <h2 class="text-xl font-semibold">Tentang aktivitas</h2>
            <p class="mt-2 whitespace-pre-line">{{ $activity->deskripsi ?? 'Deskripsi belum tersedia.' }}</p>
        </section>

        <dl class="grid gap-4 sm:grid-cols-2">
            <div>
                <dt class="font-semibold">Lokasi</dt>
                <dd>{{ $activity->lokasi ?? 'Belum ditentukan' }}</dd>
            </div>
            <div>
                <dt class="font-semibold">Mulai</dt>
                <dd>{{ $activity->tanggal_mulai?->format('d M Y, H:i') ?? 'Belum dijadwalkan' }}</dd>
            </div>
            <div>
                <dt class="font-semibold">Selesai</dt>
                <dd>{{ $activity->tanggal_selesai?->format('d M Y, H:i') ?? 'Belum dijadwalkan' }}</dd>
            </div>
            <div>
                <dt class="font-semibold">Kuota relawan</dt>
                <dd>{{ $activity->accepted_applications_count }} / {{ $activity->kuota_relawan ?? 'Belum ditentukan' }}</dd>
            </div>
        </dl>

        @if($activity->donasi_aktif && $activity->status_aktivitas !== 'selesai')
            <section class="mt-6 border-t border-slate-100 pt-5">
                <div class="flex items-end justify-between gap-3">
                    <div>
                        <p class="text-xs text-slate-500">Donasi terkumpul</p>
                        <p class="mt-1 text-xl font-bold text-slate-900">Rp {{ number_format($totalDonasi, 0, ',', '.') }}</p>
                    </div>
                    <p class="text-right text-xs text-slate-500">
                        Target<br>
                        <strong class="text-slate-900">Rp {{ number_format($activity->target_donasi ?? 0, 0, ',', '.') }}</strong>
                    </p>
                </div>
                <div class="mt-3 h-2.5 overflow-hidden rounded-full bg-[#E2E8D8]" role="progressbar" aria-label="Progress donasi" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $persenDonasi }}">
                    <div class="h-full rounded-full bg-[#2D6A4F]" style="width: {{ $persenDonasi }}%"></div>
                </div>
                <p class="mt-1 text-right text-xs font-semibold text-[#2D6A4F]">{{ $persenDonasi }}%</p>
                <p class="mt-3 whitespace-pre-line text-sm text-slate-600">{{ $activity->tujuan_donasi }}</p>
                <div class="mt-3 rounded-xl bg-[#F4F6F0] p-3 text-sm">
                    <p class="font-semibold text-slate-900">{{ $activity->nama_bank }} · {{ $activity->nomor_rekening }}</p>
                    <p class="text-slate-600">a.n. {{ $activity->nama_pemilik_rekening }}</p>
                </div>
            </section>
        @endif
    </article>
</main>
@endsection
