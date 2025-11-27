@csrf

               <fieldset class="border p-4 rounded-lg mb-4">
                <legend class="font-bold">Dados básicos</legend>
                <x-input nome="nome" valorPadrao="{{ $funcionario->nome ?? '' }}" labelTitulo="Nome do funcionario"/>
                <x-input nome="cpf" valorPadrao="{{ $funcionario->cpf ?? '' }}" labelTitulo="CPF do funcionario"/>
                <x-input nome="data_contratacao" valorPadrao="{{ $funcionario->data_contratacao ?? '' }}" labelTitulo="Data de contratacao do funcionario"/>
            </fieldset>

            <fieldset class="border p-4 rounded-lg mb-4">
                <legend class="font-bold">Endereço</legend>
                <x-input nome="logradouro" :valorPadrao="$funcionario->address->logradouro ?? ''" labelTitulo="Logradouro do funcionario"/>
                <x-input nome="numero" :valorPadrao="$funcionario->address->numero ?? ''" labelTitulo="Numero do funcionario"/>
                <x-input nome="bairro" :valorPadrao="$funcionario->address->bairro ?? ''" labelTitulo="Bairro do funcionario"/>
                <x-input nome="cidade" :valorPadrao="$funcionario->address->cidade ?? ''" labelTitulo="Cidade do funcionario"/>
                <x-input nome="complemento" :valorPadrao="$funcionario->address->complemento ?? ''" labelTitulo="Complemento do funcionario"/>
                <x-input nome="cep" :valorPadrao="$funcionario->address->cep ?? ''" labelTitulo="CEP do funcionario"/>
                <x-select
                 nome="estado"
                 itemID="name"
                 itemDescricao="value"
                 :lista="App\Enums\EstadosBrasileiros::cases()"
                 :valorPadrao="$funcionario->address->estado ?? ''"
                 labelTitulo="Estado do funcionario"/>
            </fieldset>

            <x-botao-primario titulo="Editar dados do funcionario"/>


        @push('scripts')
             <script src="https://unpkg.com/imask"></script>

                <script>
                IMask(
                document.getElementById('cpf'),
                {
                    mask: '000.000.000-00'
                }
            );
             IMask(
                document.getElementById('data_contratacao'),
                {
                    mask: '00/00/0000'
                }
            );



            IMask(
                document.getElementById('cep'),
                {
                    mask: '00.000-000'
                }

            );
 </script>
 @endpush
