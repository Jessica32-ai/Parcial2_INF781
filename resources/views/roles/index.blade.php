<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Roles
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-6 rounded shadow">

                <h1 class="text-2xl font-bold mb-4">
                    Lista de Roles
                </h1>

                <a href="{{ route('roles.create') }}"
                    style="background:#ec4899;color:white;padding:10px 15px;border-radius:8px;text-decoration:none;">
                    Crear Rol
                </a>

                <table class="table-auto w-full mt-5 border">
                    <thead>
                        <tr class="bg-gray-200">
                            <th class="border p-2">ID</th>
                            <th class="border p-2">Rol</th>
                            <th class="border p-2">Permisos</th>
                            <th class="border p-2">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($roles as $role)
                            <tr>
                                <td class="border p-2">
                                    {{ $role->id }}
                                </td>

                                <td class="border p-2">
                                    {{ $role->name }}
                                </td>

                                <td class="border p-2">
                                    {{ implode(', ', $role->permissions->pluck('name')->toArray()) }}
                                </td>

                                <td class="border p-2">

                                    <a href="{{ route('roles.edit', $role) }}"
                                        style="background:#6b7280;color:white;padding:8px 12px;border-radius:8px;text-decoration:none;">
                                        Editar
                                    </a>

                                    @if($role->name !== 'admin')
                                        <form action="{{ route('roles.destroy', $role) }}"
                                            method="POST"
                                            style="display:inline;">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                style="background:#db2777;color:white;padding:8px 12px;border:none;border-radius:8px;">
                                                Eliminar
                                        </form>
                                    @endif

                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>

            </div>
        </div>
    </div>
</x-app-layout>