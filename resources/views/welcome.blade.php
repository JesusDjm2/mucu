<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="MUCU — Museo de la curiosidad y el asombro. Un espacio educativo y cultural para las infancias de Cachimayo, Cusco.">

        <title>{{ config('app.name', 'MUCU') }} — Museo de la curiosidad y el asombro</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600|playfair-display:600,700" rel="stylesheet" />

        <!-- Styles / Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-white text-stone-800 antialiased">

        {{-- ============ HEADER / STICKY NAV ============ --}}
        <header id="site-header" class="sticky top-0 z-50 bg-white/95 backdrop-blur border-b border-stone-200 transition-shadow" data-header>
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex h-18 items-center justify-between py-2">

                    {{-- Logo --}}
                    <a href="{{ route('home') }}" class="flex items-center shrink-0">
                        <img src="{{ asset('img/Logo-mucu.png') }}" alt="MUCU Museo" class="h-9 w-auto">
                    </a>

                    {{-- Desktop nav --}}
                    <nav class="hidden lg:flex items-center gap-1">
                        <a href="{{ route('home') }}" class="px-4 py-2 text-sm font-medium text-stone-700 hover:text-brand-teal rounded-md hover:bg-stone-100 transition-colors">Inicio</a>
                        <a href="#quienes-somos" class="px-4 py-2 text-sm font-medium text-stone-700 hover:text-brand-teal rounded-md hover:bg-stone-100 transition-colors">Quiénes somos</a>

                        {{-- Megamenu trigger --}}
                        <div class="relative group">
                            <button type="button" class="flex items-center gap-1 px-4 py-2 text-sm font-medium text-stone-700 hover:text-brand-teal rounded-md hover:bg-stone-100 transition-colors">
                                Salas
                                <svg class="w-3.5 h-3.5 transition-transform group-hover:rotate-180" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.293l3.71-4.06a.75.75 0 111.08 1.04l-4.25 4.65a.75.75 0 01-1.08 0l-4.25-4.65a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg>
                            </button>

                            {{-- Megamenu panel --}}
                            <div class="invisible opacity-0 group-hover:visible group-hover:opacity-100 group-focus-within:visible group-focus-within:opacity-100 transition-opacity duration-150 absolute left-1/2 top-full -translate-x-1/2 pt-3 w-screen max-w-3xl">
                                <div class="rounded-2xl border border-stone-200 bg-white shadow-2xl p-8 grid grid-cols-3 gap-8">

                                    <div class="col-span-2 grid grid-cols-2 gap-5">
                                        <a href="#salas" class="group/card flex gap-3 rounded-xl p-3 -m-3 hover:bg-stone-50 transition-colors">
                                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-brand-teal/10 text-brand-teal">
                                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 00-2.456 2.456z"/></svg>
                                            </span>
                                            <span>
                                                <span class="block font-medium text-stone-900 group-hover/card:text-brand-teal">Experiencia Sensorial</span>
                                                <span class="block text-sm text-stone-500">Luces, texturas y sonido para despertar los sentidos</span>
                                            </span>
                                        </a>
                                        <a href="#salas" class="group/card flex gap-3 rounded-xl p-3 -m-3 hover:bg-stone-50 transition-colors">
                                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-brand-orange/10 text-brand-orange">
                                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3c-3 3-4.5 6-4.5 9a4.5 4.5 0 009 0c0-3-1.5-6-4.5-9zM12 21v-6"/></svg>
                                            </span>
                                            <span>
                                                <span class="block font-medium text-stone-900 group-hover/card:text-brand-teal">La Naturaleza me Habla</span>
                                                <span class="block text-sm text-stone-500">Árboles interactivos y biodiversidad táctil</span>
                                            </span>
                                        </a>
                                        <a href="#salas" class="group/card flex gap-3 rounded-xl p-3 -m-3 hover:bg-stone-50 transition-colors">
                                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-brand-purple/10 text-brand-purple">
                                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.241-.438.613-.43.992a7.723 7.723 0 010 .255c-.008.378.137.75.43.991l1.004.827c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.47 6.47 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.991a7.775 7.775 0 010-.255c.007-.38-.138-.751-.43-.992l-1.004-.827a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.28z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                            </span>
                                            <span>
                                                <span class="block font-medium text-stone-900 group-hover/card:text-brand-teal">Sala Tecnológica / Maker</span>
                                                <span class="block text-sm text-stone-500">Tablets, impresión 3D y creación activa</span>
                                            </span>
                                        </a>
                                        <a href="#salas" class="group/card flex gap-3 rounded-xl p-3 -m-3 hover:bg-stone-50 transition-colors">
                                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-brand-pink/10 text-brand-pink">
                                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z"/></svg>
                                            </span>
                                            <span>
                                                <span class="block font-medium text-stone-900 group-hover/card:text-brand-teal">Ambientes Exteriores</span>
                                                <span class="block text-sm text-stone-500">Juegos gigantes y espacios para compartir en familia</span>
                                            </span>
                                        </a>
                                    </div>

                                    <div class="border-l border-stone-200 pl-8 flex flex-col justify-between">
                                        <div class="space-y-3">
                                            <p class="text-xs font-semibold uppercase tracking-wider text-stone-400">Información</p>
                                            <a href="#valores" class="block text-sm text-stone-700 hover:text-brand-teal">Nuestros valores</a>
                                            <a href="#experiencia" class="block text-sm text-stone-700 hover:text-brand-teal">La experiencia MUCU</a>
                                            <a href="#equipo" class="block text-sm text-stone-700 hover:text-brand-teal">Nuestro equipo</a>
                                            <a href="#visitanos" class="block text-sm text-stone-700 hover:text-brand-teal">Visítanos</a>
                                        </div>
                                        <a href="#eventos" class="mt-6 inline-flex items-center justify-center rounded-lg bg-brand-teal px-4 py-2.5 text-sm font-semibold text-white hover:bg-brand-teal-dark transition-colors">
                                            Reserva tu visita
                                        </a>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <a href="#eventos" class="px-4 py-2 text-sm font-medium text-stone-700 hover:text-brand-teal rounded-md hover:bg-stone-100 transition-colors">Eventos</a>
                        <a href="#visitanos" class="px-4 py-2 text-sm font-medium text-stone-700 hover:text-brand-teal rounded-md hover:bg-stone-100 transition-colors">Visítanos</a>
                        <a href="#contacto" class="px-4 py-2 text-sm font-medium text-stone-700 hover:text-brand-teal rounded-md hover:bg-stone-100 transition-colors">Contacto</a>
                    </nav>

                    {{-- Right side actions --}}
                    <div class="hidden lg:flex items-center gap-3">
                        @if (Route::has('login'))
                            @auth
                                <a href="{{ route('admin.dashboard') }}" class="text-sm font-medium text-stone-600 hover:text-brand-teal">Panel</a>
                            @else
                                <a href="{{ route('login') }}" class="text-sm font-medium text-stone-600 hover:text-brand-teal">Acceso staff</a>
                            @endauth
                        @endif
                        <a href="#eventos" class="inline-flex items-center justify-center rounded-lg bg-brand-teal px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-teal-dark transition-colors shadow-sm">
                            Reserva tu visita
                        </a>
                    </div>

                    {{-- Mobile menu button --}}
                    <button type="button" id="mobile-menu-button" class="lg:hidden inline-flex items-center justify-center rounded-md p-2 text-stone-700 hover:bg-stone-100" aria-label="Abrir menú" aria-expanded="false">
                        <svg id="icon-open" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5"/></svg>
                        <svg id="icon-close" class="w-6 h-6 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>

            {{-- Mobile nav --}}
            <div id="mobile-menu" class="hidden lg:hidden border-t border-stone-200 bg-white">
                <div class="px-4 py-3 space-y-1">
                    <a href="{{ route('home') }}" class="block rounded-md px-3 py-2 text-base font-medium text-stone-700 hover:bg-stone-100">Inicio</a>
                    <a href="#quienes-somos" class="block rounded-md px-3 py-2 text-base font-medium text-stone-700 hover:bg-stone-100">Quiénes somos</a>
                    <a href="#salas" class="block rounded-md px-3 py-2 text-base font-medium text-stone-700 hover:bg-stone-100">Salas</a>
                    <a href="#experiencia" class="block rounded-md px-3 py-2 text-base font-medium text-stone-700 hover:bg-stone-100">La experiencia MUCU</a>
                    <a href="#eventos" class="block rounded-md px-3 py-2 text-base font-medium text-stone-700 hover:bg-stone-100">Eventos</a>
                    <a href="#equipo" class="block rounded-md px-3 py-2 text-base font-medium text-stone-700 hover:bg-stone-100">Equipo</a>
                    <a href="#visitanos" class="block rounded-md px-3 py-2 text-base font-medium text-stone-700 hover:bg-stone-100">Visítanos</a>
                    <a href="#contacto" class="block rounded-md px-3 py-2 text-base font-medium text-stone-700 hover:bg-stone-100">Contacto</a>
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ route('admin.dashboard') }}" class="block rounded-md px-3 py-2 text-base font-medium text-stone-700 hover:bg-stone-100">Panel</a>
                        @else
                            <a href="{{ route('login') }}" class="block rounded-md px-3 py-2 text-base font-medium text-stone-700 hover:bg-stone-100">Acceso staff</a>
                        @endauth
                    @endif
                    <a href="#eventos" class="mt-2 block rounded-lg bg-brand-teal px-3 py-2.5 text-center text-base font-semibold text-white">Reserva tu visita</a>
                </div>
            </div>
        </header>

        {{-- Flash message --}}
        @if (session('success'))
            <div class="bg-brand-teal/10 border-b border-brand-teal/20">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-3 text-sm text-brand-teal-dark font-medium">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        <main>
            {{-- ============ HERO ============ --}}
            <section class="relative">
                <div class="relative h-[85vh] min-h-[600px] w-full overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1500534623283-312aade485b7?q=80&w=1920&auto=format&fit=crop" alt="Paisaje andino, Cusco" class="absolute inset-0 h-full w-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-stone-950/85 via-stone-950/45 to-stone-950/15"></div>

                    <div class="relative z-10 mx-auto flex h-full max-w-7xl flex-col justify-center px-4 sm:px-6 lg:px-8">
                        <p class="text-brand-teal-light font-semibold tracking-widest uppercase text-sm mb-4">Organización sin fines de lucro · Cachimayo, Cusco</p>
                        <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl font-bold text-white max-w-3xl leading-tight">
                            Museo de la curiosidad y el asombro
                        </h1>
                        <p class="mt-6 max-w-2xl text-lg text-stone-200 italic font-display">
                            &ldquo;Desarrollar el Museo MUCU, un espacio cultural interactivo y multisensorial que, desde la mirada infantil, despierte emociones y aprendizajes a través del arte, la ciencia, el juego y la exploración, fomentando la participación en familia y entre pares.&rdquo;
                        </p>
                        <div class="mt-8 flex flex-wrap gap-4">
                            <a href="#quienes-somos" class="inline-flex items-center justify-center rounded-lg bg-brand-teal px-6 py-3 text-base font-semibold text-white hover:bg-brand-teal-dark transition-colors shadow-lg shadow-brand-teal-dark/30">
                                Conoce el proyecto
                            </a>
                            <a href="#eventos" class="inline-flex items-center justify-center rounded-lg bg-white/10 backdrop-blur px-6 py-3 text-base font-semibold text-white ring-1 ring-white/40 hover:bg-white/20 transition-colors">
                                Ver próximos eventos
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Quick info strip --}}
                <div class="relative z-10 mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 -mt-10 sm:-mt-12">
                    <div class="grid grid-cols-1 sm:grid-cols-3 divide-y sm:divide-y-0 sm:divide-x divide-stone-200 rounded-2xl bg-white shadow-xl border border-stone-100">
                        <div class="flex items-center gap-4 p-6">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-brand-teal/10 text-brand-teal">
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                            </span>
                            <div>
                                <p class="text-sm font-semibold text-stone-900">Ubicación</p>
                                <p class="text-sm text-stone-500">Cachimayo, Cusco – Perú</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-4 p-6">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-brand-orange/10 text-brand-orange">
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/></svg>
                            </span>
                            <div>
                                <p class="text-sm font-semibold text-stone-900">Organización</p>
                                <p class="text-sm text-stone-500">ONG sin fines de lucro</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-4 p-6">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-brand-purple/10 text-brand-purple">
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/></svg>
                            </span>
                            <div>
                                <p class="text-sm font-semibold text-stone-900">Público</p>
                                <p class="text-sm text-stone-500">Niñez, familias y escuelas</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- ============ QUIÉNES SOMOS ============ --}}
            <section id="quienes-somos" class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-24">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                    <div>
                        <div class="flex items-center gap-2 mb-3">
                            <span class="inline-flex flex-col gap-0.5">
                                <span class="block h-[3px] w-4 rounded-full bg-brand-purple -rotate-12"></span>
                                <span class="block h-[3px] w-4 rounded-full bg-brand-teal"></span>
                                <span class="block h-[3px] w-4 rounded-full bg-brand-orange rotate-12"></span>
                            </span>
                            <p class="text-brand-teal font-semibold tracking-widest uppercase text-sm">¿Quiénes somos?</p>
                        </div>
                        <h2 class="font-display text-3xl sm:text-4xl font-bold text-stone-900">Aprender es un acto de conexión</h2>
                        <p class="mt-5 text-stone-600">
                            MUCU es una organización no gubernamental que impulsa espacios educativos y culturales transformadores para las infancias, fortaleciendo el vínculo familiar a través del juego, la interculturalidad y el aprendizaje con sentido. Creemos en el poder de la alegría, la curiosidad y el asombro como motores esenciales para aprender y construir comunidad.
                        </p>
                        <p class="mt-4 text-stone-600">
                            Desde nuestras raíces, pueblos y territorios, promovemos un modelo de aprendizaje que nace en los contextos reales de las personas y valora profundamente quiénes somos. En MUCU, aprender es un acto de conexión, transformación y esperanza que acompaña toda la vida: en la niñez, y también en los adultos que se reconectan con su niño interior.
                        </p>
                    </div>

                    <div class="rounded-2xl border-l-4 border-brand-teal bg-stone-50 p-8">
                        <svg class="w-8 h-8 text-brand-teal/40" viewBox="0 0 24 24" fill="currentColor"><path d="M9.983 3v7.391c0 5.704-3.731 9.57-8.983 10.609l-.995-2.151c2.432-.917 3.995-3.638 3.995-5.849h-4v-10h9.983zm14.017 0v7.391c0 5.704-3.748 9.571-9 10.609l-.996-2.151c2.433-.917 3.996-3.638 3.996-5.849h-3.983v-10h9.983z"/></svg>
                        <p class="mt-4 font-display text-xl text-stone-800 leading-relaxed">
                            MUCU es una organización que transforma la infancia a través del juego, el arte y el aprendizaje con identidad, creando comunidades más fuertes, conscientes y felices.
                        </p>
                    </div>
                </div>

                {{-- ODS --}}
                <div class="mt-16 pt-10 border-t border-stone-200">
                    <p class="text-xs font-semibold uppercase tracking-wider text-stone-400 mb-5">Contribuimos a los Objetivos de Desarrollo Sostenible</p>
                    <div class="flex flex-wrap gap-3">
                        @php
                            $ods = [
                                ['n' => 4, 'label' => 'Educación de calidad', 'bg' => 'bg-brand-teal'],
                                ['n' => 10, 'label' => 'Reducción de las desigualdades', 'bg' => 'bg-brand-orange'],
                                ['n' => 3, 'label' => 'Salud y bienestar', 'bg' => 'bg-brand-purple'],
                                ['n' => 5, 'label' => 'Igualdad de género', 'bg' => 'bg-brand-pink'],
                                ['n' => 11, 'label' => 'Ciudades y comunidades sostenibles', 'bg' => 'bg-brand-teal'],
                                ['n' => 13, 'label' => 'Acción por el clima', 'bg' => 'bg-brand-orange'],
                            ];
                        @endphp
                        @foreach ($ods as $item)
                            <div class="flex items-center gap-2 rounded-full border border-stone-200 pl-1.5 pr-4 py-1.5">
                                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full {{ $item['bg'] }} text-white text-xs font-bold">{{ $item['n'] }}</span>
                                <span class="text-sm text-stone-700">{{ $item['label'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            {{-- ============ VALORES ============ --}}
            <section id="valores" class="bg-stone-50 py-24">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="max-w-2xl">
                        <div class="flex items-center gap-2 mb-3">
                            <span class="inline-flex flex-col gap-0.5">
                                <span class="block h-[3px] w-4 rounded-full bg-brand-purple -rotate-12"></span>
                                <span class="block h-[3px] w-4 rounded-full bg-brand-teal"></span>
                                <span class="block h-[3px] w-4 rounded-full bg-brand-orange rotate-12"></span>
                            </span>
                            <p class="text-brand-teal font-semibold tracking-widest uppercase text-sm">Nuestros valores</p>
                        </div>
                        <h2 class="font-display text-3xl sm:text-4xl font-bold text-stone-900">Los principios que nos guían</h2>
                    </div>

                    <div class="mt-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                        @php
                            $valores = [
                                ['title' => 'Disfrute', 'desc' => 'La alegría y el juego a través de la exploración son motores de un aprendizaje transformador.', 'bg' => 'bg-brand-teal/10', 'text' => 'text-brand-teal', 'icon' => 'M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z'],
                                ['title' => 'Vivencia y Experimentación', 'desc' => 'Desde la sensorialidad aprendemos de manera significativa, generando vínculos con otros y el entorno.', 'bg' => 'bg-brand-orange/10', 'text' => 'text-brand-orange', 'icon' => 'M10.5 6a7.5 7.5 0 100 15 7.5 7.5 0 000-15zM10.5 6V3m0 3L8.25 6.75M10.5 6l2.25.75M21 12h-3m3 0l-2.25-1.5M21 12l-2.25 1.5'],
                                ['title' => 'Asombro', 'desc' => 'Apela a nuestro niño interior, nos permite maravillarnos y abre mente y corazón.', 'bg' => 'bg-brand-purple/10', 'text' => 'text-brand-purple', 'icon' => 'M12 3c1.5 3 1.5 6 0 9-1.5 3-1.5 6 0 9M9 6.5C7 8 6 10 6 12s1 4 3 5.5M15 6.5c2 1.5 3 3.5 3 5.5s-1 4-3 5.5'],
                                ['title' => 'Reciprocidad', 'desc' => 'La gratitud por la vida, la tierra y las sabidurías de nuestros territorios nos guía a honrar estar juntos.', 'bg' => 'bg-brand-pink/10', 'text' => 'text-brand-pink', 'icon' => 'M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z'],
                                ['title' => 'Diversidad Cultural', 'desc' => 'Todo aprendizaje parte de conocer y valorar nuestros saberes y territorios, en diálogo con el mundo.', 'bg' => 'bg-brand-teal/10', 'text' => 'text-brand-teal', 'icon' => 'M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A8.959 8.959 0 0121 12a8.959 8.959 0 01-1.157 4.418m-15.686-8.836A8.959 8.959 0 003 12c0 1.605.417 3.113 1.157 4.418m15.686-8.836a9.02 9.02 0 010 8.836m-15.686 0a9.02 9.02 0 010-8.836'],
                                ['title' => 'Inclusión', 'desc' => 'Creamos espacios que acogen la diversidad y combaten la discriminación en todas sus formas.', 'bg' => 'bg-brand-orange/10', 'text' => 'text-brand-orange', 'icon' => 'M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-8.13a4 4 0 110 8 4 4 0 010-8zm-6.5 4a3.5 3.5 0 100-7 3.5 3.5 0 000 7zm14 0a3.5 3.5 0 100-7 3.5 3.5 0 000 7z'],
                                ['title' => 'Cuidado y Ciudadanía', 'desc' => 'Apostamos por el cuidado mutuo y la co-responsabilidad para el aprendizaje conjunto.', 'bg' => 'bg-brand-purple/10', 'text' => 'text-brand-purple', 'icon' => 'M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.75c0 5.592 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.75h-.152c-3.196 0-6.1-1.248-8.25-3.286z'],
                                ['title' => 'Sostenibilidad', 'desc' => 'Promovemos una educación sostenible en armonía con la Tierra.', 'bg' => 'bg-brand-pink/10', 'text' => 'text-brand-pink', 'icon' => 'M12 3c-3 3-4.5 6-4.5 9a4.5 4.5 0 009 0c0-3-1.5-6-4.5-9zM12 21v-6'],
                            ];
                        @endphp

                        @foreach ($valores as $valor)
                            <div class="rounded-2xl bg-white border border-stone-200 p-6">
                                <span class="flex h-12 w-12 items-center justify-center rounded-full {{ $valor['bg'] }} {{ $valor['text'] }}">
                                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $valor['icon'] }}"/></svg>
                                </span>
                                <h3 class="mt-4 font-display text-lg font-semibold text-stone-900">{{ $valor['title'] }}</h3>
                                <p class="mt-2 text-sm text-stone-600">{{ $valor['desc'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            {{-- ============ SALAS ============ --}}
            <section id="salas" class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-24">
                <div class="max-w-2xl">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="inline-flex flex-col gap-0.5">
                            <span class="block h-[3px] w-4 rounded-full bg-brand-purple -rotate-12"></span>
                            <span class="block h-[3px] w-4 rounded-full bg-brand-teal"></span>
                            <span class="block h-[3px] w-4 rounded-full bg-brand-orange rotate-12"></span>
                        </span>
                        <p class="text-brand-teal font-semibold tracking-widest uppercase text-sm">Nuestras salas</p>
                    </div>
                    <h2 class="font-display text-3xl sm:text-4xl font-bold text-stone-900">Cuatro mundos por explorar</h2>
                    <p class="mt-4 text-stone-600">Espacios diseñados desde la mirada infantil, donde la tecnología es una herramienta de creación activa y no solo de consumo pasivo.</p>
                </div>

                <div class="mt-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @php
                        $salas = [
                            ['title' => 'Experiencia Sensorial', 'desc' => 'Caleidoscopio gigante, mesa de luces y arena, linternas UV: un espacio para despertar los sentidos desde la primera infancia.', 'accent' => 'bg-brand-teal', 'bg' => 'bg-brand-teal/10', 'text' => 'text-brand-teal', 'icon' => 'M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 00-2.456 2.456z'],
                            ['title' => 'La Naturaleza me Habla', 'desc' => 'Árboles interactivos, módulos táctiles de biodiversidad e iluminación que simula los ciclos del día.', 'accent' => 'bg-brand-orange', 'bg' => 'bg-brand-orange/10', 'text' => 'text-brand-orange', 'icon' => 'M12 3c-3 3-4.5 6-4.5 9a4.5 4.5 0 009 0c0-3-1.5-6-4.5-9zM12 21v-6'],
                            ['title' => 'Sala Tecnológica / Maker', 'desc' => 'Tablets, impresión 3D y herramientas de creación para que niñas y niños construyan sus propias ideas.', 'accent' => 'bg-brand-purple', 'bg' => 'bg-brand-purple/10', 'text' => 'text-brand-purple', 'icon' => 'M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.241-.438.613-.43.992a7.723 7.723 0 010 .255c-.008.378.137.75.43.991l1.004.827c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.47 6.47 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.991a7.775 7.775 0 010-.255c.007-.38-.138-.751-.43-.992l-1.004-.827a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.28z'],
                            ['title' => 'Ambientes Exteriores', 'desc' => 'Juegos de mesa gigantes y bancas para compartir en familia, en un espacio público seguro y accesible.', 'accent' => 'bg-brand-pink', 'bg' => 'bg-brand-pink/10', 'text' => 'text-brand-pink', 'icon' => 'M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z'],
                        ];
                    @endphp

                    @foreach ($salas as $sala)
                        <article class="group rounded-2xl border border-stone-200 overflow-hidden hover:shadow-lg transition-shadow">
                            <div class="h-1.5 {{ $sala['accent'] }}"></div>
                            <div class="p-6">
                                <span class="flex h-12 w-12 items-center justify-center rounded-full {{ $sala['bg'] }} {{ $sala['text'] }}">
                                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $sala['icon'] }}"/></svg>
                                </span>
                                <h3 class="mt-4 font-display text-lg font-semibold text-stone-900">{{ $sala['title'] }}</h3>
                                <p class="mt-2 text-sm text-stone-600">{{ $sala['desc'] }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>

            {{-- ============ LA EXPERIENCIA MUCU ============ --}}
            <section id="experiencia" class="bg-stone-50 py-24">
                <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
                    <div class="max-w-2xl">
                        <div class="flex items-center gap-2 mb-3">
                            <span class="inline-flex flex-col gap-0.5">
                                <span class="block h-[3px] w-4 rounded-full bg-brand-purple -rotate-12"></span>
                                <span class="block h-[3px] w-4 rounded-full bg-brand-teal"></span>
                                <span class="block h-[3px] w-4 rounded-full bg-brand-orange rotate-12"></span>
                            </span>
                            <p class="text-brand-teal font-semibold tracking-widest uppercase text-sm">El recorrido</p>
                        </div>
                        <h2 class="font-display text-3xl sm:text-4xl font-bold text-stone-900">Del asombro al recuerdo</h2>
                        <p class="mt-4 text-stone-600">Cada visita a MUCU es un viaje en cinco etapas, pensado para acompañar a las infancias del inicio al final con el corazón lleno.</p>
                    </div>

                    <ol class="mt-12 space-y-10">
                        @php
                            $jornada = [
                                ['n' => 1, 'title' => 'Llegada y Bienvenida', 'stops' => 'Estacionamiento, Puerta de los Grandes Pasos, Boletería, Patio Rotonda', 'accent' => 'bg-brand-teal'],
                                ['n' => 2, 'title' => 'Elección y Transición', 'stops' => 'Entrega de Kit Aventurero, Cruce del Túnel Mágico, Elección del Sendero', 'accent' => 'bg-brand-orange'],
                                ['n' => 3, 'title' => 'Mundos Inmersivos', 'stops' => 'Mapa de las Maravillas, Sendero del Corazón Valiente, Nube de los Sueños Lentos, Bosque de las Carcajadas, Estación del Cuidado Cálido', 'accent' => 'bg-brand-purple'],
                                ['n' => 4, 'title' => 'Consolidación y Recuerdo', 'stops' => 'Obtención del Amuleto, Estrella de los Deseos, Galería de los Rostros Luminosos', 'accent' => 'bg-brand-pink'],
                                ['n' => 5, 'title' => 'Cierre y Retorno', 'stops' => 'Mercado de Pequeños Tesoros, Puente de la Memoria Viva, salida con el corazón lleno', 'accent' => 'bg-brand-teal'],
                            ];
                        @endphp

                        @foreach ($jornada as $fase)
                            <li class="relative flex gap-6 pl-2">
                                @if (!$loop->last)
                                    <span class="absolute left-[23px] top-12 bottom-[-2.5rem] w-px bg-stone-200"></span>
                                @endif
                                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full {{ $fase['accent'] }} text-white font-display font-bold">{{ $fase['n'] }}</span>
                                <div>
                                    <h3 class="font-display text-lg font-semibold text-stone-900">{{ $fase['title'] }}</h3>
                                    <p class="mt-1 text-sm text-stone-600">{{ $fase['stops'] }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </section>

            {{-- ============ EVENTS ============ --}}
            <section id="eventos" class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-24">
                <div class="max-w-2xl">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="inline-flex flex-col gap-0.5">
                            <span class="block h-[3px] w-4 rounded-full bg-brand-purple -rotate-12"></span>
                            <span class="block h-[3px] w-4 rounded-full bg-brand-teal"></span>
                            <span class="block h-[3px] w-4 rounded-full bg-brand-orange rotate-12"></span>
                        </span>
                        <p class="text-brand-teal font-semibold tracking-widest uppercase text-sm">Agenda</p>
                    </div>
                    <h2 class="font-display text-3xl sm:text-4xl font-bold text-stone-900">Próximos eventos</h2>
                    <p class="mt-4 text-stone-600">Reserva tu cupo para nuestras actividades y visitas guiadas.</p>
                </div>

                @if ($events->isEmpty())
                    <div class="mt-12 rounded-2xl border border-dashed border-stone-300 bg-stone-50 p-12 text-center">
                        <p class="text-stone-500">Aún no hay eventos programados. Vuelve pronto para ver nuestra agenda.</p>
                    </div>
                @else
                    <div class="mt-12 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                        @foreach ($events as $event)
                            <article class="flex flex-col rounded-2xl bg-white border border-stone-200 overflow-hidden hover:shadow-lg transition-shadow">
                                <div class="aspect-[16/9] overflow-hidden bg-stone-100">
                                    <img
                                        src="{{ $event->image_url ?: 'https://images.unsplash.com/photo-1577720580479-7d839d829c73?q=80&w=800&auto=format&fit=crop' }}"
                                        alt="{{ $event->title }}"
                                        class="h-full w-full object-cover"
                                    >
                                </div>
                                <div class="flex flex-1 flex-col p-6">
                                    <p class="text-sm font-semibold text-brand-teal">{{ $event->starts_at->translatedFormat('d \\d\\e F, Y · H:i') }}</p>
                                    <h3 class="mt-1 font-display text-lg font-semibold text-stone-900">{{ $event->title }}</h3>
                                    @if ($event->location)
                                        <p class="mt-1 text-sm text-stone-500 flex items-center gap-1">
                                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                                            {{ $event->location }}
                                        </p>
                                    @endif
                                    @if ($event->description)
                                        <p class="mt-3 text-sm text-stone-600 line-clamp-3">{{ $event->description }}</p>
                                    @endif

                                    <button
                                        type="button"
                                        class="js-reserve-btn mt-5 inline-flex items-center justify-center rounded-lg bg-brand-teal px-4 py-2.5 text-sm font-semibold text-white hover:bg-brand-teal-dark transition-colors"
                                        data-event-id="{{ $event->id }}"
                                        data-event-title="{{ $event->title }}"
                                    >
                                        Reservar lugar
                                    </button>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>

            {{-- ============ PARA QUIÉN ES MUCU ============ --}}
            <section class="bg-stone-50 py-24">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="max-w-2xl">
                        <div class="flex items-center gap-2 mb-3">
                            <span class="inline-flex flex-col gap-0.5">
                                <span class="block h-[3px] w-4 rounded-full bg-brand-purple -rotate-12"></span>
                                <span class="block h-[3px] w-4 rounded-full bg-brand-teal"></span>
                                <span class="block h-[3px] w-4 rounded-full bg-brand-orange rotate-12"></span>
                            </span>
                            <p class="text-brand-teal font-semibold tracking-widest uppercase text-sm">Para quién es MUCU</p>
                        </div>
                        <h2 class="font-display text-3xl sm:text-4xl font-bold text-stone-900">Un espacio para todas las infancias</h2>
                    </div>

                    <div class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-8">
                        <div class="rounded-2xl bg-white border border-stone-200 p-8">
                            <span class="flex h-12 w-12 items-center justify-center rounded-full bg-brand-teal/10 text-brand-teal">
                                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21"/></svg>
                            </span>
                            <h3 class="mt-4 font-display text-lg font-semibold text-stone-900">Niñas y niños de la ciudad</h3>
                            <p class="mt-2 text-sm text-stone-600">Buscan pertenencia y acompañamiento emocional, más allá de la presión académica de entornos competitivos.</p>
                        </div>
                        <div class="rounded-2xl bg-white border border-stone-200 p-8">
                            <span class="flex h-12 w-12 items-center justify-center rounded-full bg-brand-orange/10 text-brand-orange">
                                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3c-3 3-4.5 6-4.5 9a4.5 4.5 0 009 0c0-3-1.5-6-4.5-9zM12 21v-6"/></svg>
                            </span>
                            <h3 class="mt-4 font-display text-lg font-semibold text-stone-900">Niñas y niños de comunidades rurales y quechuahablantes</h3>
                            <p class="mt-2 text-sm text-stone-600">Con un vínculo profundo con la naturaleza y los saberes orales de sus territorios.</p>
                        </div>
                        <div class="rounded-2xl bg-white border border-stone-200 p-8">
                            <span class="flex h-12 w-12 items-center justify-center rounded-full bg-brand-purple/10 text-brand-purple">
                                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/></svg>
                            </span>
                            <h3 class="mt-4 font-display text-lg font-semibold text-stone-900">Niñas y niños con habilidades diferentes</h3>
                            <p class="mt-2 text-sm text-stone-600">Merecen entornos seguros, empáticos y accesibles para aprender a su propio ritmo.</p>
                        </div>
                    </div>
                </div>
            </section>

            {{-- ============ EQUIPO ============ --}}
            <section id="equipo" class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-24">
                <div class="max-w-2xl">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="inline-flex flex-col gap-0.5">
                            <span class="block h-[3px] w-4 rounded-full bg-brand-purple -rotate-12"></span>
                            <span class="block h-[3px] w-4 rounded-full bg-brand-teal"></span>
                            <span class="block h-[3px] w-4 rounded-full bg-brand-orange rotate-12"></span>
                        </span>
                        <p class="text-brand-teal font-semibold tracking-widest uppercase text-sm">Nuestro equipo</p>
                    </div>
                    <h2 class="font-display text-3xl sm:text-4xl font-bold text-stone-900">Un equipo multidisciplinario</h2>
                </div>

                <div class="mt-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6">
                    @php
                        $equipo = [
                            ['name' => 'Vanessa Dyana Caillaux', 'role' => 'Profesora de Educación Primaria', 'bio' => '+16 años de experiencia en programas estatales (PRONOEI) e instituciones privadas.', 'bg' => 'bg-brand-teal'],
                            ['name' => 'Cintya Marmanillo Valer', 'role' => 'Docente de Educación Inicial', 'bio' => '+30 años de experiencia. Exintegrante del Equipo de Inclusión del Colegio Pukllasunchis.', 'bg' => 'bg-brand-orange'],
                            ['name' => 'Cecilia Mar Salgado', 'role' => 'Docente de Educación Inicial', 'bio' => '30 años de experiencia. Exdirectora del Colegio Pukllasunchis (12 años).', 'bg' => 'bg-brand-purple'],
                            ['name' => 'José Daniel Tapia Farfán', 'role' => 'Arquitecto y educador', 'bio' => 'Especializado en el diseño de espacios de aprendizaje innovadores e inclusivos.', 'bg' => 'bg-brand-pink'],
                            ['name' => 'Maite Zeisser Gutiérrez', 'role' => 'Facilitadora intercultural', 'bio' => '+10 años en salvaguardia del patrimonio vivo. Exasesora del CRESPIAL, UNESCO París.', 'bg' => 'bg-brand-teal'],
                        ];
                    @endphp

                    @foreach ($equipo as $persona)
                        @php
                            $initials = collect(explode(' ', $persona['name']))->map(fn ($w) => mb_substr($w, 0, 1))->take(2)->implode('');
                        @endphp
                        <div class="rounded-2xl border border-stone-200 p-6 text-center">
                            <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full {{ $persona['bg'] }} text-white font-display text-lg font-bold">{{ $initials }}</span>
                            <h3 class="mt-4 font-display text-base font-semibold text-stone-900">{{ $persona['name'] }}</h3>
                            <p class="mt-1 text-sm font-medium text-brand-teal">{{ $persona['role'] }}</p>
                            <p class="mt-2 text-xs text-stone-500">{{ $persona['bio'] }}</p>
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- ============ VISIT INFO ============ --}}
            <section id="visitanos" class="bg-stone-50 py-24">
                <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="inline-flex flex-col gap-0.5">
                            <span class="block h-[3px] w-4 rounded-full bg-brand-purple -rotate-12"></span>
                            <span class="block h-[3px] w-4 rounded-full bg-brand-teal"></span>
                            <span class="block h-[3px] w-4 rounded-full bg-brand-orange rotate-12"></span>
                        </span>
                        <p class="text-brand-teal font-semibold tracking-widest uppercase text-sm">Planifica tu visita</p>
                    </div>
                    <h2 class="font-display text-3xl sm:text-4xl font-bold text-stone-900">Te esperamos en Cachimayo</h2>

                    <dl class="mt-10 grid grid-cols-1 sm:grid-cols-2 gap-8">
                        <div class="flex gap-4">
                            <dt class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-brand-teal/10 text-brand-teal">
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                            </dt>
                            <dd>
                                <p class="font-semibold text-stone-900">Ubicación</p>
                                <p class="text-sm text-stone-600">Cachimayo, provincia de Cusco, Perú.</p>
                            </dd>
                        </div>
                        <div class="flex gap-4">
                            <dt class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-brand-pink/10 text-brand-pink">
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </dt>
                            <dd>
                                <p class="font-semibold text-stone-900">Horario</p>
                                <p class="text-sm text-stone-600">En definición — anunciaremos la apertura próximamente.</p>
                            </dd>
                        </div>
                        <div class="flex gap-4">
                            <dt class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-brand-orange/10 text-brand-orange">
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 01-.982-3.172M9.497 14.25a7.454 7.454 0 00.981-3.172M5.25 4.236c-.982.143-1.954.317-2.916.52A6.003 6.003 0 007.73 9.728M5.25 4.236V4.5c0 2.108.966 3.99 2.48 5.228M5.25 4.236V2.721C7.456 2.41 9.71 2.25 12 2.25c2.291 0 4.545.16 6.75.47v1.516M7.73 9.728a6.726 6.726 0 002.748 1.35m8.272-6.842V4.5c0 2.108-.966 3.99-2.48 5.228m2.48-5.492a46.32 46.32 0 012.916.52 6.003 6.003 0 01-5.395 4.972m0 0a6.726 6.726 0 01-2.749 1.35"/></svg>
                            </dt>
                            <dd>
                                <p class="font-semibold text-stone-900">Grupos y visitas guiadas</p>
                                <p class="text-sm text-stone-600">Coordinamos visitas escolares y grupales bajo reserva previa.</p>
                            </dd>
                        </div>
                        <div class="flex gap-4">
                            <dt class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-brand-purple/10 text-brand-purple">
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </dt>
                            <dd>
                                <p class="font-semibold text-stone-900">Entradas</p>
                                <p class="text-sm text-stone-600">Modalidades familiares y escolares. Tarifas por confirmar.</p>
                            </dd>
                        </div>
                    </dl>
                </div>
            </section>

            {{-- ============ DECLARACIÓN DE IMPACTO ============ --}}
            <section class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8 py-24 text-center">
                <svg class="mx-auto w-8 h-8 text-brand-teal/40" viewBox="0 0 24 24" fill="currentColor"><path d="M9.983 3v7.391c0 5.704-3.731 9.57-8.983 10.609l-.995-2.151c2.432-.917 3.995-3.638 3.995-5.849h-4v-10h9.983zm14.017 0v7.391c0 5.704-3.748 9.571-9 10.609l-.996-2.151c2.433-.917 3.996-3.638 3.996-5.849h-3.983v-10h9.983z"/></svg>
                <p class="mt-6 font-display text-2xl sm:text-3xl text-stone-800 leading-relaxed">
                    MUCU no es solo un museo, es un acto de amor por la infancia y un puente vivo entre generaciones, saberes y territorios. Es la semilla de una sociedad que aprende jugando, que crece en comunidad y que se transforma desde la alegría, la inclusión y el asombro.
                </p>
            </section>

            {{-- ============ CTA BANNER ============ --}}
            <section class="bg-brand-teal">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-16 flex flex-col sm:flex-row items-center justify-between gap-6">
                    <h2 class="font-display text-2xl sm:text-3xl font-bold text-white text-center sm:text-left">
                        ¿Listo para vivir la experiencia MUCU?
                    </h2>
                    <a href="#eventos" class="shrink-0 inline-flex items-center justify-center rounded-lg bg-white px-6 py-3 text-base font-semibold text-brand-teal hover:bg-brand-teal/10 transition-colors">
                        Reserva tu visita
                    </a>
                </div>
            </section>
        </main>

        {{-- ============ FOOTER ============ --}}
        <footer id="contacto" class="bg-stone-900 text-stone-300">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-16">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10">
                    <div>
                        <img src="{{ asset('img/Logo-mucu.png') }}" alt="MUCU Museo" class="h-10 w-auto">
                        <p class="mt-3 text-xs uppercase tracking-widest text-brand-teal-light font-semibold">Museo de la curiosidad y el asombro</p>
                        <p class="mt-4 text-sm text-stone-400">Organización sin fines de lucro que impulsa espacios educativos y culturales transformadores para las infancias de Cusco.</p>
                        <div class="mt-5 flex gap-3">
                            <a href="#" aria-label="Facebook" class="flex h-9 w-9 items-center justify-center rounded-full bg-stone-800 hover:bg-brand-teal transition-colors">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M22 12.06C22 6.5 17.52 2 12 2S2 6.5 2 12.06c0 5 3.66 9.15 8.44 9.94v-7.03H7.9v-2.9h2.54V9.85c0-2.5 1.49-3.89 3.77-3.89 1.09 0 2.23.2 2.23.2v2.46h-1.26c-1.24 0-1.63.77-1.63 1.56v1.88h2.78l-.44 2.9h-2.34V22c4.78-.8 8.44-4.95 8.44-9.94z"/></svg>
                            </a>
                            <a href="#" aria-label="Instagram" class="flex h-9 w-9 items-center justify-center rounded-full bg-stone-800 hover:bg-brand-teal transition-colors">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2c2.717 0 3.056.01 4.122.06 1.065.05 1.79.217 2.428.465a4.9 4.9 0 011.771 1.153 4.9 4.9 0 011.153 1.771c.248.637.415 1.363.465 2.428.05 1.066.06 1.405.06 4.122s-.01 3.056-.06 4.122c-.05 1.065-.217 1.79-.465 2.428a4.9 4.9 0 01-1.153 1.771 4.9 4.9 0 01-1.771 1.153c-.637.248-1.363.415-2.428.465-1.066.05-1.405.06-4.122.06s-3.056-.01-4.122-.06c-1.065-.05-1.79-.217-2.428-.465a4.9 4.9 0 01-1.771-1.153 4.9 4.9 0 01-1.153-1.771c-.248-.637-.415-1.363-.465-2.428C2.01 15.056 2 14.717 2 12s.01-3.056.06-4.122c.05-1.065.217-1.79.465-2.428a4.9 4.9 0 011.153-1.771A4.9 4.9 0 015.45 2.525c.637-.248 1.363-.415 2.428-.465C8.944 2.01 9.283 2 12 2zm0 5a5 5 0 100 10 5 5 0 000-10zm0 8.25a3.25 3.25 0 110-6.5 3.25 3.25 0 010 6.5zM17.25 5.25a1.25 1.25 0 100 2.5 1.25 1.25 0 000-2.5z"/></svg>
                            </a>
                            <a href="#" aria-label="YouTube" class="flex h-9 w-9 items-center justify-center rounded-full bg-stone-800 hover:bg-brand-teal transition-colors">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M23.5 6.19a3.02 3.02 0 00-2.12-2.14C19.5 3.5 12 3.5 12 3.5s-7.5 0-9.38.55A3.02 3.02 0 00.5 6.19 31.6 31.6 0 000 12a31.6 31.6 0 00.5 5.81 3.02 3.02 0 002.12 2.14c1.88.55 9.38.55 9.38.55s7.5 0 9.38-.55a3.02 3.02 0 002.12-2.14A31.6 31.6 0 0024 12a31.6 31.6 0 00-.5-5.81zM9.75 15.5v-7l6.25 3.5-6.25 3.5z"/></svg>
                            </a>
                        </div>
                    </div>

                    <div>
                        <p class="font-semibold text-white">Enlaces</p>
                        <ul class="mt-4 space-y-2 text-sm">
                            <li><a href="{{ route('home') }}" class="hover:text-brand-teal">Inicio</a></li>
                            <li><a href="#quienes-somos" class="hover:text-brand-teal">Quiénes somos</a></li>
                            <li><a href="#salas" class="hover:text-brand-teal">Salas</a></li>
                            <li><a href="#eventos" class="hover:text-brand-teal">Eventos</a></li>
                            <li><a href="#equipo" class="hover:text-brand-teal">Equipo</a></li>
                        </ul>
                    </div>

                    <div>
                        <p class="font-semibold text-white">Contacto</p>
                        <ul class="mt-4 space-y-2 text-sm text-stone-400">
                            <li>Cachimayo, Cusco – Perú</li>
                            <li>contacto@mucumuseo.pe</li>
                        </ul>
                    </div>

                    <div>
                        <p class="font-semibold text-white">Nuestro impacto</p>
                        <ul class="mt-4 space-y-2 text-sm text-stone-400">
                            <li>ODS 3, 4, 5, 10, 11 y 13</li>
                            <li>Organización sin fines de lucro</li>
                            <li>Con sede en Cusco, Perú</li>
                        </ul>
                    </div>
                </div>

                <div class="mt-12 border-t border-stone-800 pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-sm text-stone-500">
                    <p>&copy; {{ date('Y') }} MUCU — Museo de la curiosidad y el asombro. Todos los derechos reservados.</p>
                    @if (Route::has('login') && !auth()->check())
                        <a href="{{ route('login') }}" class="hover:text-brand-teal">Acceso staff</a>
                    @endif
                </div>
            </div>
        </footer>

        {{-- ============ RESERVATION MODAL ============ --}}
        <div id="reservation-modal" class="hidden fixed inset-0 z-[60]">
            <div class="absolute inset-0 bg-stone-950/60" data-modal-close></div>
            <div class="relative z-10 flex min-h-full items-center justify-center p-4">
                <div class="w-full max-w-md rounded-2xl bg-white p-6 sm:p-8 shadow-2xl">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-sm font-semibold text-brand-teal">Reservar lugar</p>
                            <h3 id="reservation-modal-title" class="font-display text-xl font-bold text-stone-900 mt-1">Evento</h3>
                        </div>
                        <button type="button" data-modal-close class="text-stone-400 hover:text-stone-600">
                            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <form method="POST" action="{{ route('reservas.store') }}" class="mt-6 space-y-4">
                        @csrf
                        <input type="hidden" name="event_id" id="reservation-event-id" value="{{ old('event_id') }}">

                        <div>
                            <label for="reservation-name" class="block text-sm font-medium text-stone-700">Nombre completo</label>
                            <input type="text" name="name" id="reservation-name" value="{{ old('name') }}" required
                                class="mt-1 block w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-brand-teal focus:ring-brand-teal">
                            @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="reservation-email" class="block text-sm font-medium text-stone-700">Correo electrónico</label>
                            <input type="email" name="email" id="reservation-email" value="{{ old('email') }}" required
                                class="mt-1 block w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-brand-teal focus:ring-brand-teal">
                            @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="reservation-phone" class="block text-sm font-medium text-stone-700">Teléfono</label>
                            <input type="text" name="phone" id="reservation-phone" value="{{ old('phone') }}" required
                                class="mt-1 block w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-brand-teal focus:ring-brand-teal">
                            @error('phone') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="reservation-notes" class="block text-sm font-medium text-stone-700">Notas (opcional)</label>
                            <textarea name="notes" id="reservation-notes" rows="2"
                                class="mt-1 block w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-brand-teal focus:ring-brand-teal">{{ old('notes') }}</textarea>
                        </div>

                        @error('event_id') <p class="text-sm text-red-600">{{ $message }}</p> @enderror

                        <button type="submit" class="w-full inline-flex items-center justify-center rounded-lg bg-brand-teal px-4 py-3 text-sm font-semibold text-white hover:bg-brand-teal-dark transition-colors">
                            Confirmar reserva
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <script>
            // Sticky header shadow on scroll
            const header = document.querySelector('[data-header]');
            const onScroll = () => {
                header.classList.toggle('shadow-md', window.scrollY > 8);
            };
            document.addEventListener('scroll', onScroll, { passive: true });
            onScroll();

            // Mobile menu toggle
            const mobileButton = document.getElementById('mobile-menu-button');
            const mobileMenu = document.getElementById('mobile-menu');
            const iconOpen = document.getElementById('icon-open');
            const iconClose = document.getElementById('icon-close');
            mobileButton.addEventListener('click', () => {
                const isHidden = mobileMenu.classList.toggle('hidden');
                iconOpen.classList.toggle('hidden', !isHidden);
                iconClose.classList.toggle('hidden', isHidden);
                mobileButton.setAttribute('aria-expanded', String(!isHidden));
            });

            // Reservation modal
            const modal = document.getElementById('reservation-modal');
            const modalTitle = document.getElementById('reservation-modal-title');
            const eventIdInput = document.getElementById('reservation-event-id');

            const openModal = (eventId, eventTitle) => {
                eventIdInput.value = eventId;
                modalTitle.textContent = eventTitle || 'Evento';
                modal.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
            };
            const closeModal = () => {
                modal.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            };

            document.querySelectorAll('.js-reserve-btn').forEach((btn) => {
                btn.addEventListener('click', () => openModal(btn.dataset.eventId, btn.dataset.eventTitle));
            });
            document.querySelectorAll('[data-modal-close]').forEach((el) => {
                el.addEventListener('click', closeModal);
            });
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') closeModal();
            });

            @if ($errors->any())
                openModal('{{ old('event_id') }}', '');
            @endif
        </script>
    </body>
</html>
