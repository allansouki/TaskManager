
<nav class="bg-gray-300">
    <div class="container mx-auto flex flex-col sm:flex-row items-center justify-between p-4">
        <a href="/" class="text-2xl font-semibold">Gerenciamento de Projetos</a>

        <ul class="font-medium flex">
            <li class="px-4">
                <a href="{{ route('clients.index') }}">Clientes</a>
            </li>
            <li class="px-4">
                <a href="{{ route('funcionarios.index') }}">Funcionários</a>
            </li>
            <li class="px-4">
                <a href="{{ route('projetos.index') }}">Projetos</a>
            </li>
        </ul>
    </div>
</nav>
