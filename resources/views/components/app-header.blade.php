{{-- Header halaman setelah login. Menu admin hanya tampil untuk admin. --}}
@php $user = auth()->user(); @endphp
<header class="sticky top-0 z-50 border-b-2 border-ink bg-paper">
    <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-6 px-6 lg:px-10">
        <a href="{{ route('dashboard') }}" class="shrink-0"><img src="{{ asset('images/logo-universitas-tazkia.png') }}" alt="Universitas Tazkia" class="h-10 w-auto"></a>
        <nav class="flex items-center gap-6">
            <a href="{{ route('dashboard') }}" @class(['label hidden hover:text-accent sm:block', 'text-accent' => request()->routeIs('dashboard')])>Dashboard</a>
            @can('admin')
                <a href="{{ route('admin.admins.index') }}" @class(['label hidden hover:text-accent sm:block', 'text-accent' => request()->routeIs('admin.admins.*')])>Kelola Admin</a>
            @endcan
            <span class="hidden h-6 w-0.5 bg-ink/20 md:block"></span>
            <span class="hidden text-sm md:block">{{ $user->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="label border-2 border-ink px-4 py-2 hover:bg-ink hover:text-paper">Keluar</button>
            </form>
        </nav>
    </div>
</header>
