@extends('admin.layout')

@section('eyebrow', 'Usuarios')
@section('title', 'Todos los usuarios')

@section('actions')
    <a href="{{ route('admin.users.create') }}" class="inline-flex items-center gap-2 rounded-full bg-stone-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-stone-700">
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
        Nuevo usuario
    </a>
@endsection

@section('content')
    <div class="overflow-hidden rounded-[2rem] border border-stone-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-stone-200 bg-stone-50 text-xs uppercase tracking-wider text-stone-500">
                    <tr>
                        <th class="px-6 py-4">Nombre</th>
                        <th class="px-6 py-4">Correo</th>
                        <th class="px-6 py-4">Rol</th>
                        <th class="px-6 py-4 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse ($users as $user)
                        <tr>
                            <td class="px-6 py-4 font-medium text-stone-900">{{ $user->name }}</td>
                            <td class="px-6 py-4 text-stone-600">{{ $user->email }}</td>
                            <td class="px-6 py-4">
                                <span class="rounded-full {{ $user->role === 'admin' ? 'bg-stone-900 text-white' : 'bg-amber-100 text-amber-800' }} px-3 py-1 text-xs font-medium">{{ $user->role === 'admin' ? 'Administrador' : 'Usuario' }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-3">
                                    <a href="{{ route('admin.users.edit', $user) }}" class="font-medium text-amber-700 hover:underline">Editar</a>
                                    @if (! auth()->user()->is($user))
                                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('¿Eliminar este usuario?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="font-medium text-red-600 hover:underline">Eliminar</button>
                                        </form>
                                    @else
                                        <span class="text-stone-400">Tú</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-10 text-center text-stone-500">No hay usuarios registrados todavía.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($users->hasPages())
        <div class="mt-6">{{ $users->links() }}</div>
    @endif
@endsection
