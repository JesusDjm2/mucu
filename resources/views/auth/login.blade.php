<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Acceso administrador | Mucu Museo</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="min-h-screen bg-[#f5efe7] px-4 py-10 text-stone-900">
    <div class="mx-auto flex max-w-5xl flex-col overflow-hidden rounded-[2rem] border border-stone-200 bg-white shadow-[0_30px_80px_rgba(0,0,0,0.08)] lg:flex-row">
        <div class="flex-1 bg-stone-900 p-8 text-white lg:p-12">
            <p class="text-sm uppercase tracking-[0.3em] text-amber-400">Panel</p>
            <h1 class="mt-3 text-3xl font-semibold">Acceso exclusivo para administradores</h1>
            <p class="mt-4 max-w-md text-sm leading-7 text-stone-300">Gestiona eventos, reservas y contenido desde un entorno limpio, intuitivo y preparado para crecer.</p>
        </div>
        <div class="flex-1 p-8 lg:p-12">
            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf
                <div>
                    <label class="mb-2 block text-sm font-medium text-stone-700">Correo</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 outline-none focus:border-amber-700" required />
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-stone-700">Contraseña</label>
                    <input type="password" name="password" class="w-full rounded-2xl border border-stone-300 px-4 py-3 outline-none focus:border-amber-700" required />
                </div>
                @if ($errors->any())
                    <div class="rounded-2xl bg-amber-50 px-4 py-3 text-sm text-amber-800">{{ $errors->first() }}</div>
                @endif
                <button type="submit" class="w-full rounded-full bg-stone-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-stone-700">Entrar al panel</button>
            </form>
        </div>
    </div>
</body>
</html>
