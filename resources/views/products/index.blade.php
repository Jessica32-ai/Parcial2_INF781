<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Productos
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-6 rounded shadow">

                <h1 class="text-2xl font-bold mb-4">
                    Lista de Productos
                </h1>

                {{-- Botón Crear --}}
                @if(auth()->check() && auth()->user()->hasRole('admin'))
                    <a href="{{ route('products.create') }}"
                        style="background:#2563eb;
                               color:white;
                               padding:10px 15px;
                               border-radius:6px;
                               display:inline-block;
                               margin-bottom:15px;
                               text-decoration:none;">
                        Crear Producto
                    </a>
                @endif

                <table class="table-auto w-full mt-5 border">
                    <thead>
                        <tr class="bg-gray-200">
                            <th class="border p-2">ID</th>
                            <th class="border p-2">Nombre</th>
                            <th class="border p-2">Precio</th>
                            <th class="border p-2">Stock</th>
                            <th class="border p-2">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($products as $product)
                            <tr>
                                <td class="border p-2">
                                    {{ $product->id }}
                                </td>

                                <td class="border p-2">
                                    {{ $product->name }}
                                </td>

                                <td class="border p-2">
                                    {{ $product->price }}
                                </td>

                                <td class="border p-2">
                                    {{ $product->stock }}
                                </td>

                                <td class="border p-2">

                                    {{-- VER --}}
                                    <a href="{{ route('products.show', $product) }}"
                                        style="background:#16a34a;
                                               color:white;
                                               padding:8px 12px;
                                               border-radius:6px;
                                               text-decoration:none;">
                                        Ver
                                    </a>

                                    {{-- EDITAR --}}
                                    @if(auth()->user()->can('editar productos'))
                                        <a href="{{ route('products.edit', $product) }}"
                                            style="background:#eab308;
                                                   color:white;
                                                   padding:8px 12px;
                                                   border-radius:6px;
                                                   text-decoration:none;">
                                            Editar
                                        </a>
                                    @endif

                                    {{-- ELIMINAR --}}
                                    @can('eliminar productos')
    <form action="{{ route('products.destroy', $product) }}"
        method="POST"
        style="display:inline;">

        @csrf
        @method('DELETE')

        <button type="submit"
            style="background:#dc2626;
                   color:white;
                   padding:8px 12px;
                   border:none;
                   border-radius:6px;
                   cursor:pointer;">
            Eliminar
        </button>
    </form>
@endcan
                                    {{-- APROBAR --}}
@can('aprobar movimiento')
    <form action="{{ route('movements.approve', 2) }}"
        method="POST"
        style="display:inline;">

        @csrf

        <button type="submit"
            style="background:#7c3aed;
                   color:white;
                   padding:8px 12px;
                   border:none;
                   border-radius:6px;
                   cursor:pointer;">
            Aprobar
        </button>
    </form>
@endcan

                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center p-3">
                                    No hay productos
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</x-app-layout>