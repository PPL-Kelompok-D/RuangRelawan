@extends('layouts.app')

@section('title', 'Dashboard Relawan')

@section('content')
<div class="space-y-8">

    <div>
        <p class="text-sm font-medium text-green-700">Dashboard Relawan</p>
        <h1 class="mt-2 text-3xl font-bold text-slate-900">
            Halo, {{ $user->name }}!
        </h1>
        <p class="mt-2 text-slate-500">
            Pantau aktivitas dan perkembangan pendaftaran relawanmu.
        </p>
    </div>

    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">

        @foreach ([
            ['Total Pendaftaran', $totalPendaftaran, 'bg-blue-50 text-blue-700'],
            ['Menunggu', $menunggu, 'bg-amber-50 text-amber-700'],
            ['Diterima', $diterima, 'bg-green-50 text-green-700'],
            ['Ditolak', $ditolak, 'bg-rose-50 text-rose-700']
        ] as [$label, $value, $style])

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm font-medium text-slate-500">{{ $label }}</p>
                <p class="mt-3 text-3xl font-bold {{ $style }}">
                    {{ $value }}
                </p>
            </div>

        @endforeach

    </div>

    <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-100 p-6">
            <h2 class="text-lg font-bold text-slate-900">
                Pendaftaran Terbaru
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Lima pendaftaran aktivitas terakhirmu.
            </p>
        </div>

        @forelse ($pendaftaranTerbaru as $application)

            <div class="flex flex-col justify-between gap-3 border-b border-slate-100 p-6 sm:flex-row sm:items-center">

                <div>
                    <h3 class="font-semibold text-slate-800">
                        {{ $application->activity?->judul
                            ?? $application->activity?->title
                            ?? 'Aktivitas tidak tersedia' }}
                    </h3>

                    <p class="mt-1 text-sm text-slate-500">
                        {{ $application->created_at?->format('d M Y') }}
                    </p>
                </div>

                @php
                    $statusStyle = match ($application->status) {
                        'diterima' => 'bg-green-100 text-green-700',
                        'ditolak' => 'bg-rose-100 text-rose-700',
                        default => 'bg-amber-100 text-amber-700',
                    };
                @endphp

                <span class="w-fit rounded-full px-3 py-1 text-xs font-semibold {{ $statusStyle }}">
                    {{ ucfirst($application->status) }}
                </span>

            </div>

        @empty

            <div class="p-10 text-center">
                <p class="font-medium text-slate-700">
                    Belum ada pendaftaran aktivitas.
                </p>
                <p class="mt-2 text-sm text-slate-500">
                    Yuk, mulai bergabung dalam kegiatan sosial!
                </p>
                <a href="{{ route('activities.index') }}"
                   class="mt-4 inline-block rounded-xl bg-green-700 px-5 py-3 text-sm font-semibold text-white hover:bg-green-800">
                    Jelajahi Aktivitas
                </a>
            </div>

        @endforelse

        @if ($totalPendaftaran > 0)
            <div class="p-6">
                <a href="{{ route('user.my-activities') }}"
                   class="text-sm font-semibold text-green-700 hover:underline">
                    Lihat semua pendaftaran →
                </a>
            </div>
        @endif

    </div>

</div>
@endsection
