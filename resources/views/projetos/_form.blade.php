@csrf
            <x-input nome="nome" valorPadrao="{{$projeto->nome ?? ''}} " labelTitulo="Nome do projeto"/>
            <x-input nome="orcamento" valorPadrao="{{$projeto->orcamento ?? ''}}"  labelTitulo="Orçamento do projeto"/>
            <x-input nome="data_inicio" valorPadrao="{{$projeto->data_inicio ?? ''}}" labelTitulo="Data Inicio"/>
            <x-input nome="data_final" valorPadrao="{{$projeto->data_final ?? ''}}" labelTitulo="Data Final"/>
                <x-select
                 nome="client_id"
                 labelTitulo="Cliente do projeto"
                 itemID="id"
                 itemDescricao="nome"
                 :lista="$clientes"
                 :valorPadrao="$projeto->client_id ?? ''"/>


                <x-select-multiple
                 nome="funcionarios"
                 labelTitulo="funcionarios que trabalham no projeto"
                 itemID="id"
                 itemDescricao="nome"
                 :lista="$funcionarios"
                 :valorPadrao="isset($projeto) ? $projeto->employees->pluck('id')->toArray() : []"/>




            <x-botao-primario titulo="Cliente do Projeto"/>
        @push('scripts')
             <script src="https://unpkg.com/imask"></script>







                <script>
             IMask(
                document.getElementById('data_inicio'),
                {
                    mask: '00/00/0000'
                }
            );
            IMask(
                document.getElementById('data_final'),
                {
                    mask: '00/00/0000'
                }
            );

        IMask(document.getElementById('orcamento'), {
        mask: Number,
        scale: 2,
        thousandsSeparator: '.',
        mapToRadix: ['.'],
        padFractionalZeros: true,
        normalizeZeros: true,
        radix: ',',
        min: 1,
        autofix: true
        });

             </script>
             @endpush
