@extends('layouts.app')

@section('title', 'Donasi Masuk')

@section('content')
<section class="mx-auto w-full max-w-[1152px] rounded-[24px] border border-[#E2E8D8] bg-white p-6 shadow-sm md:p-8">
    <a href="{{ route('community.my-activities') }}" class="text-sm font-semibold text-[#2D6A4F] hover:underline">← Kembali ke Aktivitas Saya</a>
    <p class="mt-5 text-sm font-semibold uppercase tracking-wide text-[#2D6A4F]">{{ $activity->judul }}</p>
    <h1 class="mt-1 text-2xl font-bold text-slate-900">Donasi Masuk</h1>
    @if(session('success'))
        <div class="mt-5 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">{{ session('success') }}</div>
    @endif
    <article class="mt-5 rounded-2xl border border-[#E2E8D8] bg-[#F4F6F0] p-5">
        <div class="flex items-end justify-between gap-3">
            <div>
                <p class="text-sm text-slate-600">Donasi diterima</p>
                <p class="mt-1 text-2xl font-bold text-slate-900">Rp {{ number_format($totalDonasi, 0, ',', '.') }}</p>
            </div>
            <p class="text-right text-sm text-slate-600">
                Target<br>
                <strong class="text-slate-900">Rp {{ number_format($activity->target_donasi ?? 0, 0, ',', '.') }}</strong>
            </p>
        </div>
        <div class="mt-4 h-3 overflow-hidden rounded-full bg-[#E2E8D8]" role="progressbar" aria-label="Progress donasi" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $persenDonasi }}">
            <div class="h-full rounded-full bg-[#2D6A4F] transition-all" style="width: {{ $persenDonasi }}%"></div>
        </div>
        <p class="mt-1 text-right text-xs font-semibold text-[#2D6A4F]">{{ $persenDonasi }}%</p>
    </article>
    <div class="mt-6 space-y-4">
        @forelse($donations as $donation)
            <article class="grid gap-4 rounded-2xl border border-[#E2E8D8] p-5 md:grid-cols-[1fr_180px]">
                <div>
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <h2 class="font-bold text-slate-900">{{ $donation->user?->name ?? 'Donatur' }}</h2>
                            <p class="text-sm text-slate-500">{{ $donation->created_at?->format('d M Y, H:i') }}</p>
                        </div>
                        <span class="rounded-full bg-[#F4F6F0] px-3 py-1 text-xs font-semibold text-[#2D6A4F]">{{ str_replace('_', ' ', ucfirst($donation->status)) }}</span>
                    </div>
                    <p class="mt-4 text-xl font-bold text-slate-900">Rp {{ number_format($donation->amount, 0, ',', '.') }}</p>
                    @if($donation->review_note)
                        <p class="mt-3 text-sm text-slate-600">Catatan: {{ $donation->review_note }}</p>
                    @endif
                </div>
                @if($donation->proof_path)
                    <a href="{{ route('community.donations.proof', $donation->id) }}" target="_blank" rel="noopener noreferrer" class="overflow-hidden rounded-xl border border-[#E2E8D8] bg-[#F4F6F0]">
                        <img src="{{ route('community.donations.proof', $donation->id) }}" alt="Bukti transfer dari {{ $donation->user?->name ?? 'Donatur' }}" class="h-full min-h-36 w-full object-cover">
                    </a>
                @else
                    <div class="flex min-h-36 items-center justify-center rounded-xl border border-dashed border-[#E2E8D8] bg-[#F4F6F0] p-3 text-center text-xs text-slate-500">
                        Bukti transfer tidak tersedia
                    </div>
                @endif
            </article>
        @empty
            <div class="rounded-2xl border border-dashed border-[#E2E8D8] bg-[#F4F6F0] px-6 py-12 text-center">
                <p class="font-semibold text-slate-900">Belum ada donasi masuk</p>
                <p class="mt-1 text-sm text-slate-600">Bukti transfer yang dikirim relawan akan muncul di sini.</p>
            </div>
        @endforelse
    </div>
    <div class="mt-5">{{ $donations->links() }}</div>
</section>
@endsection
