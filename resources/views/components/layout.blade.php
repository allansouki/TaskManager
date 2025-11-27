<!doctype html>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>

    <x-menu/>

    <div class="container mx-auto">
        <h1 class="text-4xl font-bold text-center my-4">
            {{ $titulo ?? 'Sistema de Clientes' }}
        </h1>


 @if ($errors->any())
            <div class="flex justify-between items-center p-2 bg-red-500 text-white border-2 border-red-500 rounded-sm">
                <span class="text-xs">Erros de validação</span>
                <ul class="flex flex-col mt-1">
                @foreach($errors->all() as $error)
                    <li class="text-sm text-center">{{ $error }}</li>
                @endforeach
                </ul>
            </div>
        @endif
        {{-- conteúdo dinâmico --}}

        @if (session('mensagem'))
            <div class="flex justify-between items-center p-2 bg-green-500 text-white border-2 border-green-500 rounded-sm">
                <span class="text-sm">{{ session('mensagem') }}</span>
            </div>

        @endif

        {{ $slot }}

         </div>

  @stack('scripts')

</body>
</html>
