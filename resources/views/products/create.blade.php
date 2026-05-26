<x-app-layout>
    <x-slot name="header">
        <h2>Crear Producto</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto bg-white p-6 rounded shadow">

            <h1 class="text-2xl font-bold mb-4">Nuevo Producto</h1>

            <form action="{{ route('products.store') }}" method="POST">
                @csrf

                <label>Nombre:</label>
                <input type="text" name="name" class="border p-2 w-full mb-3" required>

                <label>Descripción:</label>
                <textarea name="description" class="border p-2 w-full mb-3"></textarea>

                <label>Precio:</label>
                <input type="number" step="0.01" name="price" class="border p-2 w-full mb-3" required>

                <label>Stock:</label>
                <input type="number" name="stock" class="border p-2 w-full mb-3" required>

               <button type="submit" style="background:#2563eb; color:white; padding:10px 15px; border-radius:6px;">
    Guardar
</button>

                <a href="{{ route('products.index') }}" class="ml-2">
                    Cancelar
                </a>
            </form>

        </div>
    </div>
</x-app-layout>