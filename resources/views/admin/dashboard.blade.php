@extends('admin.layout')

@section('eyebrow', 'Panel de administración')
@section('title', 'Resumen')

@section('content')
    <div class="grid gap-6 sm:grid-cols-3">
        <div class="rounded-[2rem] border border-stone-200 bg-white p-6 shadow-sm">
            <p class="text-sm text-stone-500">Eventos</p>
            <p class="mt-2 text-3xl font-semibold">{{ $stats['events'] }}</p>
            <a href="{{ route('admin.events.index') }}" class="mt-3 inline-block text-sm font-medium text-amber-700 hover:underline">Ver eventos →</a>
        </div>
        <div class="rounded-[2rem] border border-stone-200 bg-white p-6 shadow-sm">
            <p class="text-sm text-stone-500">Reservas</p>
            <p class="mt-2 text-3xl font-semibold">{{ $stats['reservations'] }}</p>
            <a href="{{ route('admin.reservations.index') }}" class="mt-3 inline-block text-sm font-medium text-amber-700 hover:underline">Ver reservas →</a>
        </div>
        <div class="rounded-[2rem] border border-stone-200 bg-white p-6 shadow-sm">
            <p class="text-sm text-stone-500">Usuarios</p>
            <p class="mt-2 text-3xl font-semibold">{{ $stats['users'] }}</p>
            <a href="{{ route('admin.users.index') }}" class="mt-3 inline-block text-sm font-medium text-amber-700 hover:underline">Ver usuarios →</a>
        </div>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <div class="rounded-[2rem] border border-stone-200 bg-white p-6 shadow-sm">
            <h2 class="mb-4 text-lg font-semibold">Próximos eventos</h2>
            <div class="space-y-3">
                @forelse ($upcomingEvents as $event)
                    <div class="flex items-center justify-between gap-3 rounded-2xl border border-stone-200 bg-stone-50 p-4">
                        <div>
                            <p class="font-medium text-stone-900">{{ $event->title }}</p>
                            <p class="text-sm text-stone-600">{{ $event->starts_at->translatedFormat('d M Y, H:i') }}</p>
                        </div>
                        <a href="{{ route('admin.events.edit', $event) }}" class="shrink-0 text-sm font-medium text-amber-700 hover:underline">Editar</a>
                    </div>
                @empty
                    <div class="rounded-2xl border border-dashed border-stone-300 p-6 text-sm text-stone-600">No hay eventos registrados todavía.</div>
                @endforelse
            </div>
        </div>

        <div class="rounded-[2rem] border border-stone-200 bg-white p-6 shadow-sm">
            <h2 class="mb-4 text-lg font-semibold">Últimas reservas</h2>
            <div class="space-y-3">
                @forelse ($latestReservations as $reservation)
                    <div class="rounded-2xl border border-stone-200 bg-stone-50 p-4">
                        <div class="flex items-center justify-between gap-3">
                            <div>
                                <p class="font-semibold text-stone-900">{{ $reservation->name }}</p>
                                <p class="text-sm text-stone-600">{{ $reservation->email }}</p>
                            </div>
                            <span class="shrink-0 rounded-full bg-amber-100 px-3 py-1 text-xs font-medium text-amber-800">{{ $reservation->event->title ?? 'Evento' }}</span>
                        </div>
                    </div>
                @empty
                    <div class="rounded-2xl border border-dashed border-stone-300 p-6 text-sm text-stone-600">No hay reservas registradas todavía.</div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
