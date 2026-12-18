<x-layouts.app title="Daftar">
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
                <div aria-hidden="true" class="bg-grid pointer-events-none absolute inset-0 [mask-image:linear-gradient(to_left,black_20%,transparent_95%)]"></div>
                <x-crop-marks />

                <div class="relative w-full max-w-md">
                    <p class="label">TOEFL Prediction Test</p>
                    <h1 class="mt-4 font-display text-5xl leading-none font-bold tracking-tight">Buat akun<span class="text-accent">.</span></h1>
                    <p class="mt-4">Isi data diri, lalu konfirmasi dengan akun Google yang emailnya sama.</p>

                    @php
                        $fields = [
                            ['name', 'Nama lengkap', 'text', 'name', 'Sesuai yang akan tercetak di sertifikat'],
                            ['email', 'Email (akun Google)', 'email', 'email', 'nama@gmail.com'],
                            ['phone', 'Nomor HP', 'tel', 'tel', '081234567890'],
                        ];
                    @endphp

                    <form method="POST" action="{{ route('register.store') }}" class="mt-10 space-y-5">
                        @csrf

                        @foreach ($fields as [$name, $label, $type, $autocomplete, $placeholder])
                            <div>
                                <label for="{{ $name }}" class="label mb-2 block">{{ $label }}</label>
                                <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" required
                                       autocomplete="{{ $autocomplete }}" placeholder="{{ $placeholder }}"
                                       value="{{ old($name) }}"
                                       @if ($loop->first) autofocus @endif
                                       @class([
                                           'w-full border-2 bg-paper px-4 py-3.5 placeholder:text-ink/35 focus:outline-none',
                                           'border-ink focus:border-accent' => ! $errors->has($name),
                                           'border-accent' => $errors->has($name),
                                       ])>
                                @error($name)
                                    <p class="mt-2 font-mono text-xs text-accent">× {{ $message }}</p>
                                @enderror
                            </div>
                        @endforeach

                        @error('google')
                            <p class="font-mono text-xs text-accent">× {{ $message }}</p>
                        @enderror
                        <x-google-button variant="accent" label="Daftar & konfirmasi dengan Google →" class="mt-2" />
                    </form>

                    <p class="mt-10 border-t-2 border-ink pt-4 text-sm">
                        Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-accent underline underline-offset-4 hover:text-ink">Masuk di sini</a>
                    </p>
                </div>
            </main>

            {{-- ================= PANEL NAVY ================= --}}
            <aside class="relative hidden flex-col justify-center overflow-hidden bg-ink px-12 text-paper lg:flex">
                <x-navy-rings />
                <div class="relative">
                <p class="label text-accent">Setelah mendaftar</p>
                <ol class="mt-6 w-full max-w-sm">
                    @foreach ([
                        ['Konfirmasi dengan Google', 'Tanpa password, cukup pilih akun Google Anda.'],
                        ['Kerjakan tiga sesi', 'Listening, Structure, Reading.'],
                        ['Lihat skor & sertifikat', 'Skala 310–677, dengan QR verifikasi.'],
                    ] as $i => [$judul, $desc])
                        <li class="flex gap-4 border-b border-paper/25 py-4">
                            <span class="font-mono text-xs text-accent">0{{ $i + 1 }}</span>
                            <div>
                                <p class="font-display text-xl font-bold">{{ $judul }}</p>
                                <p class="mt-1 text-sm text-paper/70">{{ $desc }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
                </div>
            </aside>
        </div>
    </div>
</x-layouts.app>
