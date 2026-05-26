<x-app-layout>
    <x-slot name="header">
        <h2>Editar Rol</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto bg-white p-6 rounded shadow">
            <h1 class="text-2xl font-bold mb-4">
                Editar permisos de: {{ $role->name }}
            </h1>

            <form action="{{ route('roles.update', $role) }}" method="POST">
                @csrf
                @method('PUT')

                @foreach($permissions as $permission)
                    <label style="display:block; margin-bottom:6px;">
                        <input type="checkbox" name="permissions[]" value="{{ $permission->name }}"
                            {{ $role->hasPermissionTo($permission->name) ? 'checked' : '' }}>
                        {{ $permission->name }}
                    </label>
                @endforeach

                <br>

                <button type="submit"
                    style="background:#2563eb;color:white;padding:10px 15px;border-radius:6px;">
                    Actualizar permisos
                </button>

                <a href="{{ route('roles.index') }}">Cancelar</a>
            </form>
        </div>
    </div>
</x-app-layout>