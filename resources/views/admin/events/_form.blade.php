<form method="POST" action="{{ isset($event) ? route('admin.events.update', $event) : route('admin.events.store') }}" class="space-y-4">
    @csrf
    @if (isset($event))
        @method('PUT')
    @endif

    <div class="grid gap-4 md:grid-cols-2">
        <div>
            <label class="mb-2 block text-sm font-medium text-stone-700">Título</label>
            <input type="text" name="title" value="{{ old('title', $event->title ?? '') }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 outline-none focus:border-amber-700" required />
            @error('title') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="mb-2 block text-sm font-medium text-stone-700">Lugar</label>
            <input type="text" name="location" value="{{ old('location', $event->location ?? '') }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 outline-none focus:border-amber-700" required />
            @error('location') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
    </div>

    <div>
        <label class="mb-2 block text-sm font-medium text-stone-700">Descripción</label>
        <textarea name="description" rows="3" class="w-full rounded-2xl border border-stone-300 px-4 py-3 outline-none focus:border-amber-700" required>{{ old('description', $event->description ?? '') }}</textarea>
        @error('description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="grid gap-4 md:grid-cols-2">
        <div>
            <label class="mb-2 block text-sm font-medium text-stone-700">Fecha y hora</label>
            <input type="datetime-local" name="starts_at" value="{{ old('starts_at', isset($event) ? $event->starts_at->format('Y-m-d\TH:i') : '') }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 outline-none focus:border-amber-700" required />
            @error('starts_at') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="mb-2 block text-sm font-medium text-stone-700">Capacidad</label>
            <input type="number" name="capacity" min="1" value="{{ old('capacity', $event->capacity ?? 20) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 outline-none focus:border-amber-700" required />
            @error('capacity') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
    </div>

    <div>
        <label class="mb-2 block text-sm font-medium text-stone-700">Imagen URL</label>
        <input type="url" name="image_url" value="{{ old('image_url', $event->image_url ?? '') }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 outline-none focus:border-amber-700" />
        @error('image_url') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="flex items-center gap-3 pt-2">
        <button type="submit" class="rounded-full bg-stone-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-stone-700">{{ isset($event) ? 'Guardar cambios' : 'Publicar evento' }}</button>
        <a href="{{ route('admin.events.index') }}" class="text-sm font-medium text-stone-600 hover:text-stone-900">Cancelar</a>
    </div>
</form>
