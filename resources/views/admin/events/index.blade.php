@extends('admin.layout')

@section('eyebrow', 'Eventos')
@section('title', 'Todos los eventos')

@section('actions')
    <a href="{{ route('admin.events.create') }}" class="inline-flex items-center gap-2 rounded-full bg-stone-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-stone-700">
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
        Nuevo evento
    </a>
@endsection

@section('content')
    <div class="overflow-hidden rounded-[2rem] border border-stone-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-stone-200 bg-stone-50 text-xs uppercase tracking-wider text-stone-500">
                    <tr>
                        <th class="px-6 py-4">Título</th>
                        <th class="px-6 py-4">Lugar</th>
                        <th class="px-6 py-4">Fecha</th>
                        <th class="px-6 py-4">Capacidad</th>
                        <th class="px-6 py-4 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse ($events as $event)
                        <tr>
                            <td class="px-6 py-4 font-medium text-stone-900">{{ $event->title }}</td>
                            <td class="px-6 py-4 text-stone-600">{{ $event->location }}</td>
                            <td class="px-6 py-4 text-stone-600">{{ $event->starts_at->translatedFormat('d M Y, H:i') }}</td>
                            <td class="px-6 py-4 text-stone-600">{{ $event->capacity }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-3">
                                    <a href="{{ route('admin.events.edit', $event) }}" class="font-medium text-amber-700 hover:underline">Editar</a>
                                    <form method="POST" action="{{ route('admin.events.destroy', $event) }}" onsubmit="return confirm('¿Eliminar este evento? También se eliminarán sus reservas.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="font-medium text-red-600 hover:underline">Eliminar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-stone-500">No hay eventos registrados todavía.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($events->hasPages())
        <div class="mt-6">{{ $events->links() }}</div>
    @endif
@endsection
