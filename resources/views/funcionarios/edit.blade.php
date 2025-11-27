<x-layout titulo="Editar Funcionário">



        {{-- <h1 class="text-2xl font-bold mb-5">Editar Cliente</h1> --}}


        <form method="POST" action="{{ route('funcionarios.update', $funcionario) }}" class="max-w-6xl mx-auto">
            @method('PUT')
             @include('funcionarios._form')
        </form>
</x-layout>


