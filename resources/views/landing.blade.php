<x-layouts.app>
    {{-- ================= TOP BAR ================= --}}
    <header class="sticky top-0 z-50 border-b-2 border-ink bg-paper">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-6 lg:px-10">
            <a href="{{ route('home') }}"><img src="{{ asset('images/logo-universitas-tazkia.png') }}" alt="Universitas Tazkia" class="h-10 w-auto"></a>
            <nav class="flex items-center gap-8">
                <a href="#alur" class="label hidden hover:text-accent md:block">[01] Alur Tes</a>
                <a href="{{ route('login') }}" class="label border-2 border-ink px-4 py-2 hover:bg-ink hover:text-paper">Masuk</a>
                <a href="{{ route('register') }}" class="label -ml-5 border-2 border-accent bg-accent px-4 py-2 text-paper hover:border-ink hover:bg-ink">Daftar</a>
            </nav>
        </div>
    </header>

    <main>
        {{-- ================= HERO ================= --}}
        <section class="border-b-2 border-ink">
            <div class="grid min-h-[calc(100svh-4.125rem)] lg:grid-cols-[1.35fr_1fr]">
                <div class="relative flex flex-col justify-center overflow-hidden px-6 py-16 lg:border-r-2 lg:border-ink lg:py-24 lg:pr-10 lg:pl-[max(2.5rem,calc((100vw-80rem)/2+2.5rem))]">
                    {{-- Ornamen: kertas grid + tanda potong + gelembung samar --}}
                    <div aria-hidden="true" class="bg-grid pointer-events-none absolute inset-0 [mask-image:linear-gradient(to_left,black_20%,transparent_95%)]"></div>
                    <x-crop-marks />
                    <div class="absolute right-10 bottom-10 hidden space-y-2 xl:block">
                        <x-bubbles no="38" filled="C" />
                        <x-bubbles no="39" />
                        <x-bubbles no="40" filled="A" />
                    </div>

                    <div class="relative">
                    <p class="label">Language Center · Universitas Tazkia</p>
                    <h1 class="mt-6 font-display text-5xl leading-[1.02] font-bold tracking-tight sm:text-7xl lg:text-[5.5rem]">
                        Kenali skor<br>TOEFL Anda<br><span class="text-accent">hari ini.</span>
                    </h1>
                    <p class="mt-8 max-w-lg text-lg leading-relaxed">
                        TOEFL Prediction Test dari Language Center Universitas Tazkia. Kerjakan Listening, Structure, dan Reading secara online, lihat skor Anda saat itu juga, lalu unduh sertifikatnya.
                    </p>
                    <div class="mt-10 flex flex-wrap gap-3">
                        <a href="{{ route('register') }}" class="btn-accent hover:bg-ink hover:text-paper">Daftar Sekarang →</a>
                        <a href="{{ route('login') }}" class="btn-line bg-paper">Sudah punya akun? Masuk</a>
                    </div>
                    </div>
                </div>

                {{-- Elemen khas: lembar jawaban --}}
                <div class="relative flex items-center overflow-hidden bg-ink px-6 py-14 lg:px-12">
                    {{-- Ornamen panel navy: lingkaran besar + lembar bertumpuk --}}
                    <x-navy-rings />

                    <div class="relative w-full max-w-md">
                    <div aria-hidden="true" class="absolute inset-0 translate-x-4 translate-y-4 bg-accent"></div>
                    <div class="relative w-full bg-paper p-6 sm:p-8">
                        <div class="label flex items-center justify-between border-b-2 border-ink pb-3">
                            <span>Lembar Jawaban · Section 2</span>
                            <span class="text-accent">18:42</span>
                        </div>
                        @php $jawab = [1 => 'B', 2 => 'D', 3 => 'A', 4 => 'C', 5 => 'A', 6 => null, 7 => null]; @endphp
                        <ol class="mt-4 space-y-2.5">
                            @foreach ($jawab as $no => $pilih)
                                <li class="flex items-center gap-4 font-mono text-sm">
                                    <span class="w-6 text-right opacity-60">{{ $no }}.</span>
                                    @foreach (['A', 'B', 'C', 'D'] as $opsi)
                                        <span @class([
                                            'grid size-8 place-items-center rounded-full border-2 text-xs font-medium',
                                            'border-accent bg-accent text-paper' => $pilih === $opsi,
                                            'border-ink/30' => $pilih !== $opsi,
                                        ])>{{ $opsi }}</span>
                                    @endforeach
                                </li>
                            @endforeach
                        </ol>
                        <div class="mt-6 flex items-end justify-between border-t-2 border-ink pt-4">
                            <span class="label">Terjawab</span>
                            <span class="font-display text-4xl font-bold">5<span class="text-lg opacity-50">/40</span></span>
                        </div>
                    </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- ================= SKALA SKOR ================= --}}
        <section class="border-b-2 border-ink">
            <div class="mx-auto max-w-7xl px-6 py-12 lg:px-10">
                <div class="flex flex-wrap items-baseline justify-between gap-4">
                    <p class="label">Skala skor TOEFL ITP</p>
                    <p class="font-display text-5xl font-bold lg:text-7xl">310 <span class="text-accent">—</span> 677</p>
                </div>
                <div class="relative mt-6 h-3 bg-ink/10">
                    <div class="absolute inset-y-0 left-0 w-[65%] bg-ink"></div>
                    <div class="absolute -top-2 left-[65%] h-7 w-1 bg-accent"></div>
                </div>
                <div class="mt-3 flex justify-between font-mono text-xs">
                    <span>310</span><span>400</span><span>450</span><span class="text-accent">← posisi skor Anda</span><span>677</span>
                </div>
            </div>
        </section>

        {{-- ================= ALUR: zig-zag ================= --}}
        <section id="alur" class="relative scroll-mt-16 overflow-hidden border-b-2 border-ink">
            <div aria-hidden="true" class="bg-grid pointer-events-none absolute inset-0 [mask-image:linear-gradient(to_top,black,transparent_70%)]"></div>
            <div class="relative mx-auto max-w-7xl px-6 py-16 lg:px-10 lg:py-24">
                <p class="label">[01] Alur Tes</p>
                <h2 class="mt-4 font-display text-4xl font-bold tracking-tight lg:text-5xl">Empat langkah.</h2>

                <ol class="mt-12 space-y-4">
                    @foreach ([
                        ['Daftar & masuk', 'Buat akun peserta, lalu login ke aplikasi.'],
                        ['Kerjakan tiga sesi', 'Timer berjalan per sesi. Jawaban tersimpan otomatis.'],
                        ['Lihat skor', 'Jawaban benar dikonversi ke skala 310–677.'],
                        ['Unduh sertifikat', 'Sertifikat digital dengan kode QR untuk verifikasi.'],
                    ] as $i => [$judul, $desc])
                        <li @class(['flex items-center gap-5', 'sm:flex-row-reverse' => $i % 2 === 1])>
                            <div class="flex flex-1 items-center gap-6 border-2 border-ink bg-paper p-5 sm:max-w-[70%]">
                                <span @class([
                                    'grid size-14 shrink-0 place-items-center font-display text-2xl font-bold text-paper',
                                    'bg-ink' => $i % 2 === 0,
                                    'bg-accent' => $i % 2 === 1,
                                ])>{{ $i + 1 }}</span>
                                <div>
                                    <h3 class="font-display text-xl font-bold">{{ $judul }}</h3>
                                    <p class="mt-1 text-sm">{{ $desc }}</p>
                                </div>
                            </div>
                            {{-- Ornamen: garis putus-putus ke label langkah --}}
                            <div aria-hidden="true" @class(['hidden flex-1 items-center gap-3 sm:flex', 'flex-row-reverse' => $i % 2 === 1])>
                                <span class="border-dash h-0.5 flex-1"></span>
                                <span class="label text-ink/50">Langkah {{ sprintf('%02d', $i + 1) }}</span>
                                <span class="size-2.5 rotate-45 bg-accent"></span>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>

        {{-- ================= PENUTUP ================= --}}
        <section class="bg-ink text-paper">
            <div class="mx-auto flex max-w-7xl flex-col items-start justify-between gap-8 px-6 py-16 lg:flex-row lg:items-end lg:px-10">
                <h2 class="font-display text-4xl leading-none font-bold tracking-tight lg:text-6xl">Pensil siap?<br><span class="text-accent">Mulai tesnya.</span></h2>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('register') }}" class="btn-accent">Daftar Sekarang →</a>
                    <a href="{{ route('login') }}" class="btn border-2 border-paper py-[14px] text-paper hover:bg-paper hover:text-ink">Masuk</a>
                </div>
            </div>
        </section>
    </main>

    <footer class="label mx-auto flex max-w-7xl justify-between px-6 py-6 lg:px-10">
        <span>© {{ date('Y') }} Universitas Tazkia</span>
        <span>Language Center</span>
    </footer>
</x-layouts.app>
