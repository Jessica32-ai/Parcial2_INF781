<x-app-layout>
    <x-slot name="header">
        <h2>Detalle del Producto</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto bg-white p-6 rounded shadow">

            <h1 class="text-2xl font-bold mb-4">
                Información del Producto
            </h1>

            <p><strong>ID:</strong> {{ $product->id }}</p>
            <p><strong>Nombre:</strong> {{ $product->name }}</p>
            <p><strong>Descripción:</strong> {{ $product->description }}</p>
            <p><strong>Precio:</strong> Bs. {{ $product->price }}</p>
            <p><strong>Stock:</strong> {{ $product->stock }}</p>

            <br>

            <a href="{{ route('products.index') }}"
                style="background:#6b7280;color:white;padding:10px 15px;border-radius:6px;">
                Volver
            </a>

        </div>
    </div>
</x-app-layout>