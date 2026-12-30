<x-layouts.app title="Kelola Admin">
    <x-app-header />

    <main class="mx-auto max-w-7xl px-6 py-14 lg:px-10">
        <p class="label text-accent">Pengaturan</p>
        <div class="mt-4 flex flex-wrap items-end justify-between gap-4">
            <h1 class="font-display text-5xl font-bold tracking-tight">Kelola admin<span class="text-accent">.</span></h1>
            <p class="label">{{ $admins->count() }} admin aktif</p>
        </div>

        @if (session('status'))
            <p class="mt-8 border-2 border-ink border-l-8 border-l-accent px-4 py-3 text-sm">{{ session('status') }}</p>
        @endif
        @error('admin')
            <p class="mt-8 border-2 border-accent px-4 py-3 font-mono text-xs text-accent">× {{ $message }}</p>
        @enderror

        <div class="mt-10 grid items-start gap-10 lg:grid-cols-[1.5fr_1fr]">
            {{-- ================= DAFTAR ADMIN ================= --}}
            <section class="border-2 border-ink">
                <div class="label flex border-b-2 border-ink bg-ink px-5 py-3 text-paper">
                    <span class="flex-1">Nama / Email Google</span>
                    <span class="hidden w-36 sm:block">Nomor HP</span>
                    <span class="w-24 text-right">Aksi</span>
                </div>
                <ul>
                    @foreach ($admins as $admin)
                        <li class="flex items-center border-b border-ink/20 px-5 py-4 last:border-b-0">
                            <div class="min-w-0 flex-1">
                                <p class="truncate font-semibold">
                                    {{ $admin->name }}
                                    @if ($admin->is(auth()->user()))
                                        <span class="label ml-2 bg-accent px-1.5 py-0.5 text-[10px] text-paper">Anda</span>
                                    @endif
                                </p>
                                <p class="truncate font-mono text-xs text-ink/60">{{ $admin->email }}</p>
                            </div>
                            <span class="hidden w-36 font-mono text-xs sm:block">{{ $admin->phone ?? '—' }}</span>
                            <div class="w-24 text-right">
                                @unless ($admin->is(auth()->user()))
                                    <form method="POST" action="{{ route('admin.admins.destroy', $admin) }}"
                                          onsubmit="return confirm('Cabut akses admin {{ addslashes($admin->name) }}? Akunnya akan menjadi peserta.')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="label text-accent underline underline-offset-4 hover:text-ink">Cabut</button>
                                    </form>
                                @endunless
                            </div>
                        </li>
                    @endforeach
                </ul>
            </section>

            {{-- ================= FORM TAMBAH ================= --}}
            <section class="border-2 border-ink p-6 sm:p-8">
                <h2 class="font-display text-2xl font-bold">Tambah admin</h2>
                <p class="mt-2 text-sm text-ink/70">Admin masuk dengan akun Google, jadi tidak perlu password. Jika email sudah terdaftar sebagai peserta, akunnya akan dinaikkan menjadi admin.</p>

                <form method="POST" action="{{ route('admin.admins.store') }}" class="mt-8 space-y-5">
                    @csrf
                    @foreach ([
                        ['name', 'Nama', 'text', 'Nama lengkap'],
                        ['email', 'Email Google', 'email', 'nama@tazkia.ac.id'],
                        ['phone', 'Nomor HP (opsional)', 'tel', '081234567890'],
                    ] as [$name, $label, $type, $placeholder])
                        <div>
                            <label for="{{ $name }}" class="label mb-2 block">{{ $label }}</label>
                            <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name) }}"
                                   placeholder="{{ $placeholder }}" @required($name !== 'phone')
                                   @class([
                                       'w-full border-2 bg-paper px-4 py-3 placeholder:text-ink/35 focus:outline-none',
                                       'border-ink focus:border-accent' => ! $errors->has($name),
                                       'border-accent' => $errors->has($name),
                                   ])>
                            @error($name)
                                <p class="mt-2 font-mono text-xs text-accent">× {{ $message }}</p>
                            @enderror
                        </div>
                    @endforeach

                    <button type="submit" class="btn-accent w-full hover:bg-ink hover:text-paper">Tambah admin →</button>
                </form>
            </section>
        </div>
    </main>
</x-layouts.app>
