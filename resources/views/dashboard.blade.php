<x-layouts.app title="Dashboard">
    <header class="border-b-2 border-ink">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-6 lg:px-10">
            <a href="{{ route('dashboard') }}"><img src="{{ asset('images/logo-universitas-tazkia.png') }}" alt="Universitas Tazkia" class="h-10 w-auto"></a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="label border-2 border-ink px-4 py-2 hover:bg-ink hover:text-paper">Keluar</button>
            </form>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-6 py-16 lg:px-10">
        <p class="label text-accent">{{ auth()->user()->isAdmin() ? 'Administrator' : 'Peserta' }}</p>
        <h1 class="mt-4 font-display text-5xl font-bold tracking-tight">Halo, {{ auth()->user()->name }}.</h1>
        <p class="mt-4 max-w-xl">Login berhasil. Halaman dashboard akan dikembangkan pada tahap berikutnya.</p>
    </main>
</x-layouts.app>
