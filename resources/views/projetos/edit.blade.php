<x-layout titulo="Editar Projeto">
        {{-- <h1 class="text-2xl font-bold mb-5">Editar Cliente</h1> --}}
        <form method="POST" action="{{ route('projetos.update', $projeto) }}" class="max-w-6xl mx-auto">
            @method('PUT')
             @include('projetos._form')
        </form>
</x-layout>


