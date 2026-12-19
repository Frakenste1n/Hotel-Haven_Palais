@extends('frontend.layouts.app')

@section('title', 'Promosi & Paket')

@section('content')

<div class="max-w-6xl mx-auto px-6 pt-28 pb-16 space-y-8">

    <h1 class="text-4xl font-headline">
        Promosi & Paket
    </h1>

    @foreach(['Promosi' => $promotions, 'Paket' => $packages] as $heading => $items)

    <h2 class="text-2xl font-semibold">
        {{ $heading }}
    </h2>

    <div class="grid md:grid-cols-3 gap-6">

        @forelse($items as $item)

        <article class="border rounded-xl overflow-hidden p-5 space-y-3">

            @if($item->image_path)
            <img
                class="w-full h-48 object-cover"
                src="{{ \Illuminate\Support\Str::startsWith($item->image_path, ['http://', 'https://'])
                                ? $item->image_path
                                : asset('storage/'.$item->image_path) }}"
                alt="{{ $item->name }}">
            @endif

            <h3 class="text-xl font-semibold">
                {{ $item->name }}
            </h3>

            <p>{{ $item->summary }}</p>
            <p>{{ $item->description }}</p>

            @if($heading === 'Promosi')

            <p>Kode: {{ $item->code }}</p>

            <p>
                Diskon:
                {{ $item->discount_type === 'percentage'
                                ? $item->discount_value.'%'
                                : 'Rp '.number_format($item->discount_value, 0, ',', '.') }}
            </p>

            <p>{{ $item->terms }}</p>

            <p>
                Minimum malam:
                {{ $item->min_nights ?? 0 }}
            </p>

            @else

            <p>
                Rp {{ number_format($item->price, 0, ',', '.') }}
                / {{ $item->nights }} malam
            </p>

            <p>
                {{ $item->roomTypes->pluck('name')->join(', ') }}
            </p>

            @foreach($item->benefits ?? [] as $benefit)
            <p>{{ $benefit }}</p>
            @endforeach

            @endif

            <p class="text-sm">
                {{ $item->ends_at
                            ? 'Berlaku hingga '.$item->ends_at->format('d M Y')
                            : '' }}
            </p>

            <a class="underline"
                href="{{ route('kamar.index') }}">
                Lihat Kamar
            </a>

        </article>

        @empty

        <p>
            Belum ada {{ strtolower($heading) }} aktif.
        </p>

        @endforelse

    </div>

    @endforeach

    <p class="text-sm">
        Harga promosi dan paket ditampilkan sebagai informasi.
        Konfirmasi penawaran dengan pihak hotel sebelum reservasi.
    </p>

</div>

@endsection