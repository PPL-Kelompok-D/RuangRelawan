@php
    $imageUrl = $activity->gambar_aktivitas
        ? asset('storage/' . $activity->gambar_aktivitas)
        : asset('images/default-activity.svg');
@endphp

<article class="overflow-hidden rounded-2xl border border-[#E2E8D8] bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-md">
    <a href="{{ route('activities.show', $activity) }}" class="block">

        <div class="relative h-44 overflow-hidden bg-[#F4F6F0]">

            {{-- Loading skeleton --}}
            <div class="image-skeleton absolute inset-0 animate-pulse bg-gradient-to-r from-[#E8EDE5] via-white to-[#E8EDE5]"></div>

            {{-- Activity image --}}
            <img
                src="{{ $imageUrl }}"
                alt="{{ $activity->judul }}"
                loading="lazy"
                onload="this.classList.remove('opacity-0'); this.previousElementSibling.classList.add('hidden');"
                onerror="this.onerror=null; this.src='{{ asset('images/default-activity.svg') }}'; this.classList.remove('opacity-0'); this.previousElementSibling.classList.add('hidden');"
                class="relative z-10 h-full w-full object-cover opacity-0 transition-opacity duration-500"
            >
        </div>

        <div class="p-5">
            <div class="flex flex-wrap gap-2">
                <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-[#2D6A4F]">
                    {{ $activity->category?->nama_kategori ?? 'Aktivitas' }}
                </span>

                @if($activity->status_aktivitas === 'selesai')
                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">
                        Selesai
                    </span>
                @endif
            </div>

            <h3 class="mt-3 text-lg font-bold text-slate-900">
                {{ $activity->judul }}
            </h3>

            <p class="mt-2 line-clamp-3 text-sm leading-6 text-slate-600">
                {{ $activity->deskripsi }}
            </p>

            <p class="mt-4 text-xs text-slate-500">
                {{ $activity->lokasi }} · {{ $activity->tanggal_mulai?->format('d M Y') }}
            </p>

            <span class="mt-4 inline-block text-sm font-semibold text-[#2D6A4F]">
                Lihat detail →
            </span>
        </div>
    </a>
</article>
