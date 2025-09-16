Gerenciador de Projetos - Laravel
=================================
Um sistema desenvolvido em Laravel para cadastro, gerenciamento e acompanhamento de projetos,
com validação robusta de dados e integração com clientes.
------------------------------------------------------------
Funcionalidades
---------------
- Cadastro de projetos com:
 - Nome do projeto
 - Orçamento
 - Data de início e fim
 - Cliente associado
- Normalização de dados antes da validação (ex.: conversão de formatos numéricos).
- Regras de validação personalizadas via Form Requests.
- Integração com banco de dados para armazenar clientes e seus projetos.
------------------------------------------------------------
Tecnologias Utilizadas
----------------------
- Laravel 11
- PHP 8.2+
- MySQL ou PostgreSQL
- Composer
- Bootstrap (para frontend, se aplicável)
------------------------------------------------------------
Estrutura do Projeto
--------------------
Gerenciador-projetos-laravel/
■■■ app/
■ ■■■ Http/
■ ■ ■■■ Controllers/ # Controladores de Projetos e Clientes
■ ■ ■■■ Requests/ # Validações (ProjetoRequest, etc.)
■ ■■■ Models/ # Modelos Eloquent
■
■■■ database/
■ ■■■ migrations/ # Estrutura das tabelas
■ ■■■ seeders/ # Dados iniciais
■
■■■ resources/
■ ■■■ views/ # Blade templates (interface)
■
■■■ routes/
■ ■■■ web.php # Rotas da aplicação
■
■■■ README.md # Documentação do projeto
------------------------------------------------------------
Instalação e Configuração
-------------------------
1. Clonar o repositório
 git clone https://github.com/seu-usuario/gerenciador-projetos-laravel.git
 cd gerenciador-projetos-laravel
2. Instalar dependências
 composer install
 npm install && npm run build
3. Configurar ambiente
 cp .env.example .env
 # Editar variáveis de conexão do banco no arquivo .env
4. Gerar chave da aplicação
 php artisan key:generate
5. Rodar migrations e seeders
 php artisan migrate --seed
6. Iniciar servidor local
 php artisan serve
 # Acesse em: http://127.0.0.1:8000
------------------------------------------------------------
Validações Importantes
----------------------
O ProjetoRequest garante que:
- nome → obrigatório, entre 2 e 100 caracteres.
- orcamento → obrigatório, numérico, maior ou igual a 0 (formata "1.234,56" em "1234.56").
- data_inicio e data_final → obrigatórias no formato d/m/Y.
- client_id → deve existir na tabela clients (chave estrangeira).
------------------------------------------------------------
Melhorias Futuras
-----------------
- Autenticação e controle de usuários.
- Dashboard com gráficos e estatísticas de projetos.
- Relatórios exportáveis (PDF/Excel).
- API REST para integração externa.
------------------------------------------------------------
Autor
-----
Desenvolvido por Allan Souki
E-mail: allan.souki@hotmail.com
Site: https://soukiweb.com.br/
