@extends('layouts.app')

@section('title', 'Donasi Aktivitas')

@section('content')
<section class="mx-auto w-full max-w-3xl rounded-[24px] border border-[#E2E8D8] bg-white p-6 shadow-sm md:p-8">

    <a href="{{ route('activities.show', $activity) }}"
       class="text-sm font-semibold text-[#2D6A4F] hover:underline">
        ← Kembali ke aktivitas
    </a>

    <p class="mt-5 text-sm font-semibold uppercase tracking-wide text-[#2D6A4F]">
        {{ $activity->community?->nama_community }}
    </p>

    <h1 class="mt-1 text-2xl font-bold text-slate-900">
        Donasi untuk {{ $activity->judul }}
    </h1>

    <article class="mt-5 rounded-2xl border border-[#E2E8D8] bg-[#F4F6F0] p-5">

        <p class="text-sm text-slate-600">
            Terkumpul
            <strong class="text-slate-900">
                Rp {{ number_format($totalDonasi, 0, ',', '.') }}
            </strong>
            dari target
            <strong class="text-slate-900">
                Rp {{ number_format($activity->target_donasi ?? 0, 0, ',', '.') }}
            </strong>
        </p>

        <p class="mt-4 text-sm text-slate-600">
            {{ $activity->tujuan_donasi }}
        </p>

        <dl class="mt-4 grid gap-3 text-sm sm:grid-cols-3">

            <div>
                <dt class="text-slate-500">Bank</dt>
                <dd class="font-semibold text-slate-900">
                    {{ $activity->nama_bank }}
                </dd>
            </div>

            <div>
                <dt class="text-slate-500">Nomor rekening</dt>
                <dd class="font-semibold text-slate-900">
                    {{ $activity->nomor_rekening }}
                </dd>
            </div>

            <div>
                <dt class="text-slate-500">Atas nama</dt>
                <dd class="font-semibold text-slate-900">
                    {{ $activity->nama_pemilik_rekening }}
                </dd>
            </div>

        </dl>
    </article>

    @if($errors->any())
        <div class="mt-5 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('activities.donate.store', $activity) }}"
          method="POST"
          enctype="multipart/form-data"
          class="mt-6 space-y-5">

        @csrf

        <label class="block">
            <span class="mb-2 block text-sm font-semibold text-slate-700">
                Nominal donasi (Rp)
            </span>

            <input
                name="amount"
                type="number"
                min="1000"
                max="999999999999"
                value="{{ old('amount') }}"
                required
                class="w-full rounded-xl border border-slate-300 px-4 py-3"
            >
        </label>

        <label class="block">
            <span class="mb-2 block text-sm font-semibold text-slate-700">
                Bukti transfer
            </span>

            <input
                name="proof"
                type="file"
                accept="image/jpeg,image/png,image/webp"
                required
                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm"
            >

            <span class="mt-1 block text-xs text-slate-500">
                JPG, PNG, atau WebP, maksimal 5 MB.
            </span>
        </label>

        <button
            type="submit"
            class="rounded-xl bg-[#2D6A4F] px-5 py-3 font-semibold text-white hover:bg-[#24583f]">
            Kirim bukti donasi
        </button>

    </form>
</section>
@endsection