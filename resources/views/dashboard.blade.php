<x-layouts.app title="Dashboard">
    <x-app-header />

    <main class="mx-auto max-w-7xl px-6 py-16 lg:px-10">
        <p class="label text-accent">{{ auth()->user()->isAdmin() ? 'Administrator' : 'Peserta' }}</p>
        <h1 class="mt-4 font-display text-5xl font-bold tracking-tight">Halo, {{ auth()->user()->name }}.</h1>
        <p class="mt-4 max-w-xl">Halaman dashboard akan dikembangkan pada tahap berikutnya.</p>

        @can('admin')
            <a href="{{ route('admin.admins.index') }}" class="group mt-12 flex max-w-xl items-center justify-between border-2 border-ink p-6 hover:bg-ink hover:text-paper">
                <span>
                    <span class="label text-accent">Pengaturan</span>
                    <span class="mt-2 block font-display text-2xl font-bold">Kelola admin</span>
                    <span class="mt-1 block text-sm opacity-80">Tambah atau cabut akses admin lewat email Google.</span>
                </span>
                <span class="font-display text-3xl font-bold transition group-hover:translate-x-1">→</span>
            </a>
        @endcan
    </main>
</x-layouts.app>
