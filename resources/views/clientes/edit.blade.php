<x-layout titulo="Editar Cliente">



        {{-- <h1 class="text-2xl font-bold mb-5">Editar Cliente</h1> --}}


        <form method="POST" action="{{ route('clients.update', $cliente->id) }}" class="max-w-6xl mx-auto">
            @method('PUT')
             @include('clientes._form')
        </form>
</x-layout>


