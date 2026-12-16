<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Simian Art Digital Printing — layanan percetakan, baliho, banner, decal stiker, stempel, dan kebutuhan cetak.">
    <title>{{ $namaUsaha }} | Digital Printing</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="min-h-screen bg-[#faf8f5] text-slate-800">
<header class="border-b border-slate-200 bg-white">
    <div class="mx-auto flex max-w-6xl items-center justify-between px-5 py-4">
        <a href="{{ route('beranda') }}" class="flex items-center gap-3">
            <img src="{{ asset('img/logo-simianart.png') }}" alt="Logo Simian Art" class="h-12 w-auto object-contain">
            <span class="font-bold tracking-wide text-slate-900">SIMIAN ART <span class="block text-xs font-medium text-slate-500">DIGITAL PRINTING</span></span>
        </a>
        <nav class="flex items-center gap-5 text-sm font-semibold">
            <a class="hover:text-orange-600" href="{{ route('beranda') }}">Beranda</a>
            <a class="hover:text-orange-600" href="{{ route('profil') }}">Profil</a>
            <a class="rounded-lg bg-slate-900 px-4 py-2 text-white hover:bg-orange-600" href="{{ route('login') }}">Login Staff</a>
        </nav>
    </div>
</header>
<main>
    <section class="mx-auto grid max-w-6xl items-center gap-10 px-5 py-16 md:grid-cols-2 md:py-24">
        <div>
            <p class="mb-3 font-bold uppercase tracking-[.2em] text-orange-600">Cetak berkualitas • Hasil maksimal</p>
            <h1 class="text-4xl font-black leading-tight text-slate-950 md:text-6xl">Ide kreatif Anda, <span class="text-orange-600">kami cetakkan.</span></h1>
            <p class="mt-5 max-w-xl text-lg leading-8 text-slate-600">Melayani kebutuhan digital printing untuk usaha, promosi, identitas, dan kebutuhan personal dengan proses yang praktis.</p>
            <div class="mt-8 flex flex-wrap gap-3">
                @if($telepon)
                    <a class="rounded-xl bg-[#16a34a] px-6 py-3 font-bold text-white shadow hover:bg-green-700" href="https://wa.me/{{ preg_replace('/\\D+/', '', $telepon) }}">Hubungi via WhatsApp</a>
                @endif
                <a class="rounded-xl border border-slate-300 bg-white px-6 py-3 font-bold text-slate-800 hover:border-orange-500" href="{{ route('profil') }}">Kenali usaha kami</a>
            </div>
        </div>
        <div class="rounded-3xl bg-slate-900 p-8 text-white shadow-xl">
            <div class="rounded-2xl border border-white/15 bg-white/5 p-7">
                <p class="text-sm font-bold uppercase tracking-widest text-orange-300">Layanan percetakan</p>
                <ul class="mt-5 space-y-4 text-lg">
                    <li>✦ Baliho &amp; Banner</li><li>✦ Decal &amp; Stiker</li><li>✦ Stempel &amp; Nisan</li><li>✦ Cetak kebutuhan lainnya</li>
                </ul>
            </div>
            <p class="mt-5 text-sm text-slate-300">Satu tempat untuk berbagai kebutuhan cetak.</p>
        </div>
    </section>
    <section class="border-y border-slate-200 bg-white">
        <div class="mx-auto grid max-w-6xl gap-8 px-5 py-12 md:grid-cols-3">
            <div><h2 class="font-bold text-slate-900">Kreatif</h2><p class="mt-2 text-sm text-slate-600">Mendukung kebutuhan visual dan promosi usaha.</p></div>
            <div><h2 class="font-bold text-slate-900">Praktis</h2><p class="mt-2 text-sm text-slate-600">Konsultasikan kebutuhan cetak sebelum melakukan pemesanan.</p></div>
            <div><h2 class="font-bold text-slate-900">Terpercaya</h2><p class="mt-2 text-sm text-slate-600">Berkomitmen memberikan layanan yang baik kepada pelanggan.</p></div>
        </div>
    </section>
</main>
<footer class="mx-auto max-w-6xl px-5 py-7 text-sm text-slate-500">
    <p>{{ $namaUsaha }} · {{ $alamat }} · © {{ date('Y') }}</p>
</footer>
</body></html>
