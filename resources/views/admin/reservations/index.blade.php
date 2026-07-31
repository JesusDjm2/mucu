@extends('admin.layout')

@section('eyebrow', 'Reservas')
@section('title', 'Todas las reservas')

@section('actions')
    <a href="{{ route('admin.reservations.create') }}" class="inline-flex items-center gap-2 rounded-full bg-stone-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-stone-700">
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
        Nueva reserva
    </a>
@endsection

@section('content')
    <div class="overflow-hidden rounded-[2rem] border border-stone-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-stone-200 bg-stone-50 text-xs uppercase tracking-wider text-stone-500">
                    <tr>
                        <th class="px-6 py-4">Nombre</th>
                        <th class="px-6 py-4">Contacto</th>
                        <th class="px-6 py-4">Evento</th>
                        <th class="px-6 py-4 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse ($reservations as $reservation)
                        <tr>
                            <td class="px-6 py-4 font-medium text-stone-900">{{ $reservation->name }}</td>
                            <td class="px-6 py-4 text-stone-600">
                                {{ $reservation->email }}<br>
                                <span class="text-stone-400">{{ $reservation->phone }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-medium text-amber-800">{{ $reservation->event->title ?? 'Evento eliminado' }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-3">
                                    <a href="{{ route('admin.reservations.edit', $reservation) }}" class="font-medium text-amber-700 hover:underline">Editar</a>
                                    <form method="POST" action="{{ route('admin.reservations.destroy', $reservation) }}" onsubmit="return confirm('¿Eliminar esta reserva?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="font-medium text-red-600 hover:underline">Eliminar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-10 text-center text-stone-500">No hay reservas registradas todavía.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($reservations->hasPages())
        <div class="mt-6">{{ $reservations->links() }}</div>
    @endif
@endsection
