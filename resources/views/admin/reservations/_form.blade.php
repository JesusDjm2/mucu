<form method="POST" action="{{ isset($reservation) ? route('admin.reservations.update', $reservation) : route('admin.reservations.store') }}" class="space-y-4">
    @csrf
    @if (isset($reservation))
        @method('PUT')
    @endif

    <div>
        <label class="mb-2 block text-sm font-medium text-stone-700">Evento</label>
        <select name="event_id" class="w-full rounded-2xl border border-stone-300 px-4 py-3 outline-none focus:border-amber-700" required>
            <option value="">Selecciona un evento</option>
            @foreach ($events as $event)
                <option value="{{ $event->id }}" {{ (string) old('event_id', $reservation->event_id ?? '') === (string) $event->id ? 'selected' : '' }}>
                    {{ $event->title }} — {{ $event->starts_at->translatedFormat('d M Y, H:i') }}
                </option>
            @endforeach
        </select>
        @error('event_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="grid gap-4 md:grid-cols-2">
        <div>
            <label class="mb-2 block text-sm font-medium text-stone-700">Nombre</label>
            <input type="text" name="name" value="{{ old('name', $reservation->name ?? '') }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 outline-none focus:border-amber-700" required />
            @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="mb-2 block text-sm font-medium text-stone-700">Correo</label>
            <input type="email" name="email" value="{{ old('email', $reservation->email ?? '') }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 outline-none focus:border-amber-700" required />
            @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
    </div>

    <div>
        <label class="mb-2 block text-sm font-medium text-stone-700">Teléfono</label>
        <input type="text" name="phone" value="{{ old('phone', $reservation->phone ?? '') }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 outline-none focus:border-amber-700" required />
        @error('phone') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="mb-2 block text-sm font-medium text-stone-700">Notas</label>
        <textarea name="notes" rows="3" class="w-full rounded-2xl border border-stone-300 px-4 py-3 outline-none focus:border-amber-700">{{ old('notes', $reservation->notes ?? '') }}</textarea>
        @error('notes') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="flex items-center gap-3 pt-2">
        <button type="submit" class="rounded-full bg-stone-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-stone-700">{{ isset($reservation) ? 'Guardar cambios' : 'Crear reserva' }}</button>
        <a href="{{ route('admin.reservations.index') }}" class="text-sm font-medium text-stone-600 hover:text-stone-900">Cancelar</a>
    </div>
</form>
