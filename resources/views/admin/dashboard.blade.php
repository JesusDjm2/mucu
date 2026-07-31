<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Panel de administración | Mucu Museo</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="min-h-screen bg-stone-100 text-stone-900">
    <div class="mx-auto flex max-w-7xl flex-col gap-6 px-4 py-8 lg:px-6">
        <header class="flex flex-col justify-between gap-4 rounded-[2rem] border border-stone-200 bg-white p-6 shadow-sm lg:flex-row lg:items-center">
            <div>
                <p class="text-sm uppercase tracking-[0.3em] text-amber-700">Panel de administración</p>
                <h1 class="text-3xl font-semibold">Gestiona tus eventos y reservas</h1>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="rounded-full border border-stone-300 px-4 py-2 text-sm font-medium text-stone-700 transition hover:border-amber-700 hover:text-amber-700">Cerrar sesión</button>
            </form>
        </header>

        @if (session('success'))
            <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ session('success') }}</div>
        @endif

        <section class="grid gap-6 lg:grid-cols-[1.05fr_0.95fr]">
            <div class="rounded-[2rem] border border-stone-200 bg-white p-6 shadow-sm">
                <div class="mb-4 flex items-center justify-between">
                    <div>
                        <p class="text-sm uppercase tracking-[0.3em] text-amber-700">Eventos</p>
                        <h2 class="text-2xl font-semibold">Crear nueva experiencia</h2>
                    </div>
                </div>
                <form method="POST" action="{{ route('admin.events.store') }}" class="space-y-4">
                    @csrf
                    <div class="grid gap-4 md:grid-cols-2">
                        <div>
                            <label class="mb-2 block text-sm font-medium text-stone-700">Título</label>
                            <input type="text" name="title" class="w-full rounded-2xl border border-stone-300 px-4 py-3 outline-none focus:border-amber-700" required />
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-medium text-stone-700">Lugar</label>
                            <input type="text" name="location" class="w-full rounded-2xl border border-stone-300 px-4 py-3 outline-none focus:border-amber-700" required />
                        </div>
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium text-stone-700">Descripción</label>
                        <textarea name="description" rows="3" class="w-full rounded-2xl border border-stone-300 px-4 py-3 outline-none focus:border-amber-700" required></textarea>
                    </div>
                    <div class="grid gap-4 md:grid-cols-2">
                        <div>
                            <label class="mb-2 block text-sm font-medium text-stone-700">Fecha y hora</label>
                            <input type="datetime-local" name="starts_at" class="w-full rounded-2xl border border-stone-300 px-4 py-3 outline-none focus:border-amber-700" required />
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-medium text-stone-700">Capacidad</label>
                            <input type="number" name="capacity" min="1" value="20" class="w-full rounded-2xl border border-stone-300 px-4 py-3 outline-none focus:border-amber-700" required />
                        </div>
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium text-stone-700">Imagen URL</label>
                        <input type="url" name="image_url" class="w-full rounded-2xl border border-stone-300 px-4 py-3 outline-none focus:border-amber-700" />
                    </div>
                    <button type="submit" class="rounded-full bg-stone-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-stone-700">Publicar evento</button>
                </form>
            </div>

            <div class="rounded-[2rem] border border-stone-200 bg-white p-6 shadow-sm">
                <div class="mb-4">
                    <p class="text-sm uppercase tracking-[0.3em] text-amber-700">Reservas</p>
                    <h2 class="text-2xl font-semibold">Últimas solicitudes</h2>
                </div>
                <div class="space-y-3">
                    @forelse ($reservations as $reservation)
                        <div class="rounded-2xl border border-stone-200 bg-stone-50 p-4">
                            <div class="flex items-center justify-between gap-3">
                                <div>
                                    <p class="font-semibold text-stone-900">{{ $reservation->name }}</p>
                                    <p class="text-sm text-stone-600">{{ $reservation->email }} · {{ $reservation->phone }}</p>
                                </div>
                                <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-medium text-amber-800">{{ $reservation->event->title ?? 'Evento' }}</span>
                            </div>
                            @if ($reservation->notes)
                                <p class="mt-3 text-sm text-stone-600">{{ $reservation->notes }}</p>
                            @endif
                        </div>
                    @empty
                        <div class="rounded-2xl border border-dashed border-stone-300 p-6 text-sm text-stone-600">No hay reservas registradas todavía.</div>
                    @endforelse
                </div>
            </div>
        </section>
    </div>
</body>
</html>
