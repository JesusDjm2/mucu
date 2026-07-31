<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Panel') | MUCU Admin</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="min-h-screen bg-stone-100 text-stone-900">
    <div class="mx-auto flex max-w-7xl flex-col gap-6 px-4 py-8 lg:flex-row lg:px-6">

        {{-- Sidebar (desktop) --}}
        <aside class="hidden lg:flex lg:w-56 lg:shrink-0 lg:flex-col">
            <a href="{{ route('admin.dashboard') }}" class="mb-8 flex items-center gap-2">
                <img src="{{ asset('img/Logo-mucu.png') }}" alt="MUCU" class="h-8 w-auto">
            </a>
            <nav class="flex flex-1 flex-col gap-1">
                @php
                    $navBase = 'flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium transition';
                    $navActive = $navBase.' bg-stone-900 text-white';
                    $navInactive = $navBase.' text-stone-600 hover:bg-white hover:text-stone-900';
                @endphp
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? $navActive : $navInactive }}">
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/></svg>
                    Resumen
                </a>
                <a href="{{ route('admin.events.index') }}" class="{{ request()->routeIs('admin.events.*') ? $navActive : $navInactive }}">
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/></svg>
                    Eventos
                </a>
                <a href="{{ route('admin.reservations.index') }}" class="{{ request()->routeIs('admin.reservations.*') ? $navActive : $navInactive }}">
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Reservas
                </a>
                <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? $navActive : $navInactive }}">
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/></svg>
                    Usuarios
                </a>
            </nav>
            <div class="mt-6 space-y-2 border-t border-stone-200 pt-6">
                <a href="{{ route('home') }}" target="_blank" rel="noopener" class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium text-stone-600 transition hover:bg-white hover:text-stone-900">
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/></svg>
                    Ver página de aterrizaje
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex w-full items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium text-stone-600 transition hover:bg-white hover:text-stone-900">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75"/></svg>
                        Cerrar sesión
                    </button>
                </form>
            </div>
        </aside>

        {{-- Nav (mobile) --}}
        <nav class="-mx-4 flex gap-2 overflow-x-auto px-4 pb-1 lg:hidden">
            <a href="{{ route('admin.dashboard') }}" class="shrink-0 rounded-full px-4 py-2 text-sm font-medium {{ request()->routeIs('admin.dashboard') ? 'bg-stone-900 text-white' : 'bg-white text-stone-600 border border-stone-200' }}">Resumen</a>
            <a href="{{ route('admin.events.index') }}" class="shrink-0 rounded-full px-4 py-2 text-sm font-medium {{ request()->routeIs('admin.events.*') ? 'bg-stone-900 text-white' : 'bg-white text-stone-600 border border-stone-200' }}">Eventos</a>
            <a href="{{ route('admin.reservations.index') }}" class="shrink-0 rounded-full px-4 py-2 text-sm font-medium {{ request()->routeIs('admin.reservations.*') ? 'bg-stone-900 text-white' : 'bg-white text-stone-600 border border-stone-200' }}">Reservas</a>
            <a href="{{ route('admin.users.index') }}" class="shrink-0 rounded-full px-4 py-2 text-sm font-medium {{ request()->routeIs('admin.users.*') ? 'bg-stone-900 text-white' : 'bg-white text-stone-600 border border-stone-200' }}">Usuarios</a>
        </nav>

        <div class="min-w-0 flex-1">
            <header class="mb-6 flex flex-col justify-between gap-4 rounded-[2rem] border border-stone-200 bg-white p-6 shadow-sm lg:flex-row lg:items-center">
                <div>
                    <p class="text-sm uppercase tracking-[0.3em] text-amber-700">@yield('eyebrow', 'Panel de administración')</p>
                    <h1 class="text-3xl font-semibold">@yield('title')</h1>
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    @yield('actions')
                    <a href="{{ route('home') }}" target="_blank" rel="noopener" class="lg:hidden inline-flex items-center gap-2 rounded-full border border-stone-300 px-4 py-2 text-sm font-medium text-stone-700 transition hover:border-amber-700 hover:text-amber-700">Ver página</a>
                    <form method="POST" action="{{ route('logout') }}" class="lg:hidden">
                        @csrf
                        <button type="submit" class="rounded-full border border-stone-300 px-4 py-2 text-sm font-medium text-stone-700 transition hover:border-amber-700 hover:text-amber-700">Salir</button>
                    </form>
                </div>
            </header>

            @if (session('success'))
                <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ session('error') }}</div>
            @endif

            @yield('content')
        </div>
    </div>
</body>
</html>
