<x-layouts.app title="Masuk">
    <div class="flex min-h-screen flex-col">
        {{-- ================= TOP BAR ================= --}}
        <header class="border-b-2 border-ink">
            <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-6 lg:px-10">
                <a href="{{ route('home') }}"><img src="{{ asset('images/logo-universitas-tazkia.png') }}" alt="Universitas Tazkia" class="h-10 w-auto"></a>
                <a href="{{ route('home') }}" class="label hover:text-accent">← Beranda</a>
            </div>
        </header>

        <div class="grid flex-1 lg:grid-cols-[1.35fr_1fr]">
            {{-- ================= FORM ================= --}}
            <main class="relative flex items-center overflow-hidden px-6 py-14 lg:border-r-2 lg:border-ink lg:pr-10 lg:pl-[max(2.5rem,calc((100vw-80rem)/2+2.5rem))]">
                {{-- Ornamen: kertas grid + tanda potong + gelembung samar --}}
                <div aria-hidden="true" class="bg-grid pointer-events-none absolute inset-0 [mask-image:linear-gradient(to_left,black_20%,transparent_95%)]"></div>
                <x-crop-marks />
                <div class="absolute right-10 bottom-10 hidden space-y-2 xl:block">
                    <x-bubbles no="1" filled="A" />
                    <x-bubbles no="2" />
                    <x-bubbles no="3" filled="D" />
                </div>

                <div class="relative w-full max-w-md">
                    <p class="label">TOEFL Prediction Test</p>
                    <h1 class="mt-4 font-display text-5xl leading-none font-bold tracking-tight">Selamat datang<span class="text-accent">.</span></h1>
                    <p class="mt-4">Masuk dengan akun Google yang emailnya sudah Anda daftarkan.</p>

                    @if (session('status'))
                        <p class="mt-6 border-2 border-ink px-4 py-3 text-sm">{{ session('status') }}</p>
                    @endif

                    <div class="mt-10">
                        <x-google-button :href="route('google.redirect')" />
                        @error('google')
                            <p class="mt-3 font-mono text-xs text-accent">× {{ $message }}</p>
                        @enderror
                        <p class="mt-4 text-sm text-ink/70">Tanpa password. Kami hanya mencocokkan email akun Google Anda dengan data pendaftaran.</p>
                    </div>

                    <p class="mt-10 border-t-2 border-ink pt-4 text-sm">Belum punya akun? <a href="{{ route('register') }}" class="font-semibold text-accent underline underline-offset-4 hover:text-ink">Daftar di sini</a></p>
                </div>
            </main>

            {{-- ================= PANEL NAVY: ringkasan tes ================= --}}
            <aside class="relative hidden flex-col justify-center overflow-hidden bg-ink px-12 text-paper lg:flex">
                <x-navy-rings />
                <div class="relative">
                <p class="label text-accent">Yang akan Anda kerjakan</p>
                <table class="mt-6 w-full max-w-sm text-left">
                    <tbody>
                        @foreach ([['01', 'Listening', 50, 35], ['02', 'Structure', 40, 25], ['03', 'Reading', 50, 55]] as [$no, $sesi, $soal, $menit])
                            <tr class="border-b border-paper/25">
                                <td class="py-4 pr-4 font-mono text-xs text-accent">{{ $no }}</td>
                                <td class="py-4 pr-4 font-display text-xl font-bold">{{ $sesi }}</td>
                                <td class="py-4 text-right font-mono text-sm">{{ $soal }} soal · {{ $menit }} mnt</td>
                            </tr>
                        @endforeach
                        <tr class="border-b-2 border-paper">
                            <td></td>
                            <td class="py-4 font-display font-bold">Total</td>
                            <td class="py-4 text-right font-mono text-sm">140 soal · 115 mnt</td>
                        </tr>
                    </tbody>
                </table>
                <p class="mt-10 font-display text-6xl font-bold">310 <span class="text-accent">—</span> 677</p>
                <p class="label mt-2 text-paper/70">Skala skor TOEFL ITP</p>
                </div>
            </aside>
        </div>
    </div>
</x-layouts.app>
