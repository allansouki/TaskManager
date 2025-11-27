<x-layout titulo=" Lista de Funcionarios">
        <div class="flex justify-end my-3">
            <a class="bg-green-500 border rounded-md p-1 px-3 text-white" href="{{route('funcionarios.create')}}">Criar funcionario</a>
        </div>

        <div class="relative overflow-x-auto">
            <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                    <tr>
                        <th scope="col" class="px-6 py-3">
                            Nome
                        </th>
                        <th scope="col" class="px-6 py-3">
                            CPF
                        </th>
                        <th scope="col" class="px-6 py-3">
                            ENDEREÇO
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Açoes
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($funcionarios as $funcionario)
                        <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                            <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                {{ $funcionario->nome }}
                            </th>
                            <td class="px-6 py-4">
                                {{ $funcionario->cpf }}
                            </td>
                            <td class="px-6 py-4">
                            {{ $funcionario->address->endereco_completo ?? 'Endereço não cadastrado' }}
                            </td>
                            <td class="px-6 py-4">
                                @forelse ($funcionario->projects as $projeto)
                                    @if ($loop->last)
                                        {{ $projeto->nome }}
                                    @else
                                        {{ $projeto->nome }}{{ ', ' }}
                                    @endif
                                @empty
                                    Nenhum projeto
                                @endforelse
                            </td>

                            <td class="px-6 py-4">
                               <a
                                href="{{ $funcionario->data_demissao ? '#' : route('funcionarios.edit', $funcionario->id) }}"
                                class="bg-blue-500 border rounded-md p-1 px-3 text-white
                                        {{ $funcionario->data_demissao ? 'opacity-50 cursor-not-allowed pointer-events-none' : 'hover:bg-blue-600' }}">
                                {{ $funcionario->data_demissao ? 'Demitido' : 'Editar' }}
                                </a>

                               <form action="post" method="post" class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('Tem certeza que deseja deletar este funcionario?')"
                                 type="submit" formaction="{{route('funcionarios.destroy', $funcionario->id)}}"  class="bg-red-500 border rounded-md p-1 px-3 text-white">Deletar</button>

                               </form>

                                <form action="post" method="post" class="inline-block">
                                @csrf
                                @method('patch')
                                <button
                                onclick="return confirm('Tem certeza que deseja demitir este funcionário?')"
                                type="submit"
                                formaction="{{ route('funcionarios.demitir', $funcionario->id) }}"
                                class="bg-pink-500 border rounded-md p-1 px-3 text-white {{ $funcionario->data_demissao ? 'opacity-50 cursor-not-allowed' : '' }}"
                                {{ $funcionario->data_demissao ? 'disabled' : '' }}>
                                {{ $funcionario->data_demissao ? 'Demitido' : 'Demitir' }}
                            </button>

                               </form>
                            </td>
                        </tr>

                        @empty
                        <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                            <td colspan="4" class="px-6 py-4 text-center font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                Nenhum funcionario cadastrado
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

  <div class="my-2">{{$funcionarios->links()}}</div>

        </div>


</x-layout>
