<form method="POST" action="{{ isset($user) ? route('admin.users.update', $user) : route('admin.users.store') }}" class="space-y-4">
    @csrf
    @if (isset($user))
        @method('PUT')
    @endif

    <div class="grid gap-4 md:grid-cols-2">
        <div>
            <label class="mb-2 block text-sm font-medium text-stone-700">Nombre</label>
            <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 outline-none focus:border-amber-700" required />
            @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="mb-2 block text-sm font-medium text-stone-700">Correo</label>
            <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 outline-none focus:border-amber-700" required />
            @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="grid gap-4 md:grid-cols-2">
        <div>
            <label class="mb-2 block text-sm font-medium text-stone-700">
                Contraseña
                @if (isset($user))
                    <span class="font-normal text-stone-400">(dejar en blanco para no cambiar)</span>
                @endif
            </label>
            <input type="password" name="password" class="w-full rounded-2xl border border-stone-300 px-4 py-3 outline-none focus:border-amber-700" {{ isset($user) ? '' : 'required' }} />
            @error('password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="mb-2 block text-sm font-medium text-stone-700">Confirmar contraseña</label>
            <input type="password" name="password_confirmation" class="w-full rounded-2xl border border-stone-300 px-4 py-3 outline-none focus:border-amber-700" {{ isset($user) ? '' : 'required' }} />
        </div>
    </div>

    <div>
        <label class="mb-2 block text-sm font-medium text-stone-700">Rol</label>
        <select name="role" class="w-full rounded-2xl border border-stone-300 px-4 py-3 outline-none focus:border-amber-700" required>
            <option value="user" {{ old('role', $user->role ?? 'user') === 'user' ? 'selected' : '' }}>Usuario</option>
            <option value="admin" {{ old('role', $user->role ?? '') === 'admin' ? 'selected' : '' }}>Administrador</option>
        </select>
        @error('role') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="flex items-center gap-3 pt-2">
        <button type="submit" class="rounded-full bg-stone-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-stone-700">{{ isset($user) ? 'Guardar cambios' : 'Crear usuario' }}</button>
        <a href="{{ route('admin.users.index') }}" class="text-sm font-medium text-stone-600 hover:text-stone-900">Cancelar</a>
    </div>
</form>
