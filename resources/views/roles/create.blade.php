<x-app-layout>
    <x-slot name="header">
        <h2>Crear Rol</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto bg-white p-6 rounded shadow">

            <h1 class="text-2xl font-bold mb-4">Nuevo Rol</h1>

            <form action="{{ route('roles.store') }}" method="POST">
                @csrf

                <label>Nombre del rol:</label>
                <input type="text" name="name" class="border p-2 w-full mb-4" required>

                <h3 class="font-bold mb-2">Permisos:</h3>

                @foreach($permissions as $permission)
                    <label style="display:block; margin-bottom:6px;">
                        <input type="checkbox" name="permissions[]" value="{{ $permission->name }}">
                        {{ $permission->name }}
                    </label>
                @endforeach

                <br>

                <button type="submit"
                    style="background:#2563eb;color:white;padding:10px 15px;border-radius:6px;">
                    Guardar
                </button>

                <a href="{{ route('roles.index') }}">Cancelar</a>
            </form>

        </div>
    </div>
</x-app-layout>